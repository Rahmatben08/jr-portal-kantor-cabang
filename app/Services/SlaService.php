<?php

namespace App\Services;

use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Models\Setting;
use Illuminate\Support\Carbon;

class SlaService
{
    /**
     * Jam kerja harian: mulai 08:00 WIB dan selesai 17:00 WIB (9 jam kerja per hari kerja).
     */
    public const WORK_START_HOUR = 8;

    public const WORK_END_HOUR = 17;

    public const WORK_HOURS_PER_DAY = 9;

    public const TARGET_DAYS_SETTING_KEY = 'sla_first_response_days';

    /**
     * Mengambil target batas waktu SLA respons pertama dalam satuan hari kerja (Senin-Jumat dikurangi settings.holidays).
     * Kunci usang sla_response_hours tidak lagi dipakai.
     */
    public function getTargetDays(): int
    {
        $days = (int) Setting::getValue(self::TARGET_DAYS_SETTING_KEY, 1);

        return max(1, $days);
    }

    /**
     * Mengambil ekuivalen target jam kerja dari sla_first_response_days (1 hari kerja = 9 jam kerja).
     */
    public function getTargetHours(): int
    {
        return $this->getTargetDays() * self::WORK_HOURS_PER_DAY;
    }

    /**
     * Algoritma tunggal evaluasi SLA respons pertama:
     * - Zona waktu perhitungan: Asia/Jakarta (WIB).
     * - Hari kerja: Senin-Jumat pukul 08:00-17:00 WIB, melewati tanggal pada settings.holidays.
     * - Batas respons (deadline_wib) = waktu tiket dibuat + sla_first_response_days hari kerja + durasi jeda waiting_requester.
     * - Dipakai secara terpusat oleh penanda tampilan tabel admin, isBreached(), flagBreach(), dan consultations:flag-sla.
     *
     * @return array{
     *     state: 'completed'|'breached'|'paused'|'active',
     *     is_breached: bool,
     *     target_days: int,
     *     target_hours: int,
     *     elapsed_business_hours: float,
     *     paused_business_hours: float,
     *     remaining_business_hours: float,
     *     remaining_business_days: int,
     *     deadline_wib: Carbon,
     *     label: string,
     *     color: string
     * }
     */
    public function evaluateFirstResponseSla(Consultation $consultation, ?Carbon $asOf = null): array
    {
        $createdAtWib = Carbon::parse($consultation->created_at)->setTimezone('Asia/Jakarta');
        $evalNowWib = ($asOf ? $asOf->copy() : Carbon::now())->setTimezone('Asia/Jakarta');
        $effectiveEndWib = $consultation->first_response_at !== null
            ? Carbon::parse($consultation->first_response_at)->setTimezone('Asia/Jakarta')
            : $evalNowWib;

        $targetDays = $this->getTargetDays();
        $targetHours = $targetDays * self::WORK_HOURS_PER_DAY;
        $targetSeconds = $targetHours * 3600;

        $totalBusinessSeconds = $createdAtWib->isBefore($effectiveEndWib)
            ? $this->calculateBusinessSecondsBetween($createdAtWib, $effectiveEndWib)
            : 0;

        $pausedBusinessSeconds = $createdAtWib->isBefore($effectiveEndWib)
            ? $this->calculatePausedBusinessSeconds($consultation, $effectiveEndWib)
            : 0;

        $netElapsedSeconds = max(0, $totalBusinessSeconds - $pausedBusinessSeconds);
        $elapsedBusinessHours = round($netElapsedSeconds / 3600, 2);
        $pausedBusinessHours = round($pausedBusinessSeconds / 3600, 2);
        $remainingBusinessHours = round(($targetSeconds - $netElapsedSeconds) / 3600, 2);

        $deadlineWib = $this->addBusinessSeconds($createdAtWib, $targetSeconds + $pausedBusinessSeconds);

        $statusEnum = $consultation->status;

        $isTerminalOrAnswered = $consultation->isClosed()
            || $statusEnum === ConsultationStatus::Answered
            || $consultation->first_response_at !== null;

        $isBreached = $consultation->sla_breached_at !== null
            || (! $isTerminalOrAnswered && $netElapsedSeconds >= $targetSeconds);

        $remainingSeconds = max(0, $targetSeconds - $netElapsedSeconds);
        $remainingBusinessDays = $remainingSeconds > 0
            ? max(1, (int) ceil($remainingSeconds / (self::WORK_HOURS_PER_DAY * 3600)))
            : 0;

        if ($isBreached) {
            return [
                'state' => 'breached',
                'is_breached' => true,
                'target_days' => $targetDays,
                'target_hours' => $targetHours,
                'elapsed_business_hours' => $elapsedBusinessHours,
                'paused_business_hours' => $pausedBusinessHours,
                'remaining_business_hours' => $remainingBusinessHours,
                'remaining_business_days' => 0,
                'deadline_wib' => $deadlineWib,
                'label' => 'Melewati batas SLA',
                'color' => 'danger',
            ];
        }

        if ($isTerminalOrAnswered) {
            return [
                'state' => 'completed',
                'is_breached' => false,
                'target_days' => $targetDays,
                'target_hours' => $targetHours,
                'elapsed_business_hours' => $elapsedBusinessHours,
                'paused_business_hours' => $pausedBusinessHours,
                'remaining_business_hours' => $remainingBusinessHours,
                'remaining_business_days' => $remainingBusinessDays,
                'deadline_wib' => $deadlineWib,
                'label' => 'Selesai',
                'color' => 'gray',
            ];
        }

        if ($statusEnum === ConsultationStatus::WaitingRequester) {
            return [
                'state' => 'paused',
                'is_breached' => false,
                'target_days' => $targetDays,
                'target_hours' => $targetHours,
                'elapsed_business_hours' => $elapsedBusinessHours,
                'paused_business_hours' => $pausedBusinessHours,
                'remaining_business_hours' => $remainingBusinessHours,
                'remaining_business_days' => $remainingBusinessDays,
                'deadline_wib' => $deadlineWib,
                'label' => 'Dijeda (menunggu penanya)',
                'color' => 'gray',
            ];
        }

        $deadlineFormatted = $deadlineWib->copy()->locale('id')->translatedFormat('d M Y');

        return [
            'state' => 'active',
            'is_breached' => false,
            'target_days' => $targetDays,
            'target_hours' => $targetHours,
            'elapsed_business_hours' => $elapsedBusinessHours,
            'paused_business_hours' => $pausedBusinessHours,
            'remaining_business_hours' => $remainingBusinessHours,
            'remaining_business_days' => $remainingBusinessDays,
            'deadline_wib' => $deadlineWib,
            'label' => "Batas respons: {$deadlineFormatted} WIB · Sisa {$remainingBusinessDays} hari kerja",
            'color' => 'success',
        ];
    }

