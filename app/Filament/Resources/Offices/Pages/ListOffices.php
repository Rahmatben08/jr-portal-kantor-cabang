<?php

namespace App\Filament\Resources\Offices\Pages;

use App\Filament\Resources\Offices\OfficeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListOffices extends ListRecords
{
    protected static string $resource = OfficeResource::class;

    public function getHeading(): string|Htmlable
    {
        return 'Kelola Kantor Cabang & Jam Layanan';
    }

    public function getSubheading(): string|Htmlable|null
    {
        $user = auth()->user();

        if ($user?->isSuperAdmin()) {
            return 'Kelola informasi publik kantor cabang, status verifikasi keabsahan data, serta jadwal jam layanan operasional harian.';
        }

        return 'Kelola informasi publik dan jadwal jam layanan operasional kantor yang ditugaskan kepada Anda.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Kantor Cabang'),
        ];
    }
}
