<?php

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\MessageSenderType;
use App\Enums\PostType;
use App\Enums\UserRole;
use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Filament\Resources\Consultations\ConsultationResource;
use App\Filament\Resources\Consultations\Pages\ListConsultations;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Livewire\ConsultationTracker;
use App\Models\AuditLog;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\ConsultationStatusHistory;
use App\Models\Office;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use App\Services\PinService;
use App\Services\SlaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Setting::query()->updateOrCreate(['key' => 'sla_first_response_days'], ['value' => 1]);

    $this->office = Office::query()->create([
        'name' => 'Kantor Cabang Sumatera Selatan',
        'slug' => 'kantor-cabang-sumatera-selatan',
        'type' => 'branch',
        'address' => 'Jl. Kapten A. Rivai No. 18, Palembang (contoh)',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'official',
        'is_active' => true,
    ]);
});

afterEach(function () {
    Carbon::setTestNow(null);
    Model::preventLazyLoading(! app()->isProduction());
    DB::disableQueryLog();
    DB::flushQueryLog();
});

test('scope chronological dan latestChronological menghasilkan SQL order by dengan tie-breaker id berkualifikasi searah', function () {
    expect(strtolower(ConsultationStatusHistory::query()->chronological()->toSql()))
        ->toContain('order by "consultation_status_histories"."created_at" asc, "consultation_status_histories"."id" asc')
        ->and(strtolower(ConsultationStatusHistory::query()->latestChronological()->toSql()))
        ->toContain('order by "consultation_status_histories"."created_at" desc, "consultation_status_histories"."id" desc')
        ->and(strtolower(ConsultationMessage::query()->chronological()->toSql()))
        ->toContain('order by "consultation_messages"."created_at" asc, "consultation_messages"."id" asc')
        ->and(strtolower(ConsultationMessage::query()->latestChronological()->toSql()))
        ->toContain('order by "consultation_messages"."created_at" desc, "consultation_messages"."id" desc')
        ->and(strtolower(Consultation::query()->latestChronological()->toSql()))
        ->toContain('order by "consultations"."created_at" desc, "consultations"."id" desc')
        ->and(strtolower(AuditLog::query()->latestChronological()->toSql()))
        ->toContain('order by "audit_logs"."created_at" desc, "audit_logs"."id" desc')
        ->and(strtolower(Post::query()->latestChronological('published_at')->toSql()))
        ->toContain('order by "posts"."published_at" desc, "posts"."id" desc');
});

test('SlaService menghitung jeda waiting_requester secara deterministik saat transisi masuk dan keluar terjadi dalam detik yang sama', function () {
    $createdAt = Carbon::parse('2026-11-23 09:00:00', 'Asia/Jakarta')->utc();
    Carbon::setTestNow($createdAt);

    $ticket = Consultation::query()->create([
        'ticket_code' => 'KS-20261123-TIE1',
        'pin_hash' => app(PinService::class)->hash('123456'),
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'status' => ConsultationStatus::InProgress,
        'requester_name' => 'Pemohon Uji Tie Breaker 1',
        'requester_email' => 'tie1@contoh.test',
        'subject' => 'Subjek Uji Tie Breaker 1',
        'consent_version' => '1.0',
        'consented_at' => now(),
    ]);

    DB::table('consultation_status_histories')->insert([
        'id' => 100,
        'consultation_id' => $ticket->id,
        'from_status' => null,
        'to_status' => ConsultationStatus::New->value,
        'note' => 'Tiket dibuat',
        'created_at' => $createdAt,
    ]);

    // Pada pukul 10:00:00 WIB (detik yang sama): id=101 masuk waiting_requester, id=102 keluar ke in_progress.
    // Disisipkan dengan urutan fisik [id=102, id=101] untuk menguji ketiadaan tie-breaker id ASC pada ORDER BY created_at ASC.
    $sameSecond = Carbon::parse('2026-11-23 10:00:00', 'Asia/Jakarta')->utc();
    Carbon::setTestNow($sameSecond);

    DB::table('consultation_status_histories')->insert([
        'id' => 102,
        'consultation_id' => $ticket->id,
        'from_status' => ConsultationStatus::WaitingRequester->value,
        'to_status' => ConsultationStatus::InProgress->value,
        'note' => 'Keluar jeda di detik yang sama',
        'created_at' => $sameSecond,
    ]);

    DB::table('consultation_status_histories')->insert([
        'id' => 101,
        'consultation_id' => $ticket->id,
        'from_status' => ConsultationStatus::InProgress->value,
        'to_status' => ConsultationStatus::WaitingRequester->value,
        'note' => 'Awal masuk jeda',
        'created_at' => $sameSecond,
    ]);

    $checkAt = Carbon::parse('2026-11-23 12:00:00', 'Asia/Jakarta')->utc();
    $slaService = app(SlaService::class);

    DB::enableQueryLog();
    $pausedHours = $slaService->calculatePausedBusinessHours($ticket, $checkAt);
    $elapsedHours = $slaService->calculateElapsedBusinessHours($ticket, $checkAt);
    $queries = collect(DB::getQueryLog())->pluck('query')->map(fn (string $q) => strtolower($q))->all();

    expect($pausedHours)->toBe(0.0)
        ->and($elapsedHours)->toBe(3.0)
        ->and(collect($queries)->contains(fn (string $sql) => str_contains($sql, 'order by "consultation_status_histories"."created_at" asc, "consultation_status_histories"."id" asc')))->toBeTrue();
});

