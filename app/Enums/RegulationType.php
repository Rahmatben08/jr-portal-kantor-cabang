<?php

namespace App\Enums;

enum RegulationType: string
{
    case UU = 'uu';
    case PP = 'pp';
    case PMK = 'pmk';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::UU => 'Undang-Undang',
            self::PP => 'Peraturan Pemerintah',
            self::PMK => 'Peraturan Menteri Keuangan',
            self::Other => 'Lainnya',
        };
    }
}
