<?php

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

test('halaman beranda menampilkan penanda prototipe penelitian', function (): void {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSeeText('Prototipe penelitian');
});

test('endpoint health check /up merespons dengan status 200', function (): void {
    $response = $this->get('/up');

    $response->assertOk();
});

test('halaman login panel admin Filament dapat diakses di /admin/login', function (): void {
    $response = $this->get('/admin/login');

    $response->assertOk();
});

test('ekstensi PostgreSQL pg_trgm dan unaccent aktif di database', function (): void {
    $extensions = DB::table('pg_extension')
        ->whereIn('extname', ['pg_trgm', 'unaccent'])
        ->pluck('extname')
        ->all();

    expect($extensions)->toContain('pg_trgm', 'unaccent');

    // Membuktikan fungsi unaccent dan similarity (pg_trgm) dapat dieksekusi di PostgreSQL
    $result = DB::selectOne("SELECT unaccent('Sürabaya') AS clean_text, similarity('surabaya', 'surabya') AS sim");

    expect($result->clean_text)->toBe('Surabaya')
        ->and((float) $result->sim)->toBeGreaterThan(0.5);
});

test('perintah artisan admin:create membuat akun administrator secara interaktif', function (): void {
    $this->artisan('admin:create')
        ->expectsQuestion('Nama lengkap administrator', 'Admin Pusat Uji')
        ->expectsQuestion('Alamat email administrator', 'admin.uji@example.test')
        ->expectsQuestion('Kata sandi administrator (minimal 12 karakter)', 'SandiKu4t#2026!')
        ->assertSuccessful();

    $user = User::query()->where('email', 'admin.uji@example.test')->first();

    expect($user)->not->toBeNull()
        ->and($user?->name)->toBe('Admin Pusat Uji')
        ->and(Hash::check('SandiKu4t#2026!', (string) $user?->password))->toBeTrue();

    // Akun super_admin baru tanpa 2FA wajib diarahkan ke halaman pengaturan 2FA
    $this->actingAs($user)
        ->get('/admin')
        ->assertRedirect((string) Filament::getSetUpRequiredMultiFactorAuthenticationUrl());

    // Setelah 2FA aktif, akses ke dasbor /admin diizinkan
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->actingAs($user)
        ->get('/admin')
        ->assertOk();
});
