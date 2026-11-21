<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        $currentUser = auth()->user();
        $isBranchAdmin = $currentUser?->isBranchAdmin() ?? false;

        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Alamat Surel Kedinasan')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('password')
                    ->label('Kata Sandi')
                    ->password()
                    ->revealable()
                    ->minLength(12)
                    ->helperText('Minimal 12 karakter. Kosongkan saat menyunting jika tidak ingin mengganti kata sandi.')
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrateStateUsing(fn (?string $state) => filled($state) ? Hash::make($state) : null)
                    ->dehydrated(fn (?string $state) => filled($state)),

                Select::make('role')
                    ->label('Peran Akses')
                    ->options(function () use ($isBranchAdmin) {
                        if ($isBranchAdmin) {
                            return [
                                UserRole::Officer->value => UserRole::Officer->label(),
                            ];
                        }

                        return [
                            UserRole::SuperAdmin->value => UserRole::SuperAdmin->label(),
                            UserRole::BranchAdmin->value => UserRole::BranchAdmin->label(),
                            UserRole::Officer->value => UserRole::Officer->label(),
                        ];
                    })
                    ->default(UserRole::Officer->value)
                    ->disabled($isBranchAdmin)
                    ->required(),

                Select::make('office_id')
                    ->label('Kantor Cabang Penugasan')
                    ->relationship('office', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => ! $isBranchAdmin)
                    ->required(fn ($get) => $get('role') !== UserRole::SuperAdmin->value)
                    ->helperText('Wajib ditentukan untuk Administrator Cabang dan Petugas.'),

                Toggle::make('is_active')
                    ->label('Status Akun Aktif')
                    ->helperText('Pengguna nonaktif ditolak masuk ke panel admin.')
                    ->default(true),
            ]);
    }
}