test('SlaService menghitung jeda secara akurat untuk kasus pembanding tanpa tabrakan waktu maupun saat keluar-masuk kembali di detik yang sama', function () {
    $slaService = app(SlaService::class);

    // 1. Kasus pembanding TANPA tabrakan waktu (hasil tidak berubah: jeda 09:30-10:30 = 1 jam + 11:00-12:00 = 1 jam -> total jeda 2.0 jam, SLA bersih 1.0 jam)
    $startNoCollision = Carbon::parse('2026-11-23 09:00:00', 'Asia/Jakarta')->utc();
    Carbon::setTestNow($startNoCollision);

    $baselineTicket = Consultation::query()->create([
        'ticket_code' => 'KS-20261123-BASE',
        'pin_hash' => app(PinService::class)->hash('123456'),
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Procedure,
        'status' => ConsultationStatus::WaitingRequester,
        'requester_name' => 'Pemohon Baseline',
        'requester_email' => 'base@contoh.test',
        'subject' => 'Subjek Baseline',
        'consent_version' => '1.0',
        'consented_at' => now(),
    ]);

    ConsultationStatusHistory::query()->create([
        'consultation_id' => $baselineTicket->id,
        'from_status' => ConsultationStatus::InProgress->value,
        'to_status' => ConsultationStatus::WaitingRequester->value,
        'created_at' => Carbon::parse('2026-11-23 09:30:00', 'Asia/Jakarta')->utc(),
    ]);
    ConsultationStatusHistory::query()->create([
        'consultation_id' => $baselineTicket->id,
        'from_status' => ConsultationStatus::WaitingRequester->value,
        'to_status' => ConsultationStatus::InProgress->value,
        'created_at' => Carbon::parse('2026-11-23 10:30:00', 'Asia/Jakarta')->utc(),
    ]);
    ConsultationStatusHistory::query()->create([
        'consultation_id' => $baselineTicket->id,
        'from_status' => ConsultationStatus::InProgress->value,
        'to_status' => ConsultationStatus::WaitingRequester->value,
        'created_at' => Carbon::parse('2026-11-23 11:00:00', 'Asia/Jakarta')->utc(),
    ]);

    $checkAt = Carbon::parse('2026-11-23 12:00:00', 'Asia/Jakarta')->utc();
    expect($slaService->calculatePausedBusinessHours($baselineTicket, $checkAt))->toBe(2.0)
        ->and($slaService->calculateElapsedBusinessHours($baselineTicket, $checkAt))->toBe(1.0);

    // 2. Kasus tabrakan detik yang sama: jeda mulai 09:00, lalu pada 11:00:00 WIB keluar (id=201) dan masuk kembali (id=202) di detik yang sama
    Carbon::setTestNow($startNoCollision);

    $collisionTicket = Consultation::query()->create([
        'ticket_code' => 'KS-20261123-TIE2',
        'pin_hash' => app(PinService::class)->hash('123456'),
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Procedure,
        'status' => ConsultationStatus::WaitingRequester,
        'requester_name' => 'Pemohon Collision 2',
        'requester_email' => 'tie2@contoh.test',
        'subject' => 'Subjek Collision 2',
        'consent_version' => '1.0',
        'consented_at' => now(),
    ]);

    DB::table('consultation_status_histories')->insert([
        'id' => 200,
        'consultation_id' => $collisionTicket->id,
        'from_status' => ConsultationStatus::InProgress->value,
        'to_status' => ConsultationStatus::WaitingRequester->value,
        'note' => 'Masuk jeda awal pukul 09:00',
        'created_at' => $startNoCollision,
    ]);

    $elevenWib = Carbon::parse('2026-11-23 11:00:00', 'Asia/Jakarta')->utc();
    Carbon::setTestNow($elevenWib);

    DB::table('consultation_status_histories')->insert([
        'id' => 202,
        'consultation_id' => $collisionTicket->id,
        'from_status' => ConsultationStatus::InProgress->value,
        'to_status' => ConsultationStatus::WaitingRequester->value,
        'note' => 'Diminta kelengkapan lagi pukul 11:00',
        'created_at' => $elevenWib,
    ]);

    DB::table('consultation_status_histories')->insert([
        'id' => 201,
        'consultation_id' => $collisionTicket->id,
        'from_status' => ConsultationStatus::WaitingRequester->value,
        'to_status' => ConsultationStatus::InProgress->value,
        'note' => 'Balasan pemohon pukul 11:00',
        'created_at' => $elevenWib,
    ]);

    expect($slaService->calculatePausedBusinessHours($collisionTicket, $checkAt))->toBe(3.0)
        ->and($slaService->calculateElapsedBusinessHours($collisionTicket, $checkAt))->toBe(0.0);
});

