<?php

namespace App\Filament\Resources\Regulations\Tables;

use App\Enums\RegulationStatus;
use App\Enums\RegulationType;
use App\Models\AuditLog;
use App\Models\Regulation;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class RegulationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Judul Peraturan')
                    ->searchable()
                    ->wrap()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ($state instanceof RegulationType ? $state->value : $state) {
                        'uu' => 'UU',
                        'pp' => 'PP',
                        'pmk' => 'PMK',
                        default => strtoupper((string) $state),
                    })
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('number')
                    ->label('Nomor')
                    ->searchable(),

                TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ($state instanceof RegulationStatus ? $state->value : $state) {
                        'active' => 'Aktif',
                        'amended' => 'Diubah',
                        'revoked' => 'Dicabut',
                        default => (string) $state,
                    })
                    ->color(fn ($state): string => match ($state instanceof RegulationStatus ? $state->value : $state) {
                        'active' => 'success',
                        'amended' => 'warning',
                        'revoked' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('verified_at')
                    ->label('Diverifikasi')
                    ->dateTime('d M Y', 'Asia/Jakarta')
                    ->placeholder('Belum diverifikasi')
                    ->sortable(),

                IconColumn::make('needs_verification')
                    ->label('Cek Ulang')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Jenis Regulasi')
                    ->options([
                        RegulationType::UU->value => 'Undang-Undang (UU)',
                        RegulationType::PP->value => 'Peraturan Pemerintah (PP)',
                        RegulationType::PMK->value => 'Peraturan Menteri Keuangan (PMK)',
                    ]),

                SelectFilter::make('status')
                    ->label('Status Keberlakuan')
                    ->options([
                        RegulationStatus::Active->value => 'Berlaku Aktif',
                        RegulationStatus::Amended->value => 'Telah Diubah',
                        RegulationStatus::Revoked->value => 'Dicabut / Tidak Berlaku',
                    ]),
            ])
            ->recordActions([
                Action::make('verify')
                    ->label('Verifikasi JDIH')
                    ->icon(Heroicon::OutlinedCheckBadge)
                    ->color('success')
                    ->modalHeading('Verifikasi Rujukan Dasar Hukum')
                    ->modalDescription('Pastikan dokumen resmi JDIH telah ditinjau keabsahannya. Masukkan atau perbarui URL tautan resmi JDIH.')
                    ->form([
                        TextInput::make('source_url')
                            ->label('Tautan Dokumen Resmi JDIH')
                            ->url()
                            ->required()
                            ->default(fn (Regulation $record) => $record->source_url),
                    ])
                    ->action(function (Regulation $record, array $data): void {
                        $now = Carbon::now('Asia/Jakarta');
                        $record->update([
                            'source_url' => $data['source_url'],
                            'verified_at' => $now,
                            'needs_verification' => false,
                        ]);

                        AuditLog::query()->create([
                            'user_id' => auth()->id(),
                            'action' => 'regulation.verified',
                            'subject_type' => Regulation::class,
                            'subject_id' => $record->id,
                            'changes' => [
                                'source_url' => $data['source_url'],
                                'verified_at' => $now->toIso8601String(),
                            ],
                            'ip_hash' => request()?->ip() ? hash('sha256', request()->ip()) : null,
                            'created_at' => $now,
                        ]);

                        Notification::make()
                            ->title('Peraturan berhasil diverifikasi dengan rujukan JDIH resmi.')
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
