<?php

namespace App\Actions\Consultation;

use App\Models\Consultation;
use App\Models\ConsultationStatusHistory;
use App\Models\Office;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class EscalateConsultationAction
{
    /**
     * Mengalihkan (eskalasi) tiket ke kantor cabang/wilayah lain dengan pencatatan mutlak.
     * Kantor asal secara otomatis kehilangan akses setelah eskalasi berhasil.
     *
     * @param Consultation $consultation
     * @param int $toOfficeId
     * @param string $reason
     * @param User $user
     * @return Consultation
     * @throws AuthorizationException|InvalidArgumentException
     */
    public function execute(Consultation $consultation, int $toOfficeId, string $reason, User $user): Consultation
    {
        $cleanReason = trim($reason);
        if ($cleanReason === '') {
            throw new InvalidArgumentException('Catatan alasan eskalasi wajib diisi.');
        }

        if ($consultation->office_id === $toOfficeId) {
            throw new InvalidArgumentException('Kantor tujuan eskalasi harus berbeda dari kantor penangan saat ini.');
        }

        if ($user->role->value !== 'super_admin' && $user->office_id !== $consultation->office_id) {
            throw new AuthorizationException('Petugas tidak berwenang mengeskalasi tiket dari kantor cabang lain.');
        }

        $targetOffice = Office::query()->where('id', $toOfficeId)->where('is_active', true)->firstOrFail();

        return DB::transaction(function () use ($consultation, $targetOffice, $cleanReason, $user) {
            $fromOfficeId = $consultation->office_id;
            $currentStatus = $consultation->status->value ?? $consultation->status;

            $consultation->update([
                'original_office_id' => $consultation->original_office_id ?: $fromOfficeId,
                'office_id' => $targetOffice->id,
                'assigned_to' => null, // Reset penugasan agar kantor tujuan dapat menunjuk petugas baru
            ]);

            ConsultationStatusHistory::query()->create([
                'consultation_id' => $consultation->id,
                'from_status' => $currentStatus,
                'to_status' => $currentStatus,
                'from_office_id' => $fromOfficeId,
                'to_office_id' => $targetOffice->id,
                'user_id' => $user->id,
                'note' => "Eskalasi ke {$targetOffice->name}: {$cleanReason}",
                'created_at' => Carbon::now('Asia/Jakarta'),
            ]);

            return $consultation->refresh();
        });
    }
}
