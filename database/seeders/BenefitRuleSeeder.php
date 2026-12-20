<?php

namespace Database\Seeders;

use App\Models\BenefitRule;
use App\Models\Regulation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BenefitRuleSeeder extends Seeder
{
    /**
     * Mengisi data awal aturan besaran santunan secara idempoten tanpa menimpa perubahan admin.
     */
    public function run(): void
    {
        $filePath = database_path('data/benefit_rules.json');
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

            $existing = BenefitRule::query()
                ->where('code', $data['code'])
                ->where('coverage_type', $data['coverage_type'])
                ->where('transport_mode', $data['transport_mode'] ?? null)
                ->whereDate('effective_from', $data['effective_from'])
                ->first();

            if (! $existing) {
                BenefitRule::query()->create([
                    'code' => $data['code'],
                    'coverage_type' => $data['coverage_type'],
                    'transport_mode' => $data['transport_mode'] ?? null,
                    'effective_from' => $data['effective_from'],
                    'name' => $data['name'],
                    'kind' => $data['kind'],
                    'amount' => $data['amount'],
                    'unit_note' => $data['unit_note'] ?? null,
                    'regulation_id' => $regulation->id,
                    'article_ref' => $data['article_ref'] ?? null,
                    'effective_to' => $data['effective_to'] ?? null,
                    'verified_at' => $data['verified_at'] ?? null,
                    'needs_verification' => $data['needs_verification'] ?? true,
                ]);

                continue;
            }

            // Mutakhirkan baris draf lama atau baris yang tanggal verifikasi seed-nya lebih baru dari database
            $seedVerifiedAt = isset($data['verified_at']) ? Carbon::parse((string) $data['verified_at']) : null;
            $isNewerSeedVerification = $seedVerifiedAt !== null
                && ($existing->verified_at === null || $seedVerifiedAt->greaterThan($existing->verified_at));

            if (($existing->verified_at === null && $existing->needs_verification) || $isNewerSeedVerification) {
                $existing->update([
                    'name' => $data['name'],
                    'kind' => $data['kind'],
                    'amount' => $data['amount'],
                    'unit_note' => $data['unit_note'] ?? null,
                    'regulation_id' => $regulation->id,
                    'article_ref' => $data['article_ref'] ?? null,
                    'effective_to' => $data['effective_to'] ?? null,
                    'verified_at' => $data['verified_at'] ?? null,
                    'needs_verification' => $data['needs_verification'] ?? true,
                ]);
            }
        }
    }
}
