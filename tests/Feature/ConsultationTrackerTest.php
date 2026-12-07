<?php

use App\Actions\Consultation\AddInternalNoteAction;
use App\Actions\Consultation\AssignConsultationAction;
use App\Actions\Consultation\CloseConsultationAction;
use App\Actions\Consultation\CreateConsultationAction;
use App\Actions\Consultation\EscalateConsultationAction;
use App\Actions\Consultation\MarkAsSpamAction;
use App\Actions\Consultation\ReplyConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\UserRole;
use App\Livewire\ConsultationTracker;
use App\Models\Office;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();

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

    $createAction = app(CreateConsultationAction::class);
    [$this->consultation, $this->plainPin] = $createAction->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Bapak Hendra',
        'requester_email' => 'hendra@contoh.test',
        'subject' => 'Pertanyaan Syarat Santunan Kecelakaan Tunggal',
        'body' => 'Apakah kecelakaan tunggal dijamin oleh program santunan Jasa Raharja?',
        'ip_address' => '127.0.0.1',
    ]);
});

test('halaman lacak tiket dapat diakses publik dan mendukung prefill kode via query URL', function () {
    $response = $this->get('/konsultasi/lacak?kode='.$this->consultation->ticket_code);

    $response->assertStatus(200);
    $response->assertSee('Cek kabar konsultasi Anda');
    $response->assertSee('Kode tiket konsultasi');
    $response->assertSee($this->consultation->ticket_code);
});

test('verifikasi kode dan PIN menerapkan pesan galat identik dan penguncian 5x gagal', function () {
    // 1. Kode tiket salah
    Livewire::test(ConsultationTracker::class)
        ->set('ticket_code', 'KS-20261121-ZZZZ')
        ->set('pin', '123456')
        ->call('verify')
        ->assertHasErrors(['verification'])
        ->assertSee('Kode tiket atau PIN yang Anda masukkan tidak sesuai.');

    // 2. Kode tiket valid tapi PIN salah menghasilkan pesan PERSIS SAMA (Anti-enumerasi)
    Livewire::test(ConsultationTracker::class)
        ->set('ticket_code', $this->consultation->ticket_code)
        ->set('pin', '000000')
        ->call('verify')
        ->assertHasErrors(['verification'])
        ->assertSee('Kode tiket atau PIN yang Anda masukkan tidak sesuai.');

    // 3. Ulangi hingga 5 kali percobaan gagal
    $component = Livewire::test(ConsultationTracker::class)
        ->set('ticket_code', $this->consultation->ticket_code);

    for ($i = 1; $i <= 3; $i++) {
        $component->set('pin', '11111'.$i)->call('verify');
    }

    // Percobaan ke-5 memicu pesan penguncian sementara (state 10c)
    $component->set('pin', '999999')->call('verify')
        ->assertHasErrors(['verification'])
        ->assertSet('isLocked', true)
        ->assertSee('Pelacakan dijeda sementara')
        ->assertSee('Pelacakan dijeda dulu karena sudah 5 kali tidak cocok');
});

test('verifikasi sukses membuka percakapan dan TIDAK PERNAH membocorkan catatan internal', function () {
    // Tambahkan catatan internal khusus staf (is_internal = true)
    $noteAction = app(AddInternalNoteAction::class);
    $noteAction->execute(
        $this->consultation,
        'CATATAN RAHASIA PETUGAS: Dugaan kecelakaan tunggal bermotor, tidak terjamin UU 34.',
        $this->officer
    );

    // Tambahkan balasan publik petugas (is_internal = false)
    $replyAction = app(ReplyConsultationAction::class);
    $replyAction->execute(
        $this->consultation,
        'BALASAN RESMI PUBLIK: Untuk kecelakaan tunggal kendaraan pribadi tidak terjamin UU No. 34/1964.',
        'officer',
        $this->officer,
        ConsultationStatus::Answered->value
    );

    // Buka sesi verifikasi pemohon
    $test = Livewire::test(ConsultationTracker::class)
        ->set('ticket_code', $this->consultation->ticket_code)
        ->set('pin', $this->plainPin)
        ->call('verify')
        ->assertHasNoErrors()
        ->assertSet('consultation_id', $this->consultation->id);

    // Verifikasi pesan publik terlihat
    $test->assertSee('BALASAN RESMI PUBLIK: Untuk kecelakaan tunggal kendaraan pribadi tidak terjamin UU No. 34/1964.');

    // Verifikasi catatan internal TIDAK PERNAH bocor di HTML (AC-C3.1)
    $test->assertDontSee('CATATAN RAHASIA PETUGAS');
    $test->assertDontSee('Dugaan kecelakaan tunggal bermotor');
});

