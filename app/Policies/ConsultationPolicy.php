<?php

namespace App\Policies;

use App\Models\Consultation;
use App\Models\User;

class ConsultationPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar tiket konsultasi.
     */
    public function viewAny(User $user): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->office_id !== null;
    }

    /**
     * Menentukan apakah pengguna dapat melihat detail tiket konsultasi.
     * Petugas/admin cabang hanya dapat membaca tiket milik kantornya sendiri.
     * Tiket yang telah dieskalasi ke kantor lain tidak dapat lagi diakses oleh kantor asal.
     */
    public function view(User $user, Consultation $consultation): bool
    {
        return $consultation->isVisibleTo($user);
    }

    /**
     * Tiket konsultasi hanya dibuat melalui formulir publik, bukan dari panel admin.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menanggapi atau memperbarui tiket.
     */
    public function update(User $user, Consultation $consultation): bool
    {
        return $consultation->isVisibleTo($user);
    }

    /**
     * Menentukan apakah pengguna dapat menghapus atau menganonimkan tiket secara permanen.
     */
    public function delete(User $user, Consultation $consultation): bool
    {
        return $user->is_active && $user->isSuperAdmin();
    }

    /**
     * Pemulihan tiket tidak diizinkan melalui panel admin.
     */
    public function restore(User $user, Consultation $consultation): bool
    {
        return false;
    }

    /**
     * Penghapusan paksa tiket tidak diizinkan melalui panel admin.
     */
    public function forceDelete(User $user, Consultation $consultation): bool
    {
        return false;
    }
}
