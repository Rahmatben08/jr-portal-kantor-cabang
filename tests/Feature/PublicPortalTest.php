<?php

use App\Livewire\ClaimGuideWizard;
use App\Livewire\OfficeDirectory;
use App\Models\BenefitRule;
use App\Models\ClaimRule;
use App\Models\Office;
use App\Models\Post;
use App\Models\Regulation;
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
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed([
        RegulationSeeder::class,
        BenefitRuleSeeder::class,
        ClaimRuleSeeder::class,
        ClaimScenarioSeeder::class,
        DocumentSeeder::class,
        ScenarioMatrixSeeder::class,
        FaqSeeder::class,
        SettingSeeder::class,
        PostSeeder::class,
    ]);

    // Buat kantor uji
    Office::query()->create([
        'name' => 'Kantor Cabang Sumatera Selatan',
        'slug' => 'kantor-cabang-sumatera-selatan',
        'type' => 'branch',
        'address' => 'Jl. Kapten A. Rivai No. 18, Palembang (contoh)',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'postal_code' => '30129',
        'phone' => '(0711) 311342 (contoh)',
        'latitude' => -2.978120,
        'longitude' => 104.756380,
        'hours_source' => 'official',
        'is_active' => true,
    ]);

    Office::query()->create([
        'name' => 'Kantor Perwakilan Nonaktif',
        'slug' => 'kantor-perwakilan-nonaktif',
        'type' => 'service_post',
        'address' => 'Jl. Nonaktif No. 1 (contoh)',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'unknown',
        'is_active' => false,
    ]);
});

test('beranda publik dapat diakses dan menampilkan konten esensial sesuai Figma 01-Beranda', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Panduan informasi kantor cabang');
    $response->assertSee('Temukan kantor cabang terdekat');
    $response->assertSee('Sebagai panduan awal, bukan persetujuan klaim');
    $response->assertSee('Siapkan pengajuan santunan');
    $response->assertSee('Ada yang ingin ditanyakan?');
    $response->assertSee('Anda tidak perlu menghadapi proses ini sendiri');
});

test('direktori kantor dapat diakses dan komponen livewire berfungsi sesuai Figma 02 & 02b', function () {
    $response = $this->get('/kantor');
    $response->assertStatus(200);
    $response->assertSee('Temukan kantor Jasa Raharja terdekat');
    $response->assertSee('Lihat profil');

    Livewire::test(OfficeDirectory::class)
        ->assertSee('Kantor Cabang Sumatera Selatan')
        ->assertSee('Belum dikonfirmasi')
        ->set('keyword', 'Rivai')
        ->assertSee('Kantor Cabang Sumatera Selatan')
        ->set('keyword', 'TidakAdaDiManaMana')
        ->assertSee('Kantor cabang belum ditemukan')
        ->assertSee('Ulangi pencarian')
        ->call('resetFilters')
        ->assertSee('Kantor Cabang Sumatera Selatan');
});

test('detail kantor aktif (dengan dan tanpa jam layanan) dapat dibuka dan kantor nonaktif mengembalikan 404', function () {
    $response = $this->get('/kantor/kantor-cabang-sumatera-selatan');
    $response->assertStatus(200);
    $response->assertSee('Kantor Cabang Sumatera Selatan');
    $response->assertSee('Kontak dan lokasi');
    $response->assertSee('Alamat');
    $response->assertSee('Konsultasi di kantor ini');
    // Belum ada baris office_hours -> tampilkan state 03b tanpa menebak jam buka/tutup
    $response->assertSee('Jam layanan sedang diperbarui.');

    // Tambah jam layanan terkonfirmasi -> tampilkan state 03 lengkap (Senin-Minggu)
    $office = Office::query()->where('slug', 'kantor-cabang-sumatera-selatan')->firstOrFail();
    $office->hours()->create([
        'day_of_week' => 1,
        'open_time' => '08:00:00',
        'close_time' => '15:30:00',
        'is_closed' => false,
    ]);

    $responseWithHours = $this->get('/kantor/kantor-cabang-sumatera-selatan');
    $responseWithHours->assertStatus(200);
    $responseWithHours->assertSee('Jam layanan tatap muka');
    $responseWithHours->assertSee('08:00–15:30 WIB');
    $responseWithHours->assertSee('Buka');

    // Kantor nonaktif harus 404
    $responseInactive = $this->get('/kantor/kantor-perwakilan-nonaktif');
    $responseInactive->assertStatus(404);

    // Slug tidak ada harus 404
    $responseNotFound = $this->get('/kantor/slug-yang-pasti-tidak-ada');
    $responseNotFound->assertStatus(404);
});

