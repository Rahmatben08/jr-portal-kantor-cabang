<?php

namespace App\Filament\Resources\Faqs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class FaqsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('sort')
                    ->label('Urutan')
                    ->sortable(),

                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ($state) {
                        'umum' => 'Umum',
                        'santunan' => 'Santunan',
                        'dokumen' => 'Dokumen',
                        'kantor' => 'Kantor',
                        'konsultasi' => 'Konsultasi',
                        default => ucfirst((string) $state),
                    })
                    ->color('info')
                    ->sortable(),

                TextColumn::make('question')
                    ->label('Pertanyaan')
                    ->searchable()
                    ->wrap(),

                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'umum' => 'Informasi Umum',
                        'santunan' => 'Pengajuan Santunan',
                        'dokumen' => 'Kelengkapan Dokumen',
                        'kantor' => 'Kantor Cabang',
                        'konsultasi' => 'Layanan Konsultasi',
                    ]),

                TernaryFilter::make('is_published')
                    ->label('Status Publikasi'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
