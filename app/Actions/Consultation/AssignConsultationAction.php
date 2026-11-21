<?php

namespace App\Actions\Consultation;

use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Models\ConsultationStatusHistory;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AssignConsultationAction
{
    /**
     * Menugaskan tiket konsultasi kepada petugas kantor.
     *
     * @param Consultation $consultation
     * @param User $user
     * @return Consultation
     * @throws AuthorizationException
     */
    public function execute(Consultation $consultation, User $user): Consultation
    {
        // Validasi otoritas kantor (petugas hanya boleh mengambil tiket kantornya sendiri, kecuali super_admin)
        if ($user->role->value !== 'super_admin' && $user->office_id !== $consultation->office_id) {
            throw new AuthorizationException('Petugas tidak berwenang mengambil tiket dari kantor cabang lain.');
        }

        return DB::transaction(function () use ($consultation, $user) {
            $fromStatus = $consultation->status instanceof ConsultationStatus ? $consultation->status->value : $consultation->status;
            $toStatus = ($fromStatus === ConsultationStatus::New->value)
                ? ConsultationStatus::InProgress->value
                : $fromStatus;

            $consultation->update([
                'assigned_to' => $user->id,
                'status' => $toStatus,
            ]);

            ConsultationStatusHistory::query()->create([
                'consultation_id' => $consultation->id,
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'from_office_id' => $consultation->office_id,
                'to_office_id' => $consultation->office_id,
                'user_id' => $user->id,
                'note' => "Tiket ditugaskan kepada petugas {$user->name}.",
                'created_at' => Carbon::now('Asia/Jakarta'),
            ]);

            return $consultation->refresh();
        });
    }
}
