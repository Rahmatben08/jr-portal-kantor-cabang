<?php

namespace App\Filament\Resources\BenefitRules\Tables;

use App\Enums\BenefitCoverageType;
use App\Enums\BenefitKind;
use App\Models\AuditLog;
use App\Models\BenefitRule;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BenefitRulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Jenis Santunan')
                    ->searchable()
                    ->wrap()
                    ->sortable(),

                TextColumn::make('coverage_type')
                    ->label('Jaminan')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof BenefitCoverageType
                        ? $state->label()
                        : (BenefitCoverageType::tryFrom((string) $state)?->label() ?? (string) $state))
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('kind')
                    ->label('Sifat')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof BenefitKind
                        ? $state->label()
                        : (BenefitKind::tryFrom((string) $state)?->label() ?? (string) $state))
                    ->color(fn ($state): string => match ($state instanceof BenefitKind ? $state : BenefitKind::tryFrom((string) $state)) {
                        BenefitKind::Fixed => 'success',
                        BenefitKind::Max => 'warning',
                        default => 'info',
                    })
                    ->sortable(),

                TextColumn::make('amount')
                    ->label('Besaran')
                    ->formatStateUsing(fn ($state): string => 'Rp '.number_format((float) $state, 0, ',', '.'))
                    ->sortable(),

                TextColumn::make('regulation.code')
                    ->label('Dasar Hukum')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('article_ref')
                    ->label('Pasal')
                    ->placeholder('-'),

                TextColumn::make('effective_from')
                    ->label('Mulai Berlaku')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('effective_to')
                    ->label('Berakhir')
                    ->date('d M Y')
                    ->placeholder('Masih Berlaku')
                    ->sortable(),

                IconColumn::make('is_current')
                    ->label('Aktif Hari Ini')
                    ->state(function (BenefitRule $record): bool {
                        $todayWib = now('Asia/Jakarta')->toDateString();

                        return $record->effective_from <= $todayWib && ($record->effective_to === null || $record->effective_to >= $todayWib);
                    })
                    ->boolean(),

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
                SelectFilter::make('coverage_type')
                    ->label('Rezim Jaminan')
                    ->options([
                        'road_traffic' => 'Lalu Lintas Jalan (UU 34)',
                        'public_transport' => 'Penumpang Angkutan Umum (UU 33)',
                    ]),

                TernaryFilter::make('active_now')
                    ->label('Keberlakuan Saat Ini')
                    ->queries(
                        true: fn ($query) => $query->where('effective_from', '<=', now('Asia/Jakarta')->toDateString())
                            ->where(fn ($q) => $q->whereNull('effective_to')->orWhere('effective_to', '>=', now('Asia/Jakarta')->toDateString())),
                        false: fn ($query) => $query->where('effective_to', '<', now('Asia/Jakarta')->toDateString()),
                    ),
            ])
            ->recordActions([
                Action::make('verify')
                    ->label('Verifikasi JDIH')
                    ->icon(Heroicon::OutlinedCheckBadge)
                    ->color('success')
                    ->modalHeading('Verifikasi Besaran Santunan')
                    ->modalDescription('Pastikan nominal santunan dan rujukan pasal telah dicocokkan dengan teks primer PMK resmi di JDIH.')
                    ->form([
                        TextInput::make('article_ref')
                            ->label('Pasal / Rujukan Teks Primer')
                            ->required()
                            ->default(fn (BenefitRule $record): ?string => $record->article_ref),
                    ])
                    ->action(function (BenefitRule $record, array $data): void {
                        $now = now();
                        $record->update([
                            'article_ref' => $data['article_ref'],
                            'verified_at' => $now,
                            'needs_verification' => false,
                        ]);

                        AuditLog::query()->create([
                            'user_id' => auth()->id(),
                            'action' => 'benefit_rule.verified',
                            'subject_type' => BenefitRule::class,
                            'subject_id' => $record->id,
                            'changes' => [
                                'article_ref' => $data['article_ref'],
                                'verified_at' => $now->toIso8601String(),
                            ],
                            'ip_hash' => AuditLog::hashCurrentRequestIp(),
                            'created_at' => $now,
                        ]);

                        Notification::make()
                            ->title('Aturan besaran santunan berhasil ditandai terverifikasi.')
                            ->success()
                            ->send();
                    }),

                Action::make('create_version')
                    ->label('Buat Versi Baru')
                    ->icon(Heroicon::OutlinedSparkles)
                    ->color('primary')
                    ->modalHeading('Buat Versi Aturan Baru (NFR-10)')
                    ->modalDescription('Prosedur ini akan menetapkan batas akhir berlaku pada aturan lama dan membuat baris versi baru tanpa menghapus riwayat.')
                    ->form([
                        TextInput::make('new_amount')
                            ->label('Nominal Santunan Baru (Rupiah)')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        DatePicker::make('new_effective_from')
                            ->label('Tanggal Efektif Versi Baru')
                            ->default(now('Asia/Jakarta')->addDay()->toDateString())
                            ->required(),

                        TextInput::make('article_ref')
                            ->label('Pasal / Rujukan Hukum Baru')
                            ->placeholder('Contoh: Pasal 3 ayat (2) huruf a'),
                    ])
                    ->action(function (BenefitRule $record, array $data): void {
                        DB::transaction(function () use ($record, $data) {
                            $newFrom = Carbon::parse($data['new_effective_from'])->toDateString();
                            $oldTo = Carbon::parse($data['new_effective_from'])->subDay()->toDateString();

                            // Tutup masa berlaku aturan lama
                            $record->update([
                                'effective_to' => $oldTo,
                            ]);

                            // Buat baris aturan versi baru
                            $newRule = BenefitRule::create([
                                'code' => $record->code,
                                'name' => $record->name,
                                'coverage_type' => $record->coverage_type,
                                'transport_mode' => $record->transport_mode,
                                'kind' => $record->kind,
                                'amount' => $data['new_amount'],
                                'unit_note' => $record->unit_note,
                                'regulation_id' => $record->regulation_id,
                                'article_ref' => $data['article_ref'] ?? $record->article_ref,
                                'effective_from' => $newFrom,
                                'effective_to' => null,
                                'verified_at' => now(),
                                'needs_verification' => false,
                            ]);

                            AuditLog::create([
                                'user_id' => auth()->id(),
                                'action' => 'benefit_rule.versioned',
                                'subject_type' => BenefitRule::class,
                                'subject_id' => $newRule->id,
                                'changes' => [
                                    'old_rule_id' => $record->id,
                                    'old_amount' => $record->amount,
                                    'old_effective_to' => $oldTo,
                                    'new_amount' => $data['new_amount'],
                                    'new_effective_from' => $newFrom,
                                ],
                                'ip_hash' => AuditLog::hashCurrentRequestIp(),
                                'created_at' => now(),
                            ]);
                        });

                        Notification::make()
                            ->title('Versi baru aturan santunan berhasil dibuat dan versi lama telah ditutup.')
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
