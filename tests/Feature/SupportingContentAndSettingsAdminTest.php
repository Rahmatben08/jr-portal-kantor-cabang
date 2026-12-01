<?php

use App\Enums\OfficeType;
use App\Enums\PostType;
use App\Enums\UserRole;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\CannedResponses\CannedResponseResource;
use App\Filament\Resources\Faqs\FaqResource;
use App\Filament\Resources\Posts\PostResource;
use App\Models\AuditLog;
use App\Models\CannedResponse;
use App\Models\Office;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->officeA = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Palembang',
        'slug' => 'kantor-cabang-palembang',
        'address' => 'Jl. Rivai Palembang',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'is_active' => true,
    ]);

    $this->officeB = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Surabaya',
        'slug' => 'kantor-cabang-surabaya',
        'address' => 'Jl. Diponegoro Surabaya',
        'city' => 'Surabaya',
        'province' => 'Jawa Timur',
        'is_active' => true,
    ]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Super Administrator',
        'email' => 'superadmin@jasaraharja.co.id',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);

    $this->branchAdmin = User::factory()->create([
        'name' => 'Admin Cabang Palembang',
        'email' => 'admin.palembang@jasaraharja.co.id',
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);

    $this->officer = User::factory()->create([
        'name' => 'Petugas Palembang',
        'email' => 'petugas.palembang@jasaraharja.co.id',
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);
});

test('model Post membersihkan tag berbahaya script dan iframe secara otomatis (BL-6.4)', function (): void {
    $dirtyHtml = '<p>Berita resmi Jasa Raharja</p><script>alert("XSS")</script><iframe src="https://evil.com"></iframe><a href="javascript:steal()" onclick="hack()">Klik</a>';

    $post = Post::query()->create([
        'type' => PostType::News,
        'title' => 'Uji Sanitasi Konten',
        'slug' => 'uji-sanitasi-konten',
        'body' => $dirtyHtml,
        'published_at' => now(),
    ]);

    expect($post->body)->not->toContain('<script>')
        ->and($post->body)->not->toContain('alert("XSS")')
        ->and($post->body)->not->toContain('<iframe')
        ->and($post->body)->not->toContain('onclick')
        ->and($post->body)->toContain('Berita resmi Jasa Raharja');
});

test('otorisasi resource FAQ, Berita, dan Pengaturan (BL-6.4)', function (): void {
    $this->actingAs($this->superAdmin);
    expect(FaqResource::canViewAny())->toBeTrue()
        ->and(PostResource::canViewAny())->toBeTrue()
        ->and(ManageSettings::canAccess())->toBeTrue();

    $this->actingAs($this->branchAdmin);
    expect(FaqResource::canViewAny())->toBeTrue()
        ->and(PostResource::canViewAny())->toBeTrue()
        ->and(ManageSettings::canAccess())->toBeFalse(); // Pengaturan hanya untuk super admin

    $this->actingAs($this->officer);
    expect(ManageSettings::canAccess())->toBeFalse();
});

test('halaman ManageSettings menyimpan parameter SLA dan otomatis menaikkan versi persetujuan saat teks berubah (BL-6.4)', function (): void {
    Setting::query()->updateOrCreate(['key' => 'consent_version'], ['value' => '1.0']);
    Setting::query()->updateOrCreate(['key' => 'consent_text'], ['value' => 'Teks persetujuan awal versi satu titik nol.']);

    $this->actingAs($this->superAdmin);

    Livewire::test(ManageSettings::class)
        ->assertSet('consent_version', '1.0')
        ->set('sla_first_response_days', 2)
        ->set('auto_close_days', 21)
        ->set('anonymize_after_months', 24)
        ->set('consent_text', 'Teks klausul persetujuan baru yang telah diperbarui sesuai regulasi 2026.')
        ->call('save')
        ->assertHasNoErrors();

    // Verifikasi nilai baru di database
    expect((int) Setting::getValue('sla_first_response_days'))->toBe(2)
        ->and((int) Setting::getValue('auto_close_days'))->toBe(21)
        ->and((int) Setting::getValue('anonymize_after_months'))->toBe(24)
        ->and(Setting::getValue('consent_version'))->toBe('1.1'); // Versi naik dari 1.0 ke 1.1

    // Jejak audit tercatat
    $audit = AuditLog::query()->where('action', 'settings.updated')->latestChronological()->first();
    expect($audit)->not->toBeNull()
        ->and($audit->user_id)->toBe($this->superAdmin->id)
        ->and($audit->changes['consent_version'])->toBe('1.1');
});

test('kueri CannedResponseResource menampilkan templat kantor sendiri dan templat nasional untuk petugas', function (): void {
    // Templat nasional (office_id = null)
    $nationalTpl = CannedResponse::query()->create([
        'title' => 'Salam Pembuka Nasional',
        'body' => 'Terima kasih telah menghubungi Jasa Raharja.',
        'office_id' => null,
    ]);

    // Templat kantor Palembang
    $officeATpl = CannedResponse::query()->create([
        'title' => 'Jam Layanan Palembang',
        'body' => 'Jam layanan kantor Rivai Palembang.',
        'office_id' => $this->officeA->id,
    ]);

    // Templat kantor Surabaya
    $officeBTpl = CannedResponse::query()->create([
        'title' => 'Lokasi Surabaya',
        'body' => 'Alamat kantor Diponegoro Surabaya.',
        'office_id' => $this->officeB->id,
    ]);

    // Petugas Palembang melihat templat Palembang dan Nasional, tapi TIDAK melihat Surabaya
    $this->actingAs($this->officer);
    $records = CannedResponseResource::getEloquentQuery()->pluck('id');

    expect($records)->toContain($nationalTpl->id)
        ->and($records)->toContain($officeATpl->id)
        ->and($records)->not->toContain($officeBTpl->id);
});
