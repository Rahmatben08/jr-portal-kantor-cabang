<?php

namespace App\Filament\Resources\Consultations\Pages;

use App\Filament\Resources\Consultations\ConsultationResource;
use App\Filament\Resources\Consultations\Widgets\ConsultationInboxStatsWidget;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListConsultations extends ListRecords
{
    protected static string $resource = ConsultationResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Kotak Masuk Pertanyaan & Konsultasi Santunan';
    }

    public function getHeading(): string|Htmlable
    {
        return 'Kotak Masuk Pertanyaan & Konsultasi Santunan';
    }

    public function getSubheading(): string|Htmlable|null
    {
        $officeName = auth()->user()?->office?->name;

        if (filled($officeName)) {
            return "Kelola dan tanggapi konsultasi pemohon yang dialokasikan ke {$officeName}.";
        }

        return 'Kelola dan tanggapi konsultasi pemohon yang dialokasikan ke seluruh kantor cabang.';
    }

    protected function getHeaderWidgets(): array
    {
        return [
            ConsultationInboxStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_aggregate_csv')
                ->label('Ekspor Laporan (CSV)')
                ->url(route('admin.report.export-csv'))
                ->openUrlInNewTab()
                ->extraAttributes(['class' => 'jr-export-csv-btn'])
                ->visible(fn (): bool => (bool) (auth()->user()?->isSuperAdmin() || auth()->user()?->isBranchAdmin())),
        ];
    }
}
