<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Mengisi data tanya jawab (FAQ) seputar Jasa Raharja (idempoten).
     */
    public function run(): void
    {
        $filePath = database_path('data/faqs.json');
        if (! file_exists($filePath)) {
            return;
        }

        $faqs = json_decode((string) file_get_contents($filePath), true);

        foreach ($faqs as $data) {
            Faq::query()->updateOrCreate(
                [
                    'category' => $data['category'],
                    'question' => $data['question'],
                ],
                [
                    'answer' => $data['answer'],
                    'sort' => $data['sort'] ?? 0,
                    'is_published' => $data['is_published'] ?? true,
                ]
            );
        }
    }
}
