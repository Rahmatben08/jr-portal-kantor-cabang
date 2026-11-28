<?php

namespace App\Filament\Resources\CannedResponses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CannedResponseForm
{
    public static function configure(Schema $schema): Schema
    {
        $currentUser = auth()->user();
        $isBranchAdmin = $currentUser?->isBranchAdmin() ?? false;

        return $schema
            ->components([
                Section::make('Templat Pesan Standar Petugas')
                    ->description('Templat balasan untuk mempercepat penanganan pertanyaan konsultasi klaim yang berulang.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Templat')
                            ->placeholder('Contoh: Persyaratan Surat Keterangan Ahli Waris')
                            ->required()
                            ->maxLength(255),

                        Select::make('office_id')
                            ->label('Cakupan Kantor Cabang')
                            ->relationship('office', 'name')
                            ->searchable()
                            ->preload()
                            ->placeholder('Nasional (Tersedia untuk Semua Kantor)')
                            ->disabled($isBranchAdmin)
                            ->helperText('Kosongkan bila templat ini berlaku untuk seluruh petugas di Indonesia.'),

                        Textarea::make('body')
                            ->label('Isi Teks Templat Jawaban')
                            ->placeholder('Yth. Bapak/Ibu pemohon, terima kasih telah menghubungi PT Jasa Raharja...')
                            ->required()
                            ->rows(8)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}
