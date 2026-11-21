<?php

namespace App\Enums;

enum OfficeHoursSource: string
{
    case Official = 'official';
    case GoogleMaps = 'google_maps';
    case Phone = 'phone';
    case Unknown = 'unknown';

    public function label(): string
    {
        return match ($this) {
            self::Official => 'Situs Resmi',
            self::GoogleMaps => 'Google Maps',
            self::Phone => 'Konfirmasi Telepon',
            self::Unknown => 'Belum Terkonfirmasi',
        };
    }
}
