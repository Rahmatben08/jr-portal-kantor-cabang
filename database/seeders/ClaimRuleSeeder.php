<?php

namespace Database\Seeders;

use App\Models\ClaimRule;
use App\Models\Regulation;
use Illuminate\Database\Seeder;

class ClaimRuleSeeder extends Seeder
{
    /**
     * Mengisi data aturan klaim seperti batas kedaluwarsa secara idempoten tanpa menimpa perubahan admin.
     */
    public function run(): void
    {
        $filePath = database_path('data/claim_rules.json');
        if (! file_exists($filePath)) {
            return;
        }

        $rules = json_decode((string) file_get_contents($filePath), true);
        if (! is_array($rules)) {
            return;
        }

        foreach ($rules as $data) {
            $regulation = Regulation::query()->where('code', $data['regulation_code'])->first();
            if (! $regulation) {
                continue;
            }

            $existing = ClaimRule::query()
                ->where('code', $data['code'])
                ->where('regulation_id', $regulation->id)
                ->first();

            if (! $existing) {
                ClaimRule::query()->create([
                    'code' => $data['code'],
                    'regulation_id' => $regulation->id,
                    'effective_from' => $data['effective_from'] ?? null,
                    'title' => $data['title'],
                    'value_number' => $data['value_number'] ?? null,
                    'value_unit' => $data['value_unit'] ?? null,
                    'description' => $data['description'],
                    'article_ref' => $data['article_ref'] ?? null,
                    'effective_to' => $data['effective_to'] ?? null,
                    'verified_at' => $data['verified_at'] ?? null,
                    'needs_verification' => $data['needs_verification'] ?? true,
                ]);

                continue;
            }

            // Hanya mutakhirkan baris draf lama yang belum pernah diverifikasi admin
            if ($existing->verified_at === null && $existing->needs_verification) {
                $existing->update([
                    'effective_from' => $data['effective_from'] ?? null,
                    'title' => $data['title'],
                    'value_number' => $data['value_number'] ?? null,
                    'value_unit' => $data['value_unit'] ?? null,
                    'description' => $data['description'],
                    'article_ref' => $data['article_ref'] ?? null,
                    'effective_to' => $data['effective_to'] ?? null,
                    'verified_at' => $data['verified_at'] ?? null,
                    'needs_verification' => $data['needs_verification'] ?? true,
                ]);
            }
        }
    }
}