test('ConsultationTracker mengurutkan pesan publik (id ASC) dan riwayat status (id DESC) secara deterministik saat created_at identik', function () {
    $sameMoment = Carbon::parse('2026-11-23 10:15:00', 'Asia/Jakarta')->utc();
    Carbon::setTestNow($sameMoment);

    $ticket = Consultation::query()->create([
        'ticket_code' => 'KS-20261123-TRK1',
        'pin_hash' => app(PinService::class)->hash('654321'),
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'status' => ConsultationStatus::WaitingRequester,
        'requester_name' => 'Pemohon Lacak',
        'requester_email' => 'lacak@contoh.test',
        'subject' => 'Subjek Lacak Deterministik',
        'consent_version' => '1.0',
        'consented_at' => now(),
    ]);

    ConsultationMessage::unguarded(function () use ($ticket, $sameMoment): void {
        ConsultationMessage::query()->create([
            'id' => 302,
            'consultation_id' => $ticket->id,
            'sender_type' => MessageSenderType::Officer,
            'body' => 'PESAN_PUBLIK_KEDUA_DETIK_SAMA',
            'is_internal' => false,
            'created_at' => $sameMoment,
        ]);

        ConsultationMessage::query()->create([
            'id' => 301,
            'consultation_id' => $ticket->id,
            'sender_type' => MessageSenderType::Requester,
            'body' => 'PESAN_PUBLIK_PERTAMA_DETIK_SAMA',
            'is_internal' => false,
            'created_at' => $sameMoment,
        ]);
    });

    // Untuk riwayat status (diurutkan DESC di ConsultationTracker), tanpa manipulasi urutan insert:
    // hist1 (id lebih kecil) disisipkan sebelum hist2 (id lebih besar) pada detik yang sama.
    // Tanpa tie-breaker id DESC, PostgreSQL ORDER BY created_at DESC mengembalikan hist1 lebih dulu!
    $hist1 = ConsultationStatusHistory::query()->create([
        'consultation_id' => $ticket->id,
        'from_status' => null,
        'to_status' => ConsultationStatus::New->value,
        'note' => 'RIWAYAT_PERTAMA_DETIK_SAMA',
        'created_at' => $sameMoment,
    ]);

    $hist2 = ConsultationStatusHistory::query()->create([
        'consultation_id' => $ticket->id,
        'from_status' => ConsultationStatus::New->value,
        'to_status' => ConsultationStatus::WaitingRequester->value,
        'note' => 'RIWAYAT_KEDUA_DETIK_SAMA',
        'created_at' => $sameMoment,
    ]);

    expect($hist1->id)->toBeLessThan($hist2->id);

    DB::enableQueryLog();
    $component = Livewire::test(ConsultationTracker::class)
        ->set('ticket_code', 'KS-20261123-TRK1')
        ->set('pin', '654321')
        ->call('verify');

    $html = $component->html();
    $statusHistories = $component->viewData('statusHistories');
    $statusLabels = $statusHistories
        ->map(fn (ConsultationStatusHistory $history): string => ConsultationStatus::from($history->to_status)->label())
        ->values()
        ->all();

    $queries = collect(DB::getQueryLog())->pluck('query')->map(fn (string $q) => strtolower($q));

    $posMsg1 = strpos($html, 'PESAN_PUBLIK_PERTAMA_DETIK_SAMA');
    $posMsg2 = strpos($html, 'PESAN_PUBLIK_KEDUA_DETIK_SAMA');

    expect($posMsg1)->not->toBeFalse()
        ->and($posMsg2)->not->toBeFalse()
        ->and($posMsg1)->toBeLessThan($posMsg2)
        ->and($html)->not->toContain('RIWAYAT_PERTAMA_DETIK_SAMA')
        ->and($html)->not->toContain('RIWAYAT_KEDUA_DETIK_SAMA')
        ->and($statusHistories->pluck('id')->all())->toBe([$hist2->id, $hist1->id])
        ->and($statusLabels)->toBe([
            ConsultationStatus::WaitingRequester->label(),
            ConsultationStatus::New->label(),
        ])
        ->and($queries->contains(fn (string $sql) => str_contains($sql, 'order by "consultation_messages"."created_at" asc, "consultation_messages"."id" asc')))->toBeTrue()
        ->and($queries->contains(fn (string $sql) => str_contains($sql, 'order by "consultation_status_histories"."created_at" desc, "consultation_status_histories"."id" desc')))->toBeTrue();
});

