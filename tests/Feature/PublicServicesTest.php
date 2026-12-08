<?php

use App\Enums\OfficeHoursSource;
use App\Enums\OfficeType;
use App\Models\Office;
use App\Models\OfficeHour;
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

    // Kantor dengan sumber official dan jadwal Senin-Jumat 08:00-16:00, Sabtu-Minggu tutup
    $officeOfficial = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Uji Jadwal Resmi',
        'slug' => 'kantor-uji-jadwal-resmi',
        'address' => 'Jl. Simulasi Pengujian No. 1',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'phone' => '0711-000091',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => OfficeHoursSource::Official,
    ]);

    for ($day = 0; $day <= 6; $day++) {
        $isWeekend = ($day === 0 || $day === 6);
        OfficeHour::query()->create([
            'office_id' => $officeOfficial->id,
            'day_of_week' => $day,
            'open_time' => $isWeekend ? null : '08:00:00',
            'close_time' => $isWeekend ? null : '16:00:00',
            'is_closed' => $isWeekend,
        ]);
    }
    $officeOfficial->load('hours');

    // Waktu Senin pukul 10:00 WIB (Jam Kerja)
    $mondayWorkHours = Carbon::parse('2026-11-23 10:00:00', 'Asia/Jakarta');
    $statusOpen = $businessHours->getStatus($officeOfficial, $mondayWorkHours);
    expect($statusOpen['status'])->toBe('open')
        ->and($statusOpen['badge'])->toBe('success');

    // Waktu Minggu (Hari Libur)
    $sundayClosed = Carbon::parse('2026-11-22 10:00:00', 'Asia/Jakarta');
    $statusSunday = $businessHours->getStatus($officeOfficial, $sundayClosed);
    expect($statusSunday['status'])->toBe('closed')
        ->and($statusSunday['badge'])->toBe('danger');

    // Kantor dengan hours_source google_maps statusnya unknown (penafian) meski punya baris jadwal
    $officeGoogleMaps = Office::query()->create([
        'type' => OfficeType::ServicePost,
        'name' => 'Kantor Uji Sumber Google Maps',
        'slug' => 'kantor-uji-google-maps',
        'address' => 'Jl. Simulasi Pengujian No. 2',
        'city' => 'Lubuklinggau',
        'province' => 'Sumatera Selatan',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => OfficeHoursSource::GoogleMaps,
    ]);

    OfficeHour::query()->create([
        'office_id' => $officeGoogleMaps->id,
        'day_of_week' => 1,
        'open_time' => '08:00:00',
        'close_time' => '16:00:00',
        'is_closed' => false,
    ]);

    $statusUnknown = $businessHours->getStatus($officeGoogleMaps->load('hours'), $mondayWorkHours);
    expect($statusUnknown['status'])->toBe('unknown')
        ->and($statusUnknown['badge'])->toBe('neutral');
});

test('service BusinessHours mengembalikan unknown bila hours_source official atau phone namun kantor tidak memiliki satu pun baris jadwal', function (): void {
    $businessHours = app(BusinessHours::class);
    $mondayWorkHours = Carbon::parse('2026-11-23 10:00:00', 'Asia/Jakarta');

    // 1. hours_source = official dengan 0 baris office_hours
    $officeOfficialEmpty = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Uji Official Tanpa Jadwal',
        'slug' => 'kantor-uji-official-tanpa-jadwal',
        'address' => 'Jl. Simulasi Pengujian No. 10',
        'city' => 'Kota Uji',
        'province' => 'Provinsi Uji',
        'phone' => '0711-000101',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => OfficeHoursSource::Official,
    ])->load('hours');

    $statusOfficial = $businessHours->getStatus($officeOfficialEmpty, $mondayWorkHours);
    expect($statusOfficial['status'])->toBe('unknown')
        ->and($statusOfficial['label'])->toBe('Jadwal Belum Terkonfirmasi')
        ->and($statusOfficial['badge'])->toBe('neutral')
        ->and($statusOfficial['note'])->toContain('Disarankan menghubungi');

    // 2. hours_source = phone dengan 0 baris office_hours
    $officePhoneEmpty = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Uji Phone Tanpa Jadwal',
        'slug' => 'kantor-uji-phone-tanpa-jadwal',
        'address' => 'Jl. Simulasi Pengujian No. 11',
        'city' => 'Kota Uji',
        'province' => 'Provinsi Uji',
        'phone' => '0711-000102',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => OfficeHoursSource::Phone,
    ])->load('hours');

    $statusPhone = $businessHours->getStatus($officePhoneEmpty, $mondayWorkHours);
    expect($statusPhone['status'])->toBe('unknown')
        ->and($statusPhone['label'])->toBe('Jadwal Belum Terkonfirmasi')
        ->and($statusPhone['badge'])->toBe('neutral')
        ->and($statusPhone['note'])->toContain('Disarankan menghubungi');

    // 3. Halaman publik /kantor/{slug} menerima currentStatus unknown dan merender state tanpa jam (03b)
    $response = $this->get(route('public.offices.detail', ['slug' => $officeOfficialEmpty->slug]));
    $response->assertOk()
        ->assertViewHas('currentStatus', fn (array $status): bool => $status['status'] === 'unknown'
            && $status['label'] === 'Jadwal Belum Terkonfirmasi'
            && $status['badge'] === 'neutral')
        ->assertSee('Jam layanan sedang diperbarui.')
        ->assertDontSee('Tutup Hari Ini');

    // 4. Kantor yang memiliki baris jadwal dan hari ini ditandai tutup tetap mengembalikan "Tutup Hari Ini"
    $officeWithClosedToday = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Uji Jadwal Tutup Hari Ini',
        'slug' => 'kantor-uji-jadwal-tutup-hari-ini',
        'address' => 'Jl. Simulasi Pengujian No. 12',
        'city' => 'Kota Uji',
        'province' => 'Provinsi Uji',
        'phone' => '0711-000103',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => OfficeHoursSource::Official,
    ]);

    OfficeHour::query()->create([
        'office_id' => $officeWithClosedToday->id,
        'day_of_week' => 1, // Senin
        'open_time' => null,
        'close_time' => null,
        'is_closed' => true,
    ]);

    $statusClosed = $businessHours->getStatus($officeWithClosedToday->load('hours'), $mondayWorkHours);
    expect($statusClosed['status'])->toBe('closed')
        ->and($statusClosed['label'])->toBe('Tutup Hari Ini')
        ->and($statusClosed['badge'])->toBe('danger');
});
