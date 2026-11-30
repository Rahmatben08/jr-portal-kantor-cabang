<?php

namespace App\Filament\Resources\AuditLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AuditLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort(
                fn (Builder $query, string $direction): Builder => $query
                    ->orderBy($query->qualifyColumn('created_at'), $direction)
                    ->orderBy($query->qualifyColumn('id'), $direction),
                'desc',
            )
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu Kejadian')
                    ->dateTime('d M Y H:i:s', 'Asia/Jakarta')
                    ->sortable(
                        query: fn (Builder $query, string $direction): Builder => $query
                            ->orderBy($query->qualifyColumn('created_at'), $direction)
                            ->orderBy($query->qualifyColumn('id'), $direction),
                    ),

                TextColumn::make('user.name')
                    ->label('Staf Pelaksana')
                    ->placeholder('Sistem / Cron')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('action')
                    ->label('Aksi Tindakan')
                    ->badge()
                    ->color(fn ($state): string => match ($state) {
                        'auth.login' => 'info',
                        'consultation.viewed' => 'gray',
                        'office.verified', 'regulation.verified' => 'success',
                        'benefit_rule.versioned', 'settings.updated' => 'warning',
                        'consultation.anonymized' => 'danger',
                        default => 'primary',
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('subject_type')
                    ->label('Entitas')
                    ->formatStateUsing(fn ($state): string => $state ? class_basename($state) : '-')
                    ->sortable(),

                TextColumn::make('subject_id')
                    ->label('ID Data')
                    ->placeholder('-'),

                TextColumn::make('ip_hash')
                    ->label('Hash Alamat IP (UU PDP)')
                    ->formatStateUsing(fn ($state): string => $state ? substr((string) $state, 0, 10).'...' : '-')
                    ->fontFamily('tabular'),
            ])
            ->filters([
                SelectFilter::make('action')
                    ->label('Jenis Aksi')
                    ->options([
                        'auth.login' => 'Login Staf',
                        'consultation.viewed' => 'Buka Detail Tiket',
                        'office.verified' => 'Verifikasi Kantor',
                        'regulation.verified' => 'Verifikasi Peraturan',
                        'benefit_rule.versioned' => 'Versi Baru Santunan',
                        'settings.updated' => 'Pembaruan Pengaturan',
                        'consultation.anonymized' => 'Anonimisasi Data Pribadi',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Detail')
                    ->modalHeading('Rincian Log Aktivitas Keamanan')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Waktu (WIB)')
                            ->dateTime('d F Y H:i:s', 'Asia/Jakarta'),

                        TextEntry::make('user.name')
                            ->label('Nama Staf')
                            ->placeholder('Sistem Otomatis'),

                        TextEntry::make('action')
                            ->label('Nama Aksi'),

                        TextEntry::make('subject_type')
                            ->label('Model Entitas Terkait'),

                        TextEntry::make('subject_id')
                            ->label('ID Baris Database'),

                        TextEntry::make('ip_hash')
                            ->label('SHA-256 IP Hash'),

                        KeyValueEntry::make('changes')
                            ->label('Perubahan / Payload Tercatat')
                            ->columnSpanFull(),
                    ]),
            ])
            ->toolbarActions([
                // Read-only mutlak, dilarang ada aksi hapus massal
            ]);
    }
}
