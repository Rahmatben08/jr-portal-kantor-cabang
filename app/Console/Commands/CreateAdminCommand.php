<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdminCommand extends Command
{
    /**
     * Nama dan signature perintah artisan.
     *
     * @var string
     */
    protected $signature = 'admin:create';

    /**
     * Alias perintah agar kompatibel dengan runbook `portal:make-admin`.
     *
     * @var list<string>
     */
    protected $aliases = ['portal:make-admin'];

    /**
     * Deskripsi perintah artisan.
     *
     * @var string
     */
    protected $description = 'Membuat akun administrator pertama secara interaktif tanpa kata sandi bawaan';

    /**
     * Menjalankan perintah pembuatan akun admin.
     */
    public function handle(): int
    {
        $name = text(
            label: 'Nama lengkap administrator',
            required: 'Nama wajib diisi.',
            validate: fn (string $value): ?string => mb_strlen(trim($value)) < 3
                ? 'Nama minimal terdiri dari 3 karakter.'
                : null,
        );

        $email = text(
            label: 'Alamat email administrator',
            required: 'Alamat email wajib diisi.',
            validate: function (string $value): ?string {
                $validator = Validator::make(
                    ['email' => $value],
                    ['email' => ['required', 'string', 'email', 'max:255', 'unique:users,email']],
                );

                return $validator->fails()
                    ? $validator->errors()->first('email')
                    : null;
            },
        );

        $plainPassword = password(
            label: 'Kata sandi administrator (minimal 12 karakter)',
            required: 'Kata sandi wajib diisi.',
            validate: fn (string $value): ?string => mb_strlen($value) < 12
                ? 'Kata sandi minimal harus 12 karakter.'
                : null,
        );

        $user = User::query()->create([
            'name' => trim($name),
            'email' => mb_strtolower(trim($email)),
            'password' => Hash::make($plainPassword),
            'role' => UserRole::SuperAdmin,
            'is_active' => true,
        ]);

        $this->components->info(sprintf(
            'Akun administrator [%s] berhasil dibuat.',
            $user->email,
        ));

        return self::SUCCESS;
    }
}
