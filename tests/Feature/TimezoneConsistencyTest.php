<?php

use App\Actions\Consultation\CreateConsultationAction;
use App\Actions\Consultation\ReplyConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\OfficeHoursSource;
use App\Enums\OfficeType;
use App\Models\Consultation;
use App\Models\ConsultationStatusHistory;
use App\Models\Office;
use App\Models\OfficeHour;
use App\Models\Setting;
use App\Notifications\ConsultationCreatedOfficerNotification;
use App\Notifications\ConsultationCreatedRequesterNotification;
use App\Notifications\ConsultationRepliedRequesterNotification;
use App\Notifications\ConsultationSlaWarningNotification;
use App\Services\BusinessHours;
use App\Services\SlaService;
use App\Services\TicketCodeGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Setting::query()->updateOrCreate(['key' => 'sla_first_response_days'], ['value' => 3]);
    Setting::query()->updateOrCreate(['key' => 'auto_close_days'], ['value' => 14]);
    Setting::query()->updateOrCreate(['key' => 'anonymize_after_months'], ['value' => 12]);
    Setting::query()->updateOrCreate(['key' => 'holidays'], ['value' => []]);

    $this->office = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Uji Zona Waktu',
        'slug' => 'kantor-cabang-uji-zona-waktu',
        'address' => 'Jl. Pengujian Zona No. 1',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'phone' => '0711-000777',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => OfficeHoursSource::Official,
    ]);

    foreach (range(1, 5) as $day) {
        OfficeHour::query()->create([
            'office_id' => $this->office->id,
            'day_of_week' => $day,
            'open_time' => '08:00:00',
            'close_time' => '17:00:00',
            'is_closed' => false,
        ]);
    }
    foreach ([0, 6] as $weekendDay) {
        OfficeHour::query()->create([
            'office_id' => $this->office->id,
            'day_of_week' => $weekendDay,
            'open_time' => null,
            'close_time' => null,
            'is_closed' => true,
        ]);
    }
});

afterEach(function (): void {
    Carbon::setTestNow(null);
});

test('koneksi PostgreSQL dan aplikasi selalu berjalan pada penyimpanan UTC secara baku', function (): void {
    expect(config('app.timezone'))->toBe('UTC')
        ->and(config('database.connections.pgsql.timezone'))->toBe('UTC')
        ->and(DB::selectOne('SHOW timezone')->TimeZone)->toBe('UTC');
});

