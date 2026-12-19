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
use Illuminate\Support\Facades\Cache;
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

    expect($commands->contains(fn ($cmd) => str_contains((string) $cmd, 'consultations:flag-sla')))->toBeTrue()
        ->and($commands->contains(fn ($cmd) => str_contains((string) $cmd, 'consultations:close-stale')))->toBeTrue()
        ->and($commands->contains(fn ($cmd) => str_contains((string) $cmd, 'consultations:anonymize')))->toBeTrue();

    $dailyEvents = $events->filter(fn ($event) => str_contains((string) $event->command, 'consultations:close-stale')
        || str_contains((string) $event->command, 'consultations:anonymize'));

    expect($dailyEvents)->toHaveCount(2);
    foreach ($dailyEvents as $event) {
        expect($event->expression)->toBe('0 0 * * *')
            ->and($event->timezone)->toBe('Asia/Jakarta');
    }
});

test('close-stale menutup tiket waiting_requester tepat 14 hari dan membiarkan yang baru 13 hari', function () {
    $now = Carbon::parse('2026-12-19 09:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($now);

    $createAction = app(CreateConsultationAction::class);
    [$ticket14] = $createAction->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon 14 Hari',
        'requester_email' => '14hari@contoh.test',
        'subject' => 'Batas 14 hari',
        'body' => 'Pertanyaan uji batas penutupan otomatis tepat 14 hari.',
    ]);
    [$ticket13] = $createAction->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon 13 Hari',
        'requester_email' => '13hari@contoh.test',
        'subject' => 'Batas 13 hari',
        'body' => 'Pertanyaan uji tiket berumur 13 hari belum ditutup.',
    ]);

    DB::table('consultations')->where('id', $ticket14->id)->update([
        'status' => ConsultationStatus::WaitingRequester->value,
        'updated_at' => now()->subDays(14),
    ]);
    DB::table('consultations')->where('id', $ticket13->id)->update([
        'status' => ConsultationStatus::WaitingRequester->value,
        'updated_at' => now()->subDays(13),
    ]);

    $this->artisan('consultations:close-stale')
        ->expectsOutputToContain('Berhasil menutup 1 tiket secara otomatis.')
        ->assertExitCode(0);

    expect($ticket14->fresh()->status)->toBe(ConsultationStatus::Closed)
        ->and($ticket13->fresh()->status)->toBe(ConsultationStatus::WaitingRequester);

    Carbon::setTestNow(null);
});

test('consultations:anonymize memproses tiket 12 bulan + 1 hari secara idempotent dan melewatkan tiket 11 bulan', function () {
    $now = Carbon::parse('2026-12-19 09:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($now);

    $createAction = app(CreateConsultationAction::class);
    $closeAction = app(CloseConsultationAction::class);

    [$oldTicket] = $createAction->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Pemohon Lama',
        'requester_email' => 'lama@contoh.test',
        'subject' => 'Subjek Rahasia Lama',
        'body' => 'Isi kronologi lama yang wajib dianonimkan.',
    ]);
    [$recentTicket] = $createAction->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Pemohon Baru 11 Bulan',
        'requester_email' => 'baru11@contoh.test',
        'subject' => 'Subjek 11 Bulan',
        'body' => 'Isi kronologi yang belum melewati masa retensi 12 bulan.',
    ]);

    $closeAction->execute($oldTicket, null, 'Selesai');
    $closeAction->execute($recentTicket, null, 'Selesai');

    DB::table('consultation_feedbacks')->insert([
        'consultation_id' => $oldTicket->id,
        'rating' => 4,
        'comment' => 'Komentar sensitif',
        'created_at' => $now,
    ]);

    $oldTicket->update(['closed_at' => $now->copy()->subMonths(12)->subDay()]);
    $recentTicket->update(['closed_at' => $now->copy()->subMonths(11)]);

    // Jalankan pertama kali: 1 tiket dianonimkan
    $this->artisan('consultations:anonymize')
        ->expectsOutputToContain('Berhasil meng-anonimkan 1 tiket sesuai mandat UU PDP.')
        ->assertExitCode(0);

    $oldTicket->refresh();
    $recentTicket->refresh();
    $firstAnonymizedAt = $oldTicket->anonymized_at;

    expect($firstAnonymizedAt)->not->toBeNull()
        ->and($oldTicket->requester_name)->toBe('Anonim (Dihapus sesuai UU PDP)')
        ->and($oldTicket->ticket_code)->not->toBeEmpty()
        ->and($oldTicket->office_id)->toBe($this->office->id)
        ->and($oldTicket->statusHistories()->count())->toBeGreaterThanOrEqual(2)
        ->and(DB::table('consultation_feedbacks')->where('consultation_id', $oldTicket->id)->value('rating'))->toBe(4)
        ->and($recentTicket->anonymized_at)->toBeNull()
        ->and($recentTicket->requester_name)->toBe('Pemohon Baru 11 Bulan');

    // Jalankan kedua kali (idempotent): tidak ada perubahan atau kerusakan data
    $this->artisan('consultations:anonymize')
        ->expectsOutputToContain('Tidak ditemukan tiket ditutup yang memenuhi batas masa retensi untuk dianonimkan.')
        ->assertExitCode(0);

    expect($oldTicket->fresh()->anonymized_at?->toIso8601String())->toBe($firstAnonymizedAt?->toIso8601String());

    Carbon::setTestNow(null);
});

