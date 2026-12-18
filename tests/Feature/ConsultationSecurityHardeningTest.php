<?php

use App\Actions\Consultation\CreateConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Livewire\ConsultationForm;
use App\Livewire\ConsultationTracker;
use App\Models\Consultation;
use App\Models\Office;
use App\Services\PiiGuard;
use App\Services\PinService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();

    $this->office = Office::query()->create([
        'name' => 'Kantor Simulasi Uji (Data Fiktif)',
        'slug' => 'kantor-simulasi-uji',
        'type' => 'branch',
        'address' => 'Jl. Contoh No. 1 (alamat fiktif)',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'unknown',
        'is_active' => true,
    ]);
});

test('PiiGuard menolak NIK dengan pemisah spasi, titik, tanda hubung, full-width, dan Arab-Indic', function (string $input) {
    $guard = app(PiiGuard::class);

    expect($guard->containsSensitiveIdentifier($input))->toBeTrue();
})->with([
    'nik spasi' => ['NIK saya 1671 0123 4567 8901 mohon dicek'],
    'nik titik' => ['Nomor 1671.0123.4567.8901 untuk berkas'],
    'nik tanda hubung' => ['Data 1671-0123-4567-8901 terlampir'],
    'nik full-width' => ['NIK １６７１０１２３４５６７８９０１'],
    'nik arab-indic' => ['NIK ١٦٧١٠١٢٣٤٥٦٧٨٩٠١'],
    'nik salah ketik 17 digit menempel' => ['NIK saya 12345678901234567 mohon dicek'],
    'rekening berpenanda no rek' => ['Transfer ke no rek 1234567890'],
    'rekening berpenanda norek' => ['norek: 123-456-7890 atas nama'],
    'rekening berpenanda rekening' => ['rekening 12345678 bank'],
]);

test('PiiGuard meloloskan nomor telepon sah, nomor tiket, nominal rupiah, dan kata wajar', function (string $input) {
    $guard = app(PiiGuard::class);

    expect($guard->containsSensitiveIdentifier($input))->toBeFalse();
})->with([
    'telepon 12 digit' => ['Hubungi saya di 081234567890 kapan saja'],
    'telepon bertanda hubung' => ['Nomor WA 0812-3456-78901 aktif'],
    'nominal rupiah 20 juta' => ['Estimasi biaya 20.000.000 di rumah sakit'],
    'nominal rupiah 50 juta' => ['Santunan maksimal Rp 50.000.000 sesuai PMK'],
    'nominal ganda tanpa koma' => ['santunan 50.000.000 20.000.000'],
    'nominal tiga angka berurutan' => ['Rp 1.000.000 5.000.000 20.000.000'],
    'nominal ganda dengan koma' => ['meninggal 50.000.000, perawatan 20.000.000'],
    'kode tiket' => ['Tiket saya KS-20261219-ABCD belum dijawab'],
    'kata rekening tanpa angka' => ['Apakah berkas memerlukan buku rekening korban?'],
]);

test('formulir konsultasi menolak NIK/rekening di field nama, subjek, dan rincian, serta meloloskan input wajar', function () {
    Livewire::test(ConsultationForm::class)
        ->set('office_id', $this->office->id)
        ->set('topic', 'documents')
        ->set('subject', 'Mohon cek 1671-0123-4567-8901')
        ->set('body', 'Pertanyaan mengenai biaya 20.000.000 dan no rek 1234567890.')
        ->set('requester_name', 'Budi １６７１０１２３４５６７８９０１')
        ->set('requester_phone', '081234567890')
        ->set('consent', true)
        ->call('submit')
        ->assertHasErrors(['requester_name', 'subject', 'body']);

    // Input wajar (telepon sah & biaya 20.000.000) lolos
    Livewire::test(ConsultationForm::class)
        ->set('office_id', $this->office->id)
        ->set('topic', 'documents')
        ->set('subject', 'Pertanyaan biaya perawatan')
        ->set('body', 'Total biaya 20.000.000 di rumah sakit, nomor WA saya 081234567890.')
        ->set('requester_name', 'Budi Santoso')
        ->set('requester_phone', '081234567890')
        ->set('consent', true)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(route('public.consultation.confirmation'));
});