test('pemohon dapat mengirim tanggapan lanjutan dan mengubah status kembali ke in_progress', function () {
    // Set status ke answered dulu
    $replyAction = app(ReplyConsultationAction::class);
    $replyAction->execute(
        $this->consultation,
        'Tanggapan pertama dari petugas.',
        'officer',
        $this->officer,
        ConsultationStatus::Answered->value
    );

    // Pemohon masuk dan mengirim balasan
    session([
        'tracked_consultation_id' => $this->consultation->id,
        'tracked_consultation_expires_at' => now()->addMinutes(30)->timestamp,
    ]);

    Livewire::test(ConsultationTracker::class)
        ->assertSet('consultation_id', $this->consultation->id)
        ->set('reply_body', 'Terima kasih penjelasannya, apakah ada asuransi lain yang menaungi?')
        ->call('sendReply')
        ->assertHasNoErrors();

    $this->consultation->refresh();
    expect($this->consultation->status->value)->toBe('in_progress');
});

test('pemohon dapat memberikan penilaian kepuasan pada tiket yang telah dijawab', function () {
    // Ubah status ke answered
    $replyAction = app(ReplyConsultationAction::class);
    $replyAction->execute(
        $this->consultation,
        'Jawaban petugas sudah tuntas.',
        'officer',
        $this->officer,
        ConsultationStatus::Answered->value
    );

    session([
        'tracked_consultation_id' => $this->consultation->id,
        'tracked_consultation_expires_at' => now()->addMinutes(30)->timestamp,
    ]);

    Livewire::test(ConsultationTracker::class)
        ->set('feedback_rating', 5)
        ->set('feedback_comment', 'Penjelasan sangat memuaskan dan cepat.')
        ->call('submitRating')
        ->assertHasNoErrors()
        ->assertSee('Terima Kasih Atas Penilaian Anda (5/5)');

    $this->consultation->refresh();
    expect($this->consultation->feedback)->not->toBeNull()
        ->and($this->consultation->feedback->rating)->toBe(5)
        ->and($this->consultation->feedback->comment)->toBe('Penjelasan sangat memuaskan dan cepat.');
});

test('tombol keluar sesi menghapus otorisasi pelacakan dari sesi pengguna', function () {
    session([
        'tracked_consultation_id' => $this->consultation->id,
        'tracked_consultation_expires_at' => now()->addMinutes(30)->timestamp,
    ]);

    Livewire::test(ConsultationTracker::class)
        ->assertSet('consultation_id', $this->consultation->id)
        ->call('logout')
        ->assertSet('consultation_id', null)
        ->assertSee('Cek kabar konsultasi Anda');
});

test('riwayat status TIDAK PERNAH membocorkan note, nama petugas, atau alasan eskalasi, spam, maupun tutup ke HTML penanya', function () {
    $targetOffice = Office::query()->create([
        'name' => 'Kantor Perwakilan Lahat',
        'slug' => 'kantor-perwakilan-lahat',
        'type' => 'service_post',
        'address' => 'Jl. Mayor Ruslan No. 45, Lahat',
        'city' => 'Kabupaten Lahat',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'official',
        'is_active' => true,
    ]);

    $officerNamed = User::query()->create([
        'name' => 'Petugas Rahasia Internal',
        'email' => 'rahasia.petugas@jasaraharja.co.id',
        'password' => bcrypt('PasswordAman123!'),
        'role' => UserRole::Officer,
        'office_id' => $this->office->id,
        'is_active' => true,
    ]);

    $targetOfficer = User::query()->create([
        'name' => 'Petugas Tujuan Rahasia',
        'email' => 'tujuan.petugas@jasaraharja.co.id',
        'password' => bcrypt('PasswordAman123!'),
        'role' => UserRole::Officer,
        'office_id' => $targetOffice->id,
        'is_active' => true,
    ]);

    // 1. Tiket pertama: assign (nama petugas) -> escalate (alasan eskalasi) -> close (alasan tutup)
    app(AssignConsultationAction::class)->execute($this->consultation, $officerNamed);
    app(EscalateConsultationAction::class)->execute(
        $this->consultation->refresh(),
        $targetOffice->id,
        'ALASAN_ESKALASI_INTERNAL_RAHASIA',
        $officerNamed
    );
    app(CloseConsultationAction::class)->execute(
        $this->consultation->refresh(),
        $targetOfficer,
        'ALASAN_TUTUP_INTERNAL_RAHASIA'
    );

    $htmlClosed = Livewire::test(ConsultationTracker::class)
        ->set('ticket_code', $this->consultation->ticket_code)
        ->set('pin', $this->plainPin)
        ->call('verify')
        ->assertHasNoErrors()
        ->html();

    expect($htmlClosed)
        ->not->toContain('Petugas Rahasia Internal')
        ->not->toContain('Petugas Tujuan Rahasia')
        ->not->toContain('Tiket ditugaskan kepada petugas')
        ->not->toContain('ALASAN_ESKALASI_INTERNAL_RAHASIA')
        ->not->toContain('ALASAN_TUTUP_INTERNAL_RAHASIA');

    // 2. Tiket kedua: mark as spam (alasan spam)
    [$spamTicket, $spamPin] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Other,
        'requester_name' => 'Penanya Uji Spam',
        'requester_email' => 'uji.spam@contoh.test',
        'subject' => 'Subjek Uji Spam',
        'body' => 'Pesan simulasi untuk memastikan alasan spam tidak bocor ke HTML penanya.',
        'ip_address' => '127.0.0.1',
    ]);

    app(MarkAsSpamAction::class)->execute($spamTicket, $officerNamed, 'ALASAN_SPAM_INTERNAL_RAHASIA');

    session()->forget(['tracked_consultation_id', 'tracked_consultation_expires_at']);

    $htmlSpam = Livewire::test(ConsultationTracker::class)
        ->set('ticket_code', $spamTicket->ticket_code)
        ->set('pin', $spamPin)
        ->call('verify')
        ->assertHasNoErrors()
        ->html();

    expect($htmlSpam)
        ->not->toContain('ALASAN_SPAM_INTERNAL_RAHASIA')
        ->not->toContain('Petugas Rahasia Internal');
});

