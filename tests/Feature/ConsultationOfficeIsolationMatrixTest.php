<?php

use App\Actions\Consultation\AddInternalNoteAction;
use App\Actions\Consultation\AssignConsultationAction;
use App\Actions\Consultation\CloseConsultationAction;
use App\Actions\Consultation\CreateConsultationAction;
use App\Actions\Consultation\EscalateConsultationAction;
use App\Actions\Consultation\MarkAsSpamAction;
use App\Actions\Consultation\ReplyConsultationAction;
use App\Actions\Consultation\SubmitFeedbackAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Filament\Resources\Consultations\ConsultationResource;
use App\Filament\Resources\Consultations\Pages\ListConsultations;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Filament\Widgets\TopicChartWidget;
use App\Livewire\ConsultationTracker;
use App\Models\AuditLog;
use App\Models\Consultation;
use App\Models\ConsultationFeedback;
use App\Models\Office;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\ConsultationCreatedOfficerNotification;
use App\Notifications\ConsultationSlaWarningNotification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Setting::query()->updateOrCreate(['key' => 'sla_first_response_days'], ['value' => 1]);
    Setting::query()->updateOrCreate(['key' => 'auto_close_days'], ['value' => 14]);
    Setting::query()->updateOrCreate(['key' => 'anonymize_after_months'], ['value' => 12]);

    $this->officeA = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Palembang Uji',
        'slug' => 'kantor-cabang-palembang-uji',
        'address' => 'Jl. Contoh Palembang No. 1 (simulasi)',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'official',
        'is_active' => true,
    ]);

    $this->officeB = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Surabaya Uji',
        'slug' => 'kantor-cabang-surabaya-uji',
        'address' => 'Jl. Contoh Surabaya No. 2 (simulasi)',
        'city' => 'Kota Surabaya',
        'province' => 'Jawa Timur',
        'hours_source' => 'official',
        'is_active' => true,
    ]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Admin Pusat Uji',
        'email' => 'super.matrix@simulasi.test',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);
    $this->superAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->adminOfficeA = User::factory()->create([
        'name' => 'Admin Kantor Palembang',
        'email' => 'admin.a.matrix@simulasi.test',
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);
    $this->adminOfficeA->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->officerOfficeA = User::factory()->create([
        'name' => 'Petugas Palembang',
        'email' => 'officer.a.matrix@simulasi.test',
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);

    $this->adminOfficeB = User::factory()->create([
        'name' => 'Admin Kantor Surabaya',
        'email' => 'admin.b.matrix@simulasi.test',
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeB->id,
        'is_active' => true,
    ]);
    $this->adminOfficeB->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->officerOfficeB = User::factory()->create([
        'name' => 'Petugas Surabaya',
        'email' => 'officer.b.matrix@simulasi.test',
        'role' => UserRole::Officer,
        'office_id' => $this->officeB->id,
        'is_active' => true,
    ]);

    $this->inactiveOfficerA = User::factory()->create([
        'name' => 'Petugas Palembang Nonaktif',
        'email' => 'inactive.a.matrix@simulasi.test',
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => false,
    ]);

    $this->inactiveSuperAdmin = User::factory()->create([
        'name' => 'Super Admin Nonaktif',
        'email' => 'inactive.super.matrix@simulasi.test',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => false,
    ]);

    $this->staffWithoutOffice = User::factory()->create([
        'name' => 'Admin Cabang Tanpa Kantor',
        'email' => 'no.office.matrix@simulasi.test',
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);
    $this->staffWithoutOffice->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
    $this->staffWithoutOffice->office_id = null;

    $createAction = app(CreateConsultationAction::class);

    [$this->ticketOfficeA, $this->pinOfficeA] = $createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Rahasia Palembang',
        'requester_email' => 'pemohon.palembang@simulasi.test',
        'requester_phone' => '081210001111',
        'subject' => 'Subjek Tiket Palembang',
        'body' => 'Isi pertanyaan tiket Palembang.',
    ]);

    [$this->ticketOfficeB, $this->pinOfficeB] = $createAction->execute([
        'office_id' => $this->officeB->id,
        'topic' => ConsultationTopic::Deadline,
        'requester_name' => 'Pemohon Rahasia Surabaya',
        'requester_email' => 'pemohon.surabaya@simulasi.test',
        'requester_phone' => '081220002222',
        'subject' => 'Subjek Tiket Surabaya',
        'body' => 'Isi pertanyaan tiket Surabaya.',
    ]);
});

