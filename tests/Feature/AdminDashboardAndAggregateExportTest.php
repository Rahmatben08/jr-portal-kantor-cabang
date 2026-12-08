<?php

use App\Actions\Consultation\CreateConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Filament\Resources\AuditLogs\AuditLogResource;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Filament\Widgets\TopicChartWidget;
use App\Models\AuditLog;
use App\Models\ConsultationFeedback;
use App\Models\Office;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->officeA = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Cabang Palembang',
        'slug' => 'cabang-palembang',
        'address' => 'Jl. Rivai Palembang',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'is_active' => true,
    ]);

    $this->officeB = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Cabang Lahat',
        'slug' => 'cabang-lahat',
        'address' => 'Jl. Lahat',
        'city' => 'Lahat',
        'province' => 'Sumatera Selatan',
        'is_active' => true,
    ]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Super Admin Test',
        'email' => 'superadmin@jasaraharja.co.id',
        'role' => UserRole::SuperAdmin,
        'is_active' => true,
        'office_id' => null,
    ]);
    $this->superAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->branchAdminA = User::factory()->create([
        'name' => 'Branch Admin Palembang',
        'email' => 'admin.palembang@jasaraharja.co.id',
        'role' => UserRole::BranchAdmin,
        'is_active' => true,
        'office_id' => $this->officeA->id,
    ]);
    $this->branchAdminA->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->officerA = User::factory()->create([
        'name' => 'Petugas Palembang',
        'email' => 'petugas.palembang@jasaraharja.co.id',
        'role' => UserRole::Officer,
        'is_active' => true,
        'office_id' => $this->officeA->id,
    ]);

    $this->inactiveUser = User::factory()->create([
        'name' => 'Staf Nonaktif',
        'email' => 'nonaktif@jasaraharja.co.id',
        'role' => UserRole::BranchAdmin,
        'is_active' => false,
        'office_id' => $this->officeA->id,
    ]);

    $this->createAction = app(CreateConsultationAction::class);
});

test('widget statistik agregat menampilkan hitungan tiket aktif dan kepatuhan sla sesuai lingkup kantor', function () {
    // 2 tiket di Office A: 1 baru, 1 dalam proses (melanggar SLA)
    [$ticketA1] = $this->createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Budi Santoso',
        'requester_email' => 'budi@example.com',
        'requester_phone' => '081299998888',
        'subject' => 'Pertanyaan Dokumen Santunan',
        'body' => 'Rincian pertanyaan konsultasi dokumen santunan.',
    ]);

    [$ticketA2] = $this->createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Siti Rahma',
        'requester_email' => 'siti@example.com',
        'requester_phone' => '081277778888',
        'subject' => 'Prosedur Santunan',
        'body' => 'Rincian prosedur santunan penumpang.',
    ]);

    // Modifikasi tiket A2 untuk simulasi status in_progress, breached sla, first response
    DB::table('consultations')->where('id', $ticketA2->id)->update([
        'status' => ConsultationStatus::InProgress->value,
        'created_at' => Carbon::now()->subHours(40),
        'sla_breached_at' => Carbon::now()->subHours(16),
        'first_response_at' => Carbon::now()->subHours(20),
    ]);

    ConsultationFeedback::query()->create([
        'consultation_id' => $ticketA2->id,
        'rating' => 5,
        'comment' => 'Pelayanan sangat cepat dan informatif',
    ]);

    // 1 tiket di Office B: selesai
    [$ticketB1] = $this->createAction->execute([
        'office_id' => $this->officeB->id,
        'topic' => ConsultationTopic::Other,
        'requester_name' => 'Joko Widodo',
        'requester_email' => 'joko@example.com',
        'requester_phone' => '081399990000',
        'subject' => 'Pertanyaan Lainnya',
        'body' => 'Bagaimana prosedur penjaminan di rumah sakit mitra?',
    ]);

    DB::table('consultations')->where('id', $ticketB1->id)->update([
        'status' => ConsultationStatus::Closed->value,
        'created_at' => Carbon::now()->subDays(2),
        'first_response_at' => Carbon::now()->subDays(2)->addHours(2),
    ]);

    // 1. Uji untuk Super Admin (Lingkup Nasional)
    $this->actingAs($this->superAdmin);
    $superStats = Livewire::test(StatsOverviewWidget::class)
        ->instance()
        ->getStats();

    expect($superStats)->toHaveCount(4);
    expect($superStats[0]->getValue())->toBe(2); // Tiket aktif nasional (A1 + A2)
    expect($superStats[1]->getValue())->toBe(1); // Melewati SLA nasional (A2)

    // 2. Uji untuk Branch Admin Palembang (Lingkup Kantor A)
    $this->actingAs($this->branchAdminA);
    $branchStats = Livewire::test(StatsOverviewWidget::class)
        ->instance()
        ->getStats();

    expect($branchStats)->toHaveCount(4);
    expect($branchStats[0]->getValue())->toBe(2); // Tiket aktif Kantor A
    expect($branchStats[1]->getValue())->toBe(1); // Melewati SLA Kantor A
});

