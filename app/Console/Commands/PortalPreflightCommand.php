<?php

namespace App\Console\Commands;

use App\Http\Middleware\EnsureAdminMultiFactorAuthentication;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class PortalPreflightCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'portal:preflight';

    /**
     * @var string
     */
    protected $description = 'Memeriksa kesiapan lingkungan produksi tanpa mencetak nilai rahasia';

    public function handle(): int
    {
        $rows = [];
        $hasFailure = false;

        $record = static function (string $check, string $status, string $detail) use (&$rows, &$hasFailure): void {
            if ($status === 'FAIL') {
                $hasFailure = true;
            }
            $rows[] = [$check, $status, $detail];
        };

        // 1. Versi PHP & ekstensi wajib
        $phpOk = version_compare(PHP_VERSION, '8.3.0', '>=');
        $record('PHP >= 8.3', $phpOk ? 'PASS' : 'FAIL', 'Versi PHP: '.PHP_VERSION);

        $requiredExts = ['intl', 'mbstring', 'pdo_pgsql', 'openssl', 'ctype', 'fileinfo', 'xml', 'zip', 'bcmath'];
        $missingExts = array_values(array_filter($requiredExts, static fn (string $ext): bool => ! extension_loaded($ext)));
        $record(
            'Ekstensi PHP Wajib',
            $missingExts === [] ? 'PASS' : 'FAIL',
            $missingExts === [] ? 'Semua 9 ekstensi aktif' : 'Hilang: '.implode(', ', $missingExts),
        );

        // 2. Koneksi DB, ekstensi pg_trgm/unaccent, fungsi & indeks trigram, migrasi
        $dbConnected = false;
        try {
            DB::connection()->getPdo();
            $dbConnected = true;
            $record('Koneksi PostgreSQL', 'PASS', 'Terhubung ke driver '.DB::connection()->getDriverName());
        } catch (Throwable $e) {
            $record('Koneksi PostgreSQL', 'FAIL', 'Gagal terhubung: '.$e->getMessage());
        }

        if ($dbConnected && DB::connection()->getDriverName() === 'pgsql') {
            $exts = collect(DB::select("SELECT extname FROM pg_extension WHERE extname IN ('pg_trgm', 'unaccent')"))
                ->pluck('extname')
                ->all();
            $missingPg = array_values(array_diff(['pg_trgm', 'unaccent'], $exts));
            $record(
                'Ekstensi PostgreSQL (pg_trgm, unaccent)',
                $missingPg === [] ? 'PASS' : 'FAIL',
                $missingPg === [] ? 'pg_trgm & unaccent aktif' : 'Hilang: '.implode(', ', $missingPg),
            );

            $funcExists = DB::selectOne("SELECT EXISTS (SELECT 1 FROM pg_proc p JOIN pg_namespace n ON n.oid = p.pronamespace WHERE n.nspname = 'public' AND p.proname = 'immutable_unaccent') AS ok");
            $record(
                'Fungsi public.immutable_unaccent',
                ($funcExists && $funcExists->ok) ? 'PASS' : 'FAIL',
                ($funcExists && $funcExists->ok) ? 'Tersedia' : 'Tidak ditemukan',
            );

            $expectedIndexes = [
                'offices_name_immutable_unaccent_lower_trgm_idx',
                'offices_city_immutable_unaccent_lower_trgm_idx',
                'offices_address_immutable_unaccent_lower_trgm_idx',
            ];
            $existingIndexes = collect(DB::select("SELECT indexname FROM pg_indexes WHERE tablename = 'offices'"))
                ->pluck('indexname')
                ->all();
            $missingIdx = array_values(array_diff($expectedIndexes, $existingIndexes));
            $record(
                'Indeks Trigram Fungsional (offices)',
                $missingIdx === [] ? 'PASS' : 'FAIL',
                $missingIdx === [] ? '3 indeks GIN tersedia' : 'Hilang: '.implode(', ', $missingIdx),
            );

            try {
                $migrator = app('migrator');
                $ran = $migrator->getRepository()->getRan();
                $files = array_keys($migrator->getMigrationFiles($migrator->paths()));
                $pending = array_values(array_diff($files, $ran));
                $record(
                    'Status Migrasi',
                    $pending === [] ? 'PASS' : 'FAIL',
                    $pending === [] ? 'Seluruh migrasi sudah dijalankan' : count($pending).' migrasi tertunda',
                );
            } catch (Throwable $e) {
                $record('Status Migrasi', 'FAIL', $e->getMessage());
            }
        }

        // 3. Konfigurasi APP & Keamanan (tanpa mencetak nilai rahasia)
        $appEnv = (string) config('app.env');
        $record('APP_ENV=production', $appEnv === 'production' ? 'PASS' : 'FAIL', "Saat ini: {$appEnv}");

        $appDebug = (bool) config('app.debug');
        $record('APP_DEBUG=false', ! $appDebug ? 'PASS' : 'FAIL', $appDebug ? 'true (berbahaya di produksi)' : 'false');

        $hasAppKey = filled(config('app.key'));
        $record('APP_KEY terisi', $hasAppKey ? 'PASS' : 'FAIL', $hasAppKey ? 'Terisi (nilai disembunyikan)' : 'Kosong');

        $appUrl = (string) config('app.url', '');
        $isHttps = str_starts_with($appUrl, 'https://');
        $record('APP_URL https://', $isHttps ? 'PASS' : 'FAIL', $isHttps ? 'Menggunakan HTTPS' : "Bukan HTTPS ({$appUrl})");

        $mfaEnforced = $appEnv === 'production' || (bool) config('portal.auth.require_admin_mfa', true);
        $mfaMiddlewareExists = class_exists(EnsureAdminMultiFactorAuthentication::class);
        $record('2FA Admin Diwajibkan', ($mfaEnforced && $mfaMiddlewareExists) ? 'PASS' : 'FAIL', ($mfaEnforced && $mfaMiddlewareExists) ? 'Wajib untuk super_admin & branch_admin' : 'Tidak aktif');

        $trustedProxies = config('portal.trusted_proxies', '');
        $hasTrustedProxies = filled($trustedProxies);
        $record('TRUSTED_PROXIES terisi', $hasTrustedProxies ? 'PASS' : 'FAIL', $hasTrustedProxies ? 'Terkonfigurasi' : 'Kosong');

        $secureCookie = (bool) config('session.secure');
        $record('SESSION_SECURE_COOKIE efektif true', $secureCookie ? 'PASS' : 'FAIL', $secureCookie ? 'true' : 'false');

        $allowIndexing = (bool) config('app.allow_indexing', false);
        $record('APP_ALLOW_INDEXING=false', ! $allowIndexing ? 'PASS' : 'WARN', $allowIndexing ? 'true (mesin pencari diizinkan mengindeks)' : 'false');

        $mailer = (string) config('mail.default', '');
        $safeMailers = ['smtp', 'log', 'ses', 'postmark', 'resend', 'sendmail', 'failover', 'roundrobin'];
        $record('MAIL_MAILER aman', in_array($mailer, $safeMailers, true) ? 'PASS' : 'WARN', "Driver: {$mailer}");

        $queueConn = (string) config('queue.default', '');
        $record('QUEUE_CONNECTION', in_array($queueConn, ['database', 'redis', 'sqs'], true) ? 'PASS' : 'WARN', "Driver: {$queueConn}");

        // 4. Heartbeat scheduler (5 menit terakhir -> WARN bila belum ada)
        $heartbeat = Cache::get('scheduler:heartbeat');
        $heartbeatStatus = 'WARN';
        $heartbeatDetail = 'Belum ada detak (normal jika baru deploy)';
        if (is_string($heartbeat) && $heartbeat !== '') {
            try {
                $hbTime = Carbon::parse($heartbeat);
                if ($hbTime->greaterThanOrEqualTo(now()->subMinutes(5))) {
                    $heartbeatStatus = 'PASS';
                    $heartbeatDetail = 'Aktif ('.$hbTime->diffForHumans().')';
                } else {
                    $heartbeatDetail = 'Terakhir > 5 menit lalu ('.$hbTime->toIso8601String().')';
                }
            } catch (Throwable) {
                $heartbeatDetail = 'Format timestamp heartbeat tidak valid';
            }
        }
        $record('Heartbeat Scheduler (<= 5 menit)', $heartbeatStatus, $heartbeatDetail);

        // 5. Izin tulis direktori & aset build
        $storageWritable = is_writable(storage_path());
        $bootstrapWritable = is_writable(base_path('bootstrap/cache'));
        $record('Izin tulis storage/ & bootstrap/cache', ($storageWritable && $bootstrapWritable) ? 'PASS' : 'FAIL', ($storageWritable && $bootstrapWritable) ? 'Dapat ditulis' : 'Tidak dapat ditulis');

        $manifestExists = is_file(public_path('build/manifest.json'));
        $record('Aset public/build tersedia', $manifestExists ? 'PASS' : 'FAIL', $manifestExists ? 'manifest.json ditemukan' : 'public/build/manifest.json tidak ada');

        // 6. OPcache, ALLOW_DEMO_SEED, APP_SHOW_OFFICIAL_LOGO (WARN)
        $opcacheEnabled = function_exists('opcache_get_status') && (($opcache = @opcache_get_status(false)) !== false) && ($opcache['opcache_enabled'] ?? false);
        $record('OPcache aktif', $opcacheEnabled ? 'PASS' : 'WARN', $opcacheEnabled ? 'Aktif' : 'Nonaktif pada SAPI ini');

        $allowDemoSeed = (bool) config('portal.demo.allow_seed', false);
        $record('ALLOW_DEMO_SEED=false', ! $allowDemoSeed ? 'PASS' : 'WARN', $allowDemoSeed ? 'true (matikan setelah seeding demo)' : 'false');

        $showLogo = (bool) config('branding.show_official_logo', false);
        $record('APP_SHOW_OFFICIAL_LOGO', $showLogo ? 'WARN' : 'PASS', $showLogo ? 'true (pastikan aset merek & izin sudah diunggah)' : 'false');

        $this->table(['Pemeriksaan', 'Status', 'Keterangan'], $rows);

        return $hasFailure ? self::FAILURE : self::SUCCESS;
    }
}