test('tampilan detail tiket admin merender pesan dan riwayat status secara deterministik sesuai id ASC saat created_at identik', function () {
    $sameMoment = Carbon::parse('2026-11-23 11:30:00', 'Asia/Jakarta')->utc();
    Carbon::setTestNow($sameMoment);

    $admin = User::query()->create([
        'name' => 'Admin Pusat Uji',
        'email' => 'admin-tie@contoh.test',
        'password' => 'password12345',
        'role' => UserRole::SuperAdmin,
        'is_active' => true,
    ]);
    $admin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $ticket = Consultation::query()->create([
        'ticket_code' => 'KS-20261123-ADM1',
        'pin_hash' => app(PinService::class)->hash('112233'),
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Procedure,
        'status' => ConsultationStatus::InProgress,
        'requester_name' => 'Pemohon Admin Detail',
        'requester_email' => 'adm-detail@contoh.test',
        'subject' => 'Subjek Admin Detail',
        'consent_version' => '1.0',
        'consented_at' => now(),
    ]);

    ConsultationMessage::unguarded(function () use ($ticket, $sameMoment): void {
        ConsultationMessage::query()->create([
            'id' => 402,
            'consultation_id' => $ticket->id,
            'sender_type' => MessageSenderType::Requester,
            'body' => 'ADMIN_PESAN_KEDUA_DETIK_SAMA',
            'is_internal' => false,
            'created_at' => $sameMoment,
        ]);

        ConsultationMessage::query()->create([
            'id' => 401,
            'consultation_id' => $ticket->id,
            'sender_type' => MessageSenderType::Requester,
            'body' => 'ADMIN_PESAN_PERTAMA_DETIK_SAMA',
            'is_internal' => false,
            'created_at' => $sameMoment,
        ]);
    });

    ConsultationStatusHistory::unguarded(function () use ($ticket, $sameMoment): void {
        ConsultationStatusHistory::query()->create([
            'id' => 502,
            'consultation_id' => $ticket->id,
            'from_status' => ConsultationStatus::New->value,
            'to_status' => ConsultationStatus::InProgress->value,
            'note' => 'ADMIN_HISTORI_KEDUA_DETIK_SAMA',
            'created_at' => $sameMoment,
        ]);

        ConsultationStatusHistory::query()->create([
            'id' => 501,
            'consultation_id' => $ticket->id,
            'from_status' => null,
            'to_status' => ConsultationStatus::New->value,
            'note' => 'ADMIN_HISTORI_PERTAMA_DETIK_SAMA',
            'created_at' => $sameMoment,
        ]);
    });

    DB::enableQueryLog();
    $html = $this->actingAs($admin)
        ->get(ConsultationResource::getUrl('view', ['record' => $ticket]))
        ->assertStatus(200)
        ->getContent();

    $queries = collect(DB::getQueryLog())->pluck('query')->map(fn (string $q) => strtolower($q));

    expect($html)->toBeString()
        ->and(strpos((string) $html, 'ADMIN_PESAN_PERTAMA_DETIK_SAMA'))->toBeLessThan(strpos((string) $html, 'ADMIN_PESAN_KEDUA_DETIK_SAMA'))
        ->and(strpos((string) $html, 'ADMIN_HISTORI_PERTAMA_DETIK_SAMA'))->toBeLessThan(strpos((string) $html, 'ADMIN_HISTORI_KEDUA_DETIK_SAMA'))
        ->and($queries->contains(fn (string $sql) => str_contains($sql, 'order by "consultation_messages"."created_at" asc, "consultation_messages"."id" asc')))->toBeTrue()
        ->and($queries->contains(fn (string $sql) => str_contains($sql, 'order by "consultation_status_histories"."created_at" asc, "consultation_status_histories"."id" asc')))->toBeTrue();
});

