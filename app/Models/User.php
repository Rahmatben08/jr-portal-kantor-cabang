<?php

namespace App\Models;

use App\Enums\UserRole;
use Carbon\CarbonImmutable;
use Database\Factories\UserFactory;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthentication;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthenticationRecovery;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property UserRole $role
 * @property int|null $office_id
 * @property bool $is_active
 * @property CarbonImmutable|null $last_login_at
 * @property-read Office|null $office
 */
class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, InteractsWithAppAuthentication, InteractsWithAppAuthenticationRecovery, Notifiable;

    /**
     * Kolom yang diizinkan untuk mass assignment secara eksplisit.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'office_id',
        'is_active',
        'last_login_at',
        'app_authentication_secret',
        'app_authentication_recovery_codes',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'app_authentication_secret',
        'app_authentication_recovery_codes',
    ];

    /**
     * Definisi cast atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
            'last_login_at' => 'immutable_datetime',
        ];
    }

    /**
     * Relasi ke kantor cabang tempat staf ditugaskan.
     *
     * @return BelongsTo<Office, $this>
     */
    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    /**
     * Memeriksa apakah pengguna memiliki peran Administrator Pusat.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SuperAdmin;
    }

    /**
     * Memeriksa apakah pengguna memiliki peran Administrator Cabang.
     */
    public function isBranchAdmin(): bool
    {
        return $this->role === UserRole::BranchAdmin;
    }

    /**
     * Memeriksa apakah pengguna memiliki peran Petugas Cabang.
     */
    public function isOfficer(): bool
    {
        return $this->role === UserRole::Officer;
    }

    /**
     * Menentukan apakah peran pengguna wajib mengaktifkan autentikasi dua faktor (2FA).
     * Wajib untuk Admin Pusat dan Admin Kantor; opsional untuk Petugas Layanan.
     */
    public function requiresMultiFactorAuthentication(): bool
    {
        return $this->isSuperAdmin() || $this->isBranchAdmin();
    }

    /**
     * Menentukan apakah pengguna dapat mengakses panel Filament.
     * Pengguna hanya boleh login bila akun berstatus aktif.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->is_active;
    }
}