afterEach(function (): void {
    Carbon::setTestNow(null);
});

test('matriks penuh seluruh metode ConsultationPolicy (viewAny, view, create, update, delete, restore, forceDelete)', function (): void {
    // 1. Super Admin aktif
    expect(Gate::forUser($this->superAdmin)->allows('viewAny', Consultation::class))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('view', $this->ticketOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('view', $this->ticketOfficeB))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('create', Consultation::class))->toBeFalse()
        ->and(Gate::forUser($this->superAdmin)->allows('update', $this->ticketOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('update', $this->ticketOfficeB))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('delete', $this->ticketOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('restore', $this->ticketOfficeA))->toBeFalse()
        ->and(Gate::forUser($this->superAdmin)->allows('forceDelete', $this->ticketOfficeA))->toBeFalse();

    // 2. Branch Admin & Officer Kantor A (hanya boleh view & update tiket Kantor A)
    foreach ([$this->adminOfficeA, $this->officerOfficeA] as $staffA) {
        expect(Gate::forUser($staffA)->allows('viewAny', Consultation::class))->toBeTrue()
            ->and(Gate::forUser($staffA)->allows('view', $this->ticketOfficeA))->toBeTrue()
            ->and(Gate::forUser($staffA)->allows('view', $this->ticketOfficeB))->toBeFalse()
            ->and(Gate::forUser($staffA)->allows('create', Consultation::class))->toBeFalse()
            ->and(Gate::forUser($staffA)->allows('update', $this->ticketOfficeA))->toBeTrue()
            ->and(Gate::forUser($staffA)->allows('update', $this->ticketOfficeB))->toBeFalse()
            ->and(Gate::forUser($staffA)->allows('delete', $this->ticketOfficeA))->toBeFalse()
            ->and(Gate::forUser($staffA)->allows('restore', $this->ticketOfficeA))->toBeFalse()
            ->and(Gate::forUser($staffA)->allows('forceDelete', $this->ticketOfficeA))->toBeFalse();
    }

    // 3. Pengguna nonaktif & staf tanpa office_id ditolak di seluruh metode
    foreach ([$this->inactiveOfficerA, $this->inactiveSuperAdmin, $this->staffWithoutOffice] as $deniedUser) {
        expect(Gate::forUser($deniedUser)->allows('viewAny', Consultation::class))->toBeFalse()
            ->and(Gate::forUser($deniedUser)->allows('view', $this->ticketOfficeA))->toBeFalse()
            ->and(Gate::forUser($deniedUser)->allows('view', $this->ticketOfficeB))->toBeFalse()
            ->and(Gate::forUser($deniedUser)->allows('create', Consultation::class))->toBeFalse()
            ->and(Gate::forUser($deniedUser)->allows('update', $this->ticketOfficeA))->toBeFalse()
            ->and(Gate::forUser($deniedUser)->allows('delete', $this->ticketOfficeA))->toBeFalse()
            ->and(Gate::forUser($deniedUser)->allows('restore', $this->ticketOfficeA))->toBeFalse()
            ->and(Gate::forUser($deniedUser)->allows('forceDelete', $this->ticketOfficeA))->toBeFalse();
    }
});

