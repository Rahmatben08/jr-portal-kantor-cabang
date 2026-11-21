<?php

namespace App\Enums;

enum ClaimRuleUnit: string
{
    case Day = 'day';
    case Month = 'month';

    public function label(): string
    {
        return match ($this) {
            self::Day => 'Hari',
            self::Month => 'Bulan',
        };
    }
}
