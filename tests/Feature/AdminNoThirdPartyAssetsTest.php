<?php

use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Filament\AvatarProviders\LocalSvgAvatarProvider;
use App\Models\Office;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\FontProviders\LocalFontProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('panel admin memakai LocalFontProvider dan LocalSvgAvatarProvider tanpa permintaan jaringan pihak ketiga', function (): void {
    $panel = Filament::getPanel('admin');

    expect($panel->getFontProvider())->toBe(LocalFontProvider::class)
        ->and($panel->getFontFamily())->toBe('Public Sans')
        ->and($panel->getDefaultAvatarProvider())->toBe(LocalSvgAvatarProvider::class);

    $user = User::factory()->make([
        'name' => 'Admin Pusat Uji',
        'email' => 'admin.avatar@simulasi.test',
        'role' => UserRole::SuperAdmin,
        'is_active' => true,
    ]);

    $avatarUri = app(LocalSvgAvatarProvider::class)->get($user);

    expect($avatarUri)->toStartWith('data:image/svg+xml;base64,')
        ->and($avatarUri)->not->toContain('ui-avatars.com')
        ->and($avatarUri)->not->toContain('http://')
        ->and($avatarUri)->not->toContain('https://');

    $decodedSvg = base64_decode(substr($avatarUri, strlen('data:image/svg+xml;base64,')), true);
    expect($decodedSvg)->toBeString()
        ->and($decodedSvg)->toContain('#0B4F8A')
        ->and($decodedSvg)->toContain('>AP<');
});

test('HTML /admin/login dan halaman admin setelah login tidak memuat host eksternal selain APP_URL', function (): void {
    config(['branding.show_official_logo' => false]);

    $office = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Uji Lokal (Data Fiktif)',
        'slug' => 'kantor-uji-lokal-tanpa-cdn',
        'address' => 'Jl. Contoh No. 99 (alamat fiktif)',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => 'unknown',
    ]);

    $superAdmin = User::factory()->create([
        'name' => 'Admin Pusat Lokal',
        'email' => 'super.lokal@simulasi.test',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);
    $superAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $officer = User::factory()->create([
        'name' => 'Petugas Layanan Lokal',
        'email' => 'officer.lokal@simulasi.test',
        'role' => UserRole::Officer,
        'office_id' => $office->id,
        'is_active' => true,
    ]);

    $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));
    $allowedHosts = array_filter([$appHost, 'localhost', '127.0.0.1']);

    $assertNoExternalHosts = static function (string $html) use ($allowedHosts): void {
        expect($html)->not->toContain('fonts.bunny.net')
            ->and($html)->not->toContain('ui-avatars.com')
            ->and($html)->not->toContain('fonts.googleapis.com')
            ->and($html)->not->toContain('fonts.gstatic.com');

        // Abaikan namespace XML SVG (xmlns="http://www.w3.org/2000/svg"), cek semua URL http(s):// lainnya
        $withoutXmlns = preg_replace('/xmlns(?::[a-z0-9_-]+)?="https?:\/\/[^"]+"/i', '', $html) ?? $html;

        preg_match_all('#https?://[^\s"\'<>\\\\)]+#i', $withoutXmlns, $matches);
        $externalUrls = [];
        foreach (array_unique($matches[0]) as $url) {
            $host = strtolower((string) parse_url($url, PHP_URL_HOST));
            if ($host !== '' && ! in_array($host, $allowedHosts, true)) {
                $externalUrls[] = $url;
            }
        }

        expect($externalUrls)->toBe([]);
    };

    // 1. Halaman /admin/login (tamu)
    $loginHtml = (string) $this->get('/admin/login')->assertOk()->getContent();
    $assertNoExternalHosts($loginHtml);

    // 2. Halaman admin setelah login (super_admin ber-2FA)
    $this->actingAs($superAdmin);
    foreach (['/admin', '/admin/consultations'] as $adminUri) {
        $adminHtml = (string) $this->get($adminUri)->assertOk()->getContent();
        $assertNoExternalHosts($adminHtml);
        expect($adminHtml)->toContain('data:image/svg+xml;base64,');
    }

    // 3. Halaman admin setelah login (officer)
    $this->actingAs($officer);
    $officerHtml = (string) $this->get('/admin')->assertOk()->getContent();
    $assertNoExternalHosts($officerHtml);
    expect($officerHtml)->toContain('data:image/svg+xml;base64,');
});
