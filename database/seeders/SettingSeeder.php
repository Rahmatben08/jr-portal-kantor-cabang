<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class SettingSeeder extends Seeder
{
    /**
     * Mengisi pengaturan sistem awal secara idempoten tanpa menimpa perubahan admin.
     */
    public function run(): void
    {
        // Migrasi kunci usang anonymization_months ke anonymize_after_months sebelum pengisian default
        $legacyRetention = Setting::query()->where('key', 'anonymization_months')->first();
        if ($legacyRetention !== null) {
            Setting::query()->firstOrCreate(
                ['key' => 'anonymize_after_months'],
                ['value' => $legacyRetention->value]
            );
            $legacyRetention->delete();
        }

        $filePath = database_path('data/settings.json');
        if (! file_exists($filePath)) {
            return;
        }

        $settings = json_decode((string) file_get_contents($filePath), true);
        if (! is_array($settings)) {
            return;
        }

        foreach ($settings as $data) {
            Setting::query()->firstOrCreate(
                ['key' => $data['key']],
                ['value' => $data['value']]
            );
        }

        Artisan::call('settings:cleanup-legacy-sla');
    }
}
