<?php

namespace App\Enums;

enum TransportMode: string
{
    case Land = 'land';
    case Sea = 'sea';
    case Air = 'air';

    public function label(): string
    {
        return match ($this) {
            self::Land => 'Darat',
            self::Sea => 'Laut / Sungai / Danau',
            self::Air => 'Udara',
        };
    }
}
