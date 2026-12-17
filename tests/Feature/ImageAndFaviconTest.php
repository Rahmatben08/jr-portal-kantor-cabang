<?php

use App\Providers\Filament\AdminPanelProvider;
use Filament\Panel;
use Illuminate\Support\Facades\File;

test('halaman beranda dan panel admin memakai favicon netral favicon.svg', function (): void {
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

test('saat berkas foto beranda tidak ada HTML tidak memuat teks Slot foto dan tidak memuat tag img rusak', function (): void {
    config(['branding.show_official_logo' => false]);

    $existingHeroFiles = [];
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        $path = public_path("images/merek/beranda-tim-pelayanan.{$ext}");
        if (is_file($path)) {
            $existingHeroFiles[] = $path;
        }
    }

    expect($existingHeroFiles)->toBeEmpty();

    $html = (string) $this->get('/')
        ->assertOk()
        ->assertDontSee('Slot foto')
        ->assertDontSee('beranda-tim-pelayanan')
        ->getContent();

    expect(preg_match('/<img\b/i', $html))->toBe(0)
        ->and(strtolower($html))->not->toContain('slot foto')
        ->and($html)->toContain('aria-hidden="true"');
});

test('saat berkas foto beranda tersedia tag img memiliki atribut width 236 height 138 dan alt', function (): void {
    config(['branding.show_official_logo' => false]);

    $tempPath = public_path('images/merek/beranda-tim-pelayanan.png');
    File::ensureDirectoryExists(dirname($tempPath));
    File::put($tempPath, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='));

    try {
        $html = (string) $this->get('/')->assertOk()->getContent();

        expect($html)->toContain('beranda-tim-pelayanan.png')
            ->and($html)->toContain('alt="Dokumentasi tim pelayanan"')
            ->and($html)->toContain('width="236"')
            ->and($html)->toContain('height="138"');
    } finally {
        File::delete($tempPath);
    }
});

test('dengan APP_SHOW_OFFICIAL_LOGO=false tidak ada URL jasa-raharja-logo atau jasa-raharja-emblem di beranda dan /admin/login', function (): void {
    config(['branding.show_official_logo' => false]);

    foreach (['/', '/admin/login'] as $uri) {
        $html = (string) $this->get($uri)->assertOk()->getContent();

        expect($html)->not->toContain('jasa-raharja-logo')
            ->and($html)->not->toContain('jasa-raharja-emblem');
    }
});
