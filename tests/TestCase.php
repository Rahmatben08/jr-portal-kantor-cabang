<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Nama database yang diizinkan untuk menjalankan pengujian.
     */
    public const REQUIRED_TESTING_CONNECTION = 'pgsql';

    public const REQUIRED_TESTING_DATABASE = 'jr_portal_testing';

    /**
     * Memastikan pengujian hanya berjalan pada koneksi pgsql dan database jr_portal_testing
     * sebelum trait RefreshDatabase mengeksekusi migrasi.
     *
     * @return array<class-string, class-string>
     */
    protected function setUpTraits(): array
    {
        $connection = (string) config('database.default');
        $database = (string) config("database.connections.{$connection}.database");

        self::assertSafeTestingDatabase($connection, $database);

        return parent::setUpTraits();
    }

    /**
     * Memvalidasi koneksi dan nama database pengujian.
     *
     * @throws RuntimeException
     */
    public static function assertSafeTestingDatabase(string $connection, string $database): void
    {
        if ($connection !== self::REQUIRED_TESTING_CONNECTION || $database !== self::REQUIRED_TESTING_DATABASE) {
            throw new RuntimeException(sprintf(
                'Pengaman pengujian aktif: Tes menolak berjalan karena koneksi [%s] atau nama database [%s] bukan [%s / %s].',
                $connection,
                $database,
                self::REQUIRED_TESTING_CONNECTION,
                self::REQUIRED_TESTING_DATABASE,
            ));
        }
    }
}
