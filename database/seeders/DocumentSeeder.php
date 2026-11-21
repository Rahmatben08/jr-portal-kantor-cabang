<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    /**
     * Mengisi data acuan dokumen persyaratan (idempoten).
     */
    public function run(): void
    {
        $filePath = database_path('data/documents.json');
        if (! file_exists($filePath)) {
            return;
        }

        $documents = json_decode((string) file_get_contents($filePath), true);

        foreach ($documents as $data) {
            Document::query()->updateOrCreate(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'is_original_required' => $data['is_original_required'] ?? false,
                    'is_conditional' => $data['is_conditional'] ?? false,
                    'condition_note' => $data['condition_note'] ?? null,
                ]
            );
        }
    }
}