test('SlaService menghasilkan durasi identik saat sesi PostgreSQL membaca dalam UTC maupun Asia/Jakarta', function (string $readPgTimezone): void {
    // Penyimpanan dilakukan via koneksi UTC standar aplikasi
    $createdAtWib = Carbon::parse('2026-11-23 09:00:00', 'Asia/Jakarta'); // Senin 09:00 WIB (02:00 UTC)
    Carbon::setTestNow($createdAtWib->copy()->utc());

    [$consultation] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Zona',
        'requester_email' => 'pemohon.zona@example.test',
        'subject' => 'Uji Konsistensi Zona Waktu SLA',
        'body' => 'Rincian pengujian konsistensi zona waktu pada SlaService.',
    ]);

    // Pause pada Senin 11:00 WIB (2 jam kerja terpakai)
    $pauseWib = Carbon::parse('2026-11-23 11:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($pauseWib->copy()->utc());
    $consultation->update(['status' => ConsultationStatus::WaitingRequester->value]);
    ConsultationStatusHistory::query()->create([
        'consultation_id' => $consultation->id,
        'from_status' => ConsultationStatus::New->value,
        'to_status' => ConsultationStatus::WaitingRequester->value,
        'from_office_id' => $this->office->id,
        'to_office_id' => $this->office->id,
        'user_id' => null,
        'note' => 'Jeda menunggu pemohon.',
        'created_at' => now(),
    ]);

    // Pemohon membalas Rabu 11:00 WIB
    $replyWib = Carbon::parse('2026-11-25 11:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($replyWib->copy()->utc());
    app(ReplyConsultationAction::class)->execute($consultation->fresh(), 'Berkas sudah lengkap.', 'requester');

    // Periksa pada Rabu 12:00 WIB (+1 jam kerja = total 3.0 jam kerja) dengan sesi baca PG dipaksa ke UTC / Asia/Jakarta
    $checkWib = Carbon::parse('2026-11-25 12:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($checkWib->copy()->utc());
    DB::statement("SET LOCAL TIME ZONE '{$readPgTimezone}'");

    $elapsed = app(SlaService::class)->calculateElapsedBusinessHours($consultation->fresh(), $checkWib);
    expect($elapsed)->toEqualWithDelta(3.0, 0.1);

    // Pastikan pemanggilan langsung dengan Carbon UTC juga menghasilkan nilai yang sama (Sen 09:00 WIB s.d. Sen 12:00 WIB = 3 jam)
    $startUtc = Carbon::parse('2026-11-23 02:00:00', 'UTC'); // 09:00 WIB
    $endUtc = Carbon::parse('2026-11-23 05:00:00', 'UTC');   // 12:00 WIB
    expect(app(SlaService::class)->calculateBusinessHoursBetween($startUtc, $endUtc))->toEqualWithDelta(3.0, 0.05);
})->with(['UTC', 'Asia/Jakarta']);

test('SlaService melewati akhir pekan dan hari libur dari settings.holidays', function (): void {
    // Selasa 24 Nov 2026 ditetapkan sebagai hari libur nasional
    Setting::query()->updateOrCreate(['key' => 'holidays'], ['value' => ['2026-11-24']]);

    $sla = app(SlaService::class);

    // Senin 08:00 WIB s.d. Rabu 17:00 WIB: Senin (9j) + Selasa libur (0j) + Rabu (9j) = 18 jam
    $start = Carbon::parse('2026-11-23 08:00:00', 'Asia/Jakarta');
    $end = Carbon::parse('2026-11-25 17:00:00', 'Asia/Jakarta');
    expect($sla->calculateBusinessHoursBetween($start, $end))->toEqualWithDelta(18.0, 0.05);

    // Jumat 16:00 WIB s.d. Senin 09:00 WIB: Jumat (1j) + Sabtu/Minggu (0j) + Senin (1j) = 2 jam
    $friStart = Carbon::parse('2026-11-27 16:00:00', 'Asia/Jakarta');
    $monEnd = Carbon::parse('2026-11-30 09:00:00', 'Asia/Jakarta');
    expect($sla->calculateBusinessHoursBetween($friStart, $monEnd))->toEqualWithDelta(2.0, 0.05);
});

test('BusinessHours menghormati batas tepat 07:59 tutup, 08:00 buka, 16:59 buka, 17:00 tutup dan konsisten di UTC maupun Asia/Jakarta', function (string $pgTimezone): void {
    DB::statement("SET LOCAL TIME ZONE '{$pgTimezone}'");

    $office = $this->office->load('hours');
    $bh = app(BusinessHours::class);

    // Uji dengan input UTC yang ekuivalen terhadap batas WIB pada hari Senin 2026-11-23
    $at0759 = Carbon::parse('2026-11-23 00:59:00', 'UTC'); // 07:59 WIB
    $at0800 = Carbon::parse('2026-11-23 01:00:00', 'UTC'); // 08:00 WIB
    $at1659 = Carbon::parse('2026-11-23 09:59:00', 'UTC'); // 16:59 WIB
    $at1700 = Carbon::parse('2026-11-23 10:00:00', 'UTC'); // 17:00 WIB
    $at0005Wib = Carbon::parse('2026-11-22 17:05:00', 'UTC'); // Senin 00:05 WIB (Minggu di UTC!)
    $atSaturday = Carbon::parse('2026-11-28 03:00:00', 'UTC'); // Sabtu 10:00 WIB

    expect($bh->getStatus($office, $at0759)['status'])->toBe('closed')
        ->and($bh->getStatus($office, $at0800)['status'])->toBe('open')
        ->and($bh->getStatus($office, $at1659)['status'])->toBe('open')
        ->and($bh->getStatus($office, $at1700)['status'])->toBe('closed')
        ->and($bh->getStatus($office, $at0005Wib)['status'])->toBe('closed')
        ->and($bh->getStatus($office, $atSaturday)['status'])->toBe('closed');
})->with(['UTC', 'Asia/Jakarta']);

test('TicketCodeGenerator memakai tanggal kalender WIB sekitar tengah malam meski argumen berzona UTC', function (): void {
    $generator = app(TicketCodeGenerator::class);

    // 23:55 WIB pada 23 Nov = 16:55 UTC pada 23 Nov -> tetap 20261123
    $beforeMidnightWib = Carbon::parse('2026-11-23 16:55:00', 'UTC');
    expect($generator->generate($beforeMidnightWib))->toStartWith('KS-20261123-');

    // 00:05 WIB pada 24 Nov = 17:05 UTC pada 23 Nov -> WAJIB 20261124 (tanggal WIB!)
    $afterMidnightWib = Carbon::parse('2026-11-23 17:05:00', 'UTC');
    expect($generator->generate($afterMidnightWib))->toStartWith('KS-20261124-');
});

test('perintah terjadwal close-stale, flag-sla, dan anonymize menghasilkan keluaran identik pada sesi baca PostgreSQL UTC maupun Asia/Jakarta', function (string $readPgTimezone): void {
    // 1. close-stale: 1 tiket melewati ambang batas (14 hari + 1 jam), 1 tiket belum (14 hari - 1 jam)
    $nowUtc = Carbon::parse('2026-11-28 17:05:00', 'UTC'); // Minggu 29 Nov 00:05 WIB
    Carbon::setTestNow($nowUtc);

    [$staleTicket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Stale',
        'requester_email' => 'stale@example.test',
        'subject' => 'Tiket Stale Ambang Batas',
        'body' => 'Rincian tiket stale dekat ambang batas 14 hari.',
    ]);

    [$freshTicket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Belum Stale',
        'requester_email' => 'fresh@example.test',
        'subject' => 'Tiket Belum Stale',
        'body' => 'Rincian tiket yang belum melewati ambang batas 14 hari.',
    ]);

    DB::table('consultations')->where('id', $staleTicket->id)->update([
        'status' => ConsultationStatus::WaitingRequester->value,
        'updated_at' => $nowUtc->copy()->subDays(14)->subHour(),
    ]);
    DB::table('consultations')->where('id', $freshTicket->id)->update([
        'status' => ConsultationStatus::WaitingRequester->value,
        'updated_at' => $nowUtc->copy()->subDays(14)->addHour(),
    ]);

    // 2. Siapkan tiket untuk uji flag-sla (dibuat Senin 08:00 WIB)
    Carbon::setTestNow(Carbon::parse('2026-11-23 08:00:00', 'Asia/Jakarta')->utc());
    [$slaTicket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->office->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Pemohon SLA',
        'requester_email' => 'sla@example.test',
        'subject' => 'Tiket Uji Flag SLA',
        'body' => 'Rincian pengujian perintah flag-sla lintas zona.',
    ]);

    // Paksa zona baca PG (UTC / Asia/Jakarta) saat menjalankan close-stale
    Carbon::setTestNow($nowUtc);
    DB::statement("SET LOCAL TIME ZONE '{$readPgTimezone}'");
    $this->artisan('consultations:close-stale')->assertExitCode(0);
    expect($staleTicket->fresh()->status)->toBe(ConsultationStatus::Closed)
        ->and($freshTicket->fresh()->status)->toBe(ConsultationStatus::WaitingRequester);

    // Uji anonymize: ubah closed_at di sesi UTC lalu jalankan anonymize di sesi $readPgTimezone
    DB::statement("SET LOCAL TIME ZONE 'UTC'");
    DB::table('consultations')->where('id', $staleTicket->id)->update([
        'closed_at' => $nowUtc->copy()->subMonths(12)->subHour(),
    ]);
    DB::statement("SET LOCAL TIME ZONE '{$readPgTimezone}'");
    $this->artisan('consultations:anonymize')->assertExitCode(0);
    expect($staleTicket->fresh()->anonymized_at)->not->toBeNull();

    // Uji flag-sla pada Jumat 17:00 WIB (> 24 jam kerja)
    Carbon::setTestNow(Carbon::parse('2026-11-27 17:00:00', 'Asia/Jakarta')->utc());
    $this->artisan('consultations:flag-sla')->assertExitCode(0);
    expect($slaTicket->fresh()->sla_breached_at)->not->toBeNull();
})->with(['UTC', 'Asia/Jakarta']);

