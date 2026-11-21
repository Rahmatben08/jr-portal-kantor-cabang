<?php

namespace App\Filament\Resources\BenefitRules\Pages;

use App\Filament\Resources\BenefitRules\BenefitRuleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBenefitRule extends EditRecord
{
    protected static string $resource = BenefitRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
