<?php

namespace App\Policies;

use App\Models\BenefitRule;
use App\Models\User;

class BenefitRulePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, BenefitRule $rule): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }

    public function update(User $user, BenefitRule $rule): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }

    public function delete(User $user, BenefitRule $rule): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }
}
