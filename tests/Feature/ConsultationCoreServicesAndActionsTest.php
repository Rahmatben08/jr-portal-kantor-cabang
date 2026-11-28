<?php

use App\Actions\Consultation\AddInternalNoteAction;
use App\Actions\Consultation\AssignConsultationAction;
use App\Actions\Consultation\CloseConsultationAction;
use App\Actions\Consultation\CreateConsultationAction;
use App\Actions\Consultation\EscalateConsultationAction;
use App\Actions\Consultation\MarkAsSpamAction;
use App\Actions\Consultation\ReplyConsultationAction;
use App\Actions\Consultation\SubmitFeedbackAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\UserRole;
use App\Models\Consultation;
use App\Models\ConsultationStatusHistory;
use App\Models\Office;
use App\Models\Setting;
use App\Models\User;
use App\Services\PinService;
use App\Services\SlaService;
use App\Services\TicketCodeGenerator;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();

    // Pastikan setting SLA default tersedia
    Setting::query()->updateOrCreate(
        ['key' => 'sla_response_hours'],
        ['value' => 24]
    );

    // Kantor Palembang & Kantor Wilayah Sumbagsel
    $this->officeA = Office::query()->create([
        'name' => 'Kantor Cabang Sumatera Selatan',
        'slug' => 'kantor-cabang-sumatera-selatan',
        'type' => 'branch',
        'address' => 'Jl. Kapten A. Rivai No. 18, Palembang',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'official',
        'is_active' => true,
    ]);

    $this->officeB = Office::query()->create([
        'name' => 'Kantor Pelayanan Banyuasin',
        'slug' => 'kantor-pelayanan-banyuasin',
        'type' => 'service_post',
        'address' => 'Jl. Lintas Timur Km 42, Pangkalan Balai',
        'city' => 'Kabupaten Banyuasin',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'google_maps',
        'is_active' => true,
    ]);

    // Petugas Kantor A
    $this->officerA = User::query()->create([
        'name' => 'Budi Petugas A',
        'email' => 'budi.officer@jasaraharja.co.id',
        'password' => bcrypt('PasswordAman123!'),
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);

    // Petugas Kantor B
    $this->officerB = User::query()->create([
        'name' => 'Siti Petugas B',
        'email' => 'siti.officer@jasaraharja.co.id',
        'password' => bcrypt('PasswordAman123!'),
        'role' => UserRole::Officer,
        'office_id' => $this->officeB->id,
        'is_active' => true,
    ]);

    // Super Admin
    $this->superAdmin = User::query()->create([
        'name' => 'Super Administrator Pusat',
        'email' => 'admin.pusat@jasaraharja.co.id',
        'password' => bcrypt('PasswordAman123!'),
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);
});

test('TicketCodeGenerator menghasilkan kode berformat KS-YYYYMMDD-XXXX dan unik', function () {
    $generator = app(TicketCodeGenerator::class);
    $code1 = $generator->generate();
    $code2 = $generator->generate();

    expect($code1)->toMatch('/^KS-\d{8}-[23456789ABCDEFGHJKLMNPQRSTUVWXYZ]{4}$/')
        ->and($code2)->toMatch('/^KS-\d{8}-[23456789ABCDEFGHJKLMNPQRSTUVWXYZ]{4}$/')
        ->and($code1)->not->toBe($code2);
});

