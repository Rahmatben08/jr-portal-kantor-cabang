<?php

use App\Livewire\ConsultationForm;
use App\Models\Consultation;
use App\Models\Office;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    RateLimiter::clear('consultation_submit:127.0.0.1');

    $this->office = Office::query()->create([
        'name' => 'Kantor Cabang Sumatera Selatan',
        'slug' => 'kantor-cabang-sumatera-selatan',
        'type' => 'branch',
        'address' => 'Jl. Kapten A. Rivai No. 18, Palembang (contoh)',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'official',
        'is_active' => true,
    ]);
});

test('halaman formulir konsultasi dapat diakses publik dengan peringatan privasi sesuai Figma 08', function () {
    $response = $this->get('/konsultasi');

    $response->assertStatus(200);
    $response->assertSee('Ada pertanyaan tentang santunan?');
    $response->assertSee('Panduan awal untuk Anda');
    $response->assertSee('Jaga keamanan data pribadi Anda');
    $response->assertSee('Pasal 20 ayat (2) huruf a UU No. 27 Tahun 2022');
    $response->assertSee('Kantor Cabang Sumatera Selatan');
});

test('formulir konsultasi mendukung prefill kantor via parameter URL', function () {
    Livewire::withQueryParams(['kantor' => 'kantor-cabang-sumatera-selatan'])
        ->test(ConsultationForm::class)
        ->assertSet('office_id', $this->office->id);
});

test('formulir memvalidasi kewajiban isian dan minimal satu kontak balasan', function () {
    Livewire::test(ConsultationForm::class)
        ->set('office_id', null)
        ->set('subject', '')
        ->set('body', '')
        ->set('requester_name', '')
        ->set('consent', false)
        ->call('submit')
        ->assertHasErrors(['office_id', 'subject', 'body', 'requester_name', 'consent'])
        ->assertSee('Mohon periksa kembali');

    // Validasi kontak: harus ada minimal email atau telepon
    Livewire::test(ConsultationForm::class)
        ->set('office_id', $this->office->id)
        ->set('topic', 'documents')
        ->set('subject', 'Pertanyaan berkas santunan luka')
        ->set('body', 'Keluarga kami mengalami kecelakaan dan membutuhkan kejelasan dokumen kuitansi.')
        ->set('requester_name', 'Pak Bambang')
        ->set('requester_email', '')
        ->set('requester_phone', '')
        ->set('consent', true)
        ->call('submit')
        ->assertHasErrors(['contact']);
});

test('formulir mendeteksi dan menolak pencantuman NIK 16 digit proaktif', function () {
    Livewire::test(ConsultationForm::class)
        ->set('office_id', $this->office->id)
        ->set('topic', 'documents')
        ->set('subject', 'Pertanyaan berkas')
        ->set('body', 'Berikut NIK korban 1671012345678901 mohon diproses secepatnya.')
        ->set('requester_name', 'Pak Bambang')
        ->set('requester_phone', '081234567890')
        ->set('consent', true)
        ->call('submit')
        ->assertHasErrors(['body']);
});

test('honeypot menolak pengiriman bot tanpa membuat tiket di database', function () {
    $initialCount = Consultation::query()->count();

    Livewire::test(ConsultationForm::class)
        ->set('office_id', $this->office->id)
        ->set('topic', 'documents')
        ->set('subject', 'Pertanyaan spam otomatis')
        ->set('body', 'Pesan ini dikirim oleh skrip spam otomatis.')
        ->set('requester_name', 'Bot Spam')
        ->set('requester_email', 'bot@spam.test')
        ->set('consent', true)
        ->set('honeypot', 'http://link-spam.xyz')
        ->call('submit')
        ->assertRedirect(route('public.home'));

    expect(Consultation::query()->count())->toBe($initialCount);
});

test('pengiriman konsultasi valid menghasilkan tiket terenkripsi dan mengarahkan ke konfirmasi', function () {
    Livewire::test(ConsultationForm::class)
        ->set('office_id', $this->office->id)
        ->set('topic', 'documents')
        ->set('subject', 'Konfirmasi berkas kuitansi RS')
        ->set('body', 'Apakah kuitansi pembayaran RS wajib dilegalisir basah oleh direktur RS?')
        ->set('requester_name', 'Ibu Rahmawati')
        ->set('requester_email', 'rahmawati@contoh.test')
        ->set('requester_phone', '081277889900')
        ->set('accident_date', '2026-11-15')
        ->set('consent', true)
        ->call('submit')
        ->assertRedirect(route('public.consultation.confirmation'))
        ->assertSessionHas('ticket_code')
        ->assertSessionHas('plain_pin');

    $consultation = Consultation::query()->first();
    expect($consultation)->not->toBeNull()
        ->and($consultation->status->value)->toBe('new')
        ->and($consultation->ticket_code)->toStartWith('KS-');

    // Pastikan tersimpan dalam keadaan terenkripsi
    $raw = DB::table('consultations')->where('id', $consultation->id)->first();
    expect($raw->requester_name)->toContain('eyJ')
        ->and($raw->requester_email)->toContain('eyJ')
        ->and($raw->subject)->toContain('eyJ');
});

test('halaman konfirmasi menampilkan PIN sekali lihat dan menyembunyikannya saat dimuat ulang', function () {
    // 1. Kunjungan pertama dengan sesi flash aktif
    $response = $this->withSession([
        'ticket_code' => 'KS-20261121-ABCD',
        'plain_pin' => '482915',
        'office_name' => 'Kantor Cabang Sumatera Selatan',
    ])->get('/konsultasi/konfirmasi');

    $response->assertStatus(200);
    $response->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');
    $response->assertSee('Pertanyaan Konsultasi Berhasil Dicatat');
    $response->assertSee('KS-20261121-ABCD');
    $response->assertSee('SIMPAN KODE &amp; PIN ANDA SEKARANG', false);
    // Cek masing-masing digit PIN tampil
    foreach (str_split('482915') as $digit) {
        $response->assertSee($digit);
    }

    // 2. Kunjungan kedua (reload tanpa sesi flash)
    $this->flushSession();
    $responseReload = $this->get('/konsultasi/konfirmasi');
    $responseReload->assertStatus(200);
    $responseReload->assertSee('Informasi Kredensial Telah Diamankan');
    $responseReload->assertDontSee('KS-20261121-ABCD');
    $responseReload->assertDontSee('SIMPAN KODE &amp; PIN ANDA SEKARANG', false);
});
