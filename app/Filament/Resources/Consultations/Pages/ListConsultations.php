<?php

namespace App\Filament\Resources\Consultations\Pages;

use App\Filament\Resources\Consultations\ConsultationResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListConsultations extends ListRecords
{
    protected static string $resource = ConsultationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_aggregate_csv')
                ->label('Ekspor Statistik Bebas PII')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url(route('admin.report.export-csv'))
                ->openUrlInNewTab()
                ->visible(fn () => auth()->user()?->isSuperAdmin() || auth()->user()?->isBranchAdmin()),
        ];
    }
}

