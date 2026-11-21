<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category')
                    ->label('Kategori FAQ')
                    ->options([
                        'umum' => 'Informasi Umum',
                        'santunan' => 'Pengajuan Santunan',
                        'dokumen' => 'Kelengkapan Dokumen',
                        'kantor' => 'Kantor Cabang & Pelayanan',
                        'konsultasi' => 'Layanan Konsultasi Daring',
                    ])
                    ->required(),

                TextInput::make('sort')
                    ->label('Urutan Tampilan')
                    ->numeric()
                    ->default(0)
                    ->required(),

                TextInput::make('question')
                    ->label('Pertanyaan')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('answer')
                    ->label('Jawaban Lengkap')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),

                Toggle::make('is_published')
                    ->label('Publikasikan di Portal')
                    ->default(true),
            ]);
    }
}