test('notifikasi email tidak mencetak timestamp mentah UTC atau ISO tanpa konversi', function (): void {
    $consultation = Consultation::query()->create([
        'ticket_code' => 'KS-20261124-MAIL',
        'pin_hash' => hash('sha256', '654321'),
        'office_id' => $this->office->id,
        'original_office_id' => $this->office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Email',
        'requester_email' => 'email.uji@example.test',
        'subject' => 'Uji Notifikasi Email',
        'status' => ConsultationStatus::New,
        'consent_version' => '1.0',
        'consented_at' => now(),
    ]);

    $notifiable = new stdClass;
    $notifications = [
        new ConsultationCreatedOfficerNotification($consultation),
        new ConsultationCreatedRequesterNotification($consultation),
        new ConsultationRepliedRequesterNotification($consultation),
        new ConsultationSlaWarningNotification($consultation, 26.5),
    ];

    foreach ($notifications as $notification) {
        $mail = $notification->toMail($notifiable);
        $fullText = implode(' ', array_merge([$mail->subject, $mail->greeting], $mail->introLines, $mail->outroLines));

        expect($fullText)->not->toMatch('/\d{4}-\d{2}-\d{2}[T ]\d{2}:\d{2}:\d{2}/')
            ->and($fullText)->not->toContain('UTC')
            ->and($fullText)->not->toContain('+00:00');
    }
});
