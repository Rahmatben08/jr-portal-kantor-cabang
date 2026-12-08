<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\text;

class ResetAdminTwoFactorCommand extends Command
{
    /**
     * Nama dan signature perintah artisan.
     *
     * @var string
     */
    protected $signature = 'admin:reset-2fa {email? : Alamat email akun yang akan direset autentikasi dua faktornya}';

    /**
     * Deskripsi perintah artisan.
     *
     * @var string
     */
    protected $description = 'Mereset secret dan kode pemulihan 2FA, menghapus sesi aktif, serta merotasi remember_token akun secara aman';

    /**
     * Menjalankan prosedur reset 2FA darurat melalui CLI.
     */
    public function handle(): int
    {
        $rawEmail = $this->argument('email');
        $email = is_string($rawEmail) && trim($rawEmail) !== ''
            ? mb_strtolower(trim($rawEmail))
            : mb_strtolower(trim(text(
                label: 'Alamat email akun yang akan direset 2FA-nya',
                required: 'Alamat email wajib diisi.',
            )));

        $user = User::query()->where('email', $email)->first();

        if (! $user instanceof User) {
            $this->components->error('Akun pengguna tidak ditemukan.');

            return self::FAILURE;
        }

        $confirmed = confirm(
            label: sprintf(
                'Yakin ingin mereset 2FA, menghapus seluruh sesi aktif, dan merotasi remember_token untuk akun #%d (%s)?',
                $user->id,
                $user->role->label(),
            ),
            default: false,
        );

        if (! $confirmed) {
            $this->components->warn('Reset 2FA dibatalkan.');

            return self::SUCCESS;
        }

        $sessionsTable = (string) config('session.table', 'sessions');

        $revokedSessions = DB::transaction(function () use ($user, $sessionsTable): int {
            $hadSecret = filled($user->getAppAuthenticationSecret());
            $hadRecoveryCodes = filled($user->getAppAuthenticationRecoveryCodes());

            $user->app_authentication_secret = null;
            $user->app_authentication_recovery_codes = null;
            $user->setRememberToken(Str::random(60));
            $user->save();

            $deletedSessions = Schema::hasTable($sessionsTable)
                ? DB::table($sessionsTable)->where('user_id', $user->id)->delete()
                : 0;

            AuditLog::query()->create([
                'user_id' => null,
                'action' => 'auth.2fa_reset_cli',
                'subject_type' => User::class,
                'subject_id' => $user->id,
                'changes' => [
                    'source' => 'artisan_cli',
                    'role' => $user->role->value,
                    'had_secret' => $hadSecret,
                    'had_recovery_codes' => $hadRecoveryCodes,
                    'sessions_revoked' => $deletedSessions,
                    'remember_token_rotated' => true,
                ],
                'ip_hash' => null,
            ]);

            return $deletedSessions;
        });

        $this->components->info(sprintf(
            '2FA akun #%d berhasil direset (%d sesi aktif dihapus, remember_token dirotasi).',
            $user->id,
            $revokedSessions,
        ));

        return self::SUCCESS;
    }
}
