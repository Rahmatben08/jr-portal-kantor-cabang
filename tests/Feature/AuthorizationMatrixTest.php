<?php

use App\Actions\Consultation\CreateConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\AuditLogs\AuditLogResource;
use App\Filament\Resources\BenefitRules\BenefitRuleResource;
use App\Filament\Resources\Consultations\ConsultationResource;
use App\Filament\Resources\Offices\OfficeResource;
use App\Filament\Resources\Regulations\RegulationResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\AuditLog;
use App\Models\BenefitRule;
use App\Models\Consultation;
use App\Models\Office;
use App\Models\Regulation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->officeA = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Palembang',
        'slug' => 'kantor-cabang-palembang',
        'address' => 'Jl. Rivai Palembang',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'is_active' => true,
    ]);

    $this->officeB = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Surabaya',
        'slug' => 'kantor-cabang-surabaya',
        'address' => 'Jl. Diponegoro Surabaya',
        'city' => 'Surabaya',
        'province' => 'Jawa Timur',
        'is_active' => true,
    ]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Super Administrator',
        'email' => 'superadmin@jasaraharja.co.id',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);

    $this->adminOfficeA = User::factory()->create([
        'name' => 'Admin Cabang Palembang',
        'email' => 'admin.palembang@jasaraharja.co.id',
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);

    $this->officerOfficeA = User::factory()->create([
        'name' => 'Petugas Palembang',
        'email' => 'petugas.palembang@jasaraharja.co.id',
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);

    $this->adminOfficeB = User::factory()->create([
        'name' => 'Admin Cabang Surabaya',
        'email' => 'admin.surabaya@jasaraharja.co.id',
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeB->id,
        'is_active' => true,
    ]);

    $this->officerOfficeB = User::factory()->create([
        'name' => 'Petugas Surabaya',
        'email' => 'petugas.surabaya@jasaraharja.co.id',
        'role' => UserRole::Officer,
        'office_id' => $this->officeB->id,
        'is_active' => true,
    ]);

    $this->inactiveUser = User::factory()->create([
        'name' => 'Staf Nonaktif',
        'email' => 'nonaktif@jasaraharja.co.id',
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeA->id,
        'is_active' => false,
    ]);

    $createAction = app(CreateConsultationAction::class);
    [$this->ticketOfficeA] = $createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Palembang',
        'requester_email' => 'pemohon.plm@example.test',
        'requester_phone' => '081234567890',
        'subject' => 'Pertanyaan dokumen klaim',
        'body' => 'Rincian pertanyaan berkas santunan.',
    ]);
});

/*
|--------------------------------------------------------------------------
| 1. Matriks Otorisasi: Tiket Konsultasi (Consultation)
|--------------------------------------------------------------------------
*/

