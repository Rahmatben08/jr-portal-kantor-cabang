<?php

namespace App\Filament\Resources\Offices\RelationManagers;

use App\Models\OfficeHour;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OfficeHoursRelationManager extends RelationManager
{
    protected static string $relationship = 'officeHours';

    protected static ?string $title = 'Jadwal Jam Operasional & Layanan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('day_of_week')
                    ->label('Hari Pelayanan')
                    ->options([
                        1 => 'Senin',
                        2 => 'Selasa',
                        3 => 'Rabu',
                        4 => 'Kamis',
                        5 => 'Jumat',
                        6 => 'Sabtu',
                        0 => 'Minggu',
                    ])
                    ->required(),

                Toggle::make('is_closed')
                    ->label('Tutup / Libur Operasional')
                    ->default(false)
                    ->live(),

                TextInput::make('open_time')
                    ->label('Jam Buka Layanan')
                    ->placeholder('08:00')
                    ->visible(fn ($get): bool => ! (bool) $get('is_closed'))
                    ->required(fn ($get): bool => ! (bool) $get('is_closed')),

                TextInput::make('close_time')
                    ->label('Jam Tutup Layanan')
                    ->placeholder('17:00')
                    ->visible(fn ($get): bool => ! (bool) $get('is_closed'))
                    ->required(fn ($get): bool => ! (bool) $get('is_closed')),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('day_of_week')
            ->defaultSort('day_of_week')
            ->columns([
                TextColumn::make('day_of_week')
                    ->label('Hari')
                    ->formatStateUsing(fn (OfficeHour $record): string => $record->dayName())
                    ->sortable(),

                TextColumn::make('open_time')
                    ->label('Jam Buka')
                    ->formatStateUsing(fn ($state, OfficeHour $record): string => $record->is_closed ? '-' : substr((string) $state, 0, 5)),

                TextColumn::make('close_time')
                    ->label('Jam Tutup')
                    ->formatStateUsing(fn ($state, OfficeHour $record): string => $record->is_closed ? '-' : substr((string) $state, 0, 5)),

                IconColumn::make('is_closed')
                    ->label('Hari Libur')
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Jam Layanan'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
