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
            self::SuperAdmin => 'Administrator Pusat',
            self::BranchAdmin => 'Administrator Cabang',
            self::Officer => 'Petugas Cabang',
        };
    }
}
