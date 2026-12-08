<?php

use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Models\Office;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('endpoint /cek-privasi merespons dengan status 200 dan seluruh pemeriksaan kepatuhan privasi berstatus PASS untuk super_admin ber-2FA', function (): void {
    $superAdmin = User::factory()->create([
        'name' => 'Admin Pusat Audit Privasi',
        'email' => 'super.privasi@simulasi.test',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);
    $superAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $response = $this->actingAs($superAdmin)->get('/cek-privasi');

    $response->assertOk()
        ->assertJson([
            'status' => 'PASS',
            'audit_stage' => 'Tahap 3 - Database, Model, Policy, dan Data Awal',
            'law_reference' => 'UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)',
        ])
        ->assertJsonPath('checks.forbidden_pii_columns', fn (string $val) => str_starts_with($val, 'PASS'))
        ->assertJsonPath('checks.model_encryption_casts', fn (string $val) => str_starts_with($val, 'PASS'))
        ->assertJsonPath('checks.database_at_rest_encryption', fn (string $val) => str_starts_with($val, 'PASS'))
        ->assertJsonPath('checks.data_minimization', fn (string $val) => str_starts_with($val, 'PASS'));
});

test('endpoint /cek-privasi menolak tamu (redirect ke login / 401 JSON), menolak officer dan branch_admin (403), serta mewajibkan 2FA bagi super_admin', function (): void {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    config(['auth.require_admin_mfa' => true]);

    // 1. Tamu HTML -> diarahkan ke halaman login admin; tamu JSON -> 401
    $this->get('/cek-privasi')->assertRedirect(route('filament.admin.auth.login'));
    $this->getJson('/cek-privasi')->assertUnauthorized();

    $office = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Uji Privasi',
        'slug' => 'kantor-cabang-uji-privasi',
        'address' => 'Jl. Uji Privasi No. 1',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'is_active' => true,
    ]);

    // 2. Officer -> 403
    $officer = User::factory()->create([
        'name' => 'Petugas Uji Privasi',
        'email' => 'officer.privasi@simulasi.test',
        'role' => UserRole::Officer,
        'office_id' => $office->id,
        'is_active' => true,
    ]);

    $this->actingAs($officer)
        ->get('/cek-privasi')
        ->assertForbidden();

    // 3. Branch Admin (baik tanpa 2FA maupun dengan 2FA) -> 403
    $branchAdmin = User::factory()->create([
        'name' => 'Admin Kantor Uji Privasi',
        'email' => 'branch.privasi@simulasi.test',
        'role' => UserRole::BranchAdmin,
        'office_id' => $office->id,
        'is_active' => true,
    ]);

    $this->actingAs($branchAdmin)
        ->get('/cek-privasi')
        ->assertForbidden();

    $branchAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->actingAs($branchAdmin)
        ->get('/cek-privasi')
        ->assertForbidden();

    // 4. Super Admin nonaktif -> 403
    $inactiveSuperAdmin = User::factory()->create([
        'name' => 'Admin Pusat Nonaktif',
        'email' => 'inactive.super.privasi@simulasi.test',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => false,
    ]);
    $inactiveSuperAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->actingAs($inactiveSuperAdmin)
        ->get('/cek-privasi')
        ->assertForbidden();

    // 5. Super Admin aktif tanpa 2FA -> dialihkan ke setup 2FA oleh middleware MFA
    $superAdminNoMfa = User::factory()->create([
        'name' => 'Admin Pusat Tanpa 2FA',
        'email' => 'super.nomfa.privasi@simulasi.test',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);

    $this->actingAs($superAdminNoMfa)
        ->get('/cek-privasi')
        ->assertRedirect((string) Filament::getSetUpRequiredMultiFactorAuthenticationUrl());
});
