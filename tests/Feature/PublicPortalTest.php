<?php

use App\Livewire\ClaimGuideWizard;
use App\Livewire\OfficeDirectory;
use App\Models\Office;
use App\Models\Post;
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
        ->assertSee('Pasal 4 ayat (1) UU No. 34 Tahun 1964 jo. Pasal 13 PP No. 18 Tahun 1965')
        ->assertDontSee('Berdasarkan Pasal 10 UU No. 34 Tahun 1964')
        ->assertSee('Ringkasan panduan belum dapat ditentukan');
});

test('halaman cetak panduan A4 sesuai Figma 06c dapat diakses untuk semua tipe perlindungan', function () {
    $resRoad = $this->get('/panduan-santunan/cetak?scenario=luka&coverageType=road_traffic');
    $resRoad->assertStatus(200);
    $resRoad->assertSee('Panduan persyaratan');
    $resRoad->assertSee('Simulasi riset akademis');
    $resRoad->assertSee('Sedang diverifikasi terhadap sumber resmi (JDIH)');
    $resRoad->assertSee('Maksimal 6 bulan sejak tanggal kecelakaan');
    $resRoad->assertSee('Rp20.000.000');
    $resRoad->assertSee('Berkas yang perlu Anda bawa');
    $resRoad->assertSee('Pemohon / keluarga');
    $resRoad->assertSee('Petugas verifikasi kantor cabang');

    $resAir = $this->get('/panduan-santunan/cetak?scenario=luka&coverageType=public_transport&transportMode=air');
    $resAir->assertStatus(200);
    $resAir->assertSee('UU No. 33 Tahun 1964');
    $resAir->assertSee('Rp25.000.000');

    $resUnknown = $this->get('/panduan-santunan/cetak?scenario=meninggal&coverageType=unknown');
    $resUnknown->assertStatus(200);
    $resUnknown->assertSee('UU No. 33 &amp; UU No. 34 Tahun 1964', false);
});

test('halaman dasar hukum, faq, berita, kanal resmi, privasi, dan penafian dapat diakses', function () {
    // 1. Dasar Hukum
    $resRegulations = $this->get('/dasar-hukum');
    $resRegulations->assertStatus(200);
    $resRegulations->assertSee('Dasar Hukum');
    $resRegulations->assertSee('Besaran Santunan Resmi');

    // 2. FAQ
    $resFaq = $this->get('/faq');
    $resFaq->assertStatus(200);
    $resFaq->assertSee('Tanya Jawab Layanan');

    // 3. Berita
    $resNews = $this->get('/berita');
    $resNews->assertStatus(200);
    $resNews->assertSee('Berita');
    $resNews->assertSee('Himbauan Keselamatan');

    $post = Post::query()->first();
    expect($post)->not->toBeNull();

    $resNewsDetail = $this->get('/berita/'.$post->slug);
    $resNewsDetail->assertStatus(200);
    $resNewsDetail->assertSee($post->title);

    // 4. Kanal Resmi
    $resChannels = $this->get('/kanal-resmi');
    $resChannels->assertStatus(200);
    $resChannels->assertSee('Direktori Kanal Komunikasi Resmi PT Jasa Raharja');

    // 5. Privasi
    $resPrivacy = $this->get('/privasi');
    $resPrivacy->assertStatus(200);
    $resPrivacy->assertSee('Kebijakan Privasi');
    $resPrivacy->assertSee('UU PDP');
    $resPrivacy->assertSee('Nomor 27 Tahun 2022');

    // 6. Penafian
    $resDisclaimer = $this->get('/penafian');
    $resDisclaimer->assertStatus(200);
    $resDisclaimer->assertSee('Penafian Akademik');
    $resDisclaimer->assertSee('Ghali Rahmat Ben Bela');
    $resDisclaimer->assertSee('062440833380');
    $resDisclaimer->assertSee('Politeknik Negeri Sriwijaya');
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
