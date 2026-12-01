<?php

namespace App\Filament\Resources\Consultations\Tables;

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Models\Consultation;
use App\Services\SlaService;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ConsultationsTable
{
    public static function configure(Table $table): Table
    {
        $statusOptions = [];
        foreach (ConsultationStatus::cases() as $statusCase) {
            $statusOptions[$statusCase->value] = $statusCase->adminLabel();
        }

        $topicOptions = [];
        foreach (ConsultationTopic::cases() as $topicCase) {
            $topicOptions[$topicCase->value] = $topicCase->label();
        }

        return $table
            ->defaultSort(
                fn (Builder $query, string $direction): Builder => $query
                    ->orderBy($query->qualifyColumn('created_at'), $direction)
                    ->orderBy($query->qualifyColumn('id'), $direction),
                'desc',
            )
            ->columns([
                TextColumn::make('ticket_code')
                    ->label('Kode Tiket')
                    ->searchable()
                    ->sortable()
                    ->fontFamily('tabular'),

                TextColumn::make('topic')
                    ->label('Topik')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => ($state instanceof ConsultationTopic ? $state : ConsultationTopic::tryFrom((string) $state))?->label() ?? (string) $state)
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => ($state instanceof ConsultationStatus ? $state : ConsultationStatus::tryFrom((string) $state))?->adminLabel() ?? (string) $state)
                    ->color(fn ($state): string => match ($state instanceof ConsultationStatus ? $state->value : $state) {
                        'new' => 'info',
                        'in_progress' => 'warning',
                        'waiting_requester' => 'gray',
                        'answered' => 'success',
                        'closed' => 'gray',
                        'spam' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('office.name')
                    ->label('Kantor Cabang')
                    ->sortable(),

                TextColumn::make('assignedUser.name')
                    ->label('Petugas')
                    ->placeholder('Belum Ditugaskan')
                    ->sortable(),

                TextColumn::make('sla_status')
                    ->label('Penanda SLA')
                    ->badge()
                    ->state(fn (Consultation $record): string => app(SlaService::class)->evaluateFirstResponseSla($record)['label'])
                    ->color(fn (Consultation $record): string => app(SlaService::class)->evaluateFirstResponseSla($record)['color']),

                TextColumn::make('created_at')
                    ->label('Waktu Masuk')
                    ->dateTime('d M Y H:i', 'Asia/Jakarta')
                    ->sortable(
                        query: fn (Builder $query, string $direction): Builder => $query
                            ->orderBy($query->qualifyColumn('created_at'), $direction)
                            ->orderBy($query->qualifyColumn('id'), $direction),
                    ),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Tiket')
                    ->options($statusOptions),

                SelectFilter::make('topic')
                    ->label('Topik Konsultasi')
                    ->options($topicOptions),

                TernaryFilter::make('sla_breached')
                    ->label('Status Batas SLA')
                    ->placeholder('Semua Tiket')
                    ->trueLabel('Melewati batas SLA')
                    ->falseLabel('Dalam batas SLA')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('sla_breached_at'),
                        false: fn ($query) => $query->whereNull('sla_breached_at'),
                    ),

                SelectFilter::make('office_id')
                    ->label('Kantor Cabang')
                    ->relationship('office', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn () => auth()->user()?->isSuperAdmin()),
            ])
            ->recordActions([
                ViewAction::make()->label('Buka Detail'),
            ]);
    }
}
