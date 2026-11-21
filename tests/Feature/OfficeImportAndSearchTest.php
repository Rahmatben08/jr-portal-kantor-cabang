<?php

use App\Models\Office;
use Illuminate\Support\Facades\DB;

test('perintah offices:import dalam mode dry-run tidak mengubah isi database', function (): void {
    $initialCount = Office::count();

    $this->artisan('offices:import --dry-run')
        ->assertSuccessful()
        ->expectsOutputToContain('MODE SIMULASI / DRY-RUN');

    expect(Office::count())->toBe($initialCount);
});

test('perintah offices:import mengimpor data kantor dan menghubungkan relasi induk anak secara idempoten', function (): void {
    $this->artisan('offices:import')
        ->assertSuccessful();

    $totalOffices = Office::count();
    expect($totalOffices)->toBeGreaterThanOrEqual(8);

    // Memverifikasi relasi induk: Kantor Cabang Sumatera Selatan berinduk ke Kantor Pusat
    $pusat = Office::query()->where('slug', 'kantor-pusat')->first();
    $sumsel = Office::query()->where('slug', 'cabang-sumatera-selatan')->first();
    $baturaja = Office::query()->where('slug', 'kpjr-baturaja')->first();

    expect($pusat)->not->toBeNull()
        ->and($sumsel)->not->toBeNull()
        ->and($baturaja)->not->toBeNull()
        ->and($sumsel->parent_id)->toBe($pusat->id)
        ->and($baturaja->parent_id)->toBe($sumsel->id);

    // Memverifikasi anak-anak cabang Sumatera Selatan memiliki minimal 4 KPJR
    expect($sumsel->children()->count())->toBe(4);

    // Menjalankan impor kedua kali untuk membuktikan sifat idempoten
    $this->artisan('offices:import')
        ->assertSuccessful();

    expect(Office::count())->toBe($totalOffices);
});

test('pencarian kantor PostgreSQL toleran terhadap salah ketik (typo) menggunakan ekstensi pg_trgm dan unaccent', function (): void {
    $this->artisan('offices:import');

    // Pencarian typo "palembng" harus menemukan Kantor Cabang Sumatera Selatan (kota: Palembang)
    $results = DB::table('offices')
        ->whereRaw("similarity(unaccent(city), 'palembng') > 0.4 OR similarity(unaccent(name), 'palembng') > 0.4")
        ->orderByRaw("similarity(unaccent(city), 'palembng') DESC")
        ->get();

    expect($results->count())->toBeGreaterThan(0)
        ->and($results->first()->city)->toBe('Palembang');

    // Pencarian typo "surabya" harus menemukan Kantor Cabang Utama Jawa Timur (kota: Surabaya)
    $resultsSurabaya = DB::table('offices')
        ->whereRaw("similarity(unaccent(city), 'surabya') > 0.4 OR similarity(unaccent(name), 'surabya') > 0.4")
        ->get();

    expect($resultsSurabaya->count())->toBeGreaterThan(0)
        ->and($resultsSurabaya->first()->city)->toBe('Surabaya');
});

test('perintah offices:report menyajikan tabel ringkasan dan statistik kantor secara informatif', function (): void {
    $this->artisan('offices:import');

    $this->artisan('offices:report')
        ->assertSuccessful()
        ->expectsOutputToContain('Statistik: Total');
});
