<?php

use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Filament\Pages\Auth\Login;
use App\Http\Middleware\EnsureAdminMultiFactorAuthentication;
use App\Models\AuditLog;
use App\Models\Office;
use App\Models\User;
use Database\Seeders\UatScenarioSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\MultiFactor\Pages\SetUpRequiredMultiFactorAuthentication;
use Filament\Auth\Pages\EditProfile;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    config(['auth.require_admin_mfa' => true]);

    $this->officeA = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Palembang 2FA',
        'slug' => 'kantor-cabang-palembang-2fa',
        'address' => 'Jl. Pengujian 2FA No. 1, Palembang',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'is_active' => true,
    ]);

    $this->superAdminPassword = 'SandiSuperAdmin2FA#2026!';
    $this->branchAdminPassword = 'SandiBranchAdmin2FA#2026!';
    $this->officerPassword = 'SandiOfficer2FA#2026!';

    $this->superAdmin = User::factory()->create([
        'name' => 'Admin Pusat 2FA',
        'email' => 'super.2fa@simulasi.test',
        'password' => Hash::make($this->superAdminPassword),
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);

    $this->branchAdmin = User::factory()->create([
        'name' => 'Admin Kantor 2FA',
        'email' => 'branch.2fa@simulasi.test',
        'password' => Hash::make($this->branchAdminPassword),
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);

    $this->officer = User::factory()->create([
        'name' => 'Petugas Layanan 2FA',
        'email' => 'officer.2fa@simulasi.test',
        'password' => Hash::make($this->officerPassword),
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);
});

test('konfigurasi panel admin mengaktifkan AppAuthentication recoverable dengan codeWindow 2 dan middleware khusus', function (): void {
    $panel = Filament::getPanel('admin');
    $providers = $panel->getMultiFactorAuthenticationProviders();

    expect($panel->isMultiFactorAuthenticationRequired())->toBeTrue()
        ->and($panel->getMultiFactorAuthenticationRequiredMiddlewareName())->toBe(EnsureAdminMultiFactorAuthentication::class)
        ->and($providers)->toHaveKey('app');

    $appAuth = $providers['app'];
    expect($appAuth)->toBeInstanceOf(AppAuthentication::class)
        ->and($appAuth->isRecoverable())->toBeTrue()
        ->and($appAuth->getCodeWindow())->toBe(2);
});

test('petugas layanan tanpa 2FA tidak dialihkan dan dapat login langsung ke panel admin', function (): void {
    $this->actingAs($this->officer)
        ->get('/admin')
        ->assertOk();

    $this->actingAs($this->officer)
        ->get('/admin/consultations')
        ->assertOk();

    auth()->logout();

    Livewire::test(Login::class)
        ->fillForm([
            'email' => $this->officer->email,
            'password' => $this->officerPassword,
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors()
        ->assertSet('userUndertakingMultiFactorAuthentication', null);

    $this->assertAuthenticatedAs($this->officer);
});

test('super_admin dan branch_admin tanpa 2FA dialihkan ke halaman setup termasuk dari rute ekspor CSV', function (): void {
    $setupUrl = (string) Filament::getSetUpRequiredMultiFactorAuthenticationUrl();
    expect($setupUrl)->not->toBe('');

    foreach ([$this->superAdmin, $this->branchAdmin] as $admin) {
        auth()->logout();
        session()->flush();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertRedirect($setupUrl);

        $this->actingAs($admin)
            ->get('/admin/consultations')
            ->assertRedirect($setupUrl);

        $this->actingAs($admin)
            ->get(route('admin.report.export-csv'))
            ->assertRedirect($setupUrl);
    }

    // Halaman setup itu sendiri dapat dibuka oleh admin tanpa redirect loop
    auth()->logout();
    session()->flush();

    $this->actingAs($this->branchAdmin)
        ->get($setupUrl)
        ->assertOk();
});

test('admin yang menonaktifkan 2FA langsung dialihkan kembali ke halaman setup pada permintaan berikutnya', function (): void {
    $appAuth = Filament::getPanel('admin')->getMultiFactorAuthenticationProviders()['app'];
    /** @var AppAuthentication $appAuth */
    $secret = $appAuth->generateSecret();
    $this->branchAdmin->saveAppAuthenticationSecret($secret);
    $appAuth->saveRecoveryCodes($this->branchAdmin, $appAuth->generateRecoveryCodes());

    $this->actingAs($this->branchAdmin);

    // Sebelum dinonaktifkan: akses dasbor dan CSV diizinkan
    $this->get('/admin')->assertOk();
    $this->get(route('admin.report.export-csv'))->assertOk();

    // Nonaktifkan 2FA melalui aksi resmi Filament pada halaman Profil
    $currentCode = $appAuth->getCurrentCode($this->branchAdmin, $secret);
    Livewire::test(EditProfile::class)
        ->callAction(
            TestAction::make('disableAppAuthentication')->schemaComponent('app', schema: 'content'),
            data: [
                'password' => $this->branchAdminPassword,
                'code' => $currentCode,
            ],
        )
        ->assertHasNoActionErrors();

    $this->branchAdmin->refresh();
    expect($this->branchAdmin->getAppAuthenticationSecret())->toBeNull()
        ->and($this->branchAdmin->getAppAuthenticationRecoveryCodes())->toBeNull();

    $setupUrl = (string) Filament::getSetUpRequiredMultiFactorAuthenticationUrl();

    // Setelah dinonaktifkan: kembali dialihkan ke setup baik di dasbor maupun rute CSV
    $this->get('/admin')->assertRedirect($setupUrl);
    $this->get(route('admin.report.export-csv'))->assertRedirect($setupUrl);
});

test('admin setelah menyelesaikan setup 2FA dapat masuk lewat tantangan 2FA dan mengakses panel serta CSV', function (): void {
    $appAuth = Filament::getPanel('admin')->getMultiFactorAuthenticationProviders()['app'];
    /** @var AppAuthentication $appAuth */
    $this->actingAs($this->superAdmin);

    // Selesaikan wizard setup 2FA wajib melalui komponen Filament
    $component = Livewire::test(SetUpRequiredMultiFactorAuthentication::class)
        ->mountAction(TestAction::make('setUpAppAuthentication')->schemaComponent('app', schema: 'content'));

    $encryptedArgs = $component->instance()->getMountedAction()?->getArguments()['encrypted'] ?? null;
    expect($encryptedArgs)->toBeString();
    $decrypted = decrypt($encryptedArgs);
    $setupSecret = (string) $decrypted['secret'];
    $setupCode = $appAuth->getCurrentCode($this->superAdmin, $setupSecret);

    $component
        ->fillForm([
            'code' => $setupCode,
            'password' => $this->superAdminPassword,
        ])
        ->goToNextWizardStep()
        ->callMountedAction()
        ->assertHasNoActionErrors();

    $this->superAdmin->refresh();
    expect($this->superAdmin->getAppAuthenticationSecret())->toBe($setupSecret)
        ->and($this->superAdmin->getAppAuthenticationRecoveryCodes())->toBeArray()
        ->and(count($this->superAdmin->getAppAuthenticationRecoveryCodes()))->toBeGreaterThan(0);

    // Setelah setup selesai: bisa mengakses /admin dan CSV
    $this->get('/admin')->assertOk();
    $this->get(route('admin.report.export-csv'))->assertOk();

    // Logout lalu login ulang lewat halaman Login + tantangan 2FA (Figma 69:2 -> 142:9)
    auth()->logout();
    $this->assertGuest();

    // Geser cache replay agar kode TOTP dapat diuji pada sesi login berikutnya
    $freshSecret = $appAuth->generateSecret();
    $this->superAdmin->saveAppAuthenticationSecret($freshSecret);
    $validCode = $appAuth->getCurrentCode($this->superAdmin, $freshSecret);

    $loginComponent = Livewire::test(Login::class)
        ->assertSee('Masuk ke Panel Staf Cabang')
        ->assertSee('Email resmi')
        ->assertDontSee('NIP atau email resmi')
        ->fillForm([
            'email' => $this->superAdmin->email,
            'password' => $this->superAdminPassword,
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors()
        ->assertSee('Verifikasi dua langkah')
        ->assertSee('Gunakan kode pemulihan darurat');

    $this->assertGuest();

    $loginComponent
        ->set('data.multiFactor.app.code', $validCode)
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticatedAs($this->superAdmin);
});

test('kode 2FA yang salah ditolak dan percobaan ke-6 berturut-turut diblokir oleh rate limiter', function (): void {
    $appAuth = Filament::getPanel('admin')->getMultiFactorAuthenticationProviders()['app'];
    /** @var AppAuthentication $appAuth */
    $secret = $appAuth->generateSecret();
    $this->branchAdmin->saveAppAuthenticationSecret($secret);
    $appAuth->saveRecoveryCodes($this->branchAdmin, $appAuth->generateRecoveryCodes());

    $validCode = $appAuth->getCurrentCode($this->branchAdmin, $secret);
    $wrongCode = $validCode === '000000' ? '999999' : '000000';

    // Langkah 1: sandi benar -> masuk ke tantangan 2FA
    $loginComponent = Livewire::test(Login::class)
        ->fillForm([
            'email' => $this->branchAdmin->email,
            'password' => $this->branchAdminPassword,
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    expect($loginComponent->instance()->isChallengingMultiFactor())->toBeTrue();

    // Percobaan 1..5 dengan kode salah -> ditolak validasi dan tetap guest
    for ($attempt = 1; $attempt <= 5; $attempt++) {
        $loginComponent
            ->set('data.multiFactor.app.code', $wrongCode)
            ->call('authenticate')
            ->assertHasErrors(['data.multiFactor.app.code']);

        $this->assertGuest();
    }

    // Percobaan ke-6: bahkan dengan kode valid, tetap diblokir oleh rate limiter (throttled)
    $loginComponent
        ->set('data.multiFactor.app.code', $validCode)
        ->call('authenticate')
        ->assertNotified();

    $this->assertGuest();
});

test('kode pemulihan darurat hanya dapat digunakan satu kali dan penolakan saat digunakan ulang', function (): void {
    $appAuth = Filament::getPanel('admin')->getMultiFactorAuthenticationProviders()['app'];
    /** @var AppAuthentication $appAuth */
    $secret = $appAuth->generateSecret();
    $plainRecoveryCodes = $appAuth->generateRecoveryCodes();
    $oneTimeRecoveryCode = $plainRecoveryCodes[0];

    $this->superAdmin->saveAppAuthenticationSecret($secret);
    $appAuth->saveRecoveryCodes($this->superAdmin, $plainRecoveryCodes);

    // Penggunaan pertama: berhasil masuk dan kode terpakai dihapus
    $login1 = Livewire::test(Login::class)
        ->fillForm([
            'email' => $this->superAdmin->email,
            'password' => $this->superAdminPassword,
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $login1
        ->call('useAppRecoveryCode')
        ->set('data.multiFactor.app.recoveryCode', $oneTimeRecoveryCode)
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticatedAs($this->superAdmin);
    $this->superAdmin->refresh();
    expect(count($this->superAdmin->getAppAuthenticationRecoveryCodes() ?? []))->toBe(count($plainRecoveryCodes) - 1);

    // Logout lalu coba pakai ulang kode pemulihan yang sama -> harus ditolak
    auth()->logout();
    RateLimiter::clear('filament:auth:multi_factor_challenge:rate_limit:'.Filament::getUserScopedAuthIdentifier($this->superAdmin));

    $login2 = Livewire::test(Login::class)
        ->fillForm([
            'email' => $this->superAdmin->email,
            'password' => $this->superAdminPassword,
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $login2
        ->call('useAppRecoveryCode')
        ->set('data.multiFactor.app.recoveryCode', $oneTimeRecoveryCode)
        ->call('authenticate')
        ->assertHasErrors(['data.multiFactor.app.recoveryCode']);

    $this->assertGuest();
});

test('pengguna nonaktif ditolak sebelum tantangan 2FA dan ditolak 403 pada rute CSV', function (): void {
    $appAuth = Filament::getPanel('admin')->getMultiFactorAuthenticationProviders()['app'];
    /** @var AppAuthentication $appAuth */
    $inactivePassword = 'SandiNonaktif2FA#2026!';
    $inactiveAdmin = User::factory()->create([
        'name' => 'Admin Nonaktif 2FA',
        'email' => 'inactive.admin@simulasi.test',
        'password' => Hash::make($inactivePassword),
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeA->id,
        'is_active' => false,
    ]);
    $inactiveAdmin->saveAppAuthenticationSecret($appAuth->generateSecret());

    // Ditolak saat login tanpa pernah memunculkan tantangan 2FA
    Livewire::test(Login::class)
        ->fillForm([
            'email' => $inactiveAdmin->email,
            'password' => $inactivePassword,
        ])
        ->call('authenticate')
        ->assertHasFormErrors(['email'])
        ->assertSet('userUndertakingMultiFactorAuthentication', null);

    $this->assertGuest();

    // Rute CSV tetap mengembalikan 403 (bukan dialihkan ke setup 2FA)
    $this->actingAs($inactiveAdmin)
        ->get(route('admin.report.export-csv'))
        ->assertForbidden();
});

test('flag AUTH_REQUIRE_ADMIN_MFA false hanya berlaku di local dan testing serta diabaikan di production', function (): void {
    $setupUrl = (string) Filament::getSetUpRequiredMultiFactorAuthenticationUrl();

    // Di testing: flag false menonaktifkan pengalihan paksa
    config(['auth.require_admin_mfa' => false]);
    expect(EnsureAdminMultiFactorAuthentication::shouldEnforceForCurrentEnvironment())->toBeFalse();

    $this->actingAs($this->branchAdmin)
        ->get('/admin')
        ->assertOk();

    $this->actingAs($this->branchAdmin)
        ->get(route('admin.report.export-csv'))
        ->assertOk();

    // Di production: meskipun flag false, 2FA admin TETAP wajib
    $originalEnv = app()->environment();
    app()->detectEnvironment(static fn (): string => 'production');

    try {
        expect(EnsureAdminMultiFactorAuthentication::shouldEnforceForCurrentEnvironment())->toBeTrue();

        $this->actingAs($this->branchAdmin)
            ->get('/admin')
            ->assertRedirect($setupUrl);

        $this->actingAs($this->branchAdmin)
            ->get(route('admin.report.export-csv'))
            ->assertRedirect($setupUrl);
    } finally {
        app()->detectEnvironment(static fn (): string => $originalEnv);
        config(['auth.require_admin_mfa' => true]);
    }
});

test('perintah CLI admin:reset-2fa meminta konfirmasi, menghapus secret, kode pemulihan, sesi, merotasi remember_token, dan mencatat audit tanpa PII', function (): void {
    $appAuth = Filament::getPanel('admin')->getMultiFactorAuthenticationProviders()['app'];
    /** @var AppAuthentication $appAuth */
    $secret = $appAuth->generateSecret();
    $recoveryCodes = $appAuth->generateRecoveryCodes();

    $this->branchAdmin->saveAppAuthenticationSecret($secret);
    $appAuth->saveRecoveryCodes($this->branchAdmin, $recoveryCodes);
    $originalRememberToken = 'token-ingat-lama-sebelum-reset-2fa';
    $this->branchAdmin->setRememberToken($originalRememberToken);
    $this->branchAdmin->save();

    // Buat sesi milik branchAdmin dan sesi milik officer (sesi officer tidak boleh ikut terhapus)
    DB::table('sessions')->insert([
        [
            'id' => 'sess-admin-1',
            'user_id' => $this->branchAdmin->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'TestBrowser',
            'payload' => base64_encode('a:0:{}'),
            'last_activity' => now()->timestamp,
        ],
        [
            'id' => 'sess-officer-1',
            'user_id' => $this->officer->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'TestBrowser',
            'payload' => base64_encode('a:0:{}'),
            'last_activity' => now()->timestamp,
        ],
    ]);

    $confirmLabel = sprintf(
        'Yakin ingin mereset 2FA, menghapus seluruh sesi aktif, dan merotasi remember_token untuk akun #%d (%s)?',
        $this->branchAdmin->id,
        $this->branchAdmin->role->label(),
    );

    // 1. Jika operator membatalkan konfirmasi -> tidak ada yang berubah
    $this->artisan('admin:reset-2fa', ['email' => $this->branchAdmin->email])
        ->expectsConfirmation($confirmLabel, 'no')
        ->assertSuccessful();

    $this->branchAdmin->refresh();
    expect($this->branchAdmin->getAppAuthenticationSecret())->toBe($secret)
        ->and($this->branchAdmin->getRememberToken())->toBe($originalRememberToken)
        ->and(DB::table('sessions')->where('id', 'sess-admin-1')->exists())->toBeTrue()
        ->and(AuditLog::query()->where('action', 'auth.2fa_reset_cli')->count())->toBe(0);

    // 2. Jika operator menyetujui konfirmasi -> seluruh rahasia 2FA & sesi akun terhapus, token dirotasi, audit tanpa PII
    $this->artisan('admin:reset-2fa', ['email' => $this->branchAdmin->email])
        ->expectsConfirmation($confirmLabel, 'yes')
        ->assertSuccessful();

    $this->branchAdmin->refresh();
    expect($this->branchAdmin->getAppAuthenticationSecret())->toBeNull()
        ->and($this->branchAdmin->getAppAuthenticationRecoveryCodes())->toBeNull()
        ->and($this->branchAdmin->getRememberToken())->not->toBe($originalRememberToken)
        ->and($this->branchAdmin->getRememberToken())->not->toBeEmpty()
        ->and(DB::table('sessions')->where('user_id', $this->branchAdmin->id)->count())->toBe(0)
        ->and(DB::table('sessions')->where('id', 'sess-officer-1')->exists())->toBeTrue();

    $audit = AuditLog::query()->where('action', 'auth.2fa_reset_cli')->first();
    expect($audit)->not->toBeNull()
        ->and($audit->subject_type)->toBe(User::class)
        ->and($audit->subject_id)->toBe($this->branchAdmin->id)
        ->and($audit->changes['had_secret'] ?? null)->toBeTrue()
        ->and($audit->changes['had_recovery_codes'] ?? null)->toBeTrue()
        ->and($audit->changes['sessions_revoked'] ?? null)->toBe(1)
        ->and($audit->changes['remember_token_rotated'] ?? null)->toBeTrue();

    $serializedAudit = json_encode($audit->toArray());
    expect($serializedAudit)
        ->not->toContain($this->branchAdmin->email)
        ->not->toContain($this->branchAdmin->name)
        ->not->toContain($secret)
        ->not->toContain($recoveryCodes[0])
        ->not->toContain($originalRememberToken);

    // Setelah reset, admin wajib kembali diarahkan ke setup 2FA
    $this->actingAs($this->branchAdmin)
        ->get('/admin')
        ->assertRedirect((string) Filament::getSetUpRequiredMultiFactorAuthenticationUrl());
});

test('UatScenarioSeeder membuat petugas tanpa 2FA dan satu branch_admin dengan sandi terpisah dari UAT_BRANCH_ADMIN_PASSWORD', function (): void {
    $prevOfficerPw = getenv('UAT_OFFICER_PASSWORD');
    $prevAdminPw = getenv('UAT_BRANCH_ADMIN_PASSWORD');

    try {
        // Sandi sama -> harus ditolak
        putenv('UAT_OFFICER_PASSWORD=SandiSamaUat2026!');
        putenv('UAT_BRANCH_ADMIN_PASSWORD=SandiSamaUat2026!');

        expect(fn () => $this->seed(UatScenarioSeeder::class))
            ->toThrow(RuntimeException::class, 'UAT_BRANCH_ADMIN_PASSWORD');

        // Sandi berbeda -> berhasil membuat petugas tanpa 2FA & admin.uat.a@simulasi.test
        putenv('UAT_OFFICER_PASSWORD=SandiPetugasUat#2026!');
        putenv('UAT_BRANCH_ADMIN_PASSWORD=SandiAdminCabangUat#2026!');

        $this->seed(UatScenarioSeeder::class);

        $officerA = User::query()->where('email', 'petugas.uat.a@simulasi.test')->first();
        $officerB = User::query()->where('email', 'petugas.uat.b@simulasi.test')->first();
        $branchAdminA = User::query()->where('email', 'admin.uat.a@simulasi.test')->first();

        expect($officerA)->not->toBeNull()
            ->and($officerA->role)->toBe(UserRole::Officer)
            ->and($officerA->getAppAuthenticationSecret())->toBeNull()
            ->and($officerB)->not->toBeNull()
            ->and($officerB->role)->toBe(UserRole::Officer)
            ->and($officerB->getAppAuthenticationSecret())->toBeNull()
            ->and($branchAdminA)->not->toBeNull()
            ->and($branchAdminA->role)->toBe(UserRole::BranchAdmin)
            ->and($branchAdminA->office_id)->toBe($officerA->office_id)
            ->and(Hash::check('SandiAdminCabangUat#2026!', $branchAdminA->password))->toBeTrue()
            ->and(Hash::check('SandiPetugasUat#2026!', $branchAdminA->password))->toBeFalse();
    } finally {
        putenv($prevOfficerPw === false ? 'UAT_OFFICER_PASSWORD' : "UAT_OFFICER_PASSWORD={$prevOfficerPw}");
        putenv($prevAdminPw === false ? 'UAT_BRANCH_ADMIN_PASSWORD' : "UAT_BRANCH_ADMIN_PASSWORD={$prevAdminPw}");
    }
});