test('daftar konsultasi Filament, pencarian tabel, dan pencarian global Filament terisolasi ketat per kantor', function (): void {
    // Tamu, pengguna nonaktif, dan staf tanpa kantor menghasilkan 0 baris dari scopeVisibleTo
    expect(Consultation::query()->visibleTo(null)->count())->toBe(0)
        ->and(Consultation::query()->visibleTo($this->inactiveOfficerA)->count())->toBe(0)
        ->and(Consultation::query()->visibleTo($this->inactiveSuperAdmin)->count())->toBe(0)
        ->and(Consultation::query()->visibleTo($this->staffWithoutOffice)->count())->toBe(0);

    $this->get('/admin/consultations')->assertRedirect('/admin/login');

    // Officer & Branch Admin Kantor A hanya melihat tiket Kantor A di tabel, pencarian tabel, dan pencarian global
    foreach ([$this->officerOfficeA, $this->adminOfficeA] as $staffA) {
        $this->actingAs($staffA);

        Livewire::test(ListConsultations::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords([$this->ticketOfficeA])
            ->assertCanNotSeeTableRecords([$this->ticketOfficeB])
            ->searchTable($this->ticketOfficeB->ticket_code)
            ->assertCanNotSeeTableRecords([$this->ticketOfficeB]);

        $globalOwn = ConsultationResource::getGlobalSearchResults($this->ticketOfficeA->ticket_code);
        $globalOther = ConsultationResource::getGlobalSearchResults($this->ticketOfficeB->ticket_code);

        expect($globalOwn)->toHaveCount(1)
            ->and($globalOther)->toHaveCount(0);
    }

    // Super Admin melihat kedua kantor baik di tabel maupun pencarian global
    $this->actingAs($this->superAdmin);

    Livewire::test(ListConsultations::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$this->ticketOfficeA, $this->ticketOfficeB]);

    expect(ConsultationResource::getGlobalSearchResults($this->ticketOfficeA->ticket_code))->toHaveCount(1)
        ->and(ConsultationResource::getGlobalSearchResults($this->ticketOfficeB->ticket_code))->toHaveCount(1);
});

test('halaman detail tiket via URL dengan ID kantor lain atau ID acak mengembalikan 404 tanpa membocorkan kontak dan tanpa audit palsu', function (): void {
    $this->actingAs($this->officerOfficeA);

    // 1. Akses tiket kantor sendiri berhasil, menampilkan kontak pemohon, dan mencatat audit consultation.viewed
    $ownUrl = ConsultationResource::getUrl('view', ['record' => $this->ticketOfficeA]);
    $this->get($ownUrl)
        ->assertStatus(200)
        ->assertSee('Pemohon Rahasia Palembang')
        ->assertSee('pemohon.palembang@simulasi.test');

    expect(AuditLog::query()->where('action', 'consultation.viewed')->where('subject_id', $this->ticketOfficeA->id)->count())->toBe(1);

    // 2. Akses tiket Kantor B via URL/ID ditolak (404), tidak menampilkan PII Kantor B, dan tidak mencatat audit palsu
    $otherUrl = ConsultationResource::getUrl('view', ['record' => $this->ticketOfficeB]);
    $resOther = $this->get($otherUrl);
    $resOther->assertStatus(404);
    $resOther->assertDontSee('Pemohon Rahasia Surabaya');
    $resOther->assertDontSee('pemohon.surabaya@simulasi.test');
    $resOther->assertDontSee('081220002222');

    expect(AuditLog::query()->where('action', 'consultation.viewed')->where('subject_id', $this->ticketOfficeB->id)->count())->toBe(0);

    // 3. Akses ID tiket acak yang tidak ada mengembalikan 404 tanpa audit palsu
    $this->get('/admin/consultations/999999')->assertStatus(404);
    expect(AuditLog::query()->where('action', 'consultation.viewed')->where('subject_id', 999999)->count())->toBe(0);
});

