<?php

use App\Actions\Consultation\CreateConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\OfficeHoursSource;
use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Filament\Pages\Dashboard;
use App\Filament\Resources\Offices\Pages\EditOffice;
use App\Filament\Resources\Offices\Pages\ListOffices;
use App\Filament\Resources\Offices\RelationManagers\OfficeHoursRelationManager;
use App\Filament\Resources\Offices\Widgets\OfficeVerificationStatusWidget;
use App\Models\AuditLog;
use App\Models\ConsultationFeedback;
use App\Models\Office;
use App\Models\OfficeHour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->officeA = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Simulasi Alpha',
        'slug' => 'kantor-cabang-simulasi-alpha',
        'address' => 'Jl. Simulasi Alpha No. 1, Kota Uji',
        'city' => 'Kota Uji Alpha',
        'province' => 'Provinsi Uji',
        'phone' => '0711-000111',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => 'unknown',
    ]);

    $this->officeB = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Simulasi Beta',
        'slug' => 'kantor-cabang-simulasi-beta',
        'address' => 'Jl. Simulasi Beta No. 2, Kota Uji',
        'city' => 'Kota Uji Beta',
        'province' => 'Provinsi Uji',
        'phone' => '0711-000222',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => 'unknown',
    ]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Admin Pusat Uji B22',
        'email' => 'super.b22@simulasi.test',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);
    $this->superAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->branchAdminA = User::factory()->create([
        'name' => 'Admin Kantor Alpha B22',
        'email' => 'branch.alpha.b22@simulasi.test',
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);
    $this->branchAdminA->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->officerA = User::factory()->create([
        'name' => 'Petugas Alpha B22',
        'email' => 'officer.alpha.b22@simulasi.test',
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);
});

test('layar 15 dasbor hanya menampilkan metrik agregat tanpa PII dan terisolasi ketat per kantor (visibleTo)', function (): void {
    $createAction = app(CreateConsultationAction::class);

    [$ticketA] = $createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Rahasia Alpha',
        'requester_email' => 'rahasia.alpha@simulasi.test',
        'requester_phone' => '081211112222',
        'subject' => 'Subjek Sensitif Alpha',
        'body' => 'Isi pertanyaan sensitif untuk kantor Alpha.',
    ]);

    [$ticketB] = $createAction->execute([
        'office_id' => $this->officeB->id,
        'topic' => ConsultationTopic::Deadline,
        'requester_name' => 'Pemohon Rahasia Beta',
        'requester_email' => 'rahasia.beta@simulasi.test',
        'requester_phone' => '081333334444',
        'subject' => 'Subjek Sensitif Beta',
        'body' => 'Isi pertanyaan sensitif untuk kantor Beta.',
    ]);

    $mondayWib = Carbon::now('Asia/Jakarta')->startOfWeek()->setTime(9, 0, 0);
    if ($mondayWib->month !== Carbon::now('Asia/Jakarta')->month) {
        $mondayWib = Carbon::now('Asia/Jakarta')->startOfMonth()->next(Carbon::MONDAY)->setTime(9, 0, 0);
    }

    DB::table('consultations')->where('id', $ticketA->id)->update([
        'status' => ConsultationStatus::Answered->value,
        'created_at' => $mondayWib->copy()->utc(),
        'first_response_at' => $mondayWib->copy()->addMinutes(24)->utc(),
    ]);

    DB::table('consultations')->where('id', $ticketB->id)->update([
        'status' => ConsultationStatus::New->value,
        'created_at' => $mondayWib->copy()->utc(),
        'sla_breached_at' => $mondayWib->copy()->addDays(2)->utc(),
    ]);

    ConsultationFeedback::query()->create([
        'consultation_id' => $ticketA->id,
        'rating' => 5,
        'comment' => 'Komentar pribadi yang tidak boleh muncul di dasbor.',
    ]);

    // 1. Branch Admin Alpha hanya melihat agregat kantor Alpha (1 tiket, 100.0% SLA, 24 Menit, 5.00/5.0)
    $this->actingAs($this->branchAdminA);
    $branchResponse = $this->get('/admin');
    $branchResponse->assertOk()
        ->assertSee('Dasbor Kinerja & Pemenuhan SLA Layanan Cabang')
        ->assertSee('Statistik agregat operasional Kantor Cabang Simulasi Alpha.')
        ->assertSee('1 Tiket')
        ->assertSee('24 Menit')
        ->assertSee('100.0%')
        ->assertSee('5.00 / 5.0')
        ->assertSee('1 ulasan')
        ->assertSee('Distribusi Topik Konsultasi Pemohon')
        ->assertSee('Waktu Respon Rata-rata per Hari Kerja')
        ->assertSee('Senin')
        ->assertSee('Sangat Cepat')
        ->assertDontSee('Pemohon Rahasia Alpha')
        ->assertDontSee('rahasia.alpha@simulasi.test')
        ->assertDontSee('081211112222')
        ->assertDontSee('Subjek Sensitif Alpha')
        ->assertDontSee('Komentar pribadi yang tidak boleh muncul di dasbor.')
        ->assertDontSee('Pemohon Rahasia Beta')
        ->assertDontSee('Kantor Cabang Simulasi Beta');

    $branchData = Livewire::test(Dashboard::class)->instance()->getDashboardData();
    expect($branchData['total_tickets'])->toBe(1)
        ->and($branchData['sla_compliance_value'])->toBe('100.0%')
        ->and($branchData['avg_response_value'])->toBe('24 Menit');

    // 2. Super Admin melihat agregat seluruh kantor (2 tiket, 50.0% SLA) tetap tanpa PII
    $this->actingAs($this->superAdmin);
    $superResponse = $this->get('/admin');
    $superResponse->assertOk()
        ->assertSee('Statistik agregat operasional seluruh kantor cabang.')
        ->assertSee('2 Tiket')
        ->assertSee('50.0%')
        ->assertDontSee('Pemohon Rahasia Alpha')
        ->assertDontSee('Pemohon Rahasia Beta')
        ->assertDontSee($ticketA->ticket_code)
        ->assertDontSee($ticketB->ticket_code);

    // 3. Pemilih periode "Semua Periode" bekerja pada komponen Livewire
    Livewire::test(Dashboard::class)
        ->set('selectedPeriod', 'all')
        ->assertSee('Seluruh periode')
        ->assertSee('2 Tiket');
});