test('panduan wizard santunan dapat diakses dan berganti langkah sesuai Figma 04, 05, 06, dan 06b', function () {
    $response = $this->get('/panduan-santunan');
    $response->assertStatus(200);
    $response->assertSee('Siapkan dokumen santunan Anda');
    $response->assertSee('Bagaimana kondisi korban setelah kecelakaan?');

    // Saat batas waktu (claim_rules) masih needs_verification=true (Tahap 5a), lencana sedang diverifikasi tampil
    Livewire::test(ClaimGuideWizard::class)
        ->assertSee('Bagaimana kondisi korban setelah kecelakaan?')
        ->call('chooseScenario', 'luka')
        ->call('proceedToStep2')
        ->assertSee('Kecelakaan seperti apa yang terjadi?')
        ->call('chooseCoverage', 'road_traffic')
        ->call('proceedToStep3')
        ->assertSee('Hasil analisis santunan kecelakaan lalu lintas')
        ->assertSee('Panduan awal, bukan keputusan klaim')
        ->assertSee('Sedang diverifikasi terhadap sumber resmi (JDIH)')
        ->assertSee('Rp 20.000.000')
        ->assertSee('6 bulan sejak kejadian')
        ->assertSee('Mari siapkan dokumen berikut')
        ->assertDontSee('Berhak')
        ->call('selectCoverage', 'unknown')
        ->assertSee('Mari kenali situasi kecelakaan Anda')
        ->assertSee('Pasal 4 ayat (1) UU No. 34 Tahun 1964 beserta penjelasannya jo. Pasal 10 ayat (1) PP No. 18 Tahun 1965')
        ->assertDontSee('Pasal 13 PP No. 18 Tahun 1965')
        ->assertDontSee('Berdasarkan Pasal 10 UU No. 34 Tahun 1964')
        ->assertSee('Ringkasan panduan belum dapat ditentukan');

    // Jika semua aturan pada jalur ini terverifikasi, lencana Terverifikasi + tanggal tampil
    ClaimRule::query()->where('code', 'EXPIRATION_LIMIT_ROAD')->update([
        'needs_verification' => false,
        'verified_at' => '2026-12-20 00:00:00',
    ]);

    Livewire::test(ClaimGuideWizard::class)
        ->call('chooseScenario', 'luka')
        ->call('proceedToStep2')
        ->call('chooseCoverage', 'road_traffic')
        ->call('proceedToStep3')
        ->assertDontSee('Sedang diverifikasi terhadap sumber resmi (JDIH)')
        ->assertSee('Terverifikasi terhadap sumber resmi JDIH (20 Des 2026)');

    // Jika salah satu aturan ditandai perlu verifikasi ulang, lencana JDIH wajib tampil
    BenefitRule::query()->where('code', 'MEDICAL_ROAD')->update(['needs_verification' => true]);

    Livewire::test(ClaimGuideWizard::class)
        ->call('chooseScenario', 'luka')
        ->call('proceedToStep2')
        ->call('chooseCoverage', 'road_traffic')
        ->call('proceedToStep3')
        ->assertSee('Sedang diverifikasi terhadap sumber resmi (JDIH)');
});