test('halaman pelacak menangani setting official_call_center berbentuk array bersumber tanpa galat pada keadaan biasa dan terkunci', function () {
    Setting::query()->create([
        'key' => 'official_call_center',
        'value' => [
            'value' => '1500020',
            'source_url' => 'https://www.jasaraharja.co.id/id',
            'fetched_at' => '2026-12-07',
        ],
    ]);
    Setting::clearFooterOfficialChannelsCache();

    // 1. Keadaan biasa (10)
    $this->get('/konsultasi/lacak')
        ->assertStatus(200)
        ->assertSee('Hubungi Contact Center 1500020.');

    $component = Livewire::test(ConsultationTracker::class)
        ->assertSee('Hubungi Contact Center 1500020.');

    // 2. Keadaan terkunci (10c — 5x gagal berturut-turut)
    $component->set('ticket_code', $this->consultation->ticket_code);
    for ($i = 1; $i <= 5; $i++) {
        $component->set('pin', '11111'.$i)->call('verify');
    }

    $component
        ->assertSet('isLocked', true)
        ->assertSee('Pelacakan dijeda sementara')
        ->assertSee('Hubungi Contact Center 1500020')
        ->assertSee('href="tel:1500020"', false);
});

test('halaman pelacak tidak menampilkan elemen kontak saat setting official_call_center kosong', function () {
    Setting::query()->where('key', 'official_call_center')->delete();
    Setting::clearFooterOfficialChannelsCache();

    // 1. Keadaan biasa (10)
    $component = Livewire::test(ConsultationTracker::class)
        ->assertDontSee('Hubungi Contact Center')
        ->assertDontSee('tel:');

    // 2. Keadaan terkunci (10c)
    $component->set('ticket_code', $this->consultation->ticket_code);
    for ($i = 1; $i <= 5; $i++) {
        $component->set('pin', '22222'.$i)->call('verify');
    }

    $component
        ->assertSet('isLocked', true)
        ->assertSee('Pelacakan dijeda sementara')
        ->assertDontSee('Hubungi Contact Center')
        ->assertDontSee('tel:');
});

test('halaman pelacak tetap berfungsi saat setting official_call_center berupa string biasa', function () {
    Setting::query()->create([
        'key' => 'official_call_center',
        'value' => '1500020',
    ]);
    Setting::clearFooterOfficialChannelsCache();

    // 1. Keadaan biasa (10)
    $component = Livewire::test(ConsultationTracker::class)
        ->assertSee('Hubungi Contact Center 1500020.');

    // 2. Keadaan terkunci (10c)
    $component->set('ticket_code', $this->consultation->ticket_code);
    for ($i = 1; $i <= 5; $i++) {
        $component->set('pin', '33333'.$i)->call('verify');
    }

    $component
        ->assertSet('isLocked', true)
        ->assertSee('Pelacakan dijeda sementara')
        ->assertSee('Hubungi Contact Center 1500020')
        ->assertSee('href="tel:1500020"', false);
});
