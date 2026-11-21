<?php

namespace App\Enums;

enum BenefitCoverageType: string
{
    case RoadTraffic = 'road_traffic';
    case PublicTransport = 'public_transport';

    public function label(): string
    {
        return match ($this) {
            self::RoadTraffic => 'Kecelakaan Lalu Lintas Jalan (UU 34/1964)',
            self::PublicTransport => 'Penumpang Angkutan Umum (UU 33/1964)',
        };
    }
}
