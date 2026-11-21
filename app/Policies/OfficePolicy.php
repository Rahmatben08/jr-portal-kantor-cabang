<?php

namespace App\Policies;

use App\Models\Office;
use App\Models\User;

class OfficePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Office $office): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }

    /**
     * Memperbarui informasi kantor:
     * - Administrator Pusat dapat memperbarui seluruh kantor.
     * - Administrator Cabang hanya dapat memperbarui kantor tempat ia ditugaskan.
     * - Petugas biasa tidak diizinkan mengubah profil kantor.
     */
    public function update(User $user, Office $office): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin()) {
            return $user->office_id !== null && $user->office_id === $office->id;
        }

        return false;
    }

    public function delete(User $user, Office $office): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }
}