test('widget dasbor StatsOverviewWidget dan TopicChartWidget serta ekspor CSV hanya menghitung tiket kantor pengguna', function (): void {
    // Tambahkan pelanggaran SLA dan feedback rating pada tiket Kantor B
    $this->ticketOfficeB->update([
        'sla_breached_at' => now(),
        'first_response_at' => now()->addHours(4),
    ]);
    ConsultationFeedback::query()->create([
        'consultation_id' => $this->ticketOfficeB->id,
        'rating' => 2,
        'comment' => 'Ulasan Kantor B',
        'created_at' => now(),
    ]);

    // 1. Sebagai Admin Kantor A: hanya 1 tiket aktif (Documents), 0 SLA breach, tidak terpengaruh rating Kantor B
    $this->actingAs($this->adminOfficeA);

    $statsA = app(StatsOverviewWidget::class)->getStats();
    expect($statsA[0]->getValue())->toBe(1)
        ->and($statsA[1]->getValue())->toBe(0)
        ->and($statsA[3]->getValue())->toBe('-');

    $chartA = (new ReflectionMethod(TopicChartWidget::class, 'getData'))->invoke(app(TopicChartWidget::class));
    expect(array_sum($chartA['datasets'][0]['data']))->toBe(1);

    // Ekspor CSV oleh Admin Kantor A (meskipun mencoba memaksa ?office_id=Kantor B) hanya mengekspor Kantor A, tanpa kode tiket & tanpa PII
    $csvResponseA = $this->get('/admin/laporan/agregat-csv?office_id='.$this->officeB->id);
    $csvResponseA->assertStatus(200);
    $csvContentA = $csvResponseA->streamedContent();

    expect($csvContentA)->toContain('Kantor Cabang Palembang Uji')
        ->and($csvContentA)->not->toContain('Kantor Cabang Surabaya Uji')
        ->and($csvContentA)->not->toContain($this->ticketOfficeA->ticket_code)
        ->and($csvContentA)->not->toContain('Pemohon Rahasia Palembang');

    // 2. Officer, pengguna nonaktif, dan staf tanpa kantor ditolak dari ekspor CSV (403)
    $this->actingAs($this->officerOfficeA)->get('/admin/laporan/agregat-csv')->assertStatus(403);
    $this->actingAs($this->inactiveOfficerA)->get('/admin/laporan/agregat-csv')->assertStatus(403);
    $this->actingAs($this->staffWithoutOffice)->get('/admin/laporan/agregat-csv')->assertStatus(403);

    // 3. Sebagai Super Admin: menghitung nasional (2 tiket aktif, 1 SLA breach, rating 2,0 / 5.0)
    $this->actingAs($this->superAdmin);

    $statsSuper = app(StatsOverviewWidget::class)->getStats();
    expect($statsSuper[0]->getValue())->toBe(2)
        ->and($statsSuper[1]->getValue())->toBe(1)
        ->and($statsSuper[3]->getValue())->toBe('2,0 / 5.0');

    $chartSuper = (new ReflectionMethod(TopicChartWidget::class, 'getData'))->invoke(app(TopicChartWidget::class));
    expect(array_sum($chartSuper['datasets'][0]['data']))->toBe(2);
});

test('enam Action admin menolak akses lintas kantor dan pengguna nonaktif sedangkan Action publik tetap bebas isVisibleTo', function (): void {
    // 1. Staf Kantor A mencoba memanipulasi tiket Kantor B pada ke-6 Action admin -> wajib lempar AuthorizationException
    foreach ([$this->officerOfficeA, $this->adminOfficeA, $this->inactiveOfficerA, $this->inactiveSuperAdmin, $this->staffWithoutOffice] as $unauthorizedActor) {
        expect(fn () => app(AssignConsultationAction::class)->execute($this->ticketOfficeB, $unauthorizedActor))
            ->toThrow(AuthorizationException::class);

        expect(fn () => app(ReplyConsultationAction::class)->execute($this->ticketOfficeB, 'Balasan ilegal', 'officer', $unauthorizedActor))
            ->toThrow(AuthorizationException::class);

        expect(fn () => app(AddInternalNoteAction::class)->execute($this->ticketOfficeB, 'Catatan ilegal', $unauthorizedActor))
            ->toThrow(AuthorizationException::class);

        expect(fn () => app(EscalateConsultationAction::class)->execute($this->ticketOfficeB, $this->officeA->id, 'Eskalasi ilegal', $unauthorizedActor))
            ->toThrow(AuthorizationException::class);

        expect(fn () => app(CloseConsultationAction::class)->execute($this->ticketOfficeB, $unauthorizedActor, 'Tutup ilegal'))
            ->toThrow(AuthorizationException::class);

        expect(fn () => app(MarkAsSpamAction::class)->execute($this->ticketOfficeB, $unauthorizedActor, 'Spam ilegal'))
            ->toThrow(AuthorizationException::class);
    }

    // 2. Pengguna nonaktif Kantor A mencoba mengeksekusi Action terhadap tiket Kantor A sendiri -> wajib tetap ditolak!
    expect(fn () => app(AssignConsultationAction::class)->execute($this->ticketOfficeA, $this->inactiveOfficerA))
        ->toThrow(AuthorizationException::class)
        ->and(fn () => app(ReplyConsultationAction::class)->execute($this->ticketOfficeA, 'Balasan nonaktif', 'officer', $this->inactiveOfficerA))
        ->toThrow(AuthorizationException::class);

    // 3. Jalur publik (balasan penanya & pengiriman rating) serta penutupan otomatis CLI ($user = null) tetap bekerja tanpa isVisibleTo
    $msgRequester = app(ReplyConsultationAction::class)->execute($this->ticketOfficeB, 'Tambahan informasi dari penanya', 'requester');
    expect($msgRequester->id)->not->toBeNull();

    app(CloseConsultationAction::class)->execute($this->ticketOfficeB, null, 'Ditutup otomatis oleh scheduler');
    expect($this->ticketOfficeB->refresh()->status)->toBe(ConsultationStatus::Closed);

    $feedback = app(SubmitFeedbackAction::class)->execute($this->ticketOfficeB, 5, 'Terima kasih atas bantuannya');
    expect($feedback->rating)->toBe(5);
});