test('widget chart topik menampilkan distribusi topik sesuai lingkup kantor', function () {
    $this->createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Warga A',
        'requester_email' => 'warga.a@example.com',
        'requester_phone' => '081111111111',
        'subject' => 'Pertanyaan Topik 1',
        'body' => 'Deskripsi keluhan topik 1.',
    ]);

    $this->createAction->execute([
        'office_id' => $this->officeB->id,
        'topic' => ConsultationTopic::Deadline,
        'requester_name' => 'Warga B',
        'requester_email' => 'warga.b@example.com',
        'requester_phone' => '082222222222',
        'subject' => 'Pertanyaan Topik 2',
        'body' => 'Deskripsi keluhan topik 2.',
    ]);

    // Super Admin melihat semua topik
    $this->actingAs($this->superAdmin);
    $chartData = Livewire::test(TopicChartWidget::class)
        ->instance()
        ->getData();

    expect($chartData['datasets'][0]['data'])->toContain(1);

    // Branch Admin Kantor A hanya melihat topik dari Kantor A
    $this->actingAs($this->branchAdminA);
    $branchChartData = Livewire::test(TopicChartWidget::class)
        ->instance()
        ->getData();

    $docIndex = array_search(ConsultationTopic::Documents->label(), $branchChartData['labels']);
    $deadlineIndex = array_search(ConsultationTopic::Deadline->label(), $branchChartData['labels']);

    expect($branchChartData['datasets'][0]['data'][$docIndex])->toBe(1);
    expect($branchChartData['datasets'][0]['data'][$deadlineIndex])->toBe(0);
});

test('ekspor csv agregat berhasil untuk super admin dan memuat seluruh kantor tanpa pii', function () {
    $this->actingAs($this->superAdmin);

    $this->createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Budi Santoso Rahasia',
        'requester_email' => 'budi.rahasia@example.com',
        'requester_phone' => '081299998888',
        'subject' => 'Pertanyaan Santunan Rahasia',
        'body' => 'Data sensitif isi pertanyaan.',
    ]);

    $this->createAction->execute([
        'office_id' => $this->officeB->id,
        'topic' => ConsultationTopic::Other,
        'requester_name' => 'Siti Rahasia',
        'requester_email' => 'siti.rahasia@example.com',
        'requester_phone' => '081377776666',
        'subject' => 'Pertanyaan Umum Rahasia',
        'body' => 'Data sensitif isi pertanyaan kedua.',
    ]);

    $response = $this->get(route('admin.report.export-csv'));

    $response->assertOk();
    $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

    // Tangkap konten CSV yang di-stream
    ob_start();
    $response->sendContent();
    $content = ob_get_clean();

    // Verifikasi Header Bebas PII (FR-E5 / AC-E5.1)
    expect($content)->toContain('nama_kantor,topik,status,jumlah_tiket,rata_rata_respons_jam,rata_rata_rating');

    // Verifikasi kedua kantor ada dalam laporan agregat
    expect($content)->toContain('Cabang Palembang');
    expect($content)->toContain('Cabang Lahat');

    // Verifikasi DILARANG KERAS memuat data pribadi (UU PDP)
    expect($content)->not->toContain('Budi Santoso Rahasia');
    expect($content)->not->toContain('budi.rahasia@example.com');
    expect($content)->not->toContain('081299998888');
    expect($content)->not->toContain('Siti Rahasia');
    expect($content)->not->toContain('siti.rahasia@example.com');
    expect($content)->not->toContain('081377776666');
    expect($content)->not->toContain('Pertanyaan Santunan Rahasia');

    // Verifikasi jejak audit tercatat
    $auditLog = AuditLog::query()->where('action', 'report.exported_csv')->first();
    expect($auditLog)->not->toBeNull();
    expect($auditLog->user_id)->toBe($this->superAdmin->id);
    expect($auditLog->changes['scope'])->toBe('all');
});

