<?php

namespace App\Actions\Consultation;

use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Models\ConsultationStatusHistory;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MarkAsSpamAction
{
    /**
     * Menandai tiket konsultasi sebagai spam atau pesan sampah yang tidak relevan.
     *
     * @param Consultation $consultation
     * @param User $user
     * @param string|null $reason
     * @return Consultation
     * @throws AuthorizationException
     */
    public function execute(Consultation $consultation, User $user, ?string $reason = null): Consultation
    {
        if ($user->role->value !== 'super_admin' && $user->office_id !== $consultation->office_id) {
            throw new AuthorizationException('Petugas tidak berwenang menandai spam tiket milik kantor cabang lain.');
        }

        return DB::transaction(function () use ($consultation, $user, $reason) {
            $fromStatus = $consultation->status->value ?? $consultation->status;
            $now = Carbon::now('Asia/Jakarta');

            $consultation->update([
                'status' => ConsultationStatus::Spam->value,
                'closed_at' => $now,
            ]);

            ConsultationStatusHistory::query()->create([
                'consultation_id' => $consultation->id,
                'from_status' => $fromStatus,
                'to_status' => ConsultationStatus::Spam->value,
                'from_office_id' => $consultation->office_id,
                'to_office_id' => $consultation->office_id,
                'user_id' => $user->id,
                'note' => $reason ?: 'Ditandai sebagai spam / pesan tidak valid oleh petugas.',
                'created_at' => $now,
            ]);

            return $consultation->refresh();
        });
    }
}