test('eskalasi tiket memindahkan visibilitas sepenuhnya dari kantor asal ke kantor tujuan dan notifikasi tidak bocor lintas kantor', function (): void {
    Notification::fake();

    // Sebelum eskalasi: terlihat oleh Kantor A, tidak terlihat oleh Kantor B
    expect(Consultation::query()->visibleTo($this->officerOfficeA)->pluck('id')->all())->toContain($this->ticketOfficeA->id)
        ->and(Consultation::query()->visibleTo($this->officerOfficeB)->pluck('id')->all())->not->toContain($this->ticketOfficeA->id);

    // Eskalasi tiket dari Kantor A ke Kantor B oleh petugas Kantor A
    app(EscalateConsultationAction::class)->execute(
        $this->ticketOfficeA,
        $this->officeB->id,
        'Domisili pemohon berada di wilayah Surabaya.',
        $this->officerOfficeA,
    );

    $this->ticketOfficeA->refresh();

    // Setelah eskalasi: hilang dari Kantor A (daftar, global search, detail 404, action ditolak) dan muncul di Kantor B
    expect(Consultation::query()->visibleTo($this->officerOfficeA)->pluck('id')->all())->not->toContain($this->ticketOfficeA->id)
        ->and(Consultation::query()->visibleTo($this->officerOfficeB)->pluck('id')->all())->toContain($this->ticketOfficeA->id);

    $this->actingAs($this->officerOfficeA);
    expect(ConsultationResource::getGlobalSearchResults($this->ticketOfficeA->ticket_code))->toHaveCount(0);
    $this->get(ConsultationResource::getUrl('view', ['record' => $this->ticketOfficeA]))->assertStatus(404);
    expect(fn () => app(ReplyConsultationAction::class)->execute($this->ticketOfficeA, 'Coba balas pasca eskalasi', 'officer', $this->officerOfficeA))
        ->toThrow(AuthorizationException::class);

    $this->actingAs($this->officerOfficeB);
    expect(ConsultationResource::getGlobalSearchResults($this->ticketOfficeA->ticket_code))->toHaveCount(1);
    $this->get(ConsultationResource::getUrl('view', ['record' => $this->ticketOfficeA]))->assertStatus(200);

    // Verifikasi isolasi notifikasi tiket baru & peringatan SLA: hanya ke staf aktif kantor penangan
    [$newTicketA] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Pemohon Notifikasi A',
        'requester_email' => 'notif.a@simulasi.test',
        'subject' => 'Uji Notifikasi Cabang A',
        'body' => 'Isi pesan uji notifikasi.',
    ]);

    Notification::assertSentTo($this->officerOfficeA, ConsultationCreatedOfficerNotification::class);
    Notification::assertSentTo($this->adminOfficeA, ConsultationCreatedOfficerNotification::class);
    Notification::assertNotSentTo($this->officerOfficeB, ConsultationCreatedOfficerNotification::class);
    Notification::assertNotSentTo($this->inactiveOfficerA, ConsultationCreatedOfficerNotification::class);

    // Simulasikan tiket Kantor B melewati batas SLA (mundurkan created_at 5 hari kerja)
    DB::table('consultations')->where('id', $this->ticketOfficeA->id)->update([
        'created_at' => Carbon::parse('2026-11-16 08:00:00', 'Asia/Jakarta')->utc(),
    ]);
    Carbon::setTestNow(Carbon::parse('2026-11-23 16:00:00', 'Asia/Jakarta')->utc());

    $this->artisan('consultations:flag-sla')->assertExitCode(0);

    Notification::assertSentTo($this->officerOfficeB, ConsultationSlaWarningNotification::class);
    Notification::assertNotSentTo($this->officerOfficeA, ConsultationSlaWarningNotification::class);
});

