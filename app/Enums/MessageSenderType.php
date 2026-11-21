<?php

namespace App\Enums;

enum MessageSenderType: string
{
    case Requester = 'requester';
    case Officer = 'officer';
    case System = 'system';

    public function label(): string
    {
        return match ($this) {
            self::Requester => 'Pemohon',
            self::Officer => 'Petugas Jasa Raharja',
            self::System => 'Sistem Otomatis',
        };
    }
}