test('halaman cetak panduan A4 sesuai Figma 06c dapat diakses untuk semua tipe perlindungan', function () {
    ClaimRule::query()->where('code', 'EXPIRATION_LIMIT_ROAD')->update([
        'needs_verification' => false,
        'verified_at' => '2026-12-20 00:00:00',
    ]);

    $resRoad = $this->get('/panduan-santunan/cetak?scenario=luka&coverageType=road_traffic');
    $resRoad->assertStatus(200);
    $resRoad->assertSee('Panduan persyaratan');
    $resRoad->assertSee('Simulasi riset akademis');
    $resRoad->assertDontSee('Sedang diverifikasi terhadap sumber resmi (JDIH)');
    $resRoad->assertSee('Terverifikasi terhadap sumber resmi JDIH (20 Des 2026)');
    $resRoad->assertSee('Maksimal 6 bulan sejak tanggal kecelakaan');
    $resRoad->assertSee('Rp20.000.000');
    $resRoad->assertSee('Berkas yang perlu Anda bawa');
    $resRoad->assertSee('Pemohon / keluarga');
    $resRoad->assertSee('Petugas verifikasi kantor cabang');

    // Saat aturan belum terverifikasi, lencana verifikasi JDIH tampil di lembar cetak
    BenefitRule::query()->where('code', 'MEDICAL_ROAD')->update(['needs_verification' => true]);
    $this->get('/panduan-santunan/cetak?scenario=luka&coverageType=road_traffic')
        ->assertStatus(200)
        ->assertSee('Sedang diverifikasi terhadap sumber resmi (JDIH)');
    BenefitRule::query()->where('code', 'MEDICAL_ROAD')->update(['needs_verification' => false]);

    $resAir = $this->get('/panduan-santunan/cetak?scenario=luka&coverageType=public_transport&transportMode=air');
    $resAir->assertStatus(200);
    $resAir->assertSee('UU No. 33 Tahun 1964');
    $resAir->assertSee('Rp25.000.000');

    $resUnknown = $this->get('/panduan-santunan/cetak?scenario=meninggal&coverageType=unknown');
    $resUnknown->assertStatus(200);
    $resUnknown->assertSee('UU No. 33 &amp; UU No. 34 Tahun 1964', false);
});

test('halaman dasar hukum, faq, berita, kanal resmi, privasi, dan penafian dapat diakses sesuai Figma 07a–07g', function () {
    Setting::clearFooterOfficialChannelsCache();

    // 1. Dasar Hukum (07a): saat batas waktu (claim_rules) needs_verification=true, lencana sedang diverifikasi tampil
    $resRegulations = $this->get('/dasar-hukum');
    $resRegulations->assertStatus(200);
    $resRegulations->assertSee('Dasar hukum layanan Jasa Raharja');
    $resRegulations->assertSee('Panduan awal, bukan keputusan klaim');
    $resRegulations->assertSee('UU No. 33 Tahun 1964');
    $resRegulations->assertSee('UU No. 34 Tahun 1964');
    $resRegulations->assertSee('Rp50.000.000');
    $resRegulations->assertSee('Rp20.000.000');
    $resRegulations->assertSee('Berkas santunan diajukan paling lambat 6 bulan setelah kecelakaan');
    $resRegulations->assertSee('Sedang diverifikasi ke sumber resmi (JDIH)');

    // Saat seluruh claim_rules terverifikasi, lencana Terverifikasi + tanggal tampil
    ClaimRule::query()->update(['needs_verification' => false, 'verified_at' => '2026-12-20 00:00:00']);
    $this->get('/dasar-hukum')
        ->assertStatus(200)
        ->assertDontSee('Sedang diverifikasi ke sumber resmi (JDIH)')
        ->assertSee('Terverifikasi terhadap sumber resmi JDIH (20 Des 2026)');

    // 2. FAQ (07b) + filter kategori + lencana kondisional saat ada aturan belum terverifikasi
    $resFaq = $this->get('/faq');
    $resFaq->assertStatus(200);
    $resFaq->assertSee('Tanya Jawab yang Sering Diajukan (FAQ)');
    $resFaq->assertSee('Semua Kategori');
    $resFaq->assertDontSee('Sedang diverifikasi terhadap sumber resmi (JDIH)');

    Regulation::query()->where('code', 'PMK-16-2017')->update(['needs_verification' => true]);
    $this->get('/faq')->assertStatus(200)->assertSee('Sedang diverifikasi terhadap sumber resmi (JDIH)');
    $this->get('/dasar-hukum')->assertStatus(200)->assertSee('Sedang diverifikasi ke sumber resmi (JDIH)');
    Regulation::query()->where('code', 'PMK-16-2017')->update(['needs_verification' => false]);

    $resFaqFiltered = $this->get('/faq?kategori=batas_waktu');
    $resFaqFiltered->assertStatus(200);
    $resFaqFiltered->assertSee('kedaluwarsa');

    // 3. Berita (07c) & Detail Berita (07d)
    $resNews = $this->get('/berita');
    $resNews->assertStatus(200);
    $resNews->assertSee('Kabar &amp; Edukasi Keselamatan', false);
    $resNews->assertSee('Berita utama');

    $post = Post::query()->first();
    expect($post)->not->toBeNull();

    $resNewsDetail = $this->get('/berita/'.$post->slug);
    $resNewsDetail->assertStatus(200);
    $resNewsDetail->assertSee($post->title);
    $resNewsDetail->assertSee('Kembali ke Daftar Berita');

    // 4. Kanal Resmi (07e) — keadaan kosong: website tampil, call center & SMS/WA kosong tidak di-hardcode
    Setting::query()->whereIn('key', ['official_call_center', 'official_sms_whatsapp'])->delete();
    Setting::clearFooterOfficialChannelsCache();

    $resChannels = $this->get('/kanal-resmi');
    $resChannels->assertStatus(200);
    $resChannels->assertSee('Kanal resmi PT Jasa Raharja (Persero)');
    $resChannels->assertSee('www.jasaraharja.co.id');
    $resChannels->assertDontSee('1500020');
    $resChannels->assertDontSee('081210500500');

    // 5. Privasi (07f) — redaksi akurat pasca Tahap C (peran dibatasi & akun admin wajib 2FA, tanpa klaim "autentikasi berlapis")
    $resPrivacy = $this->get('/privasi');
    $resPrivacy->assertStatus(200);
    $resPrivacy->assertSee('Kebijakan Privasi');
    $resPrivacy->assertSee('UU PDP');
    $resPrivacy->assertSee('UU No. 27 Tahun 2022');
    $resPrivacy->assertSee('Akses ke panel pengelolaan dibatasi sesuai peran, dan akun admin wajib menggunakan autentikasi dua faktor.');
    $resPrivacy->assertDontSee('autentikasi berlapis');

    // 6. Penafian (07g) — tanpa hardcode nomor call center saat setting kosong
    $resDisclaimer = $this->get('/penafian');
    $resDisclaimer->assertStatus(200);
    $resDisclaimer->assertSee('Penafian hukum &amp; akademik', false);
    $resDisclaimer->assertSee('Ghali Rahmat Ben Bela');
    $resDisclaimer->assertDontSee('062440833380');
    $resDisclaimer->assertSee('Politeknik Negeri Sriwijaya');
    $resDisclaimer->assertDontSee('1500020');
});