test('matriks otorisasi konsultasi: super admin memiliki hak penuh nasional', function (): void {
    expect(Gate::forUser($this->superAdmin)->allows('viewAny', Consultation::class))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('view', $this->ticketOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('update', $this->ticketOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('delete', $this->ticketOfficeA))->toBeTrue();
});

test('matriks otorisasi konsultasi: staf kantor sendiri dapat melihat dan menanggapi tiket', function (): void {
    expect(Gate::forUser($this->adminOfficeA)->allows('viewAny', Consultation::class))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('view', $this->ticketOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('update', $this->ticketOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('delete', $this->ticketOfficeA))->toBeFalse();

    expect(Gate::forUser($this->officerOfficeA)->allows('viewAny', Consultation::class))->toBeTrue()
        ->and(Gate::forUser($this->officerOfficeA)->allows('view', $this->ticketOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->officerOfficeA)->allows('update', $this->ticketOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->officerOfficeA)->allows('delete', $this->ticketOfficeA))->toBeFalse();
});

test('matriks otorisasi konsultasi: staf kantor lain dilarang keras mengakses tiket kantor berbeda', function (): void {
    expect(Gate::forUser($this->adminOfficeB)->allows('view', $this->ticketOfficeA))->toBeFalse()
        ->and(Gate::forUser($this->adminOfficeB)->allows('update', $this->ticketOfficeA))->toBeFalse()
        ->and(Gate::forUser($this->officerOfficeB)->allows('view', $this->ticketOfficeA))->toBeFalse()
        ->and(Gate::forUser($this->officerOfficeB)->allows('update', $this->ticketOfficeA))->toBeFalse();
});

test('matriks otorisasi konsultasi: pengguna nonaktif ditolak dari seluruh akses tiket', function (): void {
    expect(Gate::forUser($this->inactiveUser)->allows('viewAny', Consultation::class))->toBeFalse()
        ->and(Gate::forUser($this->inactiveUser)->allows('view', $this->ticketOfficeA))->toBeFalse()
        ->and(Gate::forUser($this->inactiveUser)->allows('update', $this->ticketOfficeA))->toBeFalse()
        ->and(Gate::forUser($this->inactiveUser)->allows('delete', $this->ticketOfficeA))->toBeFalse();
});

test('matriks otorisasi konsultasi: setelah eskalasi, otorisasi berpindah ke kantor tujuan', function (): void {
    expect(Gate::forUser($this->adminOfficeA)->allows('view', $this->ticketOfficeA))->toBeTrue();

    // Dilakukan eskalasi tiket dari kantor A ke kantor B
    $this->ticketOfficeA->update([
        'original_office_id' => $this->officeA->id,
        'office_id' => $this->officeB->id,
        'status' => ConsultationStatus::InProgress,
    ]);

    // Kantor A sekarang DILARANG mengakses tiket tersebut
    expect(Gate::forUser($this->adminOfficeA)->allows('view', $this->ticketOfficeA))->toBeFalse()
        ->and(Gate::forUser($this->adminOfficeA)->allows('update', $this->ticketOfficeA))->toBeFalse()
        ->and(Gate::forUser($this->officerOfficeA)->allows('view', $this->ticketOfficeA))->toBeFalse();

    // Kantor B sekarang MEMILIKI akses ke tiket tersebut
    expect(Gate::forUser($this->adminOfficeB)->allows('view', $this->ticketOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeB)->allows('update', $this->ticketOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->officerOfficeB)->allows('view', $this->ticketOfficeA))->toBeTrue();
});

/*
|--------------------------------------------------------------------------
| 2. Matriks Otorisasi: Profil Kantor Cabang (Office)
|--------------------------------------------------------------------------
*/

test('matriks otorisasi kantor: super admin dapat mengelola semua kantor', function (): void {
    expect(Gate::forUser($this->superAdmin)->allows('viewAny', Office::class))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('view', $this->officeA))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('create', Office::class))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('update', $this->officeA))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('update', $this->officeB))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('delete', $this->officeA))->toBeTrue();
});

test('matriks otorisasi kantor: admin cabang hanya dapat mengedit kantor sendiri', function (): void {
    expect(Gate::forUser($this->adminOfficeA)->allows('viewAny', Office::class))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('view', $this->officeA))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('create', Office::class))->toBeFalse()
        ->and(Gate::forUser($this->adminOfficeA)->allows('update', $this->officeA))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('update', $this->officeB))->toBeFalse()
        ->and(Gate::forUser($this->adminOfficeA)->allows('delete', $this->officeA))->toBeFalse();
});

test('matriks otorisasi kantor: petugas dilarang mengubah profil kantor', function (): void {
    expect(Gate::forUser($this->officerOfficeA)->allows('viewAny', Office::class))->toBeTrue()
        ->and(Gate::forUser($this->officerOfficeA)->allows('create', Office::class))->toBeFalse()
        ->and(Gate::forUser($this->officerOfficeA)->allows('update', $this->officeA))->toBeFalse()
        ->and(Gate::forUser($this->officerOfficeA)->allows('delete', $this->officeA))->toBeFalse();
});

/*
|--------------------------------------------------------------------------
| 3. Matriks Otorisasi: Manajemen Pengguna (User)
|--------------------------------------------------------------------------
*/

test('matriks otorisasi user: super admin dapat mengelola seluruh pengguna kecuali menghapus dirinya sendiri', function (): void {
    expect(Gate::forUser($this->superAdmin)->allows('viewAny', User::class))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('create', User::class))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('update', $this->adminOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('delete', $this->adminOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('delete', $this->superAdmin))->toBeFalse(); // Dilarang hapus diri sendiri
});

