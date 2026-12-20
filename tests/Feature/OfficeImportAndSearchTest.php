<?php

use App\Enums\UserRole;
use App\Models\Office;
use App\Models\User;
use App\Services\OfficeSearch;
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

test('berkas offices_sample.csv hanya memuat fakta terverifikasi pada kantor pusat dan melabeli semua cabang non-pusat sebagai Data Fiktif tanpa email korporat atau placeholder cid', function (): void {
    $csvPath = database_path('data/offices_sample.csv');
    expect(file_exists($csvPath))->toBeTrue();

    $handle = fopen($csvPath, 'r');
    expect($handle)->not->toBeFalse();

    $headers = fgetcsv($handle);
    expect($headers)->toBeArray();

    $rows = [];
    while (($row = fgetcsv($handle)) !== false) {
        expect(count($row))->toBe(count($headers));
        $rows[] = array_combine($headers, $row);
    }
    fclose($handle);

    expect($rows)->toHaveCount(8);

    foreach ($rows as $row) {
        // Tidak ada email @jasaraharja.co.id yang belum terverifikasi di baris mana pun
        expect(strtolower((string) $row['email']))->not->toContain('@jasaraharja.co.id');

        // Tidak ada maps_url placeholder ?cid=
        expect((string) $row['maps_url'])->not->toContain('?cid=');

        // Koordinat dikosongkan karena tidak dipakai fitur publik
        expect($row['latitude'])->toBe('')
            ->and($row['longitude'])->toBe('');

        // Semua baris memakai hours_source = unknown
        expect($row['hours_source'])->toBe('unknown');

        if ($row['type'] === 'head_office') {
            expect($row['slug'])->toBe('kantor-pusat')
                ->and($row['address'])->toBe('Jl. H.R. Rasuna Said Kav. C-2, Kuningan, Jakarta 12920')
                ->and($row['phone'])->toBe('021-5203454')
                ->and($row['email'])->toBe('')
                ->and($row['maps_url'])->toBe('')
                ->and($row['source_url'])->toBe('https://jasaraharja.co.id/en');
        } else {
            expect($row['name'])->toEndWith(' (Data Fiktif)')
                ->and(strtolower((string) $row['address']))->toContain('fiktif')
                ->and($row['phone'])->toBe('')
                ->and($row['email'])->toBe('')
                ->and($row['maps_url'])->toBe('')
                ->and($row['source_url'])->toBe('')
                ->and(strtolower((string) $row['hours_note']))->toContain('contoh penelitian');
        }
    }
});

test('perintah offices:import memperbarui baris lama per slug tanpa duplikat, mempertahankan ID, dan tidak menimpa baris yang sudah diubah admin tanpa konfirmasi atau --force', function (): void {
    $this->artisan('offices:import')->assertSuccessful();

    $sumsel = Office::query()->where('slug', 'cabang-sumatera-selatan')->firstOrFail();
    $jatim = Office::query()->where('slug', 'cabang-utama-jawa-timur')->firstOrFail();
    $originalSumselId = $sumsel->id;
    $originalCount = Office::count();

    // Karena hours_source = unknown, impor tidak boleh mengarang jadwal jam operasional
    expect($sumsel->hours()->count())->toBe(0);

    // Simulasikan perubahan oleh admin terautentikasi pada cabang Sumatera Selatan (tercatat di AuditLog)
    $superAdmin = User::factory()->create([
        'name' => 'Admin Penguji Impor',
        'email' => 'admin.impor@simulasi.test',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);
    $this->actingAs($superAdmin);

    $sumsel->update([
        'address' => 'Jl. Terverifikasi Admin No. 77',
        'phone' => '0711-888999',
    ]);

    // Ubah baris lain langsung di DB (tanpa jejak edit admin) untuk membuktikan upsert ulang memperbaruinya
    DB::table('offices')->where('id', $jatim->id)->update([
        'name' => 'Nama Lama Sebelum Impor Ulang',
    ]);

    auth()->logout();

    // 1. Mode interaktif menolak konfirmasi -> baris diubah admin TIDAK ditimpa, baris non-edit diperbarui tanpa duplikat
    $this->artisan('offices:import')
        ->expectsConfirmation(
            'Kantor [cabang-sumatera-selatan] sudah pernah diubah atau diverifikasi admin. Timpa dari CSV?',
            'no'
        )
        ->assertSuccessful()
        ->expectsOutputToContain('dilewati');

    $sumsel->refresh();
    $jatim->refresh();

    expect(Office::count())->toBe($originalCount)
        ->and($sumsel->id)->toBe($originalSumselId)
        ->and($sumsel->address)->toBe('Jl. Terverifikasi Admin No. 77')
        ->and($sumsel->phone)->toBe('0711-888999')
        ->and($jatim->name)->toBe('PT Jasa Raharja Cabang Utama Jawa Timur (Data Fiktif)');

    // 2. Mode non-interaktif (--no-interaction) tanpa --force juga tidak menimpa baris yang diubah admin
    $this->artisan('offices:import --no-interaction')
        ->assertSuccessful()
        ->expectsOutputToContain('dilewati');

    $sumsel->refresh();
    expect($sumsel->address)->toBe('Jl. Terverifikasi Admin No. 77')
        ->and($sumsel->phone)->toBe('0711-888999');

    // 3. Dengan --force, baris yang diubah admin ditimpa sesuai CSV dengan ID tetap
    $this->artisan('offices:import --force')->assertSuccessful();

    $sumsel->refresh();
    expect(Office::count())->toBe($originalCount)
        ->and($sumsel->id)->toBe($originalSumselId)
        ->and($sumsel->name)->toBe('PT Jasa Raharja Cabang Sumatera Selatan (Data Fiktif)')
        ->and($sumsel->phone)->toBeNull();
});

test('OfficeSearch menemukan kantor untuk kata kunci salah ketik dan berdiakritik dengan indeks trigram fungsional', function (): void {
    Office::query()->create([
        'slug' => 'kantor-uji-palembang-fiktif',
        'type' => 'branch',
        'name' => 'Kantor Cabang Palembang (Data Fiktif)',
        'address' => 'Jl. Contoh No. 10, Palembang',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'is_active' => true,
        'hours_source' => 'unknown',
    ]);

    Office::query()->create([
        'slug' => 'kantor-uji-surabaya-fiktif',
        'type' => 'branch',
        'name' => 'Kantor Cabang Surabaya (Data Fiktif)',
        'address' => 'Jl. Contoh No. 20, Surabaya',
        'city' => 'Surabaya',
        'province' => 'Jawa Timur',
        'is_active' => true,
        'hours_source' => 'unknown',
    ]);

    $search = app(OfficeSearch::class);

    // Salah ketik
    $typoPalembang = $search->search(keyword: 'palmbang');
    expect($typoPalembang->pluck('slug')->all())->toContain('kantor-uji-palembang-fiktif');

    $typoSurabaya = $search->search(keyword: 'surabya');
    expect($typoSurabaya->pluck('slug')->all())->toContain('kantor-uji-surabaya-fiktif');

    // Diakritik (unaccent)
    $diacriticPalembang = $search->search(keyword: 'Palémbáng');
    expect($diacriticPalembang->pluck('slug')->all())->toContain('kantor-uji-palembang-fiktif');

    $diacriticSurabaya = $search->search(keyword: 'Sùrabàyà');
    expect($diacriticSurabaya->pluck('slug')->all())->toContain('kantor-uji-surabaya-fiktif');
});
