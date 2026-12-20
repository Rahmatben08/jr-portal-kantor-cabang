<?php

namespace Database\Seeders;

use App\Models\Regulation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class RegulationSeeder extends Seeder
{
    /**
     * Mengisi data awal peraturan perundang-undangan secara idempoten tanpa menimpa perubahan admin.
     */
    public function run(): void
    {
        $filePath = database_path('data/regulations.json');
        if (! file_exists($filePath)) {
            return;
        }

        $regulations = json_decode((string) file_get_contents($filePath), true);
        if (! is_array($regulations)) {
            return;
        }

        foreach ($regulations as $data) {
            $existing = Regulation::query()->where('code', $data['code'])->first();

            if (! $existing) {
                Regulation::query()->create([
                    'code' => $data['code'],
                    'title' => $data['title'],
                    'type' => $data['type'],
                    'number' => $data['number'],
                    'year' => $data['year'],
                    'source_url' => $data['source_url'],
                    'effective_from' => $data['effective_from'],
                    'effective_to' => $data['effective_to'] ?? null,
                    'status' => $data['status'],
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
                    'title' => $data['title'],
                    'type' => $data['type'],
                    'number' => $data['number'],
                    'year' => $data['year'],
                    'source_url' => $data['source_url'],
                    'effective_from' => $data['effective_from'],
                    'effective_to' => $data['effective_to'] ?? null,
                    'status' => $data['status'],
                    'verified_at' => $data['verified_at'] ?? null,
                    'needs_verification' => $data['needs_verification'] ?? true,
                ]);
            }
        }
    }
}
