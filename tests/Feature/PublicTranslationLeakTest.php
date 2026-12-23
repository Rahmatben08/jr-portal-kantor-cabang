<?php

use App\Livewire\ClaimGuideWizard;
use Database\Seeders\BenefitRuleSeeder;
use Database\Seeders\ClaimRuleSeeder;
use Database\Seeders\ClaimScenarioSeeder;
use Database\Seeders\DemoSeeder;
use Database\Seeders\DocumentSeeder;
use Database\Seeders\FaqSeeder;
use Database\Seeders\RegulationSeeder;
use Database\Seeders\SettingSeeder;
use Livewire\Livewire;

test('tujuh halaman publik menggunakan locale Bahasa Indonesia, menerjemahkan paginasi, dan bebas kunci terjemahan bocor', function (): void {
    $this->seed([
        SettingSeeder::class,
        RegulationSeeder::class,
        BenefitRuleSeeder::class,
        ClaimRuleSeeder::class,
        DocumentSeeder::class,
        ClaimScenarioSeeder::class,
        FaqSeeder::class,
    ]);
    $this->artisan('offices:import')->assertExitCode(0);
    config(['portal.demo.password' => 'SimulasiAman2026!']);
    $this->seed(DemoSeeder::class);

    expect(app()->getLocale())->toBe('id');

    $leakedKeyPattern = '/\b(?:pagination|validation|auth|passwords|messages)\.[a-z_]+\b/i';

    $pages = [
        '/',
        '/kantor',
        '/kantor/demo-cabang-palembang',
        '/panduan-santunan',
        '/konsultasi',
        '/konsultasi/lacak',
        '/dasar-hukum',
    ];

    foreach ($pages as $uri) {
        $html = (string) $this->get($uri)->assertOk()->getContent();
        expect(preg_match($leakedKeyPattern, $html))->toBe(0, "Kunci terjemahan bocor ditemukan pada {$uri}");
    }

    // Pastikan juga hasil Langkah 3 Wizard bebas kunci terjemahan bocor
    $wizardHtml = Livewire::test(ClaimGuideWizard::class)
        ->call('chooseScenario', 'FATAL')
        ->call('proceedToStep2')
        ->call('chooseCoverage', 'road_traffic')
        ->call('proceedToStep3')
        ->html();
    expect(preg_match($leakedKeyPattern, $wizardHtml))->toBe(0);

    // Pastikan paginasi /kantor (12 kantor > 9 per halaman) memakai label Bahasa Indonesia
    $kantorHtml = (string) $this->get('/kantor')->assertOk()->getContent();
    expect($kantorHtml)
        ->toContain('Navigasi halaman')
        ->toContain('Sebelumnya')
        ->toContain('Berikutnya')
        ->toContain('Menampilkan')
        ->toContain('Ke halaman 2')
        ->not->toContain('pagination.previous')
        ->not->toContain('pagination.next');
});