test('PinService menangani pembuatan PIN, verifikasi, anti-enumerasi dan penguncian 5x gagal', function () {
    $pinService = app(PinService::class);
    $plainPin = $pinService->generate();

    expect($plainPin)->toHaveLength(6)
        ->and(ctype_digit($plainPin))->toBeTrue();

    $hash = $pinService->hash($plainPin);
    $consultation = new Consultation(['pin_hash' => $hash]);

    expect($pinService->verify($consultation, $plainPin))->toBeTrue()
        ->and($pinService->verify($consultation, '999999'))->toBeFalse();

    $ticketCode = 'KS-20261121-TEST';

    // Belum terkunci
    expect($pinService->isLockedOut($ticketCode))->toBeFalse();

    // 4 kali salah input
    for ($i = 1; $i <= 4; $i++) {
        $pinService->recordFailedAttempt($ticketCode);
        expect($pinService->isLockedOut($ticketCode))->toBeFalse();
    }

    // Percobaan ke-5 memicu lockout 15 menit
    $pinService->recordFailedAttempt($ticketCode);
    expect($pinService->isLockedOut($ticketCode))->toBeTrue();

    // Pesan galat anti-enumerasi
    expect($pinService->getGenericMismatchMessage())->toBe('Kode tiket atau PIN yang Anda masukkan tidak sesuai.')
        ->and($pinService->getLockoutMessage())->toContain('Pelacakan dijeda dulu');

    // Reset attempts setelah sukses
    $pinService->clearAttempts($ticketCode);
    expect($pinService->isLockedOut($ticketCode))->toBeFalse();
});

