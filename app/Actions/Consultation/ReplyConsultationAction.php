<?php

namespace App\Actions\Consultation;

use App\Enums\ConsultationStatus;
use App\Enums\MessageSenderType;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\ConsultationStatusHistory;
use App\Models\User;
use App\Notifications\ConsultationRepliedRequesterNotification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use InvalidArgumentException;

class ReplyConsultationAction
{
    /**
     * Mengirimkan balasan resmi pada percakapan tiket konsultasi.
     *
     * @param Consultation $consultation
     * @param string $body
     * @param string $senderType 'officer' atau 'requester'
     * @param User|null $user Wajib diisi jika senderType adalah 'officer'
     * @param string|null $targetStatus Opsional: 'waiting_requester' atau 'answered'
     * @return ConsultationMessage
     * @throws AuthorizationException|InvalidArgumentException
     */
    public function execute(
        Consultation $consultation,
        string $body,
        string $senderType = 'officer',
        ?User $user = null,
        ?string $targetStatus = null
    ): ConsultationMessage {
        if (trim($body) === '') {
            throw new InvalidArgumentException('Isi pesan balasan tidak boleh kosong.');
        }

        if ($senderType === 'officer') {
            if (! $user) {
                throw new InvalidArgumentException('Pengguna petugas wajib disertakan saat mengirim balasan resmi.');
            }

            if ($user->role->value !== 'super_admin' && $user->office_id !== $consultation->office_id) {
                throw new AuthorizationException('Petugas tidak berwenang membalas tiket milik kantor cabang lain.');
            }
        }

        $message = DB::transaction(function () use ($consultation, $body, $senderType, $user, $targetStatus) {
            $now = Carbon::now('Asia/Jakarta');
            $fromStatus = $consultation->status instanceof ConsultationStatus ? $consultation->status->value : $consultation->status;

            // 1. Simpan pesan percakapan
            $message = ConsultationMessage::query()->create([
                'consultation_id' => $consultation->id,
                'sender_type' => $senderType === 'officer' ? MessageSenderType::Officer->value : MessageSenderType::Requester->value,
                'user_id' => $user?->id,
                'body' => $body,
                'is_internal' => false,
                'created_at' => $now,
            ]);

            // 2. Pembaruan status dan stempel waktu
            $updates = [];

            if ($senderType === 'officer') {
                if ($consultation->first_response_at === null) {
                    $updates['first_response_at'] = $now;
                }

                $nextStatus = $targetStatus ?: ConsultationStatus::Answered->value;
                $updates['status'] = $nextStatus;

                if ($nextStatus === ConsultationStatus::Answered->value) {
                    $updates['answered_at'] = $now;
                }
            } else {
                // Balasan dari pemohon: kembalikan status ke 'in_progress' dan lanjutkan arloji SLA
                $nextStatus = ConsultationStatus::InProgress->value;
                $updates['status'] = $nextStatus;
            }

            $consultation->update($updates);

            // 3. Rekam riwayat jika status berubah
            if ($fromStatus !== $nextStatus) {
                ConsultationStatusHistory::query()->create([
                    'consultation_id' => $consultation->id,
                    'from_status' => $fromStatus,
                    'to_status' => $nextStatus,
                    'from_office_id' => $consultation->office_id,
                    'to_office_id' => $consultation->office_id,
                    'user_id' => $user?->id,
                    'note' => $senderType === 'officer'
                        ? ($nextStatus === ConsultationStatus::WaitingRequester->value
                            ? 'Petugas mengirim tanggapan dan menunggu informasi tambahan dari pemohon.'
                            : 'Petugas memberikan jawaban konsultasi resmi.')
                        : 'Pemohon mengirimkan pesan balasan/kelengkapan data.',
                    'created_at' => $now,
                ]);
            }

            return $message;
        });

        // Notifikasi ke pemohon jika dibalas oleh petugas dan pemohon memiliki email
        if ($senderType === 'officer' && $consultation->requester_email) {
            Notification::route('mail', $consultation->requester_email)
                ->notify(new ConsultationRepliedRequesterNotification($consultation));
        }

        return $message;
    }
}
