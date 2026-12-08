<?php

use App\Models\Setting;
use Database\Seeders\BenefitRuleSeeder;
use Database\Seeders\ClaimRuleSeeder;
use Database\Seeders\ClaimScenarioSeeder;
use Database\Seeders\DocumentSeeder;
use Database\Seeders\FaqSeeder;
use Database\Seeders\PostSeeder;
use Database\Seeders\RegulationSeeder;
use Database\Seeders\ScenarioMatrixSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(SettingSeeder::class);
});

test('semua rute publik merender header dan footer baru tanpa banner prototipe kuning atas', function () {
    $this->seed([
        RegulationSeeder::class,
        BenefitRuleSeeder::class,
        ClaimRuleSeeder::class,
        ClaimScenarioSeeder::class,
        DocumentSeeder::class,
        ScenarioMatrixSeeder::class,
        FaqSeeder::class,
        PostSeeder::class,
    ]);

    $routes = [
        '/',
        '/kantor',
        '/panduan-santunan',
        '/konsultasi',
        '/konsultasi/lacak',
        '/dasar-hukum',
        '/faq',
        '/berita',
        '/kanal-resmi',
        '/privasi',
        '/penafian',
    ];

    foreach ($routes as $uri) {
        $response = $this->get($uri);

        $response->assertStatus(200);
        $response->assertSee('Lompat ke konten utama');
        $response->assertSee('Portal Informasi Kantor Cabang');
        $response->assertSee('Prototipe penelitian, bukan situs resmi PT Jasa Raharja');
        $response->assertSee('Tentang portal ini');
        $response->assertSee('prototipe penelitian (karya akademik)');
        $response->assertSee('Kanal resmi PT Jasa Raharja (Persero)');
        $response->assertSee('aria-controls="mobile-menu"', false);
        $response->assertDontSee('Pemberitahuan Prototipe Penelitian');
    }
});

test('atribut aria-current page aktif tepat pada rute menu navigasi yang sedang dibuka', function () {
    $routeMap = [
        '/kantor' => 'Kantor Cabang',
        '/panduan-santunan' => 'Panduan Santunan',
        '/konsultasi' => 'Layanan Konsultasi',
        '/dasar-hukum' => 'Dasar Hukum',
        '/faq' => 'FAQ',
        '/konsultasi/lacak' => 'Lacak Tiket',
    ];

    foreach ($routeMap as $uri => $expectedActiveLabel) {
        $html = $this->get($uri)->assertStatus(200)->getContent();

        expect($html)->toBeString();

        $dom = new DOMDocument;
        @$dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);
        $xpath = new DOMXPath($dom);

        $activeDesktopLinks = $xpath->query('//nav[@aria-label="Navigasi Utama"]//a[@aria-current="page"]');
        expect($activeDesktopLinks)->not->toBeFalse();
        expect($activeDesktopLinks->length)->toBe(1, "Desktop aria-current gagal di {$uri}");
        expect(trim((string) $activeDesktopLinks->item(0)?->textContent))->toBe($expectedActiveLabel);

        $activeMobileLinks = $xpath->query('//nav[@id="mobile-menu"]//a[@aria-current="page"]');
        expect($activeMobileLinks)->not->toBeFalse();
        expect($activeMobileLinks->length)->toBe(1, "Mobile aria-current gagal di {$uri}");
        expect(trim((string) $activeMobileLinks->item(0)?->textContent))->toBe($expectedActiveLabel);
    }
});

test('subjudul header mengikuti konfigurasi config branding subtitle', function () {
    config(['branding.subtitle' => 'Subjudul Uji Konfigurasi Branding']);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Subjudul Uji Konfigurasi Branding');
    $response->assertDontSee('Prototipe penelitian, bukan situs resmi PT Jasa Raharja');
});

