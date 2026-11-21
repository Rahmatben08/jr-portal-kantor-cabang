<?php

namespace App\Policies;

use App\Models\Regulation;
use App\Models\User;

class RegulationPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Regulation $regulation): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }

    public function update(User $user, Regulation $regulation): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }

    public function delete(User $user, Regulation $regulation): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }
}
