<?php

use App\Providers\Filament\AdminPanelProvider;
use App\Support\Branding;
use Filament\Panel;
use Illuminate\Support\Facades\File;

/**
 * Menjalankan callback pengujian dengan mengarahkan lokasi pembacaan berkas branding
 * ke direktori sementara di sys_get_temp_dir() tanpa menyentuh public/images/merek/ asli.
 */
function withIsolatedBrandAssets(bool $createFixtures, callable $callback): void
{
    $tempPublicBase = sys_get_temp_dir().DIRECTORY_SEPARATOR.'jr_branding_test_'.uniqid('', true);
    $tempMerekDir = $tempPublicBase.DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.'merek';

    File::ensureDirectoryExists($tempMerekDir.DIRECTORY_SEPARATOR.'foto');
    config(['branding.public_base_path' => $tempPublicBase]);

    try {
        if ($createFixtures) {
            $onePixelPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
            $onePixelWebp = base64_decode('UklGRiQAAABXRUJQVlA4IBgAAAAwAQCdASoBAAEAAwA0JaQAA3AA/vuUAAA=');

            File::put($tempMerekDir.DIRECTORY_SEPARATOR.'jasa-raharja-logo.png', $onePixelPng);
            File::put($tempMerekDir.DIRECTORY_SEPARATOR.'foto'.DIRECTORY_SEPARATOR.'kantor-pusat-papan-nama-400.webp', $onePixelWebp);
            File::put($tempMerekDir.DIRECTORY_SEPARATOR.'foto'.DIRECTORY_SEPARATOR.'kantor-pusat-papan-nama-800.webp', $onePixelWebp);
        }

        $callback();
    } finally {
        config(['branding.public_base_path' => null]);

        if (is_dir($tempPublicBase)) {
            File::deleteDirectory($tempPublicBase);
        }
    }
}

test('halaman beranda dan panel admin memakai favicon netral favicon.svg saat APP_SHOW_OFFICIAL_LOGO=false', function (): void {
    config(['branding.show_official_logo' => false]);

    expect(file_exists(public_path('favicon.svg')))->toBeTrue()
        ->and(file_exists(public_path('favicon.ico')))->toBeFalse();

    $this->get('/')
        ->assertOk()
        ->assertSee('<link rel="icon" href="/favicon.svg" type="image/svg+xml">', false);

    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('<link rel="icon" href="/favicon.svg" type="image/svg+xml">', false);

    $configuredPanel = (new AdminPanelProvider(app()))->panel(Panel::make());
    expect((string) $configuredPanel->getFavicon())->toContain('favicon.svg');
});

test('saat APP_SHOW_OFFICIAL_LOGO=false beranda, header, footer, /penafian, dan /admin/login tidak memuat jasa-raharja-logo atau kantor-pusat dan tidak ada tag img rusak', function (): void {
    withIsolatedBrandAssets(true, function (): void {
        config([
            'branding.show_official_logo' => false,
            'branding.logo_path' => 'images/merek/jasa-raharja-logo.png',
        ]);

        expect(Branding::photo('kantor-pusat-papan-nama'))->toBeNull();

        foreach (['/', '/penafian', '/admin/login'] as $uri) {
            $html = (string) $this->get($uri)->assertOk()->getContent();

            expect($html)->not->toContain('jasa-raharja-logo')
                ->and($html)->not->toContain('kantor-pusat')
                ->and($html)->not->toContain('jasa-raharja-emblem')
                ->and(preg_match('/<img\b/i', $html))->toBe(0);
        }

        $homeHtml = (string) $this->get('/')->assertOk()->getContent();
        expect($homeHtml)->toContain('data-branding-placeholder="header"')
            ->and($homeHtml)->toContain('data-branding-placeholder="footer"')
            ->and($homeHtml)->toContain('Ilustrasi pendampingan layanan kantor cabang (prototipe penelitian)');
    });
});

