<?php

use App\Models\BenefitRule;
use App\Models\ClaimRule;
use App\Models\ClaimScenario;
use App\Models\Document;
use App\Models\Faq;
use App\Models\Regulation;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;

test('seeder database berjalan idempoten tanpa menghasilkan duplikasi data', function (): void {
    // Jalankan seeder pertama kali
    $this->seed(DatabaseSeeder::class);

    $countRegs = Regulation::count();
    $countBenefits = BenefitRule::count();
    $countClaims = ClaimRule::count();
    $countScenarios = ClaimScenario::count();
    $countDocs = Document::count();
    $countFaqs = Faq::count();
    $countSettings = Setting::count();

    expect($countRegs)->toBe(6)
        ->and($countBenefits)->toBe(24)
        ->and($countClaims)->toBe(3)
        ->and($countScenarios)->toBe(4)
        ->and($countDocs)->toBe(11)
        ->and($countFaqs)->toBe(10)
        ->and($countSettings)->toBe(11);

    // Jalankan seeder kedua kali
    $this->seed(DatabaseSeeder::class);

    // Pastikan seluruh jumlah baris tetap identik tanpa duplikasi
    expect(Regulation::count())->toBe($countRegs)
        ->and(BenefitRule::count())->toBe($countBenefits)
        ->and(ClaimRule::count())->toBe($countClaims)
        ->and(ClaimScenario::count())->toBe($countScenarios)
        ->and(Document::count())->toBe($countDocs)
        ->and(Faq::count())->toBe($countFaqs)
        ->and(Setting::count())->toBe($countSettings);
});

test('seluruh data aturan hukum dan santunan awal berstatus needs_verification = true', function (): void {
    $this->seed(DatabaseSeeder::class);

    $unverifiedRegs = Regulation::where('needs_verification', false)->count();
    $unverifiedBenefits = BenefitRule::where('needs_verification', false)->count();
    $unverifiedClaims = ClaimRule::where('needs_verification', false)->count();

    expect($unverifiedRegs)->toBe(0)
        ->and($unverifiedBenefits)->toBe(0)
        ->and($unverifiedClaims)->toBe(0);
});
