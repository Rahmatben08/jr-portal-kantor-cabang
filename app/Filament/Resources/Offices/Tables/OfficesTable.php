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

class OfficesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Kantor Cabang')
                    ->description(fn (Office $record): string => trim("{$record->city}, {$record->province}", ', '))
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('type')
                    ->label('Kategori Kantor')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof OfficeType ? $state->label() : (OfficeType::tryFrom((string) $state)?->label() ?? (string) $state))
                    ->color(fn ($state): string => match ($state instanceof OfficeType ? $state : OfficeType::tryFrom((string) $state)) {
                        OfficeType::HeadOffice => 'success',
                        OfficeType::Regional => 'info',
                        OfficeType::Branch => 'primary',
                        OfficeType::ServicePost => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('phone')
                    ->label('Telepon Operasional')
                    ->placeholder('—')
                    ->searchable(),

                IconColumn::make('handles_claims')
                    ->label('Layanan Klaim')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('verified_at')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state !== null ? 'Terverifikasi' : 'Belum terverifikasi')
                    ->color(fn ($state): string => $state !== null ? 'success' : 'warning')
                    ->description(fn (Office $record): string => $record->verified_at !== null
                        ? $record->verified_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y')
                        : 'Perlu verifikasi')
                    ->placeholder('Belum terverifikasi')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Kategori Kantor')
                    ->options(OfficeType::options()),

                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->trueLabel('Hanya Kantor Aktif')
                    ->falseLabel('Hanya Kantor Nonaktif'),

                TernaryFilter::make('handles_claims')
                    ->label('Pelayanan Klaim')
                    ->trueLabel('Melayani Klaim')
                    ->falseLabel('Tidak Melayani Klaim Langsung'),
            ])
            ->recordActionsColumnLabel('Tindakan')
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
                        $now = now();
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
                            'ip_hash' => AuditLog::hashCurrentRequestIp(),
                            'created_at' => $now,
                        ]);

                        Notification::make()
                            ->title('Data kantor berhasil ditandai telah diverifikasi.')
                            ->success()
                            ->send();
                    }),

                EditAction::make()
                    ->label('Kelola')
                    ->button()
                    ->outlined()
                    ->icon(null)
                    ->extraAttributes(['class' => 'jr-inbox-detail-btn']),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->isSuperAdmin() ?? false),
                ]),
            ]);
    }
}