test('layar 16 daftar kantor (/admin/offices) terisolasi per kantor dan menampilkan judul serta status verifikasi', function (): void {
    $this->actingAs($this->branchAdminA);

    $this->get('/admin/offices')
        ->assertOk()
        ->assertSee('Kelola Kantor Cabang & Jam Layanan')
        ->assertSee('Kantor Cabang Simulasi Alpha')
        ->assertDontSee('Kantor Cabang Simulasi Beta');

    Livewire::test(ListOffices::class)
        ->assertCanSeeTableRecords([$this->officeA])
        ->assertCanNotSeeTableRecords([$this->officeB]);

    $this->actingAs($this->superAdmin);
    Livewire::test(ListOffices::class)
        ->assertCanSeeTableRecords([$this->officeA, $this->officeB]);
});

test('layar 16 formulir ubah kantor (/admin/offices/{id}/edit) menampilkan status verifikasi, informasi pokok, jadwal layanan, dan tombol Figma 63:153', function (): void {
    $this->officeA->update([
        'hours_source' => OfficeHoursSource::Official,
    ]);

    OfficeHour::query()->create([
        'office_id' => $this->officeA->id,
        'day_of_week' => 1,
        'open_time' => '08:00:00',
        'close_time' => '15:30:00',
        'is_closed' => false,
    ]);

    OfficeHour::query()->create([
        'office_id' => $this->officeA->id,
        'day_of_week' => 6,
        'open_time' => null,
        'close_time' => null,
        'is_closed' => true,
    ]);

    $this->actingAs($this->branchAdminA);

    $this->get("/admin/offices/{$this->officeA->getRouteKey()}/edit")
        ->assertOk()
        ->assertSee('Formulir Kelola Kantor Cabang & Jam Layanan')
        ->assertSee('Status Keabsahan Kantor Terkini')
        ->assertSee('Tandai Terverifikasi')
        ->assertSee('Informasi Pokok Kantor')
        ->assertSee('Nama Kantor Cabang')
        ->assertSee('Kategori Kantor')
        ->assertSee('Nomor Telepon Operasional')
        ->assertSee('Alamat Lengkap Kantor')
        ->assertSee('Simpan Perubahan Data Kantor')
        ->assertSee('Batal / Kembalikan Semula')
        ->assertSee('Jadwal layanan dan ketersediaan petugas')
        ->assertDontSee('Tim Pengawas Wilayah pada 10 November 2026');

    // Uji relation manager jadwal layanan menampilkan kolom & format WIB
    Livewire::test(OfficeHoursRelationManager::class, [
        'ownerRecord' => $this->officeA,
        'pageClass' => EditOffice::class,
    ])
        ->assertSee('Senin')
        ->assertSee('08:00 WIB')
        ->assertSee('15:30 WIB')
        ->assertSee('Buka')
        ->assertSee('Sabtu')
        ->assertSee('Tutup');

    // Uji tombol Tandai Terverifikasi pada widget header menyimpan tanggal verifikasi & mencatat AuditLog
    Livewire::test(OfficeVerificationStatusWidget::class, ['record' => $this->officeA])
        ->call('markAsVerified')
        ->assertDispatched('office-verified')
        ->assertSee('Terverifikasi');

    $this->officeA->refresh();
    expect($this->officeA->verified_at)->not->toBeNull()
        ->and($this->officeA->hours_verified_at)->not->toBeNull();

    $audit = AuditLog::query()
        ->where('action', 'office.verified')
        ->where('subject_id', $this->officeA->id)
        ->first();
    expect($audit)->not->toBeNull()
        ->and($audit->user_id)->toBe($this->branchAdminA->id);

    // Petugas dilarang memverifikasi kantor (403)
    $this->actingAs($this->officerA);
    Livewire::test(OfficeVerificationStatusWidget::class, ['record' => $this->officeA])
        ->assertDontSee('Tandai Terverifikasi')
        ->call('markAsVerified')
        ->assertForbidden();
});
