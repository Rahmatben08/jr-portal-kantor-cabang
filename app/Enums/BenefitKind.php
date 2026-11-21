<?php

namespace App\Enums;

enum BenefitKind: string
{
    case Fixed = 'fixed';
    case Max = 'max';
    case PercentOfMax = 'percent_of_max';

    public function label(): string
    {
        return match ($this) {
            self::Fixed => 'Pasti (Tetap)',
            self::Max => 'Maksimal (Biaya Nyata)',
            self::PercentOfMax => 'Persentase Maksimal',
        };
    }
}
