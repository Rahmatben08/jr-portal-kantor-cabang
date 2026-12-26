<?php

use App\Models\BenefitRule;
use App\Models\ClaimRule;
use App\Models\ClaimScenario;
use App\Models\Document;
use App\Models\Faq;
use App\Models\Regulation;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SettingSeeder;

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
        ->and($countSettings)->toBe(12);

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

test('seluruh data aturan hukum dan santunan awal telah terverifikasi terhadap teks primer dan seeder melindungi ubahan admin', function (): void {
    $this->seed(DatabaseSeeder::class);

    $evidencedCodes = ['PMK-15-2017', 'PMK-16-2017', 'PP-17-1965', 'PP-18-1965'];
    expect(Regulation::whereIn('code', $evidencedCodes)->where('needs_verification', true)->count())->toBe(0)
        ->and(Regulation::whereIn('code', $evidencedCodes)->whereNull('verified_at')->count())->toBe(0)
        ->and(Regulation::whereIn('code', ['UU-33-1964', 'UU-34-1964'])->where('needs_verification', true)->count())->toBe(2)
        ->and(Regulation::whereIn('code', ['UU-33-1964', 'UU-34-1964'])->whereNull('verified_at')->count())->toBe(2)
        ->and(BenefitRule::where('needs_verification', true)->count())->toBe(0)
        ->and(BenefitRule::whereNull('verified_at')->count())->toBe(0)
        ->and(ClaimRule::where('needs_verification', true)->count())->toBe(0)
        ->and(ClaimRule::whereNull('verified_at')->count())->toBe(0);

    // Simulasikan perubahan oleh admin di panel Filament pada baris yang sudah terverifikasi
    $pmk16 = Regulation::where('code', 'PMK-16-2017')->firstOrFail();
    $pmk16->update(['source_url' => 'https://jdih.kemenkeu.go.id/custom-admin-url']);

    $deathRoad = BenefitRule::where('code', 'DEATH_ROAD')->firstOrFail();
    $deathRoad->update(['unit_note' => 'Catatan khusus dari super admin']);

    $expiryRoad = ClaimRule::where('code', 'EXPIRATION_LIMIT_ROAD')->firstOrFail();
    $expiryRoad->update(['description' => 'Deskripsi yang diperbarui super admin']);

    // Jalankan seeder ulang: ubahan admin yang sudah terverifikasi tidak boleh ditimpa
    $this->seed(DatabaseSeeder::class);

    expect($pmk16->fresh()->source_url)->toBe('https://jdih.kemenkeu.go.id/custom-admin-url')
        ->and($deathRoad->fresh()->unit_note)->toBe('Catatan khusus dari super admin')
        ->and($expiryRoad->fresh()->description)->toBe('Deskripsi yang diperbarui super admin');
});

test('SettingSeeder memigrasikan kunci usang anonymization_months ke anonymize_after_months tanpa kehilangan nilai', function (): void {
    Setting::query()->where('key', 'anonymize_after_months')->delete();
    Setting::query()->updateOrCreate(['key' => 'anonymization_months'], ['value' => 18]);

    $this->seed(SettingSeeder::class);

    expect(Setting::query()->where('key', 'anonymization_months')->exists())->toBeFalse()
        ->and((int) Setting::getValue('anonymize_after_months'))->toBe(18);
});
