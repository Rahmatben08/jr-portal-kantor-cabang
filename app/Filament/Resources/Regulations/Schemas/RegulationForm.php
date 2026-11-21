<?php

namespace App\Filament\Resources\Regulations\Schemas;

use App\Enums\RegulationStatus;
use App\Enums\RegulationType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RegulationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Peraturan')
                    ->description('Rujukan regulasi perundangan resmi terkait santunan PT Jasa Raharja.')
                    ->schema([
                        TextInput::make('code')
                            ->label('Kode Peraturan')
                            ->placeholder('Contoh: PMK-16-2017')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(50),

                        Select::make('type')
                            ->label('Jenis Peraturan')
                            ->options([
                                RegulationType::UU->value => 'Undang-Undang (UU)',
                                RegulationType::PP->value => 'Peraturan Pemerintah (PP)',
                                RegulationType::PMK->value => 'Peraturan Menteri Keuangan (PMK)',
                            ])
                            ->required(),

                        TextInput::make('title')
                            ->label('Judul Peraturan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('number')
                            ->label('Nomor Peraturan')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('year')
                            ->label('Tahun Terbit')
                            ->numeric()
                            ->minValue(1945)
                            ->maxValue(2100)
                            ->required(),

                        TextInput::make('source_url')
                            ->label('Tautan Sumber Resmi JDIH')
                            ->url()
                            ->required()
                            ->helperText('Wajib menautkan ke dokumen asli JDIH Kemenkeu atau BPHN.')
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Masa Berlaku & Status Verifikasi')
                    ->description('Masa efektif hukum dan tanggal verifikasi tim legal.')
                    ->schema([
                        DatePicker::make('effective_from')
                            ->label('Berlaku Mulai')
                            ->required(),

                        DatePicker::make('effective_to')
                            ->label('Berlaku Sampai (Kosongkan bila masih berlaku)'),

                        Select::make('status')
                            ->label('Status Keberlakuan')
                            ->options([
                                RegulationStatus::Active->value => 'Berlaku Aktif',
                                RegulationStatus::Amended->value => 'Telah Diubah',
                                RegulationStatus::Revoked->value => 'Dicabut / Tidak Berlaku',
                            ])
                            ->default(RegulationStatus::Active->value)
                            ->required(),

                        DateTimePicker::make('verified_at')
                            ->label('Waktu Terakhir Verifikasi')
                            ->timezone('Asia/Jakarta'),

                        Toggle::make('needs_verification')
                            ->label('Menandai Perlu Verifikasi Ulang')
                            ->default(false),
                    ])->columns(3),
            ]);
    }
}
