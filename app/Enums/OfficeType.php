<?php

namespace App\Enums;

enum OfficeType: string
{
    case HeadOffice = 'head_office';
    case Regional = 'regional';
    case Branch = 'branch';
    case ServicePost = 'service_post';

    public function label(): string
    {
        return match ($this) {
            self::HeadOffice => 'Kantor Pusat',
            self::Regional => 'Kantor Wilayah',
            self::Branch => 'Kantor Cabang',
            self::ServicePost => 'Kantor Pelayanan',
        };
    }
}
