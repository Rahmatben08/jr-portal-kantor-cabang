<?php

namespace App\Actions\Consultation;

use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Models\ConsultationStatusHistory;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class AssignConsultationAction
{
    /**
     * Menugaskan tiket konsultasi kepada petugas kantor.
     *
     * @throws AuthorizationException
     */
    public function execute(Consultation $consultation, User $user): Consultation
    {
        // Validasi otoritas kantor terpusat (menolak pengguna nonaktif dan lintas kantor)
        if (! $consultation->isVisibleTo($user)) {
            throw new AuthorizationException('Petugas tidak berwenang mengambil tiket dari kantor cabang lain.');
        }

        return DB::transaction(function () use ($consultation, $user) {
            $fromStatus = $consultation->status->value;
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
                'created_at' => now(),
            ]);

            return $consultation->refresh();
        });
    }
}
