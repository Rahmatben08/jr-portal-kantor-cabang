<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Enums\PostType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort(
                fn (Builder $query, string $direction): Builder => $query
                    ->orderBy($query->qualifyColumn('published_at'), $direction)
                    ->orderBy($query->qualifyColumn('id'), $direction),
                'desc',
            )
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Publikasi')
                    ->searchable()
                    ->wrap()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ($state instanceof PostType ? $state->value : $state) {
                        'news' => 'Berita',
                        'announcement' => 'Himbauan',
                        default => (string) $state,
                    })
                    ->color(fn ($state): string => match ($state instanceof PostType ? $state->value : $state) {
                        'news' => 'primary',
                        'announcement' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('office.name')
                    ->label('Kantor Terkait')
                    ->placeholder('Nasional (Seluruh Kantor)')
                    ->sortable(),

                TextColumn::make('published_at')
                    ->label('Tanggal Tayang')
                    ->dateTime('d M Y H:i', 'Asia/Jakarta')
                    ->sortable(
                        query: fn (Builder $query, string $direction): Builder => $query
                            ->orderBy($query->qualifyColumn('published_at'), $direction)
                            ->orderBy($query->qualifyColumn('id'), $direction),
                    ),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Jenis')
                    ->options([
                        PostType::News->value => PostType::News->label(),
                        PostType::Announcement->value => PostType::Announcement->label(),
                    ]),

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