test('pelacakan publik (kode + PIN) dan perintah CLI tetap berfungsi lintas kantor tanpa terganggu sesi staf', function (): void {
    // Meskipun browser sedang memiliki sesi login Petugas Kantor A, pelacakan publik tiket Kantor B dengan Kode + PIN yang sah tetap berhasil
    $this->actingAs($this->officerOfficeA);

    Livewire::test(ConsultationTracker::class)
        ->set('ticket_code', $this->ticketOfficeB->ticket_code)
        ->set('pin', $this->pinOfficeB)
        ->call('verify')
        ->assertHasNoErrors()
        ->assertSee('Subjek Tiket Surabaya')
        ->assertDontSee('Subjek Tiket Palembang');

    // Dengan PIN salah (atau kode tiket Kantor A memakai PIN Kantor B), pelacakan publik tetap ditolak
    session()->forget(['tracked_consultation_id', 'tracked_consultation_expires_at']);

    Livewire::test(ConsultationTracker::class)
        ->set('ticket_code', $this->ticketOfficeA->ticket_code)
        ->set('pin', $this->pinOfficeB)
        ->call('verify')
        ->assertHasErrors(['verification'])
        ->assertDontSee('Subjek Tiket Palembang');

    // Perintah CLI tetap memproses tiket lintas seluruh kantor (Kantor A dan Kantor B)
    DB::table('consultations')->whereIn('id', [$this->ticketOfficeA->id, $this->ticketOfficeB->id])->update([
        'status' => ConsultationStatus::WaitingRequester->value,
        'updated_at' => now()->subDays(15),
    ]);

    $this->artisan('consultations:close-stale')->assertExitCode(0);

    expect($this->ticketOfficeA->refresh()->status)->toBe(ConsultationStatus::Closed)
        ->and($this->ticketOfficeB->refresh()->status)->toBe(ConsultationStatus::Closed);
});

