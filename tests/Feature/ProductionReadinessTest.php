<?php

use App\Actions\Consultation\CreateConsultationAction;
use App\Enums\ConsultationTopic;
use App\Enums\UserRole;
use App\Models\Office;
use App\Models\User;
use App\Services\PinService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();
});

test('request()->ip() mengabaikan X-Forwarded-For palsu tanpa proxy terpercaya dan mengikutinya saat proxy dipercaya', function () {
    // Default: tidak percaya proxy -> XFF palsu diabaikan
    $this->withHeaders(['X-Forwarded-For' => '203.0.113.50'])
        ->get('/penafian')
        ->assertOk();

    expect(request()->ip())->toBe('127.0.0.1');

    // Dengan proxy 127.0.0.1 dipercaya -> XFF diikuti
    config(['trustedproxy.proxies' => ['127.0.0.1']]);

    $this->withHeaders(['X-Forwarded-For' => '203.0.113.50'])
        ->get('/penafian')
        ->assertOk();

    expect(request()->ip())->toBe('203.0.113.50');
});

test('kunci rate limit formulir konsultasi dan lockout PIN memakai IP klien dari proxy terpercaya', function () {
    config(['trustedproxy.proxies' => ['127.0.0.1']]);

    $office = Office::query()->create([
        'name' => 'Kantor Uji Proxy (Data Fiktif)',
        'slug' => 'kantor-uji-proxy',
        'type' => 'branch',
        'address' => 'Jl. Contoh No. 1 (alamat fiktif)',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'unknown',
        'is_active' => true,
    ]);

    $clientIp = '198.51.100.25';
    RateLimiter::clear('consultation_submit:'.$clientIp);
    RateLimiter::clear('consultation_submit:127.0.0.1');

    // Simulasikan request masuk melalui proxy terpercaya 127.0.0.1 dengan X-Forwarded-For
    $this->withHeaders(['X-Forwarded-For' => $clientIp])->get('/konsultasi')->assertOk();
    $resolvedIp = request()->ip();
    expect($resolvedIp)->toBe($clientIp);

    // Kunci rate limit dan lockout PIN menggunakan IP klien yang telah di-resolve oleh TrustProxies
    $rateLimitKey = 'consultation_submit:'.$resolvedIp;
    RateLimiter::hit($rateLimitKey, (int) config('portal.consultation.submit_rate_limit_decay_seconds', 3600));

    expect(RateLimiter::attempts('consultation_submit:'.$clientIp))->toBe(1)
        ->and(RateLimiter::attempts('consultation_submit:127.0.0.1'))->toBe(0);

    // Uji lockout PIN memakai IP klien yang benar
    [$consultation] = app(CreateConsultationAction::class)->execute([
        'office_id' => $office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Tracker',
        'requester_email' => 'tracker@contoh.test',
        'subject' => 'Uji lockout IP proxy',
        'body' => 'Pertanyaan uji lockout PIN dengan IP di balik proxy terpercaya.',
        'ip_address' => $resolvedIp,
    ]);

    $pinService = app(PinService::class);
    for ($i = 1; $i <= 5; $i++) {
        $pinService->recordFailedAttempt($consultation->ticket_code, $resolvedIp);
    }

    expect($pinService->isLockedOut($consultation->ticket_code, $clientIp))->toBeTrue()
        ->and($pinService->isLockedOut($consultation->ticket_code, '127.0.0.1'))->toBeFalse();
});