test('menu mobile memuat atribut aksesibilitas keyboard dan handler Escape pengembali fokus', function () {
    $response = $this->get('/berita');

    $response->assertStatus(200);
    $response->assertSee('data-mobile-menu-toggle', false);
    $response->assertSee('aria-expanded="false"', false);
    $response->assertSee('aria-controls="mobile-menu"', false);
    $response->assertSee('id="mobile-menu"', false);
    $response->assertSee('min-h-11 min-w-11', false);

    $jsContent = File::get(resource_path('js/app.js'));
    expect($jsContent)->toContain("event.key === 'Escape'");
    expect($jsContent)->toContain('aria-expanded');
    expect($jsContent)->toContain('toggleButton.focus()');
});

test('footer bebas NIM dan data pribadi serta memformat tanggal sumber memakai Asia Jakarta', function () {
    Setting::query()->updateOrCreate(
        ['key' => 'official_head_office_address'],
        [
            'value' => [
                'value' => 'Jl. H. R. Rasuna Said Kav. C-2, Kuningan, Jakarta 12920',
                'source_url' => 'https://www.jasaraharja.co.id/id',
                'fetched_at' => '2026-11-19T18:30:00Z',
            ],
        ]
    );

    $html = $this->get('/berita')->assertStatus(200)->getContent();
    expect($html)->toBeString();

    preg_match('/<footer\b[^>]*>.*?<\/footer>/si', (string) $html, $matches);
    $footerHtml = $matches[0] ?? '';

    expect($footerHtml)->not->toBe('');
    expect($footerHtml)->toContain('Tentang portal ini');
    expect($footerHtml)->toContain('prototipe penelitian (karya akademik)');
    expect($footerHtml)->toContain('Kanal resmi PT Jasa Raharja (Persero)');
    expect($footerHtml)->toContain('20 November 2026');
    expect($footerHtml)->not->toContain('independen');
    expect($footerHtml)->not->toContain('062440833380');
    expect($footerHtml)->not->toContain('Ghali Rahmat Ben Bela');
    expect($footerHtml)->not->toContain('Politeknik Negeri Sriwijaya');
});

