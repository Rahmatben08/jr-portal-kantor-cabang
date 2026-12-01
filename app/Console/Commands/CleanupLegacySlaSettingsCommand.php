<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupLegacySlaSettingsCommand extends Command
{
    /**
     * Kunci pengaturan SLA lama berbasis jam yang sudah digantikan oleh sla_first_response_days.
     *
     * @var list<string>
     */
    public const LEGACY_KEYS = [
        'sla_response_hours',
        'sla_first_response_hours',
    ];

    /**
     * Nama dan signature perintah artisan.
     *
     * @var string
     */
    protected $signature = 'settings:cleanup-legacy-sla';

    /**
     * Deskripsi perintah artisan.
     *
     * @var string
     */
    protected $description = 'Menghapus kunci pengaturan SLA usang berbasis jam secara eksplisit dengan catatan audit tanpa data pribadi';

    /**
     * Menjalankan pembersihan kunci SLA usang secara idempoten.
     */
    public function handle(): int
    {
        /** @var list<string> $existingKeys */
        $existingKeys = Setting::query()
            ->whereIn('key', self::LEGACY_KEYS)
            ->orderBy('key')
            ->pluck('key')
            ->all();

        if ($existingKeys === []) {
            $this->components->info('Tidak ada kunci pengaturan SLA usang yang perlu dibersihkan.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($existingKeys): void {
            Setting::query()->whereIn('key', $existingKeys)->delete();

            AuditLog::query()->create([
                'user_id' => null,
                'action' => 'settings.legacy_sla_keys_cleaned',
                'subject_type' => Setting::class,
                'subject_id' => null,
                'changes' => [
                    'deleted_keys' => $existingKeys,
                    'deleted_count' => count($existingKeys),
                    'channel' => 'artisan_cli',
                ],
                'ip_hash' => null,
                'created_at' => now(),
            ]);
        });

        $this->components->info(sprintf(
            'Berhasil membersihkan %d kunci SLA usang: %s.',
            count($existingKeys),
            implode(', ', $existingKeys),
        ));

        return self::SUCCESS;
    }
}
