<?php

namespace Database\Seeders;

use App\Models\Regulation;
use Illuminate\Database\Seeder;

class RegulationSeeder extends Seeder
{
    /**
     * Mengisi data awal peraturan perundang-undangan (idempoten).
     */
    public function run(): void
    {
        $filePath = database_path('data/regulations.json');
        if (! file_exists($filePath)) {
            return;
        }

        $regulations = json_decode((string) file_get_contents($filePath), true);

        foreach ($regulations as $data) {
            Regulation::query()->updateOrCreate(
                ['code' => $data['code']],
                [
                    'title' => $data['title'],
                    'type' => $data['type'],
                    'number' => $data['number'],
                    'year' => $data['year'],
                    'source_url' => $data['source_url'],
                    'effective_from' => $data['effective_from'],
                    'effective_to' => $data['effective_to'] ?? null,
                    'status' => $data['status'],
                    'needs_verification' => $data['needs_verification'] ?? true,
                ]
            );
        }
    }
}
