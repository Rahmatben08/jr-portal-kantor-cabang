<?php

namespace App\Enums;

enum RegulationStatus: string
{
    case Active = 'active';
    case Superseded = 'superseded';
    case Unknown = 'unknown';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Berlaku Aktif',
            self::Superseded => 'Dicabut / Digantikan',
            self::Unknown => 'Perlu Verifikasi',
        };
    }
}
