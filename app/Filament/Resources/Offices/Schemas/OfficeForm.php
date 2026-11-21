<?php

namespace App\Filament\Resources\Offices\Schemas;

use App\Enums\OfficeType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class OfficeForm
{
    public static function configure(Schema $schema): Schema
    {
        $currentUser = auth()->user();
        $isSuperAdmin = $currentUser?->isSuperAdmin() ?? false;

        return $schema
            ->components([
                Section::make('Identitas Kantor Cabang')
                    ->description('Data nama resmi, tipe kantor, dan status pelayanan klaim.')
                    ->schema([
                        Select::make('type')
                            ->label('Tipe Kantor')
                            ->options([
                                OfficeType::Branch->value => OfficeType::Branch->label(),
                                OfficeType::SubBranch->value => OfficeType::SubBranch->label(),
                                OfficeType::ServicePoint->value => OfficeType::ServicePoint->label(),
                            ])
                            ->required()
                            ->disabled(! $isSuperAdmin),

                        TextInput::make('name')
                            ->label('Nama Kantor')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, $set) use ($isSuperAdmin) {
                                if ($operation === 'create' && $isSuperAdmin && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),

                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->disabled(! $isSuperAdmin),

                        Toggle::make('handles_claims')
                            ->label('Melayani Pengajuan Klaim Santunan')
                            ->default(true),

                        Toggle::make('is_active')
                            ->label('Status Kantor Aktif')
                            ->helperText('Kantor nonaktif tidak akan muncul di direktori publik.')
                            ->default(true)
                            ->disabled(! $isSuperAdmin),
                    ])->columns(2),

                Section::make('Alamat & Kontak')
                    ->description('Lokasi fisik dan jalur komunikasi resmi bagi masyarakat.')
                    ->schema([
                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),

                        TextInput::make('city')
                            ->label('Kota / Kabupaten')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('province')
                            ->label('Provinsi')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('postal_code')
                            ->label('Kode Pos')
                            ->maxLength(10),

                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->required()
                            ->maxLength(50),

                        TextInput::make('email')
                            ->label('Email Kantor')
                            ->email()
                            ->maxLength(255),

                        TextInput::make('latitude')
                            ->label('Koordinat Lintang (Latitude)')
                            ->numeric(),

                        TextInput::make('longitude')
                            ->label('Koordinat Bujur (Longitude)')
                            ->numeric(),
                    ])->columns(2),

                Section::make('Status Jam Layanan & Verifikasi (FR-A4, FR-A5)')
                    ->description('Penanda keabsahan data jam layanan dan tanggal verifikasi terakhir.')
                    ->schema([
                        Select::make('hours_source')
                            ->label('Sumber Jam Operasional')
                            ->options([
                                'official' => 'Keputusan Resmi Direksi',
                                'phone_verified' => 'Konfirmasi Telepon Petugas',
                                'unverified' => 'Belum Terverifikasi',
                            ])
                            ->default('official')
                            ->required(),

                        DateTimePicker::make('hours_verified_at')
                            ->label('Tanggal Verifikasi Jam Layanan')
                            ->timezone('Asia/Jakarta'),

                        DateTimePicker::make('verified_at')
                            ->label('Tanggal Verifikasi Profil Kantor')
                            ->timezone('Asia/Jakarta'),

                        Textarea::make('hours_note')
                            ->label('Catatan Khusus Jam Layanan')
                            ->placeholder('Contoh: Pelayanan kas tutup pukul 15.00 WIB pada hari Jumat.')
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }
}
