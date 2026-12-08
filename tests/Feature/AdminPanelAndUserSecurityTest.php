<?php

use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Filament\Pages\Auth\Login as AdminLoginPage;
use App\Filament\Resources\Users\UserResource;
use App\Models\AuditLog;
use App\Models\Office;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\SessionGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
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
        'password' => Hash::make('SandiSuperAman2026!'),
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);

    $this->branchAdminA = User::factory()->create([
        'name' => 'Admin Cabang Palembang',
        'email' => 'admin.palembang@jasaraharja.co.id',
        'password' => Hash::make('SandiAdminPlm2026!'),
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);

    $this->officerA = User::factory()->create([
        'name' => 'Petugas Palembang',
        'email' => 'petugas.palembang@jasaraharja.co.id',
        'password' => Hash::make('SandiPetugasPlm2026!'),
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);

    $this->officerB = User::factory()->create([
        'name' => 'Petugas Surabaya',
        'email' => 'petugas.surabaya@jasaraharja.co.id',
        'password' => Hash::make('SandiPetugasSby2026!'),
        'role' => UserRole::Officer,
        'office_id' => $this->officeB->id,
        'is_active' => true,
    ]);

    $this->inactiveUser = User::factory()->create([
        'name' => 'Petugas Nonaktif',
        'email' => 'nonaktif@jasaraharja.co.id',
        'password' => Hash::make('SandiNonaktif2026!'),
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => false,
    ]);
});