    /**
     * Menghitung durasi jam kerja bersih yang telah terpakai oleh petugas untuk merespons tiket.
     */
    public function calculateElapsedBusinessHours(Consultation $consultation, ?Carbon $asOf = null): float
    {
        return $this->evaluateFirstResponseSla($consultation, $asOf)['elapsed_business_hours'];
    }

    /**
     * Menghitung total jam kerja selama masa jeda (status 'waiting_requester').
     */
    public function calculatePausedBusinessHours(Consultation $consultation, Carbon $endBoundary): float
    {
        $pausedSeconds = $this->calculatePausedBusinessSeconds($consultation, $endBoundary);

        return round($pausedSeconds / 3600, 2);
    }

    /**
     * Memeriksa apakah tiket telah melampaui batas waktu SLA (menggunakan algoritma tunggal evaluateFirstResponseSla).
     */
    public function isBreached(Consultation $consultation, ?Carbon $asOf = null): bool
    {
        return $this->evaluateFirstResponseSla($consultation, $asOf)['is_breached'];
    }

    /**
     * Menghitung sisa jam kerja sebelum batas SLA terlampaui.
     */
    public function getRemainingBusinessHours(Consultation $consultation, ?Carbon $asOf = null): float
    {
        return $this->evaluateFirstResponseSla($consultation, $asOf)['remaining_business_hours'];
    }