test('halaman kanal resmi dan penafian menangani setting kontak resmi berbentuk array bersumber tanpa galat', function () {
    Setting::query()->updateOrCreate(
        ['key' => 'official_call_center'],
        [
            'value' => [
                'value' => '1500020',
                'source_url' => 'https://www.jasaraharja.co.id/id',
                'fetched_at' => '2026-12-07',
            ],
        ]
    );
    Setting::query()->updateOrCreate(
        ['key' => 'official_sms_whatsapp'],
        [
            'value' => [
                'value' => '081210500500',
                'source_url' => 'https://www.jasaraharja.co.id/id',
                'fetched_at' => '2026-12-07',
            ],
        ]
    );
    Setting::clearFooterOfficialChannelsCache();

    $this->get('/kanal-resmi')
        ->assertStatus(200)
        ->assertSee('Contact Center 24 Jam')
        ->assertSee('1500020')
        ->assertSee('href="tel:1500020"', false)
        ->assertSee('Layanan SMS / WhatsApp')
        ->assertSee('081210500500');

    $this->get('/penafian')
        ->assertStatus(200)
        ->assertSee('1500020');
});

test('setelah SettingSeeder dijalankan kontak resmi tampil pada kanal resmi, penafian, footer, dan pelacak serta seeder tidak menimpa perubahan admin', function () {
    Setting::clearFooterOfficialChannelsCache();

    $this->get('/kanal-resmi')
        ->assertStatus(200)
        ->assertSee('1500020')
        ->assertSee('href="tel:1500020"', false)
        ->assertSee('081210500500');

    $this->get('/penafian')
        ->assertStatus(200)
        ->assertSee('1500020')
        ->assertSee('081210500500');

    $html = $this->get('/berita')->assertStatus(200)->getContent();
    preg_match('/<footer\b[^>]*>.*?<\/footer>/si', (string) $html, $matches);
    $footerHtml = $matches[0] ?? '';

    expect($footerHtml)
        ->toContain('Contact Center: 1500020')
        ->toContain('SMS/WA: 081210500500');

    $this->get('/konsultasi/lacak')
        ->assertStatus(200)
        ->assertSee('Hubungi Contact Center 1500020');

    // Simulasikan perubahan admin lalu jalankan SettingSeeder dua kali: nilai admin tidak boleh tertimpa
    Setting::query()->where('key', 'official_call_center')->update([
        'value' => [
            'value' => '1500999',
            'source_url' => 'https://jasaraharja.co.id/en',
            'fetched_at' => '2026-12-08',
        ],
    ]);
    Setting::query()->where('key', 'official_sms_whatsapp')->update([
        'value' => [
            'value' => '081299999999',
            'source_url' => 'https://jasaraharja.co.id/en',
            'fetched_at' => '2026-12-08',
        ],
    ]);

    $this->seed(SettingSeeder::class);
    $this->seed(SettingSeeder::class);
    Setting::clearFooterOfficialChannelsCache();

    $callCenter = Setting::getValue('official_call_center');
    $smsWhatsapp = Setting::getValue('official_sms_whatsapp');

    expect($callCenter)->toBeArray()
        ->and($callCenter['value'])->toBe('1500999')
        ->and($smsWhatsapp)->toBeArray()
        ->and($smsWhatsapp['value'])->toBe('081299999999');
});

