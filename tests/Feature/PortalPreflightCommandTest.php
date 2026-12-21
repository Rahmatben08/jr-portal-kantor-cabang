<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

test('portal:preflight mengembalikan exit code 0 saat konfigurasi produksi terpenuhi dan tidak membocorkan rahasia', function (): void {
    $manifestPath = public_path('build/manifest.json');
    $createdManifest = false;
    if (! is_file($manifestPath)) {
        File::ensureDirectoryExists(dirname($manifestPath));
        File::put($manifestPath, '{}');
        $createdManifest = true;
    }

    $prevTrusted = getenv('TRUSTED_PROXIES');
    putenv('TRUSTED_PROXIES=127.0.0.1');

    try {
        config([
            'app.env' => 'production',
            'app.debug' => false,
            'app.key' => 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=',
            'app.url' => 'https://demo-prototipe-ta.example.test',
            'app.allow_indexing' => false,
            'session.secure' => true,
            'mail.default' => 'log',
            'queue.default' => 'database',
            'portal.trusted_proxies' => '127.0.0.1',
            'portal.demo.allow_seed' => false,
            'branding.show_official_logo' => false,
        ]);
        Cache::put('scheduler:heartbeat', now()->toIso8601String(), now()->addMinutes(5));

        $this->artisan('portal:preflight')
            ->expectsOutputToContain('PASS')
            ->doesntExpectOutputToContain('base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=')
            ->assertExitCode(0);
    } finally {
        if ($prevTrusted === false) {
            putenv('TRUSTED_PROXIES');
        } else {
            putenv("TRUSTED_PROXIES={$prevTrusted}");
        }

        if ($createdManifest) {
            File::delete($manifestPath);
        }
    }
});

test('portal:preflight mengembalikan exit code non-zero saat ada pemeriksaan FAIL', function (): void {
    $prevTrusted = getenv('TRUSTED_PROXIES');
    putenv('TRUSTED_PROXIES=');

    try {
        config([
            'app.env' => 'local',
            'app.debug' => true,
            'app.url' => 'http://localhost:8000',
            'session.secure' => false,
            'portal.trusted_proxies' => '',
        ]);

        $this->artisan('portal:preflight')
            ->expectsOutputToContain('FAIL')
            ->assertExitCode(1);
    } finally {
        if ($prevTrusted === false) {
            putenv('TRUSTED_PROXIES');
        } else {
            putenv("TRUSTED_PROXIES={$prevTrusted}");
        }
    }
});

test('perintah portal:make-admin tersedia sebagai alias admin:create', function (): void {
    expect(Artisan::all())->toHaveKey('portal:make-admin');
});