    /**
     * Menandai tiket jika terbukti melanggar SLA dan menyimpan stempel waktu sla_breached_at.
     */
    public function flagBreach(Consultation $consultation, ?Carbon $asOf = null): bool
    {
        if ($consultation->sla_breached_at !== null) {
            return false;
        }

        if ($this->evaluateFirstResponseSla($consultation, $asOf)['is_breached']) {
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
     * Menghitung total detik kerja selama masa jeda waiting_requester.
     */
    protected function calculatePausedBusinessSeconds(Consultation $consultation, Carbon $endBoundary): int
    {
        $endBoundaryWib = $endBoundary->copy()->setTimezone('Asia/Jakarta');

        $histories = $consultation->statusHistories()
            ->chronological()
            ->get();

        $pausedSeconds = 0;
        $pauseStart = null;

        foreach ($histories as $history) {
            $historyTime = Carbon::parse($history->created_at)->setTimezone('Asia/Jakarta');

            if ($historyTime > $endBoundaryWib) {
                break;
            }

            if ($history->to_status === 'waiting_requester') {
                $pauseStart = $historyTime;
            } elseif ($pauseStart !== null && $history->from_status === 'waiting_requester') {
                $pauseEnd = min($historyTime, $endBoundaryWib);
                $pausedSeconds += $this->calculateBusinessSecondsBetween($pauseStart, $pauseEnd);
                $pauseStart = null;
            }
        }

        if ($pauseStart !== null && $pauseStart < $endBoundaryWib) {
            $pausedSeconds += $this->calculateBusinessSecondsBetween($pauseStart, $endBoundaryWib);
        }

        return $pausedSeconds;
    }

    /**
     * Menambahkan sejumlah detik jam kerja ke suatu waktu awal di zona Asia/Jakarta,
     * melewati akhir pekan (Sabtu-Minggu) dan hari libur pada settings.holidays.
     */
    protected function addBusinessSeconds(Carbon $start, int $businessSecondsToAdd): Carbon
    {
        $holidays = $this->getHolidayDates();
        $cursor = $this->alignToBusinessWindow($start->copy()->setTimezone('Asia/Jakarta'), $holidays);
        $remaining = max(0, $businessSecondsToAdd);

        while ($remaining > 0) {
            $dayEnd = $cursor->copy()->setTime(self::WORK_END_HOUR, 0, 0);
            $availableToday = max(0, $dayEnd->timestamp - $cursor->timestamp);

            if ($remaining <= $availableToday) {
                return $cursor->copy()->addSeconds($remaining);
            }

            $remaining -= $availableToday;
            $cursor = $this->nextBusinessDayStart($cursor, $holidays);
        }

        return $cursor;
    }

    /**
     * Menyelaraskan stempel waktu ke dalam jendela jam kerja aktif terdekat (08:00-17:00 WIB pada hari kerja valid).
     *
     * @param  list<string>  $holidays
     */
    protected function alignToBusinessWindow(Carbon $momentWib, array $holidays): Carbon
    {
        $cursor = $momentWib->copy()->setTimezone('Asia/Jakarta');

        if (! $this->isBusinessDay($cursor, $holidays)) {
            return $this->nextBusinessDayStart($cursor, $holidays);
        }

        $dayStart = $cursor->copy()->setTime(self::WORK_START_HOUR, 0, 0);
        $dayEnd = $cursor->copy()->setTime(self::WORK_END_HOUR, 0, 0);

        if ($cursor->isBefore($dayStart)) {
            return $dayStart;
        }

        if ($cursor >= $dayEnd) {
            return $this->nextBusinessDayStart($cursor, $holidays);
        }

        return $cursor;
    }

    /**
     * Mencari pukul 08:00 WIB pada hari kerja berikutnya yang bukan akhir pekan dan bukan hari libur.
     *
     * @param  list<string>  $holidays
     */
    protected function nextBusinessDayStart(Carbon $fromWib, array $holidays): Carbon
    {
        $next = $fromWib->copy()->setTimezone('Asia/Jakarta')->addDay()->setTime(self::WORK_START_HOUR, 0, 0);

        while (! $this->isBusinessDay($next, $holidays)) {
            $next->addDay()->setTime(self::WORK_START_HOUR, 0, 0);
        }

        return $next;
    }

    /**
     * @param  list<string>  $holidays
     */
    protected function isBusinessDay(Carbon $dateWib, array $holidays): bool
    {
        return $dateWib->isWeekday() && ! in_array($dateWib->toDateString(), $holidays, true);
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
            if ($this->isBusinessDay($current, $holidays)) {
                $dayStart = $current->copy()->setTime(self::WORK_START_HOUR, 0, 0);
                $dayEnd = $current->copy()->setTime(self::WORK_END_HOUR, 0, 0);

                $windowStart = max($current->timestamp, $dayStart->timestamp);
                $windowEnd = min($endWib->timestamp, $dayEnd->timestamp);

                if ($windowEnd > $windowStart) {
                    $totalSeconds += ($windowEnd - $windowStart);
                }
            }

            $current->addDay()->setTime(self::WORK_START_HOUR, 0, 0);
        }

        return $totalSeconds;
    }
}