test('di environment production dengan AUTH_REQUIRE_ADMIN_MFA=false, super_admin dan branch_admin tanpa 2FA tetap dipaksa ke penyiapan 2FA dan rute sensitif terlindungi', function () {
    $office = Office::query()->create([
        'name' => 'Kantor Uji 2FA Production (Data Fiktif)',
        'slug' => 'kantor-uji-2fa-prod',
        'type' => 'branch',
        'address' => 'Jl. Contoh No. 2 (alamat fiktif)',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'unknown',
        'is_active' => true,
    ]);

    $superAdmin = User::query()->create([
        'name' => 'Super Admin Tanpa 2FA',
        'email' => 'superadmin.no2fa@simulasi.test',
        'password' => bcrypt('PasswordAman123!'),
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);

    $branchAdmin = User::query()->create([
        'name' => 'Branch Admin Tanpa 2FA',
        'email' => 'branchadmin.no2fa@simulasi.test',
        'password' => bcrypt('PasswordAman123!'),
        'role' => UserRole::BranchAdmin,
        'office_id' => $office->id,
        'is_active' => true,
    ]);

    app()->detectEnvironment(fn () => 'production');
    config(['auth.require_admin_mfa' => false]);
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $setupUrl = Filament::getSetUpRequiredMultiFactorAuthenticationUrl();

    $this->actingAs($superAdmin)
        ->get('/admin')
        ->assertRedirect($setupUrl);

    $this->actingAs($superAdmin)
        ->get('/admin/laporan/agregat-csv')
        ->assertRedirect($setupUrl);

    $this->actingAs($superAdmin)
        ->get('/cek-privasi')
        ->assertRedirect($setupUrl);

    $this->flushSession();

    $this->actingAs($branchAdmin)
        ->get('/admin')
        ->assertRedirect($setupUrl);

    $this->actingAs($branchAdmin)
        ->get('/admin/laporan/agregat-csv')
        ->assertRedirect($setupUrl);
});

test('header keamanan lengkap aktif, HSTS hanya di production + HTTPS, dan Cache-Control no-store konfirmasi tidak tertimpa', function () {
    config(['app.allow_indexing' => false]);

    $response = $this->get('/penafian');
    $response->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

    expect($response->headers->has('Strict-Transport-Security'))->toBeFalse()
        ->and($response->headers->has('X-XSS-Protection'))->toBeFalse();

    // Production + HTTPS memunculkan HSTS
    app()->detectEnvironment(fn () => 'production');
    $httpsResponse = $this->get('https://localhost/penafian');
    $httpsResponse->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

    // Cache-Control: no-store di halaman konfirmasi tidak tertimpa
    $confirmResponse = $this->get('/konsultasi/konfirmasi');
    $confirmResponse->assertOk();
    expect($confirmResponse->headers->get('Cache-Control'))->toContain('no-store');
});

test('konfigurasi cookie sesi dan remember-me 480 menit sesuai standar keamanan', function () {
    expect(config('session.http_only'))->toBeTrue()
        ->and(config('session.same_site'))->toBe('lax')
        ->and(config('auth.guards.web.remember'))->toBe(480);

    // Verifikasi default secure=true saat APP_ENV=production dan SESSION_SECURE_COOKIE kosong
    $origEnv = $_ENV['APP_ENV'] ?? null;
    $origServer = $_SERVER['APP_ENV'] ?? null;
    $origSecureEnv = $_ENV['SESSION_SECURE_COOKIE'] ?? null;
    $origSecureServer = $_SERVER['SESSION_SECURE_COOKIE'] ?? null;

    try {
        $_ENV['APP_ENV'] = 'production';
        $_SERVER['APP_ENV'] = 'production';
        unset($_ENV['SESSION_SECURE_COOKIE'], $_SERVER['SESSION_SECURE_COOKIE']);

        $prodConfig = require config_path('session.php');
        expect($prodConfig['secure'])->toBeTrue();

        $_ENV['SESSION_SECURE_COOKIE'] = 'false';
        $_SERVER['SESSION_SECURE_COOKIE'] = 'false';
        $overrideConfig = require config_path('session.php');
        expect($overrideConfig['secure'])->toBeFalse();
    } finally {
        if ($origEnv === null) {
            unset($_ENV['APP_ENV']);
        } else {
            $_ENV['APP_ENV'] = $origEnv;
        }
        if ($origServer === null) {
            unset($_SERVER['APP_ENV']);
        } else {
            $_SERVER['APP_ENV'] = $origServer;
        }
        if ($origSecureEnv === null) {
            unset($_ENV['SESSION_SECURE_COOKIE']);
        } else {
            $_ENV['SESSION_SECURE_COOKIE'] = $origSecureEnv;
        }
        if ($origSecureServer === null) {
            unset($_SERVER['SESSION_SECURE_COOKIE']);
        } else {
            $_SERVER['SESSION_SECURE_COOKIE'] = $origSecureServer;
        }
    }
});
