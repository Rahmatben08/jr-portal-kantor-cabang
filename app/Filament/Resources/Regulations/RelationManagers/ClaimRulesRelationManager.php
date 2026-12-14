<?php

namespace App\Filament\Resources\Regulations\RelationManagers;

use App\Enums\ClaimRuleUnit;
use App\Models\AuditLog;
use App\Models\ClaimRule;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ClaimRulesRelationManager extends RelationManager
{
    protected static string $relationship = 'claimRules';

    protected static ?string $title = 'Aturan Batas Waktu & Prosedur Klaim';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Kode Aturan')
                    ->required()
                    ->maxLength(60),

                TextInput::make('title')
                    ->label('Judul Aturan')
                    ->required()
                    ->maxLength(255),

                TextInput::make('value_number')
                    ->label('Nilai Durasi')
                    ->numeric(),

                Select::make('value_unit')
                    ->label('Satuan Durasi')
                    ->options([
                        ClaimRuleUnit::Day->value => ClaimRuleUnit::Day->label(),
                        ClaimRuleUnit::Month->value => ClaimRuleUnit::Month->label(),
                    ]),

                TextInput::make('article_ref')
                    ->label('Rujukan Pasal')
                    ->placeholder('Contoh: Pasal 18 ayat (1) huruf a')
                    ->maxLength(120),

                DatePicker::make('effective_from')
                    ->label('Mulai Berlaku')
                    ->required(),

                DatePicker::make('effective_to')
                    ->label('Berakhir Berlaku'),

                Textarea::make('description')
                    ->label('Penjelasan Aturan')
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),

                DateTimePicker::make('verified_at')
                    ->label('Waktu Verifikasi')
                    ->timezone('Asia/Jakarta'),

                Toggle::make('needs_verification')
                    ->label('Perlu Verifikasi Ulang')
                    ->default(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('code')
                    ->label('Kode')
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Judul Aturan')
                    ->wrap(),

                TextColumn::make('value_number')
                    ->label('Batas Waktu')
                    ->formatStateUsing(function ($state, ClaimRule $record): string {
                        if ($state === null) {
                            return '-';
                        }

                        $unitLabel = $record->value_unit?->label() ?? '';

                        return trim("{$state} {$unitLabel}");
                    }),

                TextColumn::make('article_ref')
                    ->label('Pasal')
                    ->placeholder('-'),

                TextColumn::make('verified_at')
                    ->label('Diverifikasi')
                    ->dateTime('d M Y', 'Asia/Jakarta')
                    ->placeholder('Belum diverifikasi'),

                IconColumn::make('needs_verification')
                    ->label('Cek Ulang')
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Aturan Klaim'),
            ])
            ->recordActions([
                Action::make('verify')
                    ->label('Verifikasi JDIH')
                    ->icon(Heroicon::OutlinedCheckBadge)
                    ->color('success')
                    ->modalHeading('Verifikasi Aturan Batas Waktu Klaim')
                    ->modalDescription('Pastikan durasi batas waktu dan pasal rujukan telah sesuai dengan teks primer peraturan resmi.')
                    ->form([
                        TextInput::make('article_ref')
                            ->label('Pasal / Rujukan Teks Primer')
                            ->required()
                            ->default(fn (ClaimRule $record): ?string => $record->article_ref),
                    ])
                    ->action(function (ClaimRule $record, array $data): void {
                        $now = now();
                        $record->update([
                            'article_ref' => $data['article_ref'],
                            'verified_at' => $now,
                            'needs_verification' => false,
                        ]);

                        AuditLog::query()->create([
                            'user_id' => auth()->id(),
                            'action' => 'claim_rule.verified',
                            'subject_type' => ClaimRule::class,
                            'subject_id' => $record->id,
                            'changes' => [
                                'article_ref' => $data['article_ref'],
                                'verified_at' => $now->toIso8601String(),
                            ],
                            'ip_hash' => AuditLog::hashCurrentRequestIp(),
                            'created_at' => $now,
                        ]);

                        Notification::make()
                            ->title('Aturan batas waktu klaim berhasil ditandai terverifikasi.')
                            ->success()
                            ->send();
                    }),

                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
