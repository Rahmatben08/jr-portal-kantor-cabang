<?php

namespace Database\Seeders;

use App\Models\ClaimScenario;
use Illuminate\Database\Seeder;

class ClaimScenarioSeeder extends Seeder
{
    /**
     * Mengisi data skenario kondisi kecelakaan (idempoten).
     */
    public function run(): void
    {
        $filePath = database_path('data/claim_scenarios.json');
        if (! file_exists($filePath)) {
            return;
        }

        $scenarios = json_decode((string) file_get_contents($filePath), true);

        foreach ($scenarios as $data) {
            ClaimScenario::query()->updateOrCreate(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'sort' => $data['sort'] ?? 0,
                    'is_active' => $data['is_active'] ?? true,
                ]
            );
        }
    }
}
