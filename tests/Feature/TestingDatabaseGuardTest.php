<?php

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

test('pengujian berjalan menggunakan koneksi pgsql dan database jr_portal_testing', function (): void {
    expect(config('database.default'))->toBe('pgsql')
        ->and(DB::connection()->getDriverName())->toBe('pgsql')
        ->and(DB::connection()->getDatabaseName())->toBe('jr_portal_testing');
});

test('pengaman pengujian menolak berjalan bila nama database bukan jr_portal_testing atau koneksi bukan pgsql', function (string $connection, string $database): void {
    expect(fn () => TestCase::assertSafeTestingDatabase($connection, $database))
        ->toThrow(RuntimeException::class, 'Pengaman pengujian aktif');
})->with([
    'database utama produksi/lokal' => ['pgsql', 'jr_portal'],
    'database default postgres' => ['pgsql', 'postgres'],
    'database kosong' => ['pgsql', ''],
    'sqlite memory' => ['sqlite', ':memory:'],
    'koneksi mysql dengan nama benar' => ['mysql', 'jr_portal_testing'],
]);
