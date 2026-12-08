<?php

namespace App\Filament\Resources\Offices\Schemas;

use App\Enums\OfficeHoursSource;
use App\Enums\OfficeType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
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
                Section::make('Informasi Pokok Kantor')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kantor Cabang')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, $set) use ($isSuperAdmin): void {
                                if ($operation === 'create' && $isSuperAdmin && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),

                        Select::make('type')
                            ->label('Kategori Kantor')
                            ->options(OfficeType::options())
                            ->required()
                            ->disabled(! $isSuperAdmin),

                        TextInput::make('phone')
                            ->label('Nomor Telepon Operasional')
                            ->tel()
                            ->required()
                            ->maxLength(50),

                        Group::make([
                            TextInput::make('latitude')
                                ->label('Koordinat Lintang (Latitude)')
                                ->numeric(),

                            TextInput::make('longitude')
                                ->label('Koordinat Bujur (Longitude)')
                                ->numeric(),
                        ])->columns(2),

                        Textarea::make('address')
                            ->label('Alamat Lengkap Kantor')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Detail Wilayah, Kontak Tambahan & Status Operasional')
                    ->description('Informasi wilayah administratif, tautan referensi, serta status aktivasi kantor.')
                    ->schema([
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

                        TextInput::make('email')
                            ->label('Email Kantor')
                            ->email()
                            ->maxLength(255),

                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->disabled(! $isSuperAdmin),

                        TextInput::make('maps_url')
                            ->label('Tautan Peta (Opsional)')
                            ->url()
                            ->maxLength(500),

                        TextInput::make('source_url')
                            ->label('Sumber Referensi Resmi (Opsional)')
                            ->url()
                            ->maxLength(500)
                            ->columnSpanFull(),

                        Toggle::make('handles_claims')
                            ->label('Melayani Pengajuan Klaim Santunan')
                            ->default(true),

                        Toggle::make('is_active')
                            ->label('Status Kantor Aktif')
                            ->helperText('Kantor nonaktif tidak akan muncul di direktori publik.')
                            ->default(true)
                            ->disabled(! $isSuperAdmin),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Status Jam Layanan & Verifikasi')
                    ->description('Penanda keabsahan data jam layanan dan tanggal verifikasi terakhir.')
                    ->schema([
                        Select::make('hours_source')
                            ->label('Sumber Jam Operasional')
                            ->options(OfficeHoursSource::options())
                            ->default(OfficeHoursSource::Unknown->value)
                            ->required(),

                        DateTimePicker::make('hours_verified_at')
                            ->label('Tanggal Verifikasi Jam Layanan')
                            ->timezone('Asia/Jakarta'),

                        DateTimePicker::make('verified_at')
                            ->label('Tanggal Verifikasi Profil Kantor')
                            ->timezone('Asia/Jakarta'),

                        Textarea::make('hours_note')
                            ->label('Catatan Khusus Jam Layanan')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