test('daftar berita publik dan tabel Filament mengurutkan data bertimestamp identik dengan tie-breaker id berkualifikasi', function () {
    $publishedAt = Carbon::parse('2026-11-23 08:00:00', 'UTC');
    Carbon::setTestNow($publishedAt);

    $post2 = Post::unguarded(fn () => Post::query()->create([
        'id' => 602,
        'type' => PostType::News,
        'title' => 'BERITA_KEDUA_DETIK_SAMA',
        'slug' => 'berita-kedua-detik-sama',
        'body' => 'Isi berita kedua.',
        'office_id' => $this->office->id,
        'published_at' => $publishedAt,
    ]));

    $post1 = Post::unguarded(fn () => Post::query()->create([
        'id' => 601,
        'type' => PostType::News,
        'title' => 'BERITA_PERTAMA_DETIK_SAMA',
        'slug' => 'berita-pertama-detik-sama',
        'body' => 'Isi berita pertama.',
        'office_id' => $this->office->id,
        'published_at' => $publishedAt,
    ]));

    expect($post1->id)->toBeLessThan($post2->id);

    $newsHtml = (string) $this->get('/berita')->assertStatus(200)->getContent();
    $homeResponse = $this->get('/')->assertStatus(200);
    /** @var Collection<int, Post> $homeLatestPosts */
    $homeLatestPosts = $homeResponse->viewData('latestPosts');

    // Karena urutan terbaru (DESC), post2 (id lebih besar) wajib muncul sebelum post1
    expect(strpos($newsHtml, 'BERITA_KEDUA_DETIK_SAMA'))->toBeLessThan(strpos($newsHtml, 'BERITA_PERTAMA_DETIK_SAMA'))
        ->and($homeLatestPosts->pluck('id')->all())->toBe([$post2->id, $post1->id]);

    // Verifikasi SQL defaultSort berkualifikasi dan urutan baris pada ketiga tabel Filament
    $admin = User::query()->create([
        'name' => 'Super Admin Tabel',
        'email' => 'super-table@contoh.test',
        'password' => 'password12345',
        'role' => UserRole::SuperAdmin,
        'is_active' => true,
    ]);

    $ticket1 = Consultation::unguarded(fn () => Consultation::query()->create([
        'id' => 701,
        'ticket_code' => 'KS-20261123-TBL1',
        'pin_hash' => app(PinService::class)->hash('123456'),
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'status' => ConsultationStatus::New,
        'requester_name' => 'Pemohon Tabel 1',
        'requester_email' => 'tbl1@contoh.test',
        'subject' => 'Subjek Tabel 1',
        'consent_version' => '1.0',
        'consented_at' => $publishedAt,
        'created_at' => $publishedAt,
        'updated_at' => $publishedAt,
    ]));

    $ticket2 = Consultation::unguarded(fn () => Consultation::query()->create([
        'id' => 702,
        'ticket_code' => 'KS-20261123-TBL2',
        'pin_hash' => app(PinService::class)->hash('123456'),
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Procedure,
        'status' => ConsultationStatus::New,
        'requester_name' => 'Pemohon Tabel 2',
        'requester_email' => 'tbl2@contoh.test',
        'subject' => 'Subjek Tabel 2',
        'consent_version' => '1.0',
        'consented_at' => $publishedAt,
        'created_at' => $publishedAt,
        'updated_at' => $publishedAt,
    ]));

    $audit1 = AuditLog::unguarded(fn () => AuditLog::query()->create([
        'id' => 801,
        'user_id' => $admin->id,
        'action' => 'auth.login',
        'subject_type' => User::class,
        'subject_id' => $admin->id,
        'created_at' => $publishedAt,
    ]));

    $audit2 = AuditLog::unguarded(fn () => AuditLog::query()->create([
        'id' => 802,
        'user_id' => $admin->id,
        'action' => 'settings.updated',
        'subject_type' => Setting::class,
        'subject_id' => null,
        'created_at' => $publishedAt,
    ]));

    $this->actingAs($admin);

    DB::enableQueryLog();
    Livewire::test(ListConsultations::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$ticket2, $ticket1], inOrder: true);
    Livewire::test(ListAuditLogs::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$audit2, $audit1], inOrder: true);
    Livewire::test(ListPosts::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$post2, $post1], inOrder: true);

    $queries = collect(DB::getQueryLog())->pluck('query')->map(fn (string $q) => strtolower($q));

    expect($queries->contains(fn (string $sql) => str_contains($sql, 'order by "consultations"."created_at" desc, "consultations"."id" desc')))->toBeTrue()
        ->and($queries->contains(fn (string $sql) => str_contains($sql, 'order by "audit_logs"."created_at" desc, "audit_logs"."id" desc')))->toBeTrue()
        ->and($queries->contains(fn (string $sql) => str_contains($sql, 'order by "posts"."published_at" desc, "posts"."id" desc')))->toBeTrue();
});

