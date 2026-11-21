<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Mengisi pengaturan sistem awal (idempoten).
     */
    public function run(): void
    {
        $filePath = database_path('data/settings.json');
        if (! file_exists($filePath)) {
            return;
        }

        $settings = json_decode((string) file_get_contents($filePath), true);

        foreach ($settings as $data) {
            Setting::query()->updateOrCreate(
                ['key' => $data['key']],
                ['value' => $data['value']]
            );
        }
    }
}
