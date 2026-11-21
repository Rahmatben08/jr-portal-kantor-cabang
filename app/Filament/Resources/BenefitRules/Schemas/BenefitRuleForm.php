<?php

namespace App\Filament\Resources\BenefitRules\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BenefitRuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ketentuan Santunan')
                    ->description('Rincian jenis santunan, lingkup jaminan, dan batasan nominal.')
                    ->schema([
                        TextInput::make('code')
                            ->label('Kode Aturan')
                            ->placeholder('Contoh: MENINGGAL_LL')
                            ->required()
                            ->maxLength(50),

                        TextInput::make('name')
                            ->label('Nama Jenis Santunan')
                            ->placeholder('Contoh: Santunan Korban Meninggal Dunia')
                            ->required()
                            ->maxLength(255),

                        Select::make('coverage_type')
                            ->label('Rezim Perlindungan')
                            ->options([
                                'road_traffic' => 'Kecelakaan Lalu Lintas Jalan (UU 34/1964)',
                                'public_transport' => 'Penumpang Angkutan Umum (UU 33/1964)',
                            ])
                            ->required(),

                        Select::make('transport_mode')
                            ->label('Moda Transportasi (Khusus Penumpang Umum)')
                            ->options([
                                'land' => 'Darat (Bus/Kereta)',
                                'sea' => 'Danau / Sungai / Laut',
                                'air' => 'Udara (Pesawat Terbang)',
                            ])
                            ->nullable(),

                        Select::make('kind')
                            ->label('Sifat Nominal')
                            ->options([
                                'fixed' => 'Nilai Tetap (Pasti Sesuai Aturan)',
                                'max' => 'Batas Maksimal Penggantian (Kuitansi RS)',
                                'percent_of_max' => 'Persentase Maksimal (Cacat Tetap)',
                            ])
                            ->required(),

                        TextInput::make('amount')
                            ->label('Nominal Santunan (Rupiah)')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        TextInput::make('unit_note')
                            ->label('Catatan Satuan (Opsional)')
                            ->placeholder('Contoh: Maksimal biaya perawatan rumah sakit'),
                    ])->columns(2),

                Section::make('Dasar Hukum & Masa Berlaku')
                    ->description('Rujukan pasal PMK dan tanggal efektif berlakunya aturan.')
                    ->schema([
                        Select::make('regulation_id')
                            ->label('Peraturan Rujukan (PMK / PP / UU)')
                            ->relationship('regulation', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('article_ref')
                            ->label('Pasal / Rujukan Hukum')
                            ->placeholder('Contoh: Pasal 3 ayat (1) huruf a')
                            ->maxLength(100),

                        DatePicker::make('effective_from')
                            ->label('Berlaku Mulai Tanggal')
                            ->required(),

                        DatePicker::make('effective_to')
                            ->label('Berlaku Sampai Tanggal (Kosongkan bila masih berlaku saat ini)'),

                        DateTimePicker::make('verified_at')
                            ->label('Waktu Terakhir Diverifikasi')
                            ->timezone('Asia/Jakarta'),

                        Toggle::make('needs_verification')
                            ->label('Perlu Verifikasi Ulang')
                            ->default(false),
                    ])->columns(2),
            ]);
    }
}
