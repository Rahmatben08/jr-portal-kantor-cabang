<?php

use App\Models\Office;
use App\Services\BusinessHours;
use App\Services\GuideResolver;
use App\Services\OfficeSearch;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
    $this->artisan('offices:import');
});

test('service OfficeSearch melakukan pencarian kantor dan filter kota/provinsi dengan benar', function (): void {
    $searchService = app(OfficeSearch::class);

    // Pencarian dengan kata kunci
    $resultPalembang = $searchService->search(keyword: 'palembang');
    expect($resultPalembang->total())->toBeGreaterThanOrEqual(1)
        ->and($resultPalembang->items()[0]->city)->toBe('Palembang');

    // Filter berdasarkan provinsi
    $resultSumsel = $searchService->search(province: 'Sumatera Selatan');
    expect($resultSumsel->total())->toBe(5); // 1 Cabang + 4 KPJR

    // Opsi filter dari cache
    $options = $searchService->getFilterOptions();
    expect($options['provinces'])->toContain('Sumatera Selatan', 'Jawa Timur', 'Jawa Tengah')
        ->and($options['cities'])->toContain('Palembang', 'Surabaya', 'Semarang');
});

test('service GuideResolver menguraikan skenario santunan dan menyajikan perbandingan rezim untuk pilihan unknown', function (): void {
    $resolver = app(GuideResolver::class);

    // Resolusi skenario luka - lalu lintas jalan
    $lukaRoad = $resolver->resolve(scenarioCode: 'luka', coverageType: 'road_traffic');
    expect($lukaRoad['scenario'])->not->toBeNull()
        ->and($lukaRoad['documents']->count())->toBeGreaterThan(0)
        ->and($lukaRoad['benefits']->count())->toBeGreaterThan(0)
        ->and($lukaRoad['comparison'])->toBeNull();

    // Resolusi skenario luka - angkutan umum udara (plafon Rp25 juta)
    $lukaAir = $resolver->resolve(scenarioCode: 'luka', coverageType: 'public_transport', transportMode: 'air');
    $airMedical = $lukaAir['benefits']->firstWhere('code', 'MEDICAL_PUB_AIR');
    expect($airMedical)->not->toBeNull()
        ->and($airMedical->amount)->toBe(25000000);

    // Resolusi skenario meninggal - unknown (menghasilkan perbandingan dua rezim)
    $meninggalUnknown = $resolver->resolve(scenarioCode: 'meninggal', coverageType: 'unknown');
    expect($meninggalUnknown['comparison'])->not->toBeNull()
        ->and($meninggalUnknown['comparison']['road_traffic']->count())->toBeGreaterThan(0)
        ->and($meninggalUnknown['comparison']['public_transport']->count())->toBeGreaterThan(0);
});

test('service BusinessHours menentukan status operasional kantor secara akurat berdasarkan jadwal', function (): void {
    $businessHours = app(BusinessHours::class);
    $officeSumsel = Office::query()->where('slug', 'cabang-sumatera-selatan')->firstOrFail();

    // Waktu Senin pukul 10:00 WIB (Jam Kerja)
    $mondayWorkHours = Carbon::parse('2026-11-23 10:00:00', 'Asia/Jakarta');
    $statusOpen = $businessHours->getStatus($officeSumsel, $mondayWorkHours);
    expect($statusOpen['status'])->toBe('open')
        ->and($statusOpen['badge'])->toBe('success');

    // Waktu Minggu (Hari Libur)
    $sundayClosed = Carbon::parse('2026-11-22 10:00:00', 'Asia/Jakarta');
    $statusSunday = $businessHours->getStatus($officeSumsel, $sundayClosed);
    expect($statusSunday['status'])->toBe('closed')
        ->and($statusSunday['badge'])->toBe('danger');

    // Kantor dengan hours_source google_maps (KPJR Lubuklinggau) statusnya unknown (penafian)
    $officeLubuklinggau = Office::query()->where('slug', 'kpjr-lubuklinggau')->firstOrFail();
    $statusUnknown = $businessHours->getStatus($officeLubuklinggau, $mondayWorkHours);
    expect($statusUnknown['status'])->toBe('unknown')
        ->and($statusUnknown['badge'])->toBe('neutral');
});