test('pemindaian statis memastikan seluruh kueri dan Action tiket di jalur admin memakai Consultation::visibleTo atau isVisibleTo', function (): void {
    /**
     * Daftar pengecualian eksplisit beserta alasan arsitekturalnya:
     * - Consultation.php: model tempat scopeVisibleTo dan isVisibleTo didefinisikan.
     * - ConsultationTracker.php: komponen pelacakan publik berbasis pasangan ticket_code + verifikasi hash PIN.
     * - CreateConsultationAction.php: aksi pengajuan tiket baru dari formulir publik.
     * - SubmitFeedbackAction.php: aksi pengiriman rating kepuasan dari penanya publik setelah verifikasi PIN.
     * - TicketCodeGenerator.php: pemeriksaan keunikan kode tiket wajib global lintas seluruh kantor.
     * - Empat Console Commands (Anonymize, AnonymizeOne, CloseStale, FlagSla): job pemeliharaan CLI lintas kantor.
     */
    $publicAndCliExceptions = [
        'app/Models/Consultation.php' => 'Definisi pusat scopeVisibleTo dan isVisibleTo.',
        'app/Livewire/ConsultationTracker.php' => 'Jalur pelacakan publik berbasis kode tiket + PIN.',
        'app/Actions/Consultation/CreateConsultationAction.php' => 'Jalur pengajuan tiket publik baru.',
        'app/Actions/Consultation/SubmitFeedbackAction.php' => 'Jalur pengiriman ulasan kepuasan pemohon publik.',
        'app/Services/TicketCodeGenerator.php' => 'Pengecekan keunikan kode tiket wajib global lintas kantor.',
        'app/Console/Commands/AnonymizeConsultationsCommand.php' => 'Perintah CLI terjadwal retensi data nasional.',
        'app/Console/Commands/AnonymizeOneConsultationCommand.php' => 'Perintah CLI anonimisasi satu tiket (pemanggil UI dibatasi super_admin).',
        'app/Console/Commands/CloseStaleConsultationsCommand.php' => 'Perintah CLI terjadwal penutupan tiket tidak aktif nasional.',
        'app/Console/Commands/FlagSlaConsultationsCommand.php' => 'Perintah CLI terjadwal pemantauan SLA nasional.',
    ];

    // Pastikan Action murni publik tidak dipasangi isVisibleTo
    foreach (['app/Actions/Consultation/CreateConsultationAction.php', 'app/Actions/Consultation/SubmitFeedbackAction.php'] as $publicActionPath) {
        $content = File::get(base_path($publicActionPath));
        expect(str_contains($content, 'isVisibleTo'))
            ->toBeFalse("{$publicActionPath} adalah Action publik dan tidak boleh memakai isVisibleTo().");
    }

    // Pastikan ke-6 Action admin wajib memeriksa isVisibleTo()
    $adminActionFiles = [
        'app/Actions/Consultation/AssignConsultationAction.php',
        'app/Actions/Consultation/ReplyConsultationAction.php',
        'app/Actions/Consultation/AddInternalNoteAction.php',
        'app/Actions/Consultation/EscalateConsultationAction.php',
        'app/Actions/Consultation/CloseConsultationAction.php',
        'app/Actions/Consultation/MarkAsSpamAction.php',
    ];

    $violations = [];
    $basePath = str_replace('\\', '/', base_path()).'/';

    foreach ($adminActionFiles as $actionFile) {
        $content = File::get(base_path($actionFile));
        if (! str_contains($content, '->isVisibleTo(')) {
            $violations[] = "{$actionFile}: wajib memeriksa \$consultation->isVisibleTo(\$user) (solusi: pakai Consultation::visibleTo(\$user) atau \$consultation->isVisibleTo(\$user)).";
        }
    }

    // Pindai seluruh berkas di app/ yang menulis kueri ke Consultation atau tabel consultations
    $queryPattern = '/(?:\bConsultation::(?:query|where|whereIn|find|findOrFail|first|all)\b|DB::table\(\s*[\'"]consultations[\'"]\s*\)|parent::getEloquentQuery\(\))/';

    foreach (File::allFiles(app_path()) as $file) {
        $relativePath = str_replace($basePath, '', str_replace('\\', '/', $file->getPathname()));
        if (isset($publicAndCliExceptions[$relativePath])) {
            continue;
        }

        $contents = File::get($file->getPathname());

        // Hanya periksa berkas yang meng-query model Consultation / tabel consultations
        $queriesConsultation = preg_match('/\bConsultation::(?:query|where|whereIn|find|findOrFail|first|all)\b|DB::table\(\s*[\'"]consultations[\'"]\s*\)/', $contents) === 1
            || ($relativePath === 'app/Filament/Resources/Consultations/ConsultationResource.php' && str_contains($contents, 'parent::getEloquentQuery()'));

        if (! $queriesConsultation) {
            continue;
        }

        if (str_contains($contents, "DB::table('consultations')") || str_contains($contents, 'DB::table("consultations")')) {
            $violations[] = "{$relativePath}: dilarang memakai DB::table('consultations') mentah di jalur admin; pakai Consultation::query()->visibleTo(\$user).";

            continue;
        }

        if (! str_contains($contents, '->visibleTo(')) {
            $violations[] = "{$relativePath}: ditemukan kueri Consultation tanpa scope pembatas kantor; pakai Consultation::visibleTo(\$user).";
        }
    }

    expect($violations)->toBe([]);
});
