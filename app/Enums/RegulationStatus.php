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
            self::Active => 'Berlaku',
            self::Superseded => 'Dicabut atau digantikan',
            self::Unknown => 'Belum diketahui',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
