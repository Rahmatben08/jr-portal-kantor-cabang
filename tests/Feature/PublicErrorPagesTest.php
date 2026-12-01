<?php

use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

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

test('galat server mengembalikan HTTP 500 dengan tampilan portal sesuai Figma 18-Error-500', function (): void {
    config(['app.debug' => false]);

    Route::get('/_uji-galat-500-b1', fn () => abort(500));

    $response = $this->get('/_uji-galat-500-b1');

    $response->assertStatus(500);
    $response->assertSee('Portal Informasi Kantor Cabang');
    $response->assertSee('500');
    $response->assertSee('Maaf, ada kendala sementara');
    $response->assertSee('Halaman ini belum bisa dimuat karena ada kendala sementara pada sistem portal kami.');
    $response->assertSee('Coba Lagi');
    $response->assertSee('Ke Beranda');
    $response->assertSee('Tentang portal ini');
});
