<?php

namespace App\Filament\Resources\Offices\RelationManagers;

use App\Enums\OfficeHoursSource;
use App\Models\Office;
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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OfficeHoursRelationManager extends RelationManager
{
    protected static bool $isLazy = false;

    protected static string $relationship = 'hours';

    protected static ?string $title = 'Jadwal layanan dan ketersediaan petugas';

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
                    ->placeholder('15:30')
                    ->visible(fn ($get): bool => ! (bool) $get('is_closed'))
                    ->required(fn ($get): bool => ! (bool) $get('is_closed')),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Jadwal layanan dan ketersediaan petugas')
            ->description('Cek jam layanan dan ketersediaan petugas sebelum datang ke kantor.')
            ->recordTitleAttribute('day_of_week')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->orderByRaw('CASE WHEN day_of_week = 0 THEN 7 ELSE day_of_week END ASC'))
            ->columns([
                TextColumn::make('day_of_week')
                    ->label('Hari / layanan')
                    ->weight('semibold')
                    ->formatStateUsing(fn (OfficeHour $record): string => $record->day_of_week === 0 ? 'Minggu / hari libur' : $record->dayName()),

                TextColumn::make('is_closed')
                    ->label('Status layanan')
                    ->badge()
                    ->formatStateUsing(function (OfficeHour $record): string {
                        $owner = $this->getOwnerRecord();
                        if ($owner instanceof Office && $owner->hours_source === OfficeHoursSource::Unknown) {
                            return 'Belum dikonfirmasi';
                        }

                        return $record->is_closed ? 'Tutup' : 'Buka';
                    })
                    ->color(function (OfficeHour $record): string {
                        $owner = $this->getOwnerRecord();
                        if ($owner instanceof Office && $owner->hours_source === OfficeHoursSource::Unknown) {
                            return 'warning';
                        }

                        return $record->is_closed ? 'danger' : 'success';
                    }),

                TextColumn::make('open_time')
                    ->label('Jam buka')
                    ->placeholder('—')
                    ->formatStateUsing(fn ($state, OfficeHour $record): string => ($record->is_closed || blank($state)) ? '—' : substr((string) $state, 0, 5).' WIB'),

                TextColumn::make('close_time')
                    ->label('Jam tutup')
                    ->placeholder('—')
                    ->formatStateUsing(fn ($state, OfficeHour $record): string => ($record->is_closed || blank($state)) ? '—' : substr((string) $state, 0, 5).' WIB'),

                TextColumn::make('note_summary')
                    ->label('Keterangan')
                    ->state(function (OfficeHour $record): string {
                        $owner = $this->getOwnerRecord();
                        if ($owner instanceof Office && $owner->hours_source === OfficeHoursSource::Unknown) {
                            return 'Menunggu konfirmasi jam layanan resmi';
                        }

                        if ($record->is_closed) {
                            return $record->day_of_week === 0 ? 'Libur nasional / akhir pekan' : 'Libur akhir pekan';
                        }

                        return 'Layanan tatap muka';
                    }),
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