test('saat APP_SHOW_OFFICIAL_LOGO=true dengan berkas sementara tersedia logo dan foto Kantor Pusat tampil dengan atribut dan teks penafian yang benar', function (): void {
    withIsolatedBrandAssets(true, function (): void {
        config([
            'branding.show_official_logo' => true,
            'branding.logo_path' => 'images/merek/jasa-raharja-logo.png',
        ]);

        $photo = Branding::photo('kantor-pusat-papan-nama');
        expect($photo)->toBeArray()
            ->and($photo['url'])->toContain('images/merek/foto/kantor-pusat-papan-nama-400.webp')
            ->and($photo['srcset'])->toContain('kantor-pusat-papan-nama-400.webp 400w')
            ->and($photo['srcset'])->toContain('kantor-pusat-papan-nama-800.webp 800w');

        $homeHtml = (string) $this->get('/')->assertOk()->getContent();
        expect($homeHtml)->toContain('images/merek/jasa-raharja-logo.png')
            ->and($homeHtml)->toContain('alt="Logo objek penelitian"')
            ->and($homeHtml)->toContain('Prototipe penelitian, bukan situs resmi PT Jasa Raharja')
            ->and($homeHtml)->toContain('Tentang portal ini')
            ->and($homeHtml)->toContain('/penafian')
            ->and($homeHtml)->toContain('/kanal-resmi')
            ->and($homeHtml)->toContain('<link rel="icon" href="/favicon.svg" type="image/svg+xml">')
            ->and($homeHtml)->toContain('kantor-pusat-papan-nama-400.webp 400w')
            ->and($homeHtml)->toContain('kantor-pusat-papan-nama-800.webp 800w')
            ->and($homeHtml)->toContain('alt="Papan nama dan gedung Kantor Pusat Jasa Raharja"')
            ->and($homeHtml)->toContain('width="236"')
            ->and($homeHtml)->toContain('height="138"')
            ->and($homeHtml)->toContain('loading="lazy"')
            ->and($homeHtml)->toContain('object-cover')
            ->and($homeHtml)->toContain('Foto: Kantor Pusat (bukan kantor cabang)')
            ->and($homeHtml)->toContain('Logo: objek penelitian');

        $configuredPanel = (new AdminPanelProvider(app()))->panel(Panel::make());
        expect((string) $configuredPanel->getFavicon())->toContain('favicon.svg')
            ->and((string) $configuredPanel->getFavicon())->not->toContain('jasa-raharja-logo');

        $adminLoginHtml = (string) $this->get('/admin/login')->assertOk()->getContent();
        expect($adminLoginHtml)->toContain('images/merek/jasa-raharja-logo.png')
            ->and($adminLoginHtml)->toContain('data-branding-logo-container="admin-login"')
            ->and($adminLoginHtml)->toContain('alt="Logo objek penelitian"')
            ->and($adminLoginHtml)->toContain('height: 40px')
            ->and($adminLoginHtml)->not->toContain('<html lang="id" class="dark">');

        $adminBrandHtml = view('filament.hooks.admin-brand-logo')->render();
        expect($adminBrandHtml)->toContain('data-branding-logo-container="admin"')
            ->and($adminBrandHtml)->toContain('height: 34px')
            ->and($adminBrandHtml)->toContain('images/merek/jasa-raharja-logo.png');

        $disclaimerHtml = (string) $this->get('/penafian')->assertOk()->getContent();
        expect($disclaimerHtml)->toContain('atas izin untuk keperluan penelitian akademik (tugas akhir)')
            ->and($disclaimerHtml)->toContain('bukan situs resmi PT Jasa Raharja')
            ->and($disclaimerHtml)->toContain('(Data Fiktif)')
            ->and($disclaimerHtml)->toContain('bukan data resmi');
    });
});

test('panel admin menonaktifkan mode gelap dan fallback inisial netral dirender saat APP_SHOW_OFFICIAL_LOGO=false', function (): void {
    config(['branding.show_official_logo' => false]);

    $configuredPanel = (new AdminPanelProvider(app()))->panel(Panel::make());
    expect($configuredPanel->hasDarkMode())->toBeFalse();

    $adminBrandHtml = view('filament.hooks.admin-brand-logo')->render();
    expect($adminBrandHtml)->toContain('data-branding-placeholder="admin-topbar"')
        ->and($adminBrandHtml)->toContain('JR')
        ->and($adminBrandHtml)->not->toContain('jasa-raharja-logo');

    $loginHtml = (string) $this->get('/admin/login')->assertOk()->getContent();
    expect($loginHtml)->toContain('data-branding-placeholder="admin-login-header"')
        ->and($loginHtml)->not->toContain('class="fi dark');
});

test('saat APP_SHOW_OFFICIAL_LOGO=true tetapi berkas fisik tidak ada sistem menampilkan fallback netral tanpa tag img rusak', function (): void {
    withIsolatedBrandAssets(false, function (): void {
        config([
            'branding.show_official_logo' => true,
            'branding.logo_path' => 'images/merek/jasa-raharja-logo.png',
        ]);

        expect(Branding::photo('kantor-pusat-papan-nama'))->toBeNull();

        foreach (['/', '/penafian', '/admin/login'] as $uri) {
            $html = (string) $this->get($uri)->assertOk()->getContent();

            expect($html)->not->toContain('jasa-raharja-logo')
                ->and($html)->not->toContain('kantor-pusat')
                ->and(preg_match('/<img\b/i', $html))->toBe(0);
        }

        $homeHtml = (string) $this->get('/')->assertOk()->getContent();
        expect($homeHtml)->toContain('data-branding-placeholder="header"')
            ->and($homeHtml)->toContain('data-branding-placeholder="footer"')
            ->and($homeHtml)->toContain('Ilustrasi pendampingan layanan kantor cabang (prototipe penelitian)');
    });
});
