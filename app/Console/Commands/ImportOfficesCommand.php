<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Office;
use App\Models\OfficeHour;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportOfficesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'offices:import
                            {--file= : Path ke berkas CSV kantor (bawaan: database/data/offices_sample.csv)}
                            {--dry-run : Menjalankan simulasi impor tanpa menyimpan perubahan ke database}
                            {--force : Timpa juga baris kantor yang sudah pernah diubah atau diverifikasi oleh admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengimpor data kantor cabang dan kantor pelayanan dari berkas CSV secara idempoten';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $filePath = $this->option('file') ?: database_path('data/offices_sample.csv');
        $isDryRun = (bool) $this->option('dry-run');
        $isForce = (bool) $this->option('force');

        if (! file_exists($filePath)) {
            $this->components->error("Berkas CSV tidak ditemukan pada lokasi: {$filePath}");

            return self::FAILURE;
        }

        $this->components->info(sprintf(
            'Memulai proses impor CSV kantor [%s]%s...',
            $filePath,
            $isDryRun ? ' (MODE SIMULASI / DRY-RUN)' : ''
        ));

        $fileHandle = fopen($filePath, 'r');
        if (! $fileHandle) {
            $this->components->error("Gagal membuka berkas CSV: {$filePath}");

            return self::FAILURE;
        }

        $headers = fgetcsv($fileHandle);
        if (! $headers) {
            $this->components->error('Berkas CSV kosong atau tidak memiliki baris header.');
            fclose($fileHandle);

            return self::FAILURE;
        }

        $rows = [];
        $line = 1;
        while (($row = fgetcsv($fileHandle)) !== false) {
            $line++;
            if (count($row) !== count($headers)) {
                $this->components->warn("Baris {$line} dilewati karena jumlah kolom (".count($row).') tidak cocok dengan header ('.count($headers).').');

                continue;
            }
            $rows[] = array_combine($headers, $row);
        }
        fclose($fileHandle);

        $this->components->info(sprintf('Ditemukan %d baris data kantor untuk diproses.', count($rows)));

        if ($isDryRun) {
            $this->components->twoColumnDetail('Jumlah baris valid', (string) count($rows));
            $this->components->twoColumnDetail('Status validasi', 'LULUS (Tidak ada perubahan yang ditulis ke database)');

            return self::SUCCESS;
        }

        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;
        $parentSlugMap = [];

        // Tentukan konfirmasi penimpaan untuk baris yang pernah diubah/diverifikasi admin sebelum transaksi DB
        /** @var array<string, bool> $overwriteAdminEdited */
        $overwriteAdminEdited = [];
        foreach ($rows as $data) {
            $slug = trim($data['slug'] ?? Str::slug($data['name']));
            $existing = Office::query()->where('slug', $slug)->first();

            if ($existing !== null && $this->wasModifiedByAdmin($existing)) {
                if ($isForce) {
                    $overwriteAdminEdited[$slug] = true;
                } elseif ($this->input->isInteractive()) {
                    $overwriteAdminEdited[$slug] = $this->confirm(
                        "Kantor [{$slug}] sudah pernah diubah atau diverifikasi admin. Timpa dari CSV?",
                        false
                    );
                } else {
                    $overwriteAdminEdited[$slug] = false;
                }
            }
        }

        DB::transaction(function () use ($rows, $overwriteAdminEdited, &$createdCount, &$updatedCount, &$skippedCount, &$parentSlugMap): void {
            // Putaran 1: Simpan atau perbarui seluruh data kantor (tanpa parent_id)
            foreach ($rows as $data) {
                $slug = trim($data['slug'] ?? Str::slug($data['name']));
                $existing = Office::query()->where('slug', $slug)->first();

                if ($existing !== null && array_key_exists($slug, $overwriteAdminEdited) && ! $overwriteAdminEdited[$slug]) {
                    $skippedCount++;
                    $this->components->warn("Baris [{$slug}] dilewati karena sudah pernah diubah/diverifikasi admin (gunakan --force atau konfirmasi interaktif untuk menimpa).");

                    continue;
                }

                $hoursSource = ! empty($data['hours_source']) ? trim($data['hours_source']) : 'unknown';

                $office = Office::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'type' => trim($data['type']),
                        'name' => trim($data['name']),
                        'address' => trim($data['address']),
                        'city' => trim($data['city']),
                        'province' => trim($data['province']),
                        'postal_code' => ! empty($data['postal_code']) ? trim($data['postal_code']) : null,
                        'phone' => ! empty($data['phone']) ? trim($data['phone']) : null,
                        'email' => ! empty($data['email']) ? trim($data['email']) : null,
                        'service_area' => ! empty($data['service_area']) ? trim($data['service_area']) : null,
                        'latitude' => ! empty($data['latitude']) ? (float) $data['latitude'] : null,
                        'longitude' => ! empty($data['longitude']) ? (float) $data['longitude'] : null,
                        'maps_url' => ! empty($data['maps_url']) ? trim($data['maps_url']) : null,
                        'head_position' => ! empty($data['head_position']) ? trim($data['head_position']) : null,
                        'handles_claims' => filter_var($data['handles_claims'] ?? true, FILTER_VALIDATE_BOOLEAN),
                        'is_active' => filter_var($data['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN),
                        'source_url' => ! empty($data['source_url']) ? trim($data['source_url']) : null,
                        'hours_source' => $hoursSource,
                        'hours_note' => ! empty($data['hours_note']) ? trim($data['hours_note']) : null,
                        'hours_verified_at' => $hoursSource !== 'unknown' ? now() : null,
                        'verified_at' => ! empty($data['source_url']) ? now() : null,
                    ]
                );

                if ($existing) {
                    $updatedCount++;
                } else {
                    $createdCount++;
                }

                if (! empty($data['parent_slug'])) {
                    $parentSlugMap[$slug] = trim($data['parent_slug']);
                }

                // Hanya buat jadwal default bila sumber jam terkonfirmasi (bukan unknown; larangan jam tebakan)
                if ($hoursSource !== 'unknown') {
                    for ($day = 0; $day <= 6; $day++) {
                        $isWeekend = ($day === 0 || $day === 6);
                        OfficeHour::query()->firstOrCreate(
                            [
                                'office_id' => $office->id,
                                'day_of_week' => $day,
                            ],
                            [
                                'open_time' => $isWeekend ? null : '08:00:00',
                                'close_time' => $isWeekend ? null : '16:00:00',
                                'is_closed' => $isWeekend,
                            ]
                        );
                    }
                }
            }

            // Putaran 2: Menghubungkan relasi induk-anak (parent_id)
            foreach ($parentSlugMap as $childSlug => $parentSlug) {
                $parent = Office::query()->where('slug', $parentSlug)->first();
                if ($parent) {
                    Office::query()->where('slug', $childSlug)->update(['parent_id' => $parent->id]);
                }
            }
        });

        $this->components->info(sprintf(
            'Impor CSV kantor selesai: %d baru dibuat, %d diperbarui, %d dilewati (diubah admin), total %d kantor aktif.',
            $createdCount,
            $updatedCount,
            $skippedCount,
            Office::count()
        ));

        return self::SUCCESS;
    }

    protected function wasModifiedByAdmin(Office $office): bool
    {
        return AuditLog::query()
            ->where('subject_type', Office::class)
            ->where('subject_id', $office->id)
            ->whereIn('action', ['office.updated', 'office.verified'])
            ->exists();
    }
}
