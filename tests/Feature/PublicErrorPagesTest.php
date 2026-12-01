<?php

use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(SettingSeeder::class);
});

test('rute tidak dikenal mengembalikan HTTP 404 dengan tampilan portal sesuai Figma 17-Error-404', function (): void {
    $response = $this->get('/halaman-yang-tidak-tersedia-uji-404');

    $response->assertStatus(404);
    $response->assertSee('Portal Informasi Kantor Cabang');
    $response->assertSee('404');
    $response->assertSee('Maaf, halaman ini tidak ditemukan');
    $response->assertSee('Halaman yang Anda cari mungkin sudah dipindahkan atau tidak tersedia.');
    $response->assertSee('Kembali ke Beranda');
    $response->assertSee('Tentang portal ini');
});
