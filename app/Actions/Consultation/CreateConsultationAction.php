<?php

namespace App\Actions\Consultation;

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\MessageSenderType;
use App\Models\AuditLog;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\ConsultationStatusHistory;
use App\Models\User;
use App\Notifications\ConsultationCreatedOfficerNotification;
use App\Notifications\ConsultationCreatedRequesterNotification;
use App\Services\PinService;
use App\Services\TicketCodeGenerator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use InvalidArgumentException;

class CreateConsultationAction
{
    public function __construct(
        protected TicketCodeGenerator $ticketCodeGenerator,
        protected PinService $pinService,
    ) {}

    /**
     * Membuat tiket konsultasi baru dan pesan inisial pemohon secara transaksional.
     *
     * @return array{0: Consultation, 1: string} [Model Consultation, PIN 6-digit asli]
     *
     * @throws InvalidArgumentException
     */
    public function execute(array $data): array
    {
        // Validasi minimisasi data UU PDP: Harus memiliki kontak (email atau telepon)
        $email = ! empty($data['requester_email']) ? trim($data['requester_email']) : null;
        $phone = ! empty($data['requester_phone']) ? trim($data['requester_phone']) : null;

        if (! $email && ! $phone) {
            throw new InvalidArgumentException('Pemohon wajib mencantumkan minimal satu kontak (email atau nomor telepon).');
        }

        // Generate kode tiket dan PIN
        $ticketCode = $this->ticketCodeGenerator->generate();
        $plainPin = $this->pinService->generate();
        $pinHash = $this->pinService->hash($plainPin);

        $emailHash = $email ? hash('sha256', strtolower($email)) : null;
        $ipHash = AuditLog::hashIp(isset($data['ip_address']) ? (string) $data['ip_address'] : null);

        $topic = $data['topic'] instanceof ConsultationTopic ? $data['topic']->value : $data['topic'];

        [$consultation, $plainPin] = DB::transaction(function () use ($data, $ticketCode, $pinHash, $plainPin, $email, $phone, $emailHash, $ipHash, $topic) {
            $consultation = Consultation::query()->create([
                'ticket_code' => $ticketCode,
                'pin_hash' => $pinHash,
                'office_id' => $data['office_id'],
                'original_office_id' => null,
                'claim_scenario_id' => $data['claim_scenario_id'] ?? null,
                'topic' => $topic,
                'requester_name' => $data['requester_name'],
                'requester_email' => $email,
                'requester_phone' => $phone,
                'email_hash' => $emailHash,
                'subject' => $data['subject'],
                'accident_date' => ! empty($data['accident_date']) ? Carbon::parse($data['accident_date'])->toDateString() : null,
                'status' => ConsultationStatus::New->value,
                'assigned_to' => null,
                'consent_version' => $data['consent_version'] ?? '1.0',
                'consented_at' => Carbon::now('Asia/Jakarta'),
                'ip_hash' => $ipHash,
            ]);

            // Buat pesan pertama dari pemohon
            ConsultationMessage::query()->create([
                'consultation_id' => $consultation->id,
                'sender_type' => MessageSenderType::Requester->value,
                'user_id' => null,
                'body' => $data['body'],
                'is_internal' => false,
                'created_at' => Carbon::now('Asia/Jakarta'),
            ]);

            // Rekam riwayat status awal
            ConsultationStatusHistory::query()->create([
                'consultation_id' => $consultation->id,
                'from_status' => null,
                'to_status' => ConsultationStatus::New->value,
                'from_office_id' => null,
                'to_office_id' => $consultation->office_id,
                'user_id' => null,
                'note' => 'Pengajuan konsultasi mandiri oleh pemohon.',
                'created_at' => Carbon::now('Asia/Jakarta'),
            ]);

            return [$consultation, $plainPin];
        });

        // Kirim notifikasi email (antrean / ShouldQueue) tanpa data pribadi & tanpa PIN
        if ($consultation->requester_email) {
            Notification::route('mail', $consultation->requester_email)
                ->notify(new ConsultationCreatedRequesterNotification($consultation));
        }

        $officers = User::query()
            ->where('office_id', $consultation->office_id)
            ->where('is_active', true)
            ->get();

        if ($officers->isNotEmpty()) {
            Notification::send($officers, new ConsultationCreatedOfficerNotification($consultation));
        }

        return [$consultation, $plainPin];
    }
}
