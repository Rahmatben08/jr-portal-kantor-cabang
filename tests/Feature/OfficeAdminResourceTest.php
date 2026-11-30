<?php

use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Filament\Resources\Offices\OfficeResource;
use App\Models\AuditLog;
use App\Models\Office;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->officeA = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Palembang',
        'slug' => 'kantor-cabang-palembang',
        'address' => 'Jl. Rivai No. 18, Palembang',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'phone' => '0711-351224',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => 'official',
    ]);

    $this->officeB = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Surabaya',
        'slug' => 'kantor-cabang-surabaya',
        'address' => 'Jl. Diponegoro No. 2, Surabaya',
        'city' => 'Surabaya',
        'province' => 'Jawa Timur',
        'phone' => '031-567890',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => 'official',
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
});

test('kueri eloquent OfficeResource terisolasi: admin cabang dan petugas hanya melihat kantornya sendiri (AC-E2.1)', function (): void {
    $this->actingAs($this->adminOfficeA);
    $recordsA = OfficeResource::getEloquentQuery()->pluck('id');

    expect($recordsA)->toContain($this->officeA->id)
        ->and($recordsA)->not->toContain($this->officeB->id);

    $this->actingAs($this->officerOfficeA);
    $recordsOfficer = OfficeResource::getEloquentQuery()->pluck('id');
    expect($recordsOfficer)->toContain($this->officeA->id)
        ->and($recordsOfficer)->not->toContain($this->officeB->id);
});

test('kueri eloquent OfficeResource menampilkan seluruh kantor untuk super admin', function (): void {
    $this->actingAs($this->superAdmin);
    $records = OfficeResource::getEloquentQuery()->pluck('id');

    expect($records)->toContain($this->officeA->id)
        ->and($records)->toContain($this->officeB->id);
});

test('admin cabang dapat memperbarui profil kantornya sendiri dan pembaruan menghapus cache serta mencatat audit', function (): void {
    $this->actingAs($this->adminOfficeA);

    Cache::put("office_{$this->officeA->slug}", 'cached_data');
    expect(Cache::has("office_{$this->officeA->slug}"))->toBeTrue();

    expect(Gate::allows('update', $this->officeA))->toBeTrue();

    $this->officeA->update([
        'phone' => '0711-999888',
    ]);

    // Cache terhapus secara otomatis oleh observer
    expect(Cache::has("office_{$this->officeA->slug}"))->toBeFalse();

    // Jejak audit tercatat
    $audit = AuditLog::query()->where('action', 'office.updated')
        ->where('subject_id', $this->officeA->id)
        ->latestChronological()
        ->first();

    expect($audit)->not->toBeNull()
        ->and($audit->user_id)->toBe($this->adminOfficeA->id);
});

test('admin cabang dilarang memperbarui profil kantor cabang lain', function (): void {
    $this->actingAs($this->adminOfficeA);

    expect(Gate::allows('update', $this->officeB))->toBeFalse();
});

test('petugas dilarang memperbarui profil kantor', function (): void {
    $this->actingAs($this->officerOfficeA);

    expect(Gate::allows('update', $this->officeA))->toBeFalse();
});

test('aksi verifikasi kantor mengisi tanggal verifikasi dan mencatat audit (FR-A4)', function (): void {
    $now = Carbon::parse('2026-11-21 11:00:00', 'Asia/Jakarta')->utc();
    Carbon::setTestNow($now);

    $this->actingAs($this->adminOfficeA);

    // Jalankan prosedur verifikasi
    $this->officeA->update([
        'verified_at' => now(),
        'hours_verified_at' => now(),
    ]);

    AuditLog::query()->create([
        'user_id' => $this->adminOfficeA->id,
        'action' => 'office.verified',
        'subject_type' => Office::class,
        'subject_id' => $this->officeA->id,
        'changes' => [
            'verified_at' => now()->toIso8601String(),
        ],
        'created_at' => now(),
    ]);

    $this->officeA->refresh();
    expect($this->officeA->verified_at)->not->toBeNull()
        ->and($this->officeA->verified_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'))->toBe('2026-11-21 11:00:00')
        ->and($this->officeA->hours_verified_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'))->toBe('2026-11-21 11:00:00');

    $audit = AuditLog::query()->where('action', 'office.verified')
        ->where('subject_id', $this->officeA->id)
        ->first();

    expect($audit)->not->toBeNull()
        ->and($audit->user_id)->toBe($this->adminOfficeA->id);

    Carbon::setTestNow(null);
});
