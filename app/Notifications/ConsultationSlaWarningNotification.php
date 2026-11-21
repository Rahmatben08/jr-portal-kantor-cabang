<?php

namespace App\Notifications;

use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConsultationSlaWarningNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Consultation $consultation,
        public float $elapsedHours,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $adminUrl = url('/admin');
        $officeName = $this->consultation->office?->name ?? 'Kantor Cabang';

        return (new MailMessage)
            ->subject("[Peringatan SLA] Tiket Melewati Batas Waktu: {$this->consultation->ticket_code}")
            ->greeting('Yth. Administrator / Petugas Kantor Cabang')
            ->line("Tiket konsultasi {$this->consultation->ticket_code} pada {$officeName} telah melampaui batas waktu tanggapan layanan (SLA).")
            ->line("Waktu kerja bersih terpakai: {$this->elapsedHours} jam kerja.")
            ->action('Buka Detail Tiket di Panel Admin', $adminUrl)
            ->line('Mohon segera prioritaskan penyelesaian tiket ini demi kepastian layanan masyarakat.')
            ->salutation('Sistem Monitoring SLA PT Jasa Raharja');
    }
}
