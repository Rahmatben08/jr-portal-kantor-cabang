<?php

use App\Actions\Consultation\AddInternalNoteAction;
use App\Actions\Consultation\CreateConsultationAction;
use App\Actions\Consultation\ReplyConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\UserRole;
use App\Models\Office;
use App\Models\User;
use App\Services\PinService;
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
    $response = $this->get('/konsultasi/lacak?kode=' . $this->consultation->ticket_code);

    $response->assertStatus(200);
    $response->assertSee('Lacak Status');
    $response->assertSee('Balasan Konsultasi');
    $response->assertSee($this->consultation->ticket_code);
});

test('verifikasi kode dan PIN menerapkan pesan galat identik dan penguncian 5x gagal', function () {
    // 1. Kode tiket salah
    Livewire::test(\App\Livewire\ConsultationTracker::class)
        ->set('ticket_code', 'KS-20261121-ZZZZ')
        ->set('pin', '123456')
        ->call('verify')
        ->assertHasErrors(['verification'])
        ->assertSee('Kode tiket atau PIN yang Anda masukkan tidak sesuai.');

    // 2. Kode tiket valid tapi PIN salah menghasilkan pesan PERSIS SAMA (Anti-enumerasi)
    Livewire::test(\App\Livewire\ConsultationTracker::class)
        ->set('ticket_code', $this->consultation->ticket_code)
        ->set('pin', '000000')
        ->call('verify')
        ->assertHasErrors(['verification'])
        ->assertSee('Kode tiket atau PIN yang Anda masukkan tidak sesuai.');

    // 3. Ulangi hingga 5 kali percobaan gagal
    $component = Livewire::test(\App\Livewire\ConsultationTracker::class)
        ->set('ticket_code', $this->consultation->ticket_code);

    for ($i = 1; $i <= 3; $i++) {
        $component->set('pin', '11111' . $i)->call('verify');
    }

    // Percobaan ke-5 memicu pesan penguncian sementara
    $component->set('pin', '999999')->call('verify')
        ->assertHasErrors(['verification'])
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
    $test = Livewire::test(\App\Livewire\ConsultationTracker::class)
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

    Livewire::test(\App\Livewire\ConsultationTracker::class)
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

    Livewire::test(\App\Livewire\ConsultationTracker::class)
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

    Livewire::test(\App\Livewire\ConsultationTracker::class)
        ->assertSet('consultation_id', $this->consultation->id)
        ->call('logout')
        ->assertSet('consultation_id', null)
        ->assertSee('Lacak Status')
        ->assertSee('Balasan Konsultasi');
});
