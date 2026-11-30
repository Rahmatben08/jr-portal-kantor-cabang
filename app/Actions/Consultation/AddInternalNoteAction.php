<?php

namespace App\Actions\Consultation;

use App\Enums\MessageSenderType;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use InvalidArgumentException;

class AddInternalNoteAction
{
    /**
     * Menambahkan catatan internal petugas khusus staf (tidak pernah terlihat oleh pemohon).
     *
     * @throws AuthorizationException|InvalidArgumentException
     */
    public function execute(Consultation $consultation, string $note, User $user): ConsultationMessage
    {
        if (trim($note) === '') {
            throw new InvalidArgumentException('Isi catatan internal tidak boleh kosong.');
        }

        if (! $consultation->isVisibleTo($user)) {
            throw new AuthorizationException('Petugas tidak berwenang menambahkan catatan internal pada tiket kantor lain.');
        }

        return ConsultationMessage::query()->create([
            'consultation_id' => $consultation->id,
            'sender_type' => MessageSenderType::Officer->value,
            'user_id' => $user->id,
            'body' => $note,
            'is_internal' => true,
            'created_at' => now(),
        ]);
    }
}
