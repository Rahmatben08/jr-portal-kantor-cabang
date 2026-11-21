<?php

namespace Database\Seeders;

use App\Models\BenefitRule;
use App\Models\Regulation;
use Illuminate\Database\Seeder;

class BenefitRuleSeeder extends Seeder
{
    /**
     * Mengisi data awal aturan besaran santunan (idempoten).
     */
    public function run(): void
    {
        $filePath = database_path('data/benefit_rules.json');
        if (! file_exists($filePath)) {
            return;
        }

        $rules = json_decode((string) file_get_contents($filePath), true);

        foreach ($rules as $data) {
            $regulation = Regulation::query()->where('code', $data['regulation_code'])->first();
            if (! $regulation) {
                continue;
            }

            BenefitRule::query()->updateOrCreate(
                [
                    'code' => $data['code'],
                    'coverage_type' => $data['coverage_type'],
                    'transport_mode' => $data['transport_mode'] ?? null,
                    'effective_from' => $data['effective_from'],
                ],
                [
                    'name' => $data['name'],
                    'kind' => $data['kind'],
                    'amount' => $data['amount'],
                    'unit_note' => $data['unit_note'] ?? null,
                    'regulation_id' => $regulation->id,
                    'article_ref' => $data['article_ref'] ?? null,
                    'effective_to' => $data['effective_to'] ?? null,
                    'needs_verification' => $data['needs_verification'] ?? true,
                ]
            );
        }
    }
}
