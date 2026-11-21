<?php

namespace App\Filament\Resources\CannedResponses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CannedResponsesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Templat')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('office.name')
                    ->label('Cakupan Kantor')
                    ->placeholder('Nasional (Semua Kantor)')
                    ->sortable(),

                TextColumn::make('body')
                    ->label('Pratinjau Pesan')
                    ->limit(60)
                    ->wrap(),
            ])
            ->filters([
                SelectFilter::make('office_id')
                    ->label('Kantor Cabang')
                    ->relationship('office', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()?->isSuperAdmin()),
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
