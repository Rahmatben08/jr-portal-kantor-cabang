<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\Setting;
use Illuminate\Support\Carbon;

class SlaService
{
    /**
     * Jam kerja harian: mulai 08:00 WIB dan selesai 17:00 WIB.
     */
    public const WORK_START_HOUR = 8;

    public const WORK_END_HOUR = 17;

    /**
     * Mengambil target batas waktu SLA respon pertama dalam satuan jam kerja.
     */
    public function getTargetHours(): int
    {
        return (int) Setting::getValue('sla_response_hours', 24);
    }

    /**
     * Menghitung durasi jam kerja bersih yang telah terpakai oleh petugas untuk merespons tiket.
     * Menghentikan sementara (pause) perhitungan saat tiket berstatus 'waiting_requester'.
     */
    public function calculateElapsedBusinessHours(Consultation $consultation, ?Carbon $asOf = null): float
    {
        $start = Carbon::parse($consultation->created_at)->setTimezone('Asia/Jakarta');
        $end = $consultation->first_response_at
            ? Carbon::parse($consultation->first_response_at)->setTimezone('Asia/Jakarta')
            : ($asOf ? $asOf->copy()->setTimezone('Asia/Jakarta') : Carbon::now('Asia/Jakarta'));

        if ($start >= $end) {
            return 0.0;
        }

        $totalBusinessHours = $this->calculateBusinessHoursBetween($start, $end);
        $pausedBusinessHours = $this->calculatePausedBusinessHours($consultation, $end);

        $netHours = $totalBusinessHours - $pausedBusinessHours;

        return max(0.0, round($netHours, 2));
    }

    /**
     * Menghitung total jam kerja selama masa jeda (status 'waiting_requester').
     */
    public function calculatePausedBusinessHours(Consultation $consultation, Carbon $endBoundary): float
    {
        // Ambil riwayat status yang relevan secara kronologis deterministik (created_at ASC, id ASC)
        $histories = $consultation->statusHistories()
            ->chronological()
            ->get();

        $pausedSeconds = 0;
        $pauseStart = null;

        foreach ($histories as $history) {
            $historyTime = Carbon::parse($history->created_at)->setTimezone('Asia/Jakarta');

            if ($historyTime > $endBoundary) {
                break;
            }

            if ($history->to_status === 'waiting_requester') {
                $pauseStart = $historyTime;
            } elseif ($pauseStart !== null && $history->from_status === 'waiting_requester') {
                $pauseEnd = min($historyTime, $endBoundary);
                $pausedSeconds += $this->calculateBusinessSecondsBetween($pauseStart, $pauseEnd);
                $pauseStart = null;
            }
        }

        // Jika saat ini masih berstatus waiting_requester
        if ($pauseStart !== null && $pauseStart < $endBoundary) {
            $pausedSeconds += $this->calculateBusinessSecondsBetween($pauseStart, $endBoundary);
        }

        return round($pausedSeconds / 3600, 2);
    }

    /**
     * Memeriksa apakah tiket telah melampaui batas waktu SLA.
     */
    public function isBreached(Consultation $consultation, ?Carbon $asOf = null): bool
    {
        if ($consultation->sla_breached_at !== null) {
            return true;
        }

        $elapsed = $this->calculateElapsedBusinessHours($consultation, $asOf);

        return $elapsed >= $this->getTargetHours();
    }

    /**
     * Menghitung sisa jam kerja sebelum batas SLA terlampaui.
     * Mengembalikan angka negatif jika sudah terlampaui.
     */
    public function getRemainingBusinessHours(Consultation $consultation, ?Carbon $asOf = null): float
    {
        $elapsed = $this->calculateElapsedBusinessHours($consultation, $asOf);

        return round($this->getTargetHours() - $elapsed, 2);
    }

    /**
     * Menandai tiket jika terbukti melanggar SLA dan menyimpan stempel waktu sla_breached_at.
     */
    public function flagBreach(Consultation $consultation, ?Carbon $asOf = null): bool
    {
        if ($consultation->sla_breached_at !== null) {
            return false;
        }

        if ($this->isBreached($consultation, $asOf)) {
            $consultation->update([
                'sla_breached_at' => $asOf ? $asOf->copy()->utc() : now(),
            ]);

            return true;
        }

        return false;
    }

    /**
     * Mengambil daftar tanggal hari libur nasional (format YYYY-MM-DD, kalender Asia/Jakarta) dari settings.holidays.
     *
     * @return list<string>
     */
    public function getHolidayDates(): array
    {
        $raw = Setting::getValue('holidays', []);

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [];
        }

        if (! is_array($raw)) {
            return [];
        }

        $dates = [];
        foreach ($raw as $item) {
            if (is_string($item) && trim($item) !== '') {
                $dates[] = trim($item);
            }
        }

        return array_values(array_unique($dates));
    }

    /**
     * Menghitung jumlah jam kerja antara dua stempel waktu (Senin-Jumat 08:00 - 17:00 WIB, dikurangi hari libur).
     */
    public function calculateBusinessHoursBetween(Carbon $start, Carbon $end): float
    {
        $seconds = $this->calculateBusinessSecondsBetween($start, $end);

        return round($seconds / 3600, 2);
    }

    /**
     * Menghitung jumlah detik kerja antara dua waktu (selalu dihitung di zona Asia/Jakarta).
     */
    protected function calculateBusinessSecondsBetween(Carbon $start, Carbon $end): int
    {
        $startWib = $start->copy()->setTimezone('Asia/Jakarta');
        $endWib = $end->copy()->setTimezone('Asia/Jakarta');

        if ($startWib >= $endWib) {
            return 0;
        }

        $holidays = $this->getHolidayDates();
        $totalSeconds = 0;
        $current = $startWib->copy();

        while ($current->isBefore($endWib)) {
            // Hanya hari kerja Senin (1) sampai Jumat (5) yang bukan hari libur di settings.holidays
            if ($current->isWeekday() && ! in_array($current->toDateString(), $holidays, true)) {
                $dayStart = $current->copy()->setTime(self::WORK_START_HOUR, 0, 0);
                $dayEnd = $current->copy()->setTime(self::WORK_END_HOUR, 0, 0);

                $windowStart = max($current->timestamp, $dayStart->timestamp);
                $windowEnd = min($endWib->timestamp, $dayEnd->timestamp);

                if ($windowEnd > $windowStart) {
                    $totalSeconds += ($windowEnd - $windowStart);
                }
            }

            // Pindah ke awal hari berikutnya pada pukul 08:00 WIB
            $current->addDay()->setTime(self::WORK_START_HOUR, 0, 0);
        }

        return $totalSeconds;
    }
}
