<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menjalankan seeder awal aplikasi secara idempoten.
     * Sesuai aturan proyek, tidak ada pembuatan akun dengan kata sandi bawaan di seeder.
     */
    public function run(): void
    {
        $this->call([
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
    }
}
