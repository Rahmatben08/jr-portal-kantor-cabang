<?php

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

test('trigger database mengisi kolom search_vector pada offices secara otomatis', function (): void {
    $officeId = DB::table('offices')->insertGetId([
        'type' => 'branch',
        'name' => 'Kantor Cabang Utama Palembang',
        'slug' => 'kantor-cabang-utama-palembang',
        'address' => 'Jl. Kapten A. Rivai No. 18',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'postal_code' => '30129',
        'phone' => '0711-351224',
        'handles_claims' => true,
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $office = DB::table('offices')->where('id', $officeId)->first();

    expect($office->search_vector)->not->toBeNull()
        ->and($office->search_vector)->toContain('palembang');
});

test('indeks parsial unik pada offices.slug mengizinkan slug sama setelah soft delete', function (): void {
    $firstId = DB::table('offices')->insertGetId([
        'type' => 'branch',
        'name' => 'Cabang Uji Slug',
        'slug' => 'cabang-uji-slug',
        'address' => 'Jl. Uji No. 1',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'deleted_at' => now(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Insert kedua dengan slug sama harus berhasil karena baris pertama di-soft-delete
    $secondId = DB::table('offices')->insertGetId([
        'type' => 'branch',
        'name' => 'Cabang Uji Slug Baru',
        'slug' => 'cabang-uji-slug',
        'address' => 'Jl. Uji No. 2',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'deleted_at' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect($secondId)->toBeGreaterThan($firstId);

    // Insert ketiga dengan slug sama tanpa soft delete wajib gagal karena melanggar indeks unik
    expect(fn () => DB::table('offices')->insert([
        'type' => 'branch',
        'name' => 'Cabang Uji Slug Duplikat',
        'slug' => 'cabang-uji-slug',
        'address' => 'Jl. Uji No. 3',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'deleted_at' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});

test('konstrain check pada offices menolak type di luar enum yang ditentukan', function (): void {
    expect(fn () => DB::table('offices')->insert([
        'type' => 'invalid_type',
        'name' => 'Kantor Fiktif',
        'slug' => 'kantor-fiktif',
        'address' => 'Jl. Antah Berantah',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});

test('konstrain check pada benefit_rules menolak nominal negatif', function (): void {
    $regId = DB::table('regulations')->insertGetId([
        'code' => 'PMK-TEST-01',
        'title' => 'PMK Uji Aturan Santunan',
        'type' => 'pmk',
        'number' => '16/PMK.010/2017',
        'year' => 2017,
        'source_url' => 'https://jdih.kemenkeu.go.id',
        'effective_from' => '2017-06-01',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(fn () => DB::table('benefit_rules')->insert([
        'code' => 'MENINGGAL_TEST',
        'name' => 'Santunan Meninggal Dunia Uji',
        'coverage_type' => 'road_traffic',
        'kind' => 'fixed',
        'amount' => -50000000,
        'regulation_id' => $regId,
        'effective_from' => '2017-06-01',
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});

test('kunci unik gabungan COALESCE pada benefit_rules mencegah duplikasi aturan aktif', function (): void {
    $regId = DB::table('regulations')->where('code', 'PMK-TEST-01')->value('id') ?? DB::table('regulations')->insertGetId([
        'code' => 'PMK-TEST-01',
        'title' => 'PMK Uji Aturan Santunan',
        'type' => 'pmk',
        'number' => '16/PMK.010/2017',
        'year' => 2017,
        'source_url' => 'https://jdih.kemenkeu.go.id',
        'effective_from' => '2017-06-01',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('benefit_rules')->insert([
        'code' => 'KUBUR_TEST',
        'name' => 'Biaya Penguburan Uji',
        'coverage_type' => 'road_traffic',
        'transport_mode' => null,
        'kind' => 'fixed',
        'amount' => 4000000,
        'regulation_id' => $regId,
        'effective_from' => '2017-06-01',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Insert kedua dengan transport_mode null yang sama harus ditolak oleh indeks COALESCE
    expect(fn () => DB::table('benefit_rules')->insert([
        'code' => 'KUBUR_TEST',
        'name' => 'Biaya Penguburan Duplikat',
        'coverage_type' => 'road_traffic',
        'transport_mode' => null,
        'kind' => 'fixed',
        'amount' => 4000000,
        'regulation_id' => $regId,
        'effective_from' => '2017-06-01',
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});

test('konstrain check pada consultations mewajibkan minimal salah satu dari email atau telepon', function (): void {
    $officeId = DB::table('offices')->first()->id ?? DB::table('offices')->insertGetId([
        'type' => 'branch',
        'name' => 'Kantor Cabang Uji Konsultasi',
        'slug' => 'cabang-uji-konsultasi',
        'address' => 'Jl. Uji No. 9',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Tanpa email DAN tanpa telepon wajib ditolak
    expect(fn () => DB::table('consultations')->insert([
        'ticket_code' => 'KS-20261121-TEST',
        'pin_hash' => hash('sha256', '123456'),
        'office_id' => $officeId,
        'topic' => 'documents',
        'requester_name' => 'Pemohon Uji',
        'requester_email' => null,
        'requester_phone' => null,
        'subject' => 'Subjek Pertanyaan Uji',
        'status' => 'new',
        'consent_version' => 'v1.0',
        'consented_at' => now(),
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});

test('konstrain check pada consultation_feedbacks menolak rating di luar skala 1 sampai 5', function (): void {
    $officeId = DB::table('offices')->first()?->id ?? DB::table('offices')->insertGetId([
        'type' => 'branch',
        'name' => 'Kantor Cabang Uji Rating',
        'slug' => 'cabang-uji-rating',
        'address' => 'Jl. Uji No. 10',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $consId = DB::table('consultations')->insertGetId([
        'ticket_code' => 'KS-20261121-RATG',
        'pin_hash' => hash('sha256', '123456'),
        'office_id' => $officeId,
        'topic' => 'documents',
        'requester_name' => 'Pemohon Uji Rating',
        'requester_email' => 'pemohon.rating@example.test',
        'subject' => 'Subjek Uji Rating',
        'status' => 'answered',
        'consent_version' => 'v1.0',
        'consented_at' => now(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(fn () => DB::table('consultation_feedbacks')->insert([
        'consultation_id' => $consId,
        'rating' => 6, // Rating 6 di luar skala 1-5
        'comment' => 'Komentar Uji',
        'created_at' => now(),
    ]))->toThrow(QueryException::class);
});