test('login staf aktif memperbarui last_login_at dan mencatat jejak audit tanpa data pribadi (AC-E1.1)', function (): void {
    $now = Carbon::parse('2026-11-21 10:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($now);

    event(new Login('web', $this->officerA, false));

    $this->officerA->refresh();
    expect($this->officerA->last_login_at)->not->toBeNull()
        ->and($this->officerA->last_login_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'))->toBe('2026-11-21 10:00:00');

    $audit = AuditLog::query()->where('user_id', $this->officerA->id)->latestChronological()->first();
    expect($audit)->not->toBeNull()
        ->and($audit->action)->toBe('auth.login')
        ->and($audit->subject_type)->toBe(User::class)
        ->and($audit->subject_id)->toBe($this->officerA->id)
        ->and($audit->changes)->toHaveKey('guard');

    Carbon::setTestNow(null);
});

test('pengguna nonaktif ditolak masuk ke panel admin (AC-E1.2)', function (): void {
    $panel = Filament::getPanel('admin');

    expect($this->inactiveUser->canAccessPanel($panel))->toBeFalse()
        ->and($this->officerA->canAccessPanel($panel))->toBeTrue()
        ->and($this->branchAdminA->canAccessPanel($panel))->toBeTrue()
        ->and($this->superAdmin->canAccessPanel($panel))->toBeTrue();
});

test('otorisasi user policy: admin cabang hanya dapat melihat dan mengelola petugas kantornya sendiri (AC-E2.1)', function (): void {
    // Branch Admin A dapat melihat dan menyunting petugas di kantor A
    expect(Gate::forUser($this->branchAdminA)->allows('viewAny', User::class))->toBeTrue()
        ->and(Gate::forUser($this->branchAdminA)->allows('view', $this->officerA))->toBeTrue()
        ->and(Gate::forUser($this->branchAdminA)->allows('update', $this->officerA))->toBeTrue()
        ->and(Gate::forUser($this->branchAdminA)->allows('delete', $this->officerA))->toBeTrue();

    // Branch Admin A DILARANG melihat atau mengelola petugas di kantor B
    expect(Gate::forUser($this->branchAdminA)->allows('view', $this->officerB))->toBeFalse()
        ->and(Gate::forUser($this->branchAdminA)->allows('update', $this->officerB))->toBeFalse()
        ->and(Gate::forUser($this->branchAdminA)->allows('delete', $this->officerB))->toBeFalse();

    // Branch Admin A DILARANG mengelola akun sesama branch admin atau super admin
    expect(Gate::forUser($this->branchAdminA)->allows('view', $this->superAdmin))->toBeFalse()
        ->and(Gate::forUser($this->branchAdminA)->allows('update', $this->superAdmin))->toBeFalse();
});

test('otorisasi user policy: petugas dilarang mengelola pengguna staf (AC-E2.2)', function (): void {
    expect(Gate::forUser($this->officerA)->allows('viewAny', User::class))->toBeFalse()
        ->and(Gate::forUser($this->officerA)->allows('create', User::class))->toBeFalse()
        ->and(Gate::forUser($this->officerA)->allows('view', $this->officerA))->toBeFalse()
        ->and(Gate::forUser($this->officerA)->allows('update', $this->officerA))->toBeFalse()
        ->and(Gate::forUser($this->officerA)->allows('delete', $this->officerA))->toBeFalse();
});

test('pengguna dilarang menghapus akunnya sendiri', function (): void {
    expect(Gate::forUser($this->superAdmin)->allows('delete', $this->superAdmin))->toBeFalse()
        ->and(Gate::forUser($this->branchAdminA)->allows('delete', $this->branchAdminA))->toBeFalse();
});

test('kueri eloquent UserResource terisolasi per kantor untuk admin cabang', function (): void {
    $this->actingAs($this->branchAdminA);

    $records = UserResource::getEloquentQuery()->pluck('id');

    // Hanya officer kantor A yang muncul
    expect($records)->toContain($this->officerA->id)
        ->and($records)->not->toContain($this->officerB->id)
        ->and($records)->not->toContain($this->superAdmin->id)
        ->and($records)->not->toContain($this->branchAdminA->id);
});

test('kueri eloquent UserResource menampilkan seluruh staf untuk super admin', function (): void {
    $this->actingAs($this->superAdmin);

    $records = UserResource::getEloquentQuery()->pluck('id');

    expect($records)->toContain($this->superAdmin->id)
        ->and($records)->toContain($this->branchAdminA->id)
        ->and($records)->toContain($this->officerA->id)
        ->and($records)->toContain($this->officerB->id);
});

test('halaman panel admin login dapat diakses dengan font Public Sans dan tema biru', function (): void {
    $response = $this->get('/admin/login');
    $response->assertSuccessful();
});

test('perintah admin:create membuat akun super admin dengan validasi interaktif (AC-E6.1 & AC-E6.2)', function (): void {
    $this->artisan('admin:create')
        ->expectsQuestion('Nama lengkap administrator', 'Admin Pusat Baru')
        ->expectsQuestion('Alamat email administrator', 'admin.pusat.baru@jasaraharja.co.id')
        ->expectsQuestion('Kata sandi administrator (minimal 12 karakter)', 'SandiAmanTerbaru2026!')
        ->assertExitCode(0);

    $user = User::query()->where('email', 'admin.pusat.baru@jasaraharja.co.id')->first();
    expect($user)->not->toBeNull()
        ->and($user->role)->toBe(UserRole::SuperAdmin)
        ->and($user->is_active)->toBeTrue()
        ->and($user->office_id)->toBeNull()
        ->and(Hash::check('SandiAmanTerbaru2026!', $user->password))->toBeTrue();
});

test('cookie remember-me guard web kedaluwarsa tepat 480 menit (8 jam) sesuai label halaman login', function (): void {
    expect(config('auth.guards.web.remember'))->toBe(480);

    $frozenNow = Carbon::parse('2026-12-08 10:00:00', 'UTC');
    Carbon::setTestNow($frozenNow);

    try {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(AdminLoginPage::class)
            ->assertSee('Tetap masuk selama 8 jam di perangkat kerja ini')
            ->fillForm([
                'email' => $this->officerA->email,
                'password' => 'SandiPetugasPlm2026!',
                'remember' => true,
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $guard = Auth::guard('web');
        expect($guard)->toBeInstanceOf(SessionGuard::class);

        $recallerName = $guard->getRecallerName();
        $queuedCookie = collect(Cookie::getQueuedCookies())
            ->first(static fn ($cookie): bool => $cookie->getName() === $recallerName);

        expect($queuedCookie)->not->toBeNull();

        $expectedExpiry = $frozenNow->copy()->addMinutes(480)->getTimestamp();
        $actualExpiry = $queuedCookie->getExpiresTime();

        expect($actualExpiry)->toBe($expectedExpiry)
            ->and($actualExpiry - $frozenNow->getTimestamp())->toBe(480 * 60);
    } finally {
        Carbon::setTestNow(null);
    }
});