test('ekspor csv agregat terisolasi sesuai kantor untuk branch admin', function () {
    $this->actingAs($this->branchAdminA);

    $this->createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Warga A',
        'requester_email' => 'warga.a@example.com',
        'requester_phone' => '081111111111',
        'subject' => 'Pertanyaan Topik 1',
        'body' => 'Deskripsi keluhan.',
    ]);

    $this->createAction->execute([
        'office_id' => $this->officeB->id,
        'topic' => ConsultationTopic::Other,
        'requester_name' => 'Warga B',
        'requester_email' => 'warga.b@example.com',
        'requester_phone' => '082222222222',
        'subject' => 'Pertanyaan Topik 2',
        'body' => 'Deskripsi keluhan.',
    ]);

    $response = $this->get(route('admin.report.export-csv'));

    $response->assertOk();

    ob_start();
    $response->sendContent();
    $content = ob_get_clean();

    expect($content)->toContain('Cabang Palembang');
    expect($content)->not->toContain('Cabang Lahat');

    // Verifikasi jejak audit mencatat scope kantor
    $auditLog = AuditLog::query()->where('action', 'report.exported_csv')->first();
    expect($auditLog)->not->toBeNull();
    expect($auditLog->changes['scope'])->toBe($this->officeA->id);
});

test('officer dan pengguna nonaktif dilarang mengekspor csv agregat', function () {
    // 1. Officer ditolak (403)
    $this->actingAs($this->officerA);
    $responseOfficer = $this->get(route('admin.report.export-csv'));
    $responseOfficer->assertForbidden();

    // 2. Pengguna Nonaktif ditolak (403)
    $this->actingAs($this->inactiveUser);
    $responseInactive = $this->get(route('admin.report.export-csv'));
    $responseInactive->assertForbidden();

    // 3. Tamu (Guest) diarahkan ke login
    auth()->logout();
    $responseGuest = $this->get(route('admin.report.export-csv'));
    $responseGuest->assertRedirect(route('filament.admin.auth.login'));
});

test('resource jejak audit hanya dapat diakses oleh super admin dan bersifat read-only', function () {
    // Super Admin dapat melihat
    expect(AuditLogResource::canViewAny())->toBeFalse(); // saat belum auth
    $this->actingAs($this->superAdmin);
    expect(AuditLogResource::canViewAny())->toBeTrue();
    expect(AuditLogResource::canCreate())->toBeFalse();

    // Branch Admin dan Officer ditolak
    $this->actingAs($this->branchAdminA);
    expect(AuditLogResource::canViewAny())->toBeFalse();

    $this->actingAs($this->officerA);
    expect(AuditLogResource::canViewAny())->toBeFalse();
});

