<?php

use App\Actions\Consultation\CloseConsultationAction;
use App\Actions\Consultation\CreateConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Models\Office;
use App\Models\Setting;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    Setting::query()->updateOrCreate(['key' => 'auto_close_days'], ['value' => 14]);
    Setting::query()->updateOrCreate(['key' => 'sla_first_response_days'], ['value' => 1]);
    Setting::query()->updateOrCreate(['key' => 'anonymize_after_months'], ['value' => 12]);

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
});

test('perintah close-stale menutup otomatis tiket tidak aktif dan mendukung dry-run (AC-C9.1 & AC-C9.2)', function () {
    $createAction = app(CreateConsultationAction::class);
    [$ticket, $pin] = $createAction->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pak Harun',
        'requester_email' => 'harun@contoh.test',
        'subject' => 'Pertanyaan Kuitansi',
        'body' => 'Rincian pertanyaan kelengkapan kuitansi.',
    ]);

    // Set status ke waiting_requester dan mundurkan waktu 15 hari via DB langsung agar updated_at tidak ter-overwrite
    DB::table('consultations')->where('id', $ticket->id)->update([
        'status' => ConsultationStatus::WaitingRequester->value,
        'updated_at' => Carbon::now('Asia/Jakarta')->subDays(15),
    ]);

    // 1. Uji mode --dry-run (tidak mengubah database)
    $this->artisan('consultations:close-stale --dry-run')
        ->expectsOutputToContain('[DRY-RUN] Ditemukan 1 tiket')
        ->assertExitCode(0);

    $ticket->refresh();
    expect($ticket->status->value)->toBe('waiting_requester')
        ->and($ticket->closed_at)->toBeNull();

    // 2. Eksekusi nyata (status berubah menjadi closed)
    $this->artisan('consultations:close-stale')
        ->expectsOutputToContain('Berhasil menutup 1 tiket secara otomatis.')
        ->assertExitCode(0);

    $ticket->refresh();
    expect($ticket->status->value)->toBe('closed')
        ->and($ticket->closed_at)->not->toBeNull();

    // Verifikasi riwayat status tercatat
    $history = $ticket->statusHistories()->latestChronological()->first();
    expect($history->to_status)->toBe('closed')
        ->and($history->note)->toContain('karena tidak ada aktivitas selama 14 hari');
});

test('perintah flag-sla menandai tiket yang melampaui batas jam kerja dan mendukung dry-run', function () {
    // Buat tiket pada hari Senin pukul 08:00 WIB
    $mondayStart = Carbon::parse('2026-11-23 08:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($mondayStart);

    $createAction = app(CreateConsultationAction::class);
    [$ticket, $pin] = $createAction->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Pak Joko',
        'requester_phone' => '081299887766',
        'subject' => 'Prosedur Santunan',
        'body' => 'Pertanyaan yang tidak kunjung dijawab.',
    ]);

    // Majukan waktu 4 hari kerja ke hari Jumat pukul 17:00 WIB (36 jam kerja berlalu, target 24 jam)
    $fridayEnd = Carbon::parse('2026-11-27 17:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($fridayEnd);

    // 1. Mode --dry-run
    $this->artisan('consultations:flag-sla --dry-run')
        ->expectsOutputToContain('[DRY-RUN] Ditemukan 1 tiket yang telah melampaui batas SLA')
        ->assertExitCode(0);

    $ticket->refresh();
    expect($ticket->sla_breached_at)->toBeNull();

    // 2. Eksekusi nyata
    $this->artisan('consultations:flag-sla')
        ->expectsOutputToContain('Berhasil menandai 1 tiket yang melanggar batas SLA.')
        ->assertExitCode(0);

    $ticket->refresh();
    expect($ticket->sla_breached_at)->not->toBeNull();

    Carbon::setTestNow(null);
});

test('perintah anonymize dan anonymize-one menghapus seluruh PII dan mempertahankan data agregat (AC-C10.1)', function () {
    $createAction = app(CreateConsultationAction::class);
    [$ticket, $pin] = $createAction->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Ibu Rahayu',
        'requester_email' => 'rahayu@contoh.test',
        'requester_phone' => '081233445566',
        'subject' => 'Subjek Pribadi Rahasia',
        'body' => 'Isi pesan kronologi kecelakaan keluarga.',
        'accident_date' => '2025-10-01',
    ]);

    $closeAction = app(CloseConsultationAction::class);
    $closeAction->execute($ticket, null, 'Selesai');

    // Buat feedback
    DB::table('consultation_feedbacks')->insert([
        'consultation_id' => $ticket->id,
        'rating' => 5,
        'comment' => 'Komentar pribadi rahasia.',
        'created_at' => now(),
    ]);

    // 1. Mundurkan closed_at ke 13 bulan lalu
    $ticket->update([
        'closed_at' => Carbon::now('Asia/Jakarta')->subMonths(13),
    ]);

    // 2. Uji anonymize terjadwal dengan --dry-run
    $this->artisan('consultations:anonymize --dry-run')
        ->expectsOutputToContain('[DRY-RUN] Ditemukan 1 tiket yang akan dianonimkan')
        ->assertExitCode(0);

    $ticket->refresh();
    expect($ticket->anonymized_at)->toBeNull();

    // 3. Eksekusi anonymize-one segera
    $this->artisan("consultations:anonymize-one {$ticket->ticket_code}")
        ->expectsOutputToContain("Berhasil meng-anonimkan seluruh data pribadi pada tiket [{$ticket->ticket_code}].")
        ->assertExitCode(0);

    $ticket->refresh();
    expect($ticket->anonymized_at)->not->toBeNull()
        ->and($ticket->requester_name)->toBe('Anonim (Dihapus sesuai UU PDP)')
        ->and($ticket->requester_email)->toBeNull()
        ->and($ticket->requester_phone)->toBeNull()
        ->and($ticket->subject)->toBe('[Subjek dianonimkan]')
        ->and($ticket->accident_date)->toBeNull()
        ->and($ticket->pin_hash)->toBe('ANONYMIZED');

    // Pesan percakapan telah disanitasi
    $msg = $ticket->messages()->chronological()->first();
    expect($msg->body)->toBe('[Pesan telah dihapus sesuai masa retensi UU PDP]');

    // Komentar feedback dihapus tetapi rating bintang tetap utuh
    $feedback = DB::table('consultation_feedbacks')->where('consultation_id', $ticket->id)->first();
    expect($feedback->comment)->toBeNull()
        ->and($feedback->rating)->toBe(5);

    // Data agregat tetap utuh
    expect($ticket->office_id)->toBe($this->office->id)
        ->and($ticket->topic->value)->toBe('documents');
});

test('perintah terjadwal terdaftar pada laravel scheduler', function () {
    $schedule = app(Schedule::class);
    $events = collect($schedule->events());

    $commands = $events->map(function ($event) {
        return $event->command;
    });

    expect($commands->contains(fn ($cmd) => str_contains($cmd, 'consultations:flag-sla')))->toBeTrue()
        ->and($commands->contains(fn ($cmd) => str_contains($cmd, 'consultations:close-stale')))->toBeTrue()
        ->and($commands->contains(fn ($cmd) => str_contains($cmd, 'consultations:anonymize')))->toBeTrue();
});
