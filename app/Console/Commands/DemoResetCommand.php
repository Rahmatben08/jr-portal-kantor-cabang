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

        if (! (bool) $this->option('force')) {
            if (! $this->confirm('Hanya baris data demo (kantor berakhiran "(Data Fiktif)", akun @example.test, dan tiket terkait) yang akan dihapus dan diisi ulang. Lanjutkan?')) {
                $this->info('Reset data demo dibatalkan.');

                return self::SUCCESS;
            }
        }

        $demoSeeder->resetDemoData();
        $demoSeeder->seedForDate($baseDate);

        $this->info('Data demo berhasil di-reset secara deterministik.');

        return self::SUCCESS;
    }
}
