<?php

namespace App\Notifications;

use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConsultationRepliedRequesterNotification extends Notification implements ShouldQueue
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
            ->subject("[Jasa Raharja] Tanggapan Petugas atas Tiket: {$this->consultation->ticket_code}")
            ->greeting("Halo, {$this->consultation->requester_name}")
            ->line("Petugas layanan pada {$officeName} telah mengirimkan tanggapan resmi atas tiket konsultasi Anda.")
            ->line("Kode Tiket: {$this->consultation->ticket_code}")
            ->line('Demi pelindungan data pribadi (UU PDP No. 27/2022), isi pesan tanggapan dan berkas kelengkapan hanya dapat dibaca melalui portal pelacakan resmi terenkripsi.')
            ->action('Baca Tanggapan Petugas', $trackingUrl)
            ->line('Silakan buka tautan di atas dan masukkan PIN 6-digit rahasia Anda.')
            ->salutation('Salam hormat, PT Jasa Raharja (Persero)');
    }
}
