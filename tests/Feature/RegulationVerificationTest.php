<?php

use App\Livewire\ClaimGuideWizard;
use App\Models\BenefitRule;
use App\Models\ClaimRule;
use App\Models\Regulation;
use Database\Seeders\BenefitRuleSeeder;
use Database\Seeders\ClaimRuleSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RegulationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('lencana terverifikasi menampilkan label JDIH Kemenkeu dan JDIH BPK sesuai host source_url serta rujukan pasal batas waktu', function () {
    $this->seed(DatabaseSeeder::class);

    // 1. Kondisi terverifikasi default: memuat kedua sumber (JDIH Kemenkeu dari PMK & JDIH BPK dari PP/UU)
    $this->get('/dasar-hukum')
        ->assertOk()
        ->assertSee('Terverifikasi terhadap sumber resmi JDIH Kemenkeu &amp; JDIH BPK (20 Des 2026)', false)
        ->assertDontSee('CLAIM_SUBMISSION_EXPIRY')
        ->assertDontSee('dalam waktu 3 (tiga) bulan setelah tanggal penetapan');

    Livewire::test(ClaimGuideWizard::class)
        ->call('chooseScenario', 'luka')
        ->call('proceedToStep2')
        ->call('chooseCoverage', 'road_traffic')
        ->call('proceedToStep3')
        ->assertSee('Terverifikasi terhadap sumber resmi JDIH Kemenkeu &amp; JDIH BPK (20 Des 2026)', false)
        ->assertSee('PP No. 18 Tahun 1965 Pasal 18 ayat (1) huruf a');

    $this->get('/panduan-santunan/cetak?scenario=luka&coverageType=road_traffic')
        ->assertOk()
        ->assertSee('Terverifikasi terhadap sumber resmi JDIH Kemenkeu &amp; JDIH BPK (20 Des 2026)', false);

    // 2. Uji label tunggal JDIH Kemenkeu (bila seluruh aturan berasal dari jdih.kemenkeu.go.id)
    Regulation::query()->update(['source_url' => 'https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf']);
    $this->get('/dasar-hukum')
        ->assertOk()
        ->assertSee('Terverifikasi terhadap sumber resmi JDIH Kemenkeu (20 Des 2026)')
        ->assertDontSee('JDIH BPK');

    // 3. Uji label tunggal JDIH BPK (bila seluruh aturan berasal dari peraturan.bpk.go.id)
    Regulation::query()->update(['source_url' => 'https://peraturan.bpk.go.id/Download/61780/pp%20no%20018%20tahun%201965.pdf']);
    $this->get('/dasar-hukum')
        ->assertOk()
        ->assertSee('Terverifikasi terhadap sumber resmi JDIH BPK (20 Des 2026)')
        ->assertDontSee('JDIH Kemenkeu');

    // 4. Uji status needs_verification=true menampilkan sedang diverifikasi
    ClaimRule::query()->where('code', 'EXPIRATION_LIMIT_ROAD')->update(['needs_verification' => true]);

    $this->get('/dasar-hukum')
        ->assertOk()
        ->assertSee('Sedang diverifikasi ke sumber resmi (JDIH)');

    Livewire::test(ClaimGuideWizard::class)
        ->call('chooseScenario', 'luka')
        ->call('proceedToStep2')
        ->call('chooseCoverage', 'road_traffic')
        ->call('proceedToStep3')
        ->assertSee('Sedang diverifikasi terhadap sumber resmi (JDIH)');

    $this->get('/panduan-santunan/cetak?scenario=luka&coverageType=road_traffic')
        ->assertOk()
        ->assertSee('Sedang diverifikasi terhadap sumber resmi (JDIH)');
});

test('seeder memperbarui baris lama regulasi, santunan, dan batas waktu ke versi terverifikasi 2026-12-20 tanpa request jaringan', function () {
    $this->seed(DatabaseSeeder::class);

    Regulation::query()->where('code', 'PP-18-1965')->update([
        'source_url' => 'https://peraturan.bpk.go.id/Details/71308/pp-no-18-tahun-1965',
        'verified_at' => '2026-12-14 00:00:00',
        'needs_verification' => false,
    ]);
    BenefitRule::query()->where('code', 'DEATH_ROAD')->update([
        'verified_at' => '2026-12-14 00:00:00',
        'needs_verification' => false,
    ]);
    ClaimRule::query()->where('code', 'EXPIRATION_LIMIT_ROAD')->update([
        'verified_at' => null,
        'needs_verification' => true,
    ]);

    $this->seed(RegulationSeeder::class);
    $this->seed(BenefitRuleSeeder::class);
    $this->seed(ClaimRuleSeeder::class);

    $pp18 = Regulation::query()->where('code', 'PP-18-1965')->firstOrFail();
    $deathRoad = BenefitRule::query()->where('code', 'DEATH_ROAD')->firstOrFail();
    $expRoad = ClaimRule::query()->where('code', 'EXPIRATION_LIMIT_ROAD')->firstOrFail();

    expect($pp18->source_url)->toBe('https://peraturan.bpk.go.id/Download/61780/pp%20no%20018%20tahun%201965.pdf')
        ->and($pp18->sourceLabel())->toBe('JDIH BPK')
        ->and($pp18->verified_at?->toDateString())->toBe('2026-12-20')
        ->and($deathRoad->verified_at?->toDateString())->toBe('2026-12-20')
        ->and($expRoad->verified_at?->toDateString())->toBe('2026-12-20')
        ->and($expRoad->needs_verification)->toBeFalse();
});
