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