test('SlaService menghitung jam kerja dan menjeda perhitungan saat tiket menunggu pemohon', function () {
    $slaService = app(SlaService::class);

    // Pengujian kalkulasi jam kerja Senin (08:00 - 17:00 = 9 jam)
    $mondayStart = Carbon::parse('2026-11-23 08:00:00', 'Asia/Jakarta'); // Senin
    $mondayEnd = Carbon::parse('2026-11-23 17:00:00', 'Asia/Jakarta');
    expect($slaService->calculateBusinessHoursBetween($mondayStart, $mondayEnd))->toEqualWithDelta(9.0, 0.1);

    // Pengujian kalkulasi akhir pekan (Sabtu-Minggu bernilai 0 jam kerja)
    $satStart = Carbon::parse('2026-11-28 09:00:00', 'Asia/Jakarta'); // Sabtu
    $sunEnd = Carbon::parse('2026-11-29 18:00:00', 'Asia/Jakarta');   // Minggu
    expect($slaService->calculateBusinessHoursBetween($satStart, $sunEnd))->toBe(0.0);

    // Buat konsultasi pada hari Senin pukul 09:00 WIB
    $createdAt = Carbon::parse('2026-11-23 09:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($createdAt);

    $createAction = app(CreateConsultationAction::class);
    [$consultation, $pin] = $createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Ahmad Santoso',
        'requester_email' => 'ahmad@example.com',
        'subject' => 'Pertanyaan Dokumen Klaim Kecelakaan',
        'body' => 'Mohon informasi dokumen resmi yang diperlukan.',
        'ip_address' => '127.0.0.1',
    ]);

    // 2 jam kerja pertama (Senin 09:00 -> 11:00)
    // Ubah ke status waiting_requester (mis. permintaan kelengkapan berkas) tanpa menetapkan first_response_at
    $pauseTime = Carbon::parse('2026-11-23 11:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($pauseTime);

    $consultation->update(['status' => ConsultationStatus::WaitingRequester->value]);
    ConsultationStatusHistory::query()->create([
        'consultation_id' => $consultation->id,
        'from_status' => ConsultationStatus::New->value,
        'to_status' => ConsultationStatus::WaitingRequester->value,
        'from_office_id' => $this->officeA->id,
        'to_office_id' => $this->officeA->id,
        'user_id' => null,
        'note' => 'Menunggu kelengkapan dari pemohon.',
        'created_at' => $pauseTime,
    ]);

    // Pemohon baru membalas 2 hari kemudian pada Rabu pukul 11:00 WIB (18 jam kerja terlewati saat status waiting_requester)
    $requesterReplyTime = Carbon::parse('2026-11-25 11:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($requesterReplyTime);

    $replyAction = app(ReplyConsultationAction::class);
    $replyAction->execute(
        $consultation,
        'Ini laporan kepolisian yang diminta sudah kami siapkan.',
        'requester'
    );

    // Cek jam kerja yang terhitung pada hari Rabu 12:00 WIB (1 jam kerja setelah pemohon membalas)
    // Seharusnya terhitung: 2 jam (Senin) + 0 jam (jeda tunggu) + 1 jam (Rabu) = 3 jam kerja!
    $checkTime = Carbon::parse('2026-11-25 12:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($checkTime);

    $elapsed = $slaService->calculateElapsedBusinessHours($consultation, $checkTime);
    expect($elapsed)->toEqualWithDelta(3.0, 0.2);

    // Belum breached karena target 24 jam kerja
    expect($slaService->isBreached($consultation, $checkTime))->toBeFalse();

    // Sekarang petugas memberikan respon pertama pada Rabu 12:30 WIB (3.5 jam kerja)
    $officerReplyTime = Carbon::parse('2026-11-25 12:30:00', 'Asia/Jakarta');
    Carbon::setTestNow($officerReplyTime);

    $replyAction->execute(
        $consultation,
        'Terima kasih, laporan kepolisian telah kami verifikasi.',
        'officer',
        $this->officerA,
        ConsultationStatus::Answered->value
    );

    $consultation->refresh();
    expect($consultation->first_response_at)->not->toBeNull();

    // Setelah first_response_at tercatat, jam respons terkunci permanen pada 3.5 jam kerja
    $laterTime = Carbon::parse('2026-11-27 12:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($laterTime);
    expect($slaService->calculateElapsedBusinessHours($consultation, $laterTime))->toEqualWithDelta(3.5, 0.2);

    Carbon::setTestNow(null);
});

test('alur 8 action konsultasi berjalan transaksional dan terenkripsi tanpa kebocoran PII', function () {
    // 1. CreateConsultationAction
    $createAction = app(CreateConsultationAction::class);
    [$consultation, $pin] = $createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => 'procedure',
        'requester_name' => 'Ibu Siti Aminah',
        'requester_email' => 'siti.aminah@gmail.com',
        'requester_phone' => '081298765432',
        'subject' => 'Prosedur Santunan Korban Angkutan Umum',
        'body' => 'Bagaimana prosedur penjaminan di rumah sakit?',
        'ip_address' => '192.168.1.100',
    ]);

    expect($consultation->status->value)->toBe('new')
        ->and($consultation->requester_name)->toBe('Ibu Siti Aminah')
        ->and($pin)->toHaveLength(6);

    // Verifikasi enkripsi at-rest di database
    $raw = DB::table('consultations')->where('id', $consultation->id)->first();
    expect($raw->requester_name)->not->toBe('Ibu Siti Aminah')
        ->and($raw->requester_name)->toContain('eyJ') // Ciphertext enkripsi Laravel
        ->and($raw->requester_email)->toContain('eyJ')
        ->and($raw->subject)->toContain('eyJ');

    // 2. AssignConsultationAction
    $assignAction = app(AssignConsultationAction::class);
    $assignAction->execute($consultation, $this->officerA);
    $consultation->refresh();

    expect($consultation->assigned_to)->toBe($this->officerA->id)
        ->and($consultation->status->value)->toBe('in_progress');

    // Petugas B dari kantor lain dilarang mengambil tiket kantor A
    expect(fn () => $assignAction->execute($consultation, $this->officerB))
        ->toThrow(AuthorizationException::class);

    // 3. AddInternalNoteAction
    $noteAction = app(AddInternalNoteAction::class);
    $note = $noteAction->execute($consultation, 'Catatan internal: Sudah dikoordinasikan dengan RS Moh Hoesin.', $this->officerA);
    expect($note->is_internal)->toBeTrue();

    // 4. ReplyConsultationAction (oleh petugas)
    $replyAction = app(ReplyConsultationAction::class);
    $reply = $replyAction->execute(
        $consultation,
        'Rumah sakit telah kami kirimkan surat jaminan (guarantee letter).',
        'officer',
        $this->officerA,
        ConsultationStatus::Answered->value
    );

    $consultation->refresh();
    expect($reply->is_internal)->toBeFalse()
        ->and($consultation->first_response_at)->not->toBeNull()
        ->and($consultation->answered_at)->not->toBeNull()
        ->and($consultation->status->value)->toBe('answered');

    // 5. SubmitFeedbackAction
    $feedbackAction = app(SubmitFeedbackAction::class);
    $feedback = $feedbackAction->execute($consultation, 5, 'Pelayanan sangat cepat dan informatif.');
    expect($feedback->rating)->toBe(5)
        ->and($feedback->comment)->toBe('Pelayanan sangat cepat dan informatif.');

    // Verifikasi enkripsi komentar feedback
    $rawFeedback = DB::table('consultation_feedbacks')->where('id', $feedback->id)->first();
    expect($rawFeedback->comment)->toContain('eyJ');

    // Dilarang mengirim feedback dua kali
    expect(fn () => $feedbackAction->execute($consultation, 4))
        ->toThrow(InvalidArgumentException::class);

    // 6. EscalateConsultationAction (Pindah dari Kantor A ke Kantor B)
    $escalateAction = app(EscalateConsultationAction::class);
    $escalateAction->execute(
        $consultation,
        $this->officeB->id,
        'Kecelakaan terjadi di wilayah hukum Banyuasin.',
        $this->officerA
    );

    $consultation->refresh();
    expect($consultation->office_id)->toBe($this->officeB->id)
        ->and($consultation->original_office_id)->toBe($this->officeA->id)
        ->and($consultation->assigned_to)->toBeNull();

    // Hak akses kantor A dicabut setelah eskalasi (petugas A ditolak otorisasi)
    expect(fn () => $replyAction->execute($consultation, 'Coba balas setelah eskalasi', 'officer', $this->officerA))
        ->toThrow(AuthorizationException::class);

    // Petugas B sekarang berwenang membalas tiket
    $replyB = $replyAction->execute($consultation, 'Kami di Banyuasin telah menerima tiket ini.', 'officer', $this->officerB);
    expect($replyB)->not->toBeNull();

    // 7. CloseConsultationAction
    $closeAction = app(CloseConsultationAction::class);
    $closeAction->execute($consultation, $this->officerB, 'Konsultasi selesai dan tuntas.');
    $consultation->refresh();

    expect($consultation->status->value)->toBe('closed')
        ->and($consultation->closed_at)->not->toBeNull();

    // 8. MarkAsSpamAction
    [$spamTicket, $spamPin] = $createAction->execute([
        'office_id' => $this->officeB->id,
        'topic' => 'other',
        'requester_name' => 'Spammer',
        'requester_email' => 'spam@example.com',
        'subject' => 'Tawaran Pinjaman Online',
        'body' => 'Dapatkan pinjaman dana cepat tanpa jaminan.',
    ]);

    $spamAction = app(MarkAsSpamAction::class);
    $spamAction->execute($spamTicket, $this->officerB, 'Pesan promosi pinjol spam.');
    $spamTicket->refresh();

    expect($spamTicket->status->value)->toBe('spam')
        ->and($spamTicket->closed_at)->not->toBeNull();
});

test('matriks transisi status sah dan tidak sah serta otorisasi pada Assign, Reply, dan SubmitFeedback Action', function () {
    $createAction = app(CreateConsultationAction::class);
    $assignAction = app(AssignConsultationAction::class);
    $replyAction = app(ReplyConsultationAction::class);
    $feedbackAction = app(SubmitFeedbackAction::class);

    // 1. AssignConsultationAction: new -> in_progress, serta mempertahankan status selain new
    foreach (ConsultationStatus::cases() as $initialStatus) {
        [$ticket] = $createAction->execute([
            'office_id' => $this->officeA->id,
            'topic' => ConsultationTopic::Documents,
            'requester_name' => 'Uji Assign',
            'requester_email' => 'assign@example.test',
            'subject' => 'Uji Transisi Assign',
            'body' => 'Rincian pengujian transisi status assign.',
        ]);

        if ($initialStatus !== ConsultationStatus::New) {
            $ticket->update(['status' => $initialStatus]);
        }

        $updated = $assignAction->execute($ticket->fresh(), $this->officerA);
        $expected = $initialStatus === ConsultationStatus::New ? ConsultationStatus::InProgress : $initialStatus;
        expect($updated->status)->toBe($expected)
            ->and($updated->assigned_to)->toBe($this->officerA->id);

        // Otorisasi: petugas kantor lain ditolak, super_admin diizinkan
        expect(fn () => $assignAction->execute($updated, $this->officerB))
            ->toThrow(AuthorizationException::class);

        $reassigned = $assignAction->execute($updated, $this->superAdmin);
        expect($reassigned->assigned_to)->toBe($this->superAdmin->id);
    }

    // 2. ReplyConsultationAction: officer -> waiting_requester & answered, requester -> in_progress, serta penolakan invalid
    [$replyTicket] = $createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Uji Reply',
        'requester_email' => 'reply@example.test',
        'subject' => 'Uji Transisi Reply',
        'body' => 'Rincian pengujian transisi status reply.',
    ]);

    expect(fn () => $replyAction->execute($replyTicket, '   ', 'officer', $this->officerA))
        ->toThrow(InvalidArgumentException::class);
    expect(fn () => $replyAction->execute($replyTicket, 'Tanpa user petugas', 'officer', null))
        ->toThrow(InvalidArgumentException::class);
    expect(fn () => $replyAction->execute($replyTicket, 'Lintas kantor', 'officer', $this->officerB))
        ->toThrow(AuthorizationException::class);

    $replyAction->execute($replyTicket, 'Mohon lengkapi dokumen.', 'officer', $this->officerA, ConsultationStatus::WaitingRequester->value);
    expect($replyTicket->fresh()->status)->toBe(ConsultationStatus::WaitingRequester);

    $replyAction->execute($replyTicket->fresh(), 'Dokumen sudah saya lengkapi.', 'requester');
    expect($replyTicket->fresh()->status)->toBe(ConsultationStatus::InProgress);

    $replyAction->execute($replyTicket->fresh(), 'Penjelasan resmi dari pusat.', 'officer', $this->superAdmin, ConsultationStatus::Answered->value);
    expect($replyTicket->fresh()->status)->toBe(ConsultationStatus::Answered);

    // 3. SubmitFeedbackAction: sah hanya untuk answered & closed; tidak sah untuk new, in_progress, waiting_requester, spam
    $invalidStatuses = [
        ConsultationStatus::New,
        ConsultationStatus::InProgress,
        ConsultationStatus::WaitingRequester,
        ConsultationStatus::Spam,
    ];

    foreach ($invalidStatuses as $status) {
        [$ticket] = $createAction->execute([
            'office_id' => $this->officeA->id,
            'topic' => ConsultationTopic::Other,
            'requester_name' => 'Uji Feedback Invalid',
            'requester_email' => 'fb.invalid@example.test',
            'subject' => 'Uji Feedback Status Tidak Sah',
            'body' => 'Rincian uji feedback untuk status yang tidak diperbolehkan.',
        ]);
        $ticket->update(['status' => $status]);

        expect(fn () => $feedbackAction->execute($ticket->fresh(), 5, 'Coba kirim rating'))
            ->toThrow(InvalidArgumentException::class);
    }

    foreach ([ConsultationStatus::Answered, ConsultationStatus::Closed] as $validStatus) {
        [$ticket] = $createAction->execute([
            'office_id' => $this->officeA->id,
            'topic' => ConsultationTopic::Other,
            'requester_name' => 'Uji Feedback Valid',
            'requester_email' => 'fb.valid@example.test',
            'subject' => 'Uji Feedback Status Sah',
            'body' => 'Rincian uji feedback untuk status yang diperbolehkan.',
        ]);
        $ticket->update(['status' => $validStatus]);

        expect(fn () => $feedbackAction->execute($ticket->fresh(), 0))
            ->toThrow(InvalidArgumentException::class);
        expect(fn () => $feedbackAction->execute($ticket->fresh(), 6))
            ->toThrow(InvalidArgumentException::class);

        $fb = $feedbackAction->execute($ticket->fresh(), 5, 'Sangat membantu.');
        expect($fb->rating)->toBe(5);
    }
});
