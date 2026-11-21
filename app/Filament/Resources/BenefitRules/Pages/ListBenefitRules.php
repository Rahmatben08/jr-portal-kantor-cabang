<?php

namespace App\Filament\Resources\BenefitRules\Pages;

use App\Filament\Resources\BenefitRules\BenefitRuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBenefitRules extends ListRecords
{
    protected static string $resource = BenefitRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
