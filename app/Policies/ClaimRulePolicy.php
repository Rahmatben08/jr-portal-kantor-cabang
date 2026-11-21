<?php

namespace App\Policies;

use App\Models\ClaimRule;
use App\Models\User;

class ClaimRulePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, ClaimRule $rule): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }

    public function update(User $user, ClaimRule $rule): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }

    public function delete(User $user, ClaimRule $rule): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }
}