test('petugas dan admin kantor A tidak melihat angka kantor B pada widget laporan maupun ekspor CSV meski mengirim parameter office_id kantor B', function () {
    // 1 tiket aktif di Kantor A, 2 tiket aktif di Kantor B
    $this->createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Warga Kantor A',
        'requester_email' => 'warga.a@example.com',
        'subject' => 'Tiket Kantor A',
        'body' => 'Isi pertanyaan untuk kantor A.',
    ]);

    foreach (range(1, 2) as $i) {
        $this->createAction->execute([
            'office_id' => $this->officeB->id,
            'topic' => ConsultationTopic::Deadline,
            'requester_name' => "Warga Kantor B {$i}",
            'requester_email' => "warga.b{$i}@example.com",
            'subject' => "Tiket Kantor B {$i}",
            'body' => 'Isi pertanyaan untuk kantor B.',
        ]);
    }

    // 1. Petugas Kantor A: widget hanya menghitung Kantor A (1 tiket, 0 Deadline), CSV ditolak 403
    $this->actingAs($this->officerA);
    $officerStats = Livewire::test(StatsOverviewWidget::class)->instance()->getStats();
    $officerChart = Livewire::test(TopicChartWidget::class)->instance()->getData();
    $deadlineIdx = array_search(ConsultationTopic::Deadline->label(), $officerChart['labels'], true);

    expect($officerStats[0]->getValue())->toBe(1)
        ->and($officerChart['datasets'][0]['data'][$deadlineIdx])->toBe(0);
    $this->get(route('admin.report.export-csv', ['office_id' => $this->officeB->id]))->assertForbidden();

    // 2. Admin Kantor A: widget hanya Kantor A & CSV mengabaikan parameter office_id Kantor B
    $this->actingAs($this->branchAdminA);
    $adminAStats = Livewire::test(StatsOverviewWidget::class)->instance()->getStats();
    expect($adminAStats[0]->getValue())->toBe(1);

    $adminACsv = $this->get(route('admin.report.export-csv', ['office_id' => $this->officeB->id]));
    $adminACsv->assertOk();
    ob_start();
    $adminACsv->sendContent();
    $adminAContent = ob_get_clean();

    expect($adminAContent)->toContain('Cabang Palembang')
        ->and($adminAContent)->not->toContain('Cabang Lahat');

    // 3. Branch Admin tanpa office_id ditolak di level DB (CHECK constraint) maupun fail-closed di aplikasi (403 pada CSV, 0 pada widget)
    $unassignedAdmin = User::factory()->make([
        'name' => 'Admin Tanpa Kantor',
        'email' => 'admin.tanpa.kantor@jasaraharja.co.id',
        'role' => UserRole::BranchAdmin,
        'is_active' => true,
        'office_id' => null,
    ]);
    $unassignedAdmin->app_authentication_secret = 'JBSWY3DPEHPK3PXP';
    $this->actingAs($unassignedAdmin);
    expect(Livewire::test(StatsOverviewWidget::class)->instance()->getStats()[0]->getValue())->toBe(0);
    $this->get(route('admin.report.export-csv'))->assertForbidden();

    // 4. Super Admin melihat semua kantor, dan dapat memfilter berdasarkan office_id
    $this->actingAs($this->superAdmin);
    expect(Livewire::test(StatsOverviewWidget::class)->instance()->getStats()[0]->getValue())->toBe(3);

    $superAllCsv = $this->get(route('admin.report.export-csv'));
    $superAllCsv->assertOk();
    ob_start();
    $superAllCsv->sendContent();
    $superAllContent = ob_get_clean();

    expect($superAllContent)->toContain('Cabang Palembang')
        ->and($superAllContent)->toContain('Cabang Lahat');

    $superFilteredCsv = $this->get(route('admin.report.export-csv', ['office_id' => $this->officeB->id]));
    $superFilteredCsv->assertOk();
    ob_start();
    $superFilteredCsv->sendContent();
    $superFilteredContent = ob_get_clean();

    expect($superFilteredContent)->toContain('Cabang Lahat')
        ->and($superFilteredContent)->not->toContain('Cabang Palembang');
});

test('AuditLog::hashIp memakai HMAC-SHA256 berkunci APP_KEY dan mengembalikan null bila IP kosong', function () {
    expect(AuditLog::hashIp(null))->toBeNull()
        ->and(AuditLog::hashIp(''))->toBeNull()
        ->and(AuditLog::hashIp('   '))->toBeNull();

    $expectedHmac = hash_hmac('sha256', '127.0.0.1', (string) config('app.key'));

    expect(AuditLog::hashIp('127.0.0.1'))->toBe($expectedHmac)
        ->and(AuditLog::hashIp('127.0.0.1'))->not->toBe(hash('sha256', '127.0.0.1'))
        ->and(AuditLog::hashIp('127.0.0.1'))->not->toBe(hash('sha256', ''));

    $this->actingAs($this->branchAdminA);
    $this->get(route('admin.report.export-csv'))->assertOk();

    $auditRow = DB::table('audit_logs')
        ->where('action', 'report.exported_csv')
        ->orderByDesc('id')
        ->first();

    expect($auditRow)->not->toBeNull()
        ->and($auditRow->ip_hash)->toBe($expectedHmac)
        ->and($auditRow->ip_hash)->not->toBe(hash('sha256', ''));
});