test('pemindaian statis memastikan app dan resources views tidak memakai latest, oldest, atau orderBy timestamp tanpa tie-breaker id', function () {
    /**
     * Daftar pengecualian eksplisit beserta alasan teknisnya:
     * - OrdersChronologically.php: trait sumber yang mendefinisikan pasangan orderBy(timestamp) + orderBy(id).
     * - ConsultationsTable.php, AuditLogsTable.php, PostsTable.php: memakai closure defaultSort/sortable dengan
     *   orderBy($query->qualifyColumn('created_at'|'published_at'), $direction)->orderBy($query->qualifyColumn('id'), $direction).
     */
    $allowedFilesWithVerifiedTieBreaker = [
        'app/Models/Concerns/OrdersChronologically.php' => 'Trait definisi resmi scopeChronological dan scopeLatestChronological.',
        'app/Filament/Resources/Consultations/Tables/ConsultationsTable.php' => 'Closure defaultSort & sortable dengan tie-breaker qualifyColumn(id).',
        'app/Filament/Resources/AuditLogs/Tables/AuditLogsTable.php' => 'Closure defaultSort & sortable dengan tie-breaker qualifyColumn(id).',
        'app/Filament/Resources/Posts/Tables/PostsTable.php' => 'Closure defaultSort & sortable dengan tie-breaker qualifyColumn(id).',
    ];

    $scanDirectories = [
        app_path(),
        resource_path('views'),
    ];

    $forbiddenPatterns = [
        '/->\s*latest\s*\(/',
        '/->\s*oldest\s*\(/',
        '/->\s*orderBy(?:Desc)?\s*\(\s*(?:\$query->qualifyColumn\(\s*)?[\'"](?:created_at|updated_at|published_at)[\'"]/',
        '/->\s*defaultSort\s*\(\s*[\'"](?:created_at|updated_at|published_at)[\'"]/',
    ];

    $violations = [];
    $basePath = str_replace('\\', '/', base_path()).'/';

    foreach ($scanDirectories as $directory) {
        foreach (File::allFiles($directory) as $file) {
            $relativePath = str_replace($basePath, '', str_replace('\\', '/', $file->getPathname()));
            $contents = File::get($file->getPathname());

            if (isset($allowedFilesWithVerifiedTieBreaker[$relativePath])) {
                // Bahkan untuk berkas yang masuk daftar pengecualian, wajib terbukti memuat qualifyColumn('id')
                if (! str_contains($contents, "qualifyColumn('id')")) {
                    $violations[] = "{$relativePath}: masuk daftar pengecualian tetapi tidak memuat qualifyColumn('id')";
                }

                continue;
            }

            foreach ($forbiddenPatterns as $pattern) {
                if (preg_match($pattern, $contents) === 1) {
                    $violations[] = "{$relativePath} memuat pola pengurutan timestamp tanpa tie-breaker ({$pattern})";
                }
            }
        }
    }

    expect($violations)->toBe([]);
});
