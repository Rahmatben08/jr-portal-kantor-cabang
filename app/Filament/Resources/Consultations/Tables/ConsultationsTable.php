<?php

namespace App\Filament\Resources\Consultations\Tables;

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Filament\Resources\Consultations\ConsultationResource;
use App\Models\Consultation;
use App\Services\SlaService;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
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
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['office', 'statusHistories']))
            ->searchPlaceholder('Cari nomor tiket...')
            ->defaultSort(
                fn (Builder $query, string $direction): Builder => $query
                    ->orderBy($query->qualifyColumn('created_at'), $direction)
                    ->orderBy($query->qualifyColumn('id'), $direction),
                'desc',
            )
            ->columns([
                TextColumn::make('ticket_code')
                    ->label('Nomor tiket')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->color('primary')
                    ->fontFamily('tabular')
                    ->url(fn (Consultation $record): string => ConsultationResource::getUrl('view', ['record' => $record])),

                TextColumn::make('topic')
                    ->label('Topik pertanyaan')
                    ->formatStateUsing(fn ($state): string => ($state instanceof ConsultationTopic ? $state : ConsultationTopic::tryFrom((string) $state))?->label() ?? (string) $state)
                    ->description(fn (Consultation $record): ?string => auth()->user()?->isSuperAdmin() ? $record->office?->name : null)
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Waktu masuk')
                    ->dateTime('d M · H:i', 'Asia/Jakarta')
                    ->color('gray')
                    ->sortable(
                        query: fn (Builder $query, string $direction): Builder => $query
                            ->orderBy($query->qualifyColumn('created_at'), $direction)
                            ->orderBy($query->qualifyColumn('id'), $direction),
                    ),

                TextColumn::make('status')
                    ->label('Status & waktu penanganan')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => ($state instanceof ConsultationStatus ? $state : ConsultationStatus::tryFrom((string) $state))?->adminLabel() ?? (string) $state)
                    ->color(fn ($state): string => match ($state instanceof ConsultationStatus ? $state->value : $state) {
                        'new' => 'info',
                        'in_progress' => 'primary',
                        'waiting_requester' => 'warning',
                        'answered' => 'success',
                        'closed' => 'gray',
                        'spam' => 'danger',
                        default => 'gray',
                    })
                    ->description(function (Consultation $record): string {
                        if ($record->status === ConsultationStatus::Spam) {
                            return 'Ditandai spam · Non-SLA';
                        }

                        return app(SlaService::class)->evaluateFirstResponseSla($record)['label'];
                    })
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->placeholder('Semua')
                    ->options($statusOptions),

                TernaryFilter::make('sla_breached')
                    ->label('Batas SLA')
                    ->placeholder('Semua')
                    ->trueLabel('Melewati batas SLA')
                    ->falseLabel('Dalam batas SLA')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('sla_breached_at'),
                        false: fn ($query) => $query->whereNull('sla_breached_at'),
                    ),

                SelectFilter::make('topic')
                    ->label('Topik')
                    ->placeholder('Semua')
                    ->options($topicOptions),

                SelectFilter::make('office_id')
                    ->label('Kantor Cabang')
                    ->relationship('office', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn (): bool => (bool) auth()->user()?->isSuperAdmin()),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(4)
            ->recordActionsColumnLabel('Tindakan')
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat detail')
                    ->button()
                    ->outlined()
                    ->icon(null)
                    ->extraAttributes(['class' => 'jr-inbox-detail-btn']),
            ]);
    }
}
