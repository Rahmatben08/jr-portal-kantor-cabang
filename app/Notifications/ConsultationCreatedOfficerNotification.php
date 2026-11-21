<?php

namespace App\Notifications;

use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConsultationCreatedOfficerNotification extends Notification implements ShouldQueue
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
        $adminUrl = url('/admin');
        $topicLabel = $this->consultation->topic->label();
        $officeName = $this->consultation->office?->name ?? 'Kantor Cabang';

        return (new MailMessage)
            ->subject("[Panel Petugas] Tiket Konsultasi Baru Masuk: {$this->consultation->ticket_code}")
            ->greeting('Yth. Petugas Layanan Jasa Raharja')
            ->line("Terdapat tiket konsultasi santunan baru yang masuk untuk {$officeName}.")
            ->line("Kode Tiket: {$this->consultation->ticket_code}")
            ->line("Topik Pertanyaan: {$topicLabel}")
            ->line('Sesuai ketentuan UU PDP dan SOP kerahasiaan data, identitas lengkap dan isi pesan hanya dapat dibuka secara aman melalui Panel Petugas.')
            ->action('Buka Antrean Kotak Masuk', $adminUrl)
            ->line('Mohon segera menindaklanjuti tiket ini sesuai batas target waktu layanan (SLA).')
            ->salutation('Sistem Portal Kantor Cabang PT Jasa Raharja');
    }
}
