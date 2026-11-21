<?php

namespace App\Filament\Resources\Offices\Tables;

use App\Enums\OfficeType;
use App\Models\AuditLog;
use App\Models\Office;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class OfficesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Kantor')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Tipe Kantor')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof OfficeType ? $state->label() : (OfficeType::tryFrom($state)?->label() ?? $state))
                    ->color(fn ($state): string => match ($state instanceof OfficeType ? $state : OfficeType::tryFrom($state)) {
                        OfficeType::Branch => 'primary',
                        OfficeType::SubBranch => 'info',
                        OfficeType::ServicePoint => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('city')
                    ->label('Kota / Kab')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('province')
                    ->label('Provinsi')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone')
                    ->label('Telepon')
                    ->searchable(),

                IconColumn::make('handles_claims')
                    ->label('Layanan Klaim')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('verified_at')
                    ->label('Terverifikasi')
                    ->dateTime('d M Y', 'Asia/Jakarta')
                    ->placeholder('Belum diverifikasi')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipe Kantor')
                    ->options([
                        OfficeType::Branch->value => OfficeType::Branch->label(),
                        OfficeType::SubBranch->value => OfficeType::SubBranch->label(),
                        OfficeType::ServicePoint->value => OfficeType::ServicePoint->label(),
                    ]),

                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->trueLabel('Hanya Kantor Aktif')
                    ->falseLabel('Hanya Kantor Nonaktif'),

                TernaryFilter::make('handles_claims')
                    ->label('Pelayanan Klaim')
                    ->trueLabel('Melayani Klaim')
                    ->falseLabel('Tidak Melayani Klaim Langsung'),
            ])
            ->recordActions([
                Action::make('verify')
                    ->label('Verifikasi')
                    ->icon(Heroicon::OutlinedCheckBadge)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Tandai Kantor Telah Diverifikasi')
                    ->modalDescription('Apakah Anda yakin data profil dan kontak kantor cabang ini telah mutakhir dan terkonfirmasi secara resmi?')
                    ->modalSubmitActionLabel('Ya, Verifikasi Sekarang')
                    ->visible(fn (Office $record): bool => auth()->user()?->can('update', $record) ?? false)
                    ->action(function (Office $record): void {
                        $now = Carbon::now('Asia/Jakarta');
                        $record->update([
                            'verified_at' => $now,
                            'hours_verified_at' => $now,
                        ]);

                        AuditLog::query()->create([
                            'user_id' => auth()->id(),
                            'action' => 'office.verified',
                            'subject_type' => Office::class,
                            'subject_id' => $record->id,
                            'changes' => [
                                'verified_at' => $now->toIso8601String(),
                            ],
                            'ip_hash' => request()?->ip() ? hash('sha256', request()->ip()) : null,
                            'created_at' => $now,
                        ]);

                        Notification::make()
                            ->title('Data kantor berhasil ditandai telah diverifikasi.')
                            ->success()
                            ->send();
                    }),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
