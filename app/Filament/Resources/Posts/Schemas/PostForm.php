<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Enums\PostType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        $currentUser = auth()->user();
        $isBranchAdmin = $currentUser?->isBranchAdmin() ?? false;

        return $schema
            ->components([
                Section::make('Informasi Publikasi')
                    ->schema([
                        Select::make('type')
                            ->label('Jenis Publikasi')
                            ->options([
                                PostType::News->value => PostType::News->label(),
                                PostType::Announcement->value => PostType::Announcement->label(),
                            ])
                            ->default(PostType::News->value)
                            ->required(),

                        Select::make('office_id')
                            ->label('Cakupan Kantor Cabang')
                            ->relationship('office', 'name')
                            ->searchable()
                            ->preload()
                            ->placeholder('Nasional (Seluruh Kantor)')
                            ->disabled($isBranchAdmin)
                            ->helperText('Kosongkan bila merupakan pengumuman berskala nasional.'),

                        TextInput::make('title')
                            ->label('Judul Berita / Himbauan')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, $set) {
                                if ($operation === 'create' && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            })
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->columnSpanFull(),

                        DateTimePicker::make('published_at')
                            ->label('Waktu Penayangan')
                            ->default(now('Asia/Jakarta'))
                            ->timezone('Asia/Jakarta')
                            ->required(),
                    ])->columns(2),

                Section::make('Konten Artikel')
                    ->description('Isi teks berita atau pengumuman. Kode berbahaya (script/iframe) dibersihkan secara otomatis.')
                    ->schema([
                        RichEditor::make('body')
                            ->label('Isi Lengkap')
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