test('matriks otorisasi user: admin cabang hanya dapat mengelola petugas di kantornya', function (): void {
    // Dapat melihat & mengedit petugas di kantornya sendiri
    expect(Gate::forUser($this->adminOfficeA)->allows('viewAny', User::class))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('create', User::class))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('view', $this->officerOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('update', $this->officerOfficeA))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('delete', $this->officerOfficeA))->toBeTrue();

    // Dilarang mengedit petugas di kantor lain
    expect(Gate::forUser($this->adminOfficeA)->allows('view', $this->officerOfficeB))->toBeFalse()
        ->and(Gate::forUser($this->adminOfficeA)->allows('update', $this->officerOfficeB))->toBeFalse()
        ->and(Gate::forUser($this->adminOfficeA)->allows('delete', $this->officerOfficeB))->toBeFalse();

    // Dilarang mengedit sesama branch admin atau super admin
    expect(Gate::forUser($this->adminOfficeA)->allows('update', $this->adminOfficeB))->toBeFalse()
        ->and(Gate::forUser($this->adminOfficeA)->allows('update', $this->superAdmin))->toBeFalse()
        ->and(Gate::forUser($this->adminOfficeA)->allows('delete', $this->adminOfficeA))->toBeFalse(); // Dilarang hapus diri sendiri
});

test('matriks otorisasi user: petugas dilarang mengelola pengguna', function (): void {
    expect(Gate::forUser($this->officerOfficeA)->allows('viewAny', User::class))->toBeFalse()
        ->and(Gate::forUser($this->officerOfficeA)->allows('create', User::class))->toBeFalse()
        ->and(Gate::forUser($this->officerOfficeA)->allows('update', $this->officerOfficeA))->toBeFalse()
        ->and(Gate::forUser($this->officerOfficeA)->allows('delete', $this->officerOfficeA))->toBeFalse();
});

/*
|--------------------------------------------------------------------------
| 4. Matriks Otorisasi: Regulasi & Besaran Santunan (Regulation & BenefitRule)
|--------------------------------------------------------------------------
*/

test('matriks otorisasi regulasi dan santunan: hanya super admin yang dapat memodifikasi', function (): void {
    // 1. Super Admin dapat membuat dan memodifikasi
    expect(Gate::forUser($this->superAdmin)->allows('create', Regulation::class))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('create', BenefitRule::class))->toBeTrue();

    // 2. Branch Admin hanya dapat membaca (view), dilarang create/update/delete
    expect(Gate::forUser($this->adminOfficeA)->allows('viewAny', Regulation::class))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('viewAny', BenefitRule::class))->toBeTrue()
        ->and(Gate::forUser($this->adminOfficeA)->allows('create', Regulation::class))->toBeFalse()
        ->and(Gate::forUser($this->adminOfficeA)->allows('create', BenefitRule::class))->toBeFalse();

    // 3. Officer hanya dapat membaca (view), dilarang create/update/delete
    expect(Gate::forUser($this->officerOfficeA)->allows('viewAny', Regulation::class))->toBeTrue()
        ->and(Gate::forUser($this->officerOfficeA)->allows('viewAny', BenefitRule::class))->toBeTrue()
        ->and(Gate::forUser($this->officerOfficeA)->allows('create', Regulation::class))->toBeFalse()
        ->and(Gate::forUser($this->officerOfficeA)->allows('create', BenefitRule::class))->toBeFalse();
});

/*
|--------------------------------------------------------------------------
| 5. Matriks Otorisasi: Jejak Audit (AuditLog) & Pengaturan (ManageSettings)
|--------------------------------------------------------------------------
*/

test('matriks otorisasi jejak audit: hanya super admin yang dapat mengakses', function (): void {
    expect(Gate::forUser($this->superAdmin)->allows('viewAny', AuditLog::class))->toBeTrue()
        ->and(Gate::forUser($this->superAdmin)->allows('create', AuditLog::class))->toBeFalse() // AuditLog append-only
        ->and(Gate::forUser($this->adminOfficeA)->allows('viewAny', AuditLog::class))->toBeFalse()
        ->and(Gate::forUser($this->officerOfficeA)->allows('viewAny', AuditLog::class))->toBeFalse()
        ->and(Gate::forUser($this->inactiveUser)->allows('viewAny', AuditLog::class))->toBeFalse();
});

test('matriks otorisasi pengaturan sistem: hanya super admin yang dapat mengakses halaman manage settings', function (): void {
    // Super Admin diizinkan
    $this->actingAs($this->superAdmin);
    expect(ManageSettings::canAccess())->toBeTrue();

    // Branch Admin & Officer ditolak
    $this->actingAs($this->adminOfficeA);
    expect(ManageSettings::canAccess())->toBeFalse();

    $this->actingAs($this->officerOfficeA);
    expect(ManageSettings::canAccess())->toBeFalse();

    // Nonaktif ditolak
    $this->actingAs($this->inactiveUser);
    expect(ManageSettings::canAccess())->toBeFalse();
});
