<?php

use App\Livewire\ClaimGuideWizard;
use App\Models\BenefitRule;
use App\Models\ClaimRule;
use App\Models\Regulation;
use Database\Seeders\BenefitRuleSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RegulationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('baris terverifikasi menampilkan Terverifikasi + tanggal + sumber di /dasar-hukum, wizard, dan cetak A4; needs_verification=true menampilkan sedang diverifikasi', function () {
    $this->seed(DatabaseSeeder::class);

    // 1. Kondisi Tahap 5a: claim_rules needs_verification=true -> sedang diverifikasi tampil di ketiga halaman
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

    // 2. Saat seluruh aturan pada jalur terkait terverifikasi, lencana Terverifikasi + tanggal + sumber JDIH tampil
    ClaimRule::query()->update([
        'needs_verification' => false,
        'verified_at' => '2026-12-20 00:00:00',
    ]);

    $this->get('/dasar-hukum')
        ->assertOk()
        ->assertSee('Terverifikasi terhadap sumber resmi JDIH (20 Des 2026)')
        ->assertSee('JDIH');

    Livewire::test(ClaimGuideWizard::class)
        ->call('chooseScenario', 'luka')
        ->call('proceedToStep2')
        ->call('chooseCoverage', 'road_traffic')
        ->call('proceedToStep3')
        ->assertSee('Terverifikasi terhadap sumber resmi JDIH (20 Des 2026)')
        ->assertSee('JDIH');

    $this->get('/panduan-santunan/cetak?scenario=luka&coverageType=road_traffic')
        ->assertOk()
        ->assertSee('Terverifikasi terhadap sumber resmi JDIH (20 Des 2026)')
        ->assertSee('JDIH');
});

test('RegulationSeeder dan BenefitRuleSeeder memperbarui baris lama (2026-12-14) dengan source_url dan verified_at baru (2026-12-20) secara idempoten', function () {
    $this->seed(DatabaseSeeder::class);

    // Simulasikan baris versi lama sebelum Tahap 5a
    Regulation::query()->where('code', 'PMK-15-2017')->update([
        'source_url' => 'https://jdih.kemenkeu.go.id/download/749aa018-9366-412f-9293-1b91eb0aafe1/15~PMK.010~2017Per.pdf',
        'verified_at' => '2026-12-14 00:00:00',
        'needs_verification' => false,
    ]);
    BenefitRule::query()->where('code', 'DEATH_ROAD')->update([
        'verified_at' => '2026-12-14 00:00:00',
        'needs_verification' => false,
    ]);

    $this->seed(RegulationSeeder::class);
    $this->seed(BenefitRuleSeeder::class);

    $pmk15 = Regulation::query()->where('code', 'PMK-15-2017')->firstOrFail();
    $deathRoad = BenefitRule::query()->where('code', 'DEATH_ROAD')->firstOrFail();

    expect($pmk15->source_url)->toBe('https://jdih.kemenkeu.go.id/api/download/fulltext/2017/15~PMK.010~2017Per.pdf')
        ->and($pmk15->verified_at?->toDateString())->toBe('2026-12-20')
        ->and($pmk15->needs_verification)->toBeFalse()
        ->and($deathRoad->verified_at?->toDateString())->toBe('2026-12-20')
        ->and($deathRoad->needs_verification)->toBeFalse();
});