test('flag-sla tidak berjalan di akhir pekan dan hari libur settings serta terjeda saat waiting_requester', function () {
    // 1. Hari libur nasional di settings: Senin 2026-12-21 ditetapkan sebagai libur
    Setting::query()->updateOrCreate(['key' => 'holidays'], ['value' => ['2026-12-21']]);

    // Tiket dibuat Jumat 2026-12-18 pukul 10:00 WIB (tersisa 7 jam kerja hari Jumat)
    $friday = Carbon::parse('2026-12-18 10:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($friday);

    [$ticket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Deadline,
        'requester_name' => 'Pemohon Libur',
        'requester_email' => 'libur@contoh.test',
        'subject' => 'Uji SLA akhir pekan dan hari libur',
        'body' => 'Pertanyaan uji perhitungan SLA saat akhir pekan dan libur nasional.',
    ]);

    // Cek pada Senin libur 2026-12-21 pukul 16:00 WIB: hanya 7 jam kerja (Jumat 10:00-17:00), target 9 jam -> belum breach
    Carbon::setTestNow(Carbon::parse('2026-12-21 16:00:00', 'Asia/Jakarta'));
    $this->artisan('consultations:flag-sla')->assertExitCode(0);
    expect($ticket->fresh()->sla_breached_at)->toBeNull();

    // 2. Masuk waiting_requester pada Selasa 2026-12-22 pukul 08:00 WIB sehingga waktu kerja terjeda
    Carbon::setTestNow(Carbon::parse('2026-12-22 08:00:00', 'Asia/Jakarta'));
    DB::table('consultation_status_histories')->insert([
        'consultation_id' => $ticket->id,
        'from_status' => ConsultationStatus::New->value,
        'to_status' => ConsultationStatus::WaitingRequester->value,
        'from_office_id' => $this->office->id,
        'to_office_id' => $this->office->id,
        'user_id' => null,
        'note' => 'Menunggu balasan pemohon',
        'created_at' => now(),
    ]);
    $ticket->update(['status' => ConsultationStatus::WaitingRequester->value]);

    // Rabu 2026-12-23 pukul 17:00 WIB: karena terjeda sejak Selasa 08:00, jam kerja bersih tetap 7 jam -> belum breach
    Carbon::setTestNow(Carbon::parse('2026-12-23 17:00:00', 'Asia/Jakarta'));
    $this->artisan('consultations:flag-sla')->assertExitCode(0);
    expect($ticket->fresh()->sla_breached_at)->toBeNull();

    Carbon::setTestNow(null);
});

test('scheduler:heartbeat mengisi cache saat php artisan schedule:run dijalankan', function () {
    Cache::forget('scheduler:heartbeat');

    $this->artisan('schedule:run')->assertExitCode(0);

    expect(Cache::get('scheduler:heartbeat'))->not->toBeNull();
});
