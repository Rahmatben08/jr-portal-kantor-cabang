<?php

namespace Database\Seeders;

use App\Models\BenefitRule;
use App\Models\ClaimScenario;
use App\Models\Document;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScenarioMatrixSeeder extends Seeder
{
    /**
     * Menghubungkan skenario dengan dokumen persyaratan dan aturan santunan (idempoten).
     */
    public function run(): void
    {
        $filePath = database_path('data/scenario_matrix.json');
        if (! file_exists($filePath)) {
            return;
        }

        $matrix = json_decode((string) file_get_contents($filePath), true);

        foreach ($matrix as $scenarioCode => $config) {
            $scenario = ClaimScenario::query()->where('code', $scenarioCode)->first();
            if (! $scenario) {
                continue;
            }

            // Hubungkan Dokumen
            if (isset($config['documents'])) {
                foreach ($config['documents'] as $docConfig) {
                    $doc = Document::query()->where('code', $docConfig['code'])->first();
                    if ($doc) {
                        DB::table('scenario_documents')->updateOrInsert(
                            [
                                'scenario_id' => $scenario->id,
                                'document_id' => $doc->id,
                            ],
                            [
                                'is_required' => $docConfig['is_required'] ?? true,
                                'note' => $docConfig['note'] ?? null,
                                'sort' => $docConfig['sort'] ?? 0,
                            ]
                        );
                    }
                }
            }

            // Hubungkan Aturan Santunan
            if (isset($config['benefit_rule_codes'])) {
                foreach ($config['benefit_rule_codes'] as $ruleCode) {
                    $benefit = BenefitRule::query()->where('code', $ruleCode)->first();
                    if ($benefit) {
                        DB::table('scenario_benefits')->updateOrInsert(
                            [
                                'scenario_id' => $scenario->id,
                                'benefit_rule_id' => $benefit->id,
                            ],
                            []
                        );
                    }
                }
            }
        }
    }
}
