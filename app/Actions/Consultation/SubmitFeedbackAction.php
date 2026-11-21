<?php

namespace App\Actions\Consultation;

use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Models\ConsultationFeedback;
use Illuminate\Support\Carbon;
use InvalidArgumentException;

class SubmitFeedbackAction
{
    /**
     * Menyimpan penilaian kepuasan layanan konsultasi (rating 1-5 dan komentar terenkripsi).
     *
     * @param Consultation $consultation
     * @param int $rating
     * @param string|null $comment
     * @return ConsultationFeedback
     * @throws InvalidArgumentException
     */
    public function execute(Consultation $consultation, int $rating, ?string $comment = null): ConsultationFeedback
    {
        if ($rating < 1 || $rating > 5) {
            throw new InvalidArgumentException('Nilai penilaian kepuasan harus berada pada rentang 1 sampai 5 bintang.');
        }

        $currentStatus = $consultation->status instanceof ConsultationStatus
            ? $consultation->status->value
            : $consultation->status;

        // Hanya tiket yang sudah dijawab (answered) atau ditutup (closed) yang dapat dinilai
        if (! in_array($currentStatus, [ConsultationStatus::Answered->value, ConsultationStatus::Closed->value], true)) {
            throw new InvalidArgumentException('Penilaian hanya dapat diberikan setelah tiket konsultasi dijawab oleh petugas.');
        }

        // Penilaian hanya dapat dikirimkan satu kali per tiket
        if ($consultation->feedback()->exists()) {
            throw new InvalidArgumentException('Penilaian kepuasan sudah pernah dikirimkan untuk tiket ini.');
        }

        return ConsultationFeedback::query()->create([
            'consultation_id' => $consultation->id,
            'rating' => $rating,
            'comment' => $comment ? trim($comment) : null,
            'created_at' => Carbon::now('Asia/Jakarta'),
        ]);
    }
}
