<?php

namespace App\Notifications;

use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConsultationCreatedRequesterNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Consultation $consultation,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $trackingUrl = url('/konsultasi/lacak?kode=' . $this->consultation->ticket_code);
        $officeName = $this->consultation->office?->name ?? 'Kantor Cabang Jasa Raharja';

        return (new MailMessage)
            ->subject("[Jasa Raharja] Tiket Konsultasi Diterima: {$this->consultation->ticket_code}")
            ->greeting("Halo, {$this->consultation->requester_name}")
            ->line("Pertanyaan konsultasi santunan Anda telah berhasil dicatat dan diteruskan ke petugas pada {$officeName}.")
            ->line("Kode Tiket Anda: {$this->consultation->ticket_code}")
            ->line('Demi pelindungan data pribadi (UU PDP No. 27/2022), PIN 6-digit dan rincian pesan konsultasi Anda tidak dicantumkan pada email ini.')
            ->action('Lacak Status & Jawaban Tiket', $trackingUrl)
            ->line('Gunakan Kode Tiket di atas beserta PIN 6-digit yang Anda simpan saat pengajuan untuk membaca balasan dari petugas kami.')
            ->salutation('Salam hormat, PT Jasa Raharja (Persero)');
    }
}
