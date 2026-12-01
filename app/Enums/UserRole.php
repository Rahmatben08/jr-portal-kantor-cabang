<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case BranchAdmin = 'branch_admin';
    case Officer = 'officer';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Admin Pusat',
            self::BranchAdmin => 'Admin kantor',
            self::Officer => 'Petugas Layanan',
        };
    }
}
