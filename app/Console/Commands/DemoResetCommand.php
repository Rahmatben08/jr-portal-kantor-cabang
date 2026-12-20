<?php

namespace App\Console\Commands;

use Database\Seeders\DemoSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class DemoResetCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'demo:reset
        {--base-date= : Tanggal acuan deterministik (YYYY-MM-DD)}
        {--legacy : Bersihkan juga data simulasi lama sesuai daftar eksplisit}
        {--dry-run : Tampilkan baris yang akan dihapus dan dipertahankan tanpa menulis ke database}
        {--force : Lewati konfirmasi interaktif}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menghapus data demo (berdasarkan konvensi fiktif/@example.test) lalu mengisi ulang DemoSeeder secara deterministik.';

    /**
     * Execute the console command.
     */
    public function handle(DemoSeeder $demoSeeder): int
    {
        $allowDemoSeed = (bool) config('portal.demo.allow_seed', false);

        if (app()->isProduction() && ! $allowDemoSeed) {
            $this->error('Perintah demo:reset ditolak di lingkungan production tanpa ALLOW_DEMO_SEED=true.');

            return self::FAILURE;
        }

        $baseDate = $this->option('base-date');
        if ($baseDate !== null && $baseDate !== '') {
            try {
                $baseDate = Carbon::createFromFormat('Y-m-d', (string) $baseDate, 'Asia/Jakarta')?->format('Y-m-d');
            } catch (\Throwable) {
                $this->error('Format --base-date tidak valid. Gunakan YYYY-MM-DD.');

                return self::FAILURE;
            }
        } else {
            $baseDate = null;
        }

        $includeLegacy = (bool) $this->option('legacy');
        $isDryRun = (bool) $this->option('dry-run');

        if ($isDryRun) {
            $plan = $demoSeeder->planResetDemoData($includeLegacy);
            $this->renderDryRunReport($plan);

            return self::SUCCESS;
        }

        if (! (bool) $this->option('force')) {
            if (! $this->confirm('Hanya baris data demo yang akan dihapus dan diisi ulang. Lanjutkan?')) {
                $this->info('Reset data demo dibatalkan.');

                return self::SUCCESS;
            }
        }

        $demoSeeder->resetDemoData($includeLegacy);
        $demoSeeder->seedForDate($baseDate);

        $this->info('Data demo berhasil di-reset secara deterministik.');

        return self::SUCCESS;
    }

    /**
     * @param  array{
     *     offices_delete: list<array{id: int, label: string}>,
     *     offices_keep: list<array{id: int, label: string}>,
     *     users_delete: list<array{id: int, label: string}>,
     *     users_keep: list<array{id: int, label: string}>,
     *     consultations_delete: list<array{id: int, label: string}>,
     *     consultations_keep: list<array{id: int, label: string}>,
     *     related_counts: array<string, int>
     * }  $plan
     */
    protected function renderDryRunReport(array $plan): void
    {
        $this->warn('[DRY-RUN] Ringkasan rencana reset data demo (tidak ada perubahan database):');

        $rows = [];
        foreach (['offices' => 'offices', 'users' => 'users', 'consultations' => 'consultations'] as $key => $table) {
            $delList = array_map(fn (array $r): string => "#{$r['id']} {$r['label']}", $plan["{$key}_delete"]);
            $keepList = array_map(fn (array $r): string => "#{$r['id']} {$r['label']}", $plan["{$key}_keep"]);

            $rows[] = [
                $table,
                count($delList),
                $delList === [] ? '-' : implode('; ', $delList),
                count($keepList),
                $keepList === [] ? '-' : implode('; ', $keepList),
            ];
        }

        foreach ($plan['related_counts'] as $table => $count) {
            $rows[] = [$table, $count, "{$count} baris terkait", '-', 'baris non-demo tetap'];
        }

        $this->table(['Tabel', 'Jml Hapus', 'Baris Dihapus', 'Jml Pertahankan', 'Baris Dipertahankan'], $rows);
    }
}
