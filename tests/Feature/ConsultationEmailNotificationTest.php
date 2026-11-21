<?php

use App\Actions\Consultation\CreateConsultationAction;
use App\Actions\Consultation\ReplyConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\UserRole;
use App\Models\Office;
use App\Models\User;
use App\Notifications\ConsultationCreatedOfficerNotification;
use App\Notifications\ConsultationCreatedRequesterNotification;
use App\Notifications\ConsultationRepliedRequesterNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    Notification::fake();

    $this->office = Office::query()->create([
        'name' => 'Kantor Cabang Sumatera Selatan',
        'slug' => 'kantor-cabang-sumatera-selatan',
        'type' => 'branch',
        'address' => 'Jl. Kapten A. Rivai No. 18, Palembang',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'official',
        'is_active' => true,
    ]);

    $this->officer = User::query()->create([
        'name' => 'Petugas Layanan',
        'email' => 'petugas@jasaraharja.co.id',
        'password' => bcrypt('PasswordAman123!'),
        'role' => UserRole::Officer,
        'office_id' => $this->office->id,
        'is_active' => true,
    ]);
});

test('notifikasi email terkirim saat tiket dibuat dan terbukti bebas dari PIN serta isi pesan (AC-C4.1)', function () {
    $createAction = app(CreateConsultationAction::class);
    [$consultation, $plainPin] = $createAction->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Ibu Fatimah',
        'requester_email' => 'fatimah@contoh.test',
        'requester_phone' => '081234567890',
        'subject' => 'Pertanyaan Kuitansi Perawatan Rumah Sakit',
        'body' => 'PESAN_SENSITIF: Korban dirawat di RS Palembang dengan total kuitansi 15 juta.',
        'ip_address' => '127.0.0.1',
    ]);

    // 1. Verifikasi notifikasi terkirim ke pemohon dan petugas
    Notification::assertSentOnDemand(
        ConsultationCreatedRequesterNotification::class,
        function ($notification, $channels, $notifiable) use ($consultation, $plainPin) {
            $mail = $notification->toMail($notifiable);

            // Subject memuat kode tiket
            expect($mail->subject)->toContain($consultation->ticket_code);

            $renderedMail = implode(' ', $mail->introLines) . ' ' . implode(' ', $mail->outroLines);

            // Wajib memuat kode tiket dan tautan
            expect($renderedMail)->toContain($consultation->ticket_code)
                ->and($mail->actionUrl)->toContain('/konsultasi/lacak?kode=' . $consultation->ticket_code);

            // ATURAN PRIVASI MUTLAK: DILARANG MEMUAT PIN ATAU ISI PESAN SENSITIF
            expect($renderedMail)->not->toContain($plainPin)
                ->and($renderedMail)->not->toContain('PESAN_SENSITIF')
                ->and($renderedMail)->not->toContain('total kuitansi 15 juta');

            return true;
        }
    );

    // 2. Verifikasi notifikasi terkirim ke petugas kantor
    Notification::assertSentTo(
        $this->officer,
        ConsultationCreatedOfficerNotification::class,
        function ($notification) use ($consultation) {
            $mail = $notification->toMail($this->officer);
            $rendered = implode(' ', $mail->introLines) . ' ' . implode(' ', $mail->outroLines);

            expect($mail->subject)->toContain($consultation->ticket_code)
                ->and($rendered)->toContain($consultation->ticket_code)
                ->and($rendered)->not->toContain('PESAN_SENSITIF');

            return true;
        }
    );
});

test('pemohon tanpa email tidak memicu galat dan notifikasi petugas tetap terkirim (AC-C4.2)', function () {
    $createAction = app(CreateConsultationAction::class);
    [$consultation, $plainPin] = $createAction->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Bapak Joko',
        'requester_email' => null, // Tanpa email
        'requester_phone' => '081299887766',
        'subject' => 'Prosedur Santunan Penumpang Bus',
        'body' => 'Pertanyaan prosedur tanpa alamat email.',
    ]);

    // Notifikasi ke pemohon dilewati tanpa memicu error
    Notification::assertSentOnDemandTimes(ConsultationCreatedRequesterNotification::class, 0);

    // Notifikasi ke petugas tetap terkirim normal
    Notification::assertSentTo(
        $this->officer,
        ConsultationCreatedOfficerNotification::class
    );
});

test('notifikasi balasan petugas terkirim ke pemohon dan bebas isi pesan (AC-C4.1)', function () {
    $createAction = app(CreateConsultationAction::class);
    [$consultation, $plainPin] = $createAction->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Ibu Lestari',
        'requester_email' => 'lestari@contoh.test',
        'subject' => 'Pertanyaan Santunan',
        'body' => 'Apakah berkas sudah lengkap?',
    ]);

    $replyAction = app(ReplyConsultationAction::class);
    $replyAction->execute(
        $consultation,
        'JAWABAN_PETUGAS: Berkas Anda sudah lengkap dan sedang diverifikasi.',
        'officer',
        $this->officer,
        ConsultationStatus::Answered->value
    );

    Notification::assertSentOnDemand(
        ConsultationRepliedRequesterNotification::class,
        function ($notification, $channels, $notifiable) use ($consultation, $plainPin) {
            $mail = $notification->toMail($notifiable);
            $rendered = implode(' ', $mail->introLines) . ' ' . implode(' ', $mail->outroLines);

            expect($mail->subject)->toContain($consultation->ticket_code)
                ->and($rendered)->toContain($consultation->ticket_code)
                ->and($rendered)->not->toContain('JAWABAN_PETUGAS')
                ->and($rendered)->not->toContain($plainPin);

            return true;
        }
    );
});
