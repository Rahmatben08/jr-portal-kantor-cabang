<?php

namespace App\Filament\Resources\Consultations\Tables;

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Models\Consultation;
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
                    ->formatStateUsing(fn ($state): string => match ($state instanceof ConsultationTopic ? $state->value : $state) {
                        'documents' => 'Persyaratan Berkas',
                        'deadline' => 'Batas Waktu Pengajuan',
                        'procedure' => 'Prosedur & Alur',
                        'office_info' => 'Informasi Kantor',
                        'status_followup' => 'Tindak Lanjut Status',
                        default => 'Lainnya',
                    })
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ($state instanceof ConsultationStatus ? $state->value : $state) {
                        'new' => 'Baru',
                        'in_progress' => 'Sedang Diproses',
                        'waiting_requester' => 'Menunggu Penanya',
                        'answered' => 'Telah Dijawab',
                        'closed' => 'Selesai / Ditutup',
                        'spam' => 'Spam / Tidak Relevan',
                        default => (string) $state,
                    })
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

                TextColumn::make('assignedTo.name')
                    ->label('Petugas')
                    ->placeholder('Belum Ditugaskan')
                    ->sortable(),

                TextColumn::make('sla_status')
                    ->label('Indikator SLA')
                    ->badge()
                    ->state(fn (Consultation $record): string => $record->sla_breached_at !== null
                        ? 'Melewati Batas SLA'
                        : ($record->isClosed() ? 'Selesai' : 'Dalam Batas SLA'))
                    ->color(fn (string $state): string => match ($state) {
                        'Melewati Batas SLA' => 'danger',
                        'Selesai' => 'gray',
                        default => 'success',
                    }),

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
                    ->options([
                        ConsultationStatus::New->value => 'Baru',
                        ConsultationStatus::InProgress->value => 'Sedang Diproses',
                        ConsultationStatus::WaitingRequester->value => 'Menunggu Penanya',
                        ConsultationStatus::Answered->value => 'Telah Dijawab',
                        ConsultationStatus::Closed->value => 'Ditutup',
                        ConsultationStatus::Spam->value => 'Spam',
                    ]),

                SelectFilter::make('topic')
                    ->label('Topik Konsultasi')
                    ->options([
                        ConsultationTopic::Documents->value => 'Persyaratan Berkas',
                        ConsultationTopic::Deadline->value => 'Batas Waktu Pengajuan',
                        ConsultationTopic::Procedure->value => 'Prosedur & Alur',
                        ConsultationTopic::OfficeInfo->value => 'Informasi Kantor',
                        ConsultationTopic::StatusFollowup->value => 'Tindak Lanjut Status',
                        ConsultationTopic::Other->value => 'Lainnya',
                    ]),

                TernaryFilter::make('sla_breached')
                    ->label('Status Batas SLA')
                    ->trueLabel('Melewati Batas SLA')
                    ->falseLabel('Dalam Batas SLA')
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