test('balasan lanjutan dan komentar rating di halaman lacak menolak NIK dan rekening berpenanda', function () {
    [$consultation] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Siti Aminah',
        'requester_email' => 'siti@contoh.test',
        'subject' => 'Tanya syarat klaim',
        'body' => 'Dokumen apa saja yang diperlukan untuk pengajuan?',
        'ip_address' => '127.0.0.1',
    ]);

    $consultation->update(['status' => ConsultationStatus::Answered->value]);

    session([
        'tracked_consultation_id' => $consultation->id,
        'tracked_consultation_expires_at' => now()->addMinutes(30)->timestamp,
    ]);

    Livewire::test(ConsultationTracker::class)
        ->set('reply_body', 'NIK korban 1671.0123.4567.8901 mohon dicatat.')
        ->call('sendReply')
        ->assertHasErrors(['reply_body']);

    Livewire::test(ConsultationTracker::class)
        ->set('feedback_rating', 5)
        ->set('feedback_comment', 'Silakan transfer ke no rek 1234567890')
        ->call('submitRating')
        ->assertHasErrors(['feedback_comment']);
});

test('rate limit formulir konsultasi memblokir pengajuan ke-6 dari IP yang sama', function () {
    RateLimiter::clear('consultation_submit:127.0.0.1');

    $max = (int) config('portal.consultation.submit_rate_limit_max_attempts', 5);

    for ($i = 1; $i <= $max; $i++) {
        Livewire::test(ConsultationForm::class)
            ->set('office_id', $this->office->id)
            ->set('topic', 'documents')
            ->set('subject', "Pertanyaan berkas ke-{$i}")
            ->set('body', 'Pertanyaan rutin mengenai kelengkapan dokumen pengajuan klaim.')
            ->set('requester_name', 'Pemohon Uji')
            ->set('requester_email', "pemohon{$i}@contoh.test")
            ->set('consent', true)
            ->call('submit')
            ->assertHasNoErrors();
    }

    Livewire::test(ConsultationForm::class)
        ->set('office_id', $this->office->id)
        ->set('topic', 'documents')
        ->set('subject', 'Pertanyaan berkas ke-6')
        ->set('body', 'Pertanyaan rutin mengenai kelengkapan dokumen pengajuan klaim.')
        ->set('requester_name', 'Pemohon Uji')
        ->set('requester_email', 'pemohon6@contoh.test')
        ->set('consent', true)
        ->call('submit')
        ->assertHasErrors(['rate_limit']);

    expect(Consultation::query()->count())->toBe($max);
});

test('lockout PIN berjalan per kombinasi kode tiket dan IP serta menjaga respons anti-enumerasi identik', function () {
    [$consultation] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Andi Pratama',
        'requester_email' => 'andi@contoh.test',
        'subject' => 'Tanya prosedur santunan',
        'body' => 'Bagaimana alur pengajuan santunan untuk korban rawat inap?',
        'ip_address' => '10.0.0.1',
    ]);

    $pinService = app(PinService::class);
    $ipA = '192.168.10.1';
    $ipB = '192.168.10.2';

    // 5 kali gagal dari IP A mengunci IP A pada tiket ini
    for ($i = 1; $i <= 5; $i++) {
        $pinService->recordFailedAttempt($consultation->ticket_code, $ipA);
    }

    expect($pinService->isLockedOut($consultation->ticket_code, $ipA))->toBeTrue()
        ->and($pinService->isLockedOut($consultation->ticket_code, $ipB))->toBeFalse();

    // Anti-enumerasi identik untuk kode tiket tidak ada vs PIN salah
    $missingResp = Livewire::test(ConsultationTracker::class)
        ->set('ticket_code', 'KS-20261219-ZZZZ')
        ->set('pin', '000000')
        ->call('verify');

    $wrongPinResp = Livewire::test(ConsultationTracker::class)
        ->set('ticket_code', $consultation->ticket_code)
        ->set('pin', '000000')
        ->call('verify');

    expect($missingResp->errors()->first('verification'))
        ->toBe($wrongPinResp->errors()->first('verification'))
        ->toBe($pinService->getGenericMismatchMessage());
});
