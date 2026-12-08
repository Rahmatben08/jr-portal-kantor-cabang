<?php

namespace App\Filament\Resources\Offices\Pages;

use App\Filament\Resources\Offices\OfficeResource;
use App\Filament\Resources\Offices\Widgets\OfficeVerificationStatusWidget;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Livewire\Attributes\On;

class EditOffice extends EditRecord
{
    protected static string $resource = OfficeResource::class;

    public function getHeading(): string|Htmlable
    {
        return 'Formulir Kelola Kantor Cabang & Jam Layanan';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Kelola informasi publik kantor cabang, status verifikasi keabsahan data, serta jadwal jam layanan operasional harian.';
    }

    protected function getHeaderWidgets(): array
    {
        return [
            OfficeVerificationStatusWidget::make([
                'record' => $this->getRecord(),
            ]),
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()
            ->label('Simpan Perubahan Data Kantor');
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()
            ->label('Batal / Kembalikan Semula');
    }

    #[On('office-verified')]
    public function refreshOfficeRecord(): void
    {
        $this->record->refresh();
        $this->fillForm();
    }
}