test('halaman dasar hukum hanya merender tombol JDIH jika source_url tersedia dan tidak memakai domain fallback', function () {
    $pmk15 = Regulation::query()->where('code', 'PMK-15-2017')->firstOrFail();

    // Kasus dengan source_url: tombol merujuk ke source_url dari database, bukan fallback karangan
    $this->get('/dasar-hukum')
        ->assertStatus(200)
        ->assertSee('Lihat sumber resmi di JDIH')
        ->assertSee('href="'.$pmk15->source_url.'"', false)
        ->assertDontSee('https://jdih.jasaraharja.co.id');

    // Kasus tanpa source_url: tombol tidak dirender sama sekali (desktop maupun mobile)
    Regulation::query()->update(['source_url' => '']);

    $this->get('/dasar-hukum')
        ->assertStatus(200)
        ->assertDontSee('Lihat sumber resmi di JDIH')
        ->assertDontSee('https://jdih.jasaraharja.co.id');
});

test('robots txt dan sitemap xml merespons dengan benar sesuai sakelar indeks', function () {
    // Default APP_ALLOW_INDEXING=false
    config(['app.allow_indexing' => false]);

    $resRobots = $this->get('/robots.txt');
    $resRobots->assertStatus(200);
    $resRobots->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
    $resRobots->assertSee('Disallow: /');

    $resSitemap = $this->get('/sitemap.xml');
    $resSitemap->assertStatus(200);
    $resSitemap->assertHeader('Content-Type', 'application/xml');
    $resSitemap->assertSee('<urlset', false);
    $resSitemap->assertSee(url('/'));
    $resSitemap->assertSee(route('public.offices'));
    $resSitemap->assertSee('kantor-cabang-sumatera-selatan');

    // Saat APP_ALLOW_INDEXING=true
    config(['app.allow_indexing' => true]);

    $resRobotsTrue = $this->get('/robots.txt');
    $resRobotsTrue->assertStatus(200);
    $resRobotsTrue->assertSee('Allow: /');
    $resRobotsTrue->assertSee('Disallow: /admin');
    $resRobotsTrue->assertSee('Sitemap: '.url('/sitemap.xml'));
});

test('rute /robots.txt tidak tertutup berkas statis dan mengembalikan Disallow: / saat APP_ALLOW_INDEXING=false', function () {
    expect(is_file(public_path('robots.txt')))->toBeFalse();

    config(['app.allow_indexing' => false]);

    $response = $this->get('/robots.txt');
    $response->assertStatus(200);
    $response->assertSee('Disallow: /');
});