test('kendali logo resmi dan klausul objek penelitian mematuhi APP_SHOW_OFFICIAL_LOGO dan fallback placeholder', function () {
    // 1. Default false -> placeholder tampil, klausul tidak tampil
    config(['branding.show_official_logo' => false]);

    $this->get('/')
        ->assertStatus(200)
        ->assertSee('data-branding-placeholder="header"', false)
        ->assertSee('data-branding-placeholder="footer"', false)
        ->assertDontSee('Logo: objek penelitian');

    // 2. True tetapi berkas tidak ada -> fallback placeholder, klausul tidak tampil
    config([
        'branding.show_official_logo' => true,
        'branding.logo_path' => 'images/merek/berkas-tidak-ada-uji.svg',
    ]);

    $this->get('/')
        ->assertStatus(200)
        ->assertSee('data-branding-placeholder="header"', false)
        ->assertSee('data-branding-placeholder="footer"', false)
        ->assertDontSee('Logo: objek penelitian');

    // 3. True dan berkas sementara tersedia -> img logo tampil & klausul tampil
    $tempRelativePath = 'images/merek/pest-temp-logo-test.svg';
    $tempAbsolutePath = public_path($tempRelativePath);
    File::ensureDirectoryExists(dirname($tempAbsolutePath));
    File::put($tempAbsolutePath, '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>');

    try {
        config([
            'branding.show_official_logo' => true,
            'branding.logo_path' => $tempRelativePath,
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee($tempRelativePath)
            ->assertSee('Logo: objek penelitian')
            ->assertDontSee('data-branding-placeholder="header"', false)
            ->assertDontSee('data-branding-placeholder="footer"', false);
    } finally {
        File::delete($tempAbsolutePath);
    }
});

test('data kanal resmi footer di-cache, hanya merender kontak terisi, dan ter-invalidasi otomatis saat setting berubah', function () {
    Setting::query()->whereIn('key', ['official_call_center', 'official_sms_whatsapp'])->delete();
    Setting::clearFooterOfficialChannelsCache();

    // Kunjungan awal (keadaan kontak kosong): alamat & website seeded tampil; Contact Center & SMS/WA tidak tampil
    $this->get('/berita')
        ->assertStatus(200)
        ->assertSee('Jl. H. R. Rasuna Said Kav. C-2, Kuningan, Jakarta 12920')
        ->assertSee('www.jasaraharja.co.id')
        ->assertDontSee('Contact Center:')
        ->assertDontSee('SMS/WA:');

    expect(Cache::has(Setting::FOOTER_OFFICIAL_CHANNELS_CACHE_KEY))->toBeTrue();

    // Ubah alamat & tambahkan Contact Center + SMS/WA di database -> SettingObserver harus mengosongkan cache
    Setting::query()->updateOrCreate(
        ['key' => 'official_head_office_address'],
        [
            'value' => [
                'value' => 'Jl. Contoh Pembaruan Kantor Pusat No. 99, Jakarta',
                'source_url' => 'https://www.jasaraharja.co.id/id',
                'fetched_at' => '2026-11-30',
            ],
        ]
    );
    Setting::query()->updateOrCreate(
        ['key' => 'official_call_center'],
        ['value' => '1500020-UJI']
    );
    Setting::query()->updateOrCreate(
        ['key' => 'official_sms_whatsapp'],
        ['value' => '0812-0000-0000']
    );

    expect(Cache::has(Setting::FOOTER_OFFICIAL_CHANNELS_CACHE_KEY))->toBeFalse();

    $this->get('/berita')
        ->assertStatus(200)
        ->assertSee('Jl. Contoh Pembaruan Kantor Pusat No. 99, Jakarta')
        ->assertSee('Contact Center: 1500020-UJI')
        ->assertSee('SMS/WA: 0812-0000-0000')
        ->assertSee('30 November 2026');

    // Hapus Contact Center -> kembali tidak dirender
    Setting::query()->where('key', 'official_call_center')->first()?->delete();

    $this->get('/berita')
        ->assertStatus(200)
        ->assertDontSee('Contact Center:');
});

test('seeder settings bersifat idempoten dan tidak menimpa perubahan admin', function () {
    Setting::query()->where('key', 'official_head_office_address')->update([
        'value' => [
            'value' => 'Alamat Khusus Diubah Admin',
            'source_url' => 'https://www.jasaraharja.co.id/id',
            'fetched_at' => '2026-11-30',
        ],
    ]);

    Setting::query()->where('key', 'official_website_url')->delete();

    $this->seed(SettingSeeder::class);

    $address = Setting::getValue('official_head_office_address');
    $website = Setting::getValue('official_website_url');

    expect($address)->toBeArray();
    expect($address['value'])->toBe('Alamat Khusus Diubah Admin');
    expect($website)->toBeArray();
    expect($website['value'])->toBe('https://www.jasaraharja.co.id/id');
});

test('layouts app, header, dan footer bebas teks hukum, kontak hardcode, dan NIM', function () {
    $targetFiles = [
        resource_path('views/layouts/app.blade.php'),
        resource_path('views/components/header.blade.php'),
        resource_path('views/components/footer.blade.php'),
    ];

    $forbiddenPatterns = [
        '/UU\s*(No\.?)?\s*3[34]/i',
        '/PMK\s*(No\.?)?\s*1[56]/i',
        '/PP\s*(No\.?)?\s*1[78]/i',
        '/Rp\s?50\.000\.000/i',
        '/Rp\s?20\.000\.000/i',
        '/1500020/',
        '/0812[\-\s]?10[\-\s]?500/',
        '/Rasuna\s+Said/i',
        '/jasaraharja\.co\.id/i',
        '/062440833380/',
        '/Ghali\s+Rahmat\s+Ben\s+Bela/i',
        '/\bBerhak\b/i',
    ];

    foreach ($targetFiles as $filePath) {
        $contents = File::get($filePath);

        foreach ($forbiddenPatterns as $pattern) {
            expect(preg_match($pattern, $contents))
                ->toBe(0, "Pola terlarang {$pattern} ditemukan di {$filePath}");
        }
    }
});
