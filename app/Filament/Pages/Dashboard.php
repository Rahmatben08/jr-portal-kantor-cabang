<?php

namespace App\Filament\Pages;

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Models\Consultation;
use App\Models\ConsultationFeedback;
use App\Models\User;
use App\Services\SlaService;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Carbon;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.dashboard';

    public string $selectedPeriod = '';

    public function mount(): void
    {
        $this->selectedPeriod = Carbon::now('Asia/Jakarta')->format('Y-m');
    }

    public static function getNavigationLabel(): string
    {
        return 'Dasbor';
    }

    public function getTitle(): string|Htmlable
    {
        return 'Dasbor Kinerja & Pemenuhan SLA Layanan Cabang';
    }

    public function getHeading(): string|Htmlable
    {
        return '';
    }

    /**
     * Daftar pilihan periode agregat (6 bulan terakhir + Semua Periode).
     *
     * @return array<string, string>
     */
    public function getPeriodOptions(): array
    {
        $options = [];
        $cursor = Carbon::now('Asia/Jakarta')->startOfMonth();

        for ($i = 0; $i < 6; $i++) {
            $month = $cursor->copy()->subMonths($i);
            $options[$month->format('Y-m')] = $month->copy()->locale('id')->translatedFormat('F Y');
        }

        $options['all'] = 'Semua Periode';

        return $options;
    }

    /**
     * Mengembalikan seluruh metrik agregat tanpa data pribadi dan terisolasi per kantor (visibleTo).
     *
     * @return array{
     *     scope_subtitle: string,
     *     period_key: string,
     *     period_label: string,
     *     target_days: int,
     *     target_hours: int,
     *     total_tickets: int,
     *     total_delta_label: string,
     *     total_delta_tone: 'positive'|'negative'|'neutral',
     *     total_delta_suffix: string,
     *     avg_response_value: string,
     *     avg_response_status: string,
     *     avg_response_tone: 'positive'|'primary'|'negative'|'neutral',
     *     sla_compliance_value: string,
     *     sla_compliance_status: string,
     *     sla_compliance_tone: 'primary'|'warning'|'neutral',
     *     satisfaction_value: string,
     *     satisfaction_delta_label: string,
     *     satisfaction_delta_tone: 'positive'|'negative'|'neutral',
     *     satisfaction_count: int,
     *     topic_distribution: list<array{label: string, count: int, percentage: int}>,
     *     weekday_responses: list<array{day: string, value: string, badge: string, tone: 'positive'|'negative'|'neutral'}>
     * }
     */
    public function getDashboardData(): array
    {
        $options = $this->getPeriodOptions();
        $periodKey = array_key_exists($this->selectedPeriod, $options)
            ? $this->selectedPeriod
            : Carbon::now('Asia/Jakarta')->format('Y-m');
        $periodLabel = $options[$periodKey];

        $slaService = app(SlaService::class);
        $targetDays = $slaService->getTargetDays();
        $targetHours = $slaService->getTargetHours();
        $targetMinutes = $targetHours * 60;

        /** @var User|null $user */
        $user = auth()->user();

        if (! $user || ! $user->is_active) {
            return $this->emptyData($periodKey, $periodLabel, $targetDays, $targetHours);
        }

        $officeName = $user->office !== null ? $user->office->name : 'kantor cabang Anda';
        $scopeSubtitle = $user->isSuperAdmin()
            ? 'Statistik agregat operasional seluruh kantor cabang.'
            : "Statistik agregat operasional {$officeName}.";

        [$periodStartUtc, $periodEndUtc, $prevStartUtc, $prevEndUtc] = $this->resolvePeriodBounds($periodKey);

        $baseQuery = Consultation::query()
            ->visibleTo($user)
            ->select(['id', 'topic', 'status', 'created_at', 'first_response_at', 'sla_breached_at']);

        $currentQuery = clone $baseQuery;
        if ($periodStartUtc !== null && $periodEndUtc !== null) {
            $currentQuery->whereBetween('created_at', [$periodStartUtc, $periodEndUtc]);
        }

        $consultations = $currentQuery->get();
        $totalTickets = $consultations->count();

        // Delta total tiket terhadap bulan sebelumnya
        $totalDeltaLabel = '0%';
        $totalDeltaTone = 'neutral';
        $totalDeltaSuffix = $periodKey === 'all' ? 'Seluruh periode' : 'vs bln lalu';

        if ($prevStartUtc !== null && $prevEndUtc !== null) {
            $prevTotal = (clone $baseQuery)
                ->whereBetween('created_at', [$prevStartUtc, $prevEndUtc])
                ->count();

            if ($prevTotal > 0) {
                $pctChange = round((($totalTickets - $prevTotal) / $prevTotal) * 100, 1);
                $sign = $pctChange > 0 ? '+' : '';
                $totalDeltaLabel = $sign.number_format($pctChange, 1, '.', '').'%';
                $totalDeltaTone = $pctChange > 0 ? 'positive' : ($pctChange < 0 ? 'negative' : 'neutral');
            } elseif ($totalTickets > 0) {
                $totalDeltaLabel = '+100%';
                $totalDeltaTone = 'positive';
            }
        }

        // Rata-rata respons awal & rata-rata per hari kerja (Senin-Jumat WIB)
        $responseMinutesAll = [];
        /** @var array<int, list<float>> $weekdayMinutes */
        $weekdayMinutes = [1 => [], 2 => [], 3 => [], 4 => [], 5 => []];

        foreach ($consultations as $item) {
            if ($item->status === ConsultationStatus::Spam || $item->first_response_at === null) {
                continue;
            }

            $created = Carbon::parse($item->created_at);
            $responded = Carbon::parse($item->first_response_at);
            $minutes = max(0.0, $created->diffInSeconds($responded, false) / 60);
            $responseMinutesAll[] = $minutes;

            $isoDay = $created->copy()->setTimezone('Asia/Jakarta')->dayOfWeekIso;
            if (isset($weekdayMinutes[$isoDay])) {
                $weekdayMinutes[$isoDay][] = $minutes;
            }
        }

        $avgResponseMinutes = count($responseMinutesAll) > 0
            ? array_sum($responseMinutesAll) / count($responseMinutesAll)
            : null;

        $avgResponseValue = $this->formatDuration($avgResponseMinutes);
        if ($avgResponseMinutes === null) {
            $avgResponseStatus = 'Belum ada data';
            $avgResponseTone = 'neutral';
        } elseif ($avgResponseMinutes <= 60.0) {
            $avgResponseStatus = 'Sangat Baik';
            $avgResponseTone = 'positive';
        } elseif ($avgResponseMinutes <= $targetMinutes) {
            $avgResponseStatus = 'Sesuai SLA';
            $avgResponseTone = 'primary';
        } else {
            $avgResponseStatus = 'Perlu Perhatian';
            $avgResponseTone = 'negative';
        }

        // Kepatuhan batas SLA (non-spam)
        $slaEligible = $consultations->filter(
            static fn (Consultation $c): bool => $c->status !== ConsultationStatus::Spam
        );
        $slaEligibleCount = $slaEligible->count();
        $slaCompliantCount = $slaEligible->filter(
            static fn (Consultation $c): bool => $c->sla_breached_at === null
        )->count();

        if ($slaEligibleCount > 0) {
            $compliancePct = round(($slaCompliantCount / $slaEligibleCount) * 100, 1);
            $slaComplianceValue = number_format($compliancePct, 1, '.', '').'%';
            $slaComplianceStatus = $compliancePct >= 90.0 ? 'Memenuhi' : 'Perlu Evaluasi';
            $slaComplianceTone = $compliancePct >= 90.0 ? 'primary' : 'warning';
        } else {
            $slaComplianceValue = '—';
            $slaComplianceStatus = 'Belum ada data';
            $slaComplianceTone = 'neutral';
        }

        // Indeks Kepuasan Pemohon (agregat rating, terisolasi per kantor)
        $currentIds = $consultations->pluck('id');
        $feedbackQuery = ConsultationFeedback::query()->whereIn('consultation_id', $currentIds);
        $satisfactionCount = (clone $feedbackQuery)->count();
        $avgRating = $satisfactionCount > 0 ? (float) (clone $feedbackQuery)->avg('rating') : null;
        $satisfactionValue = $avgRating !== null ? number_format($avgRating, 2, '.', '').' / 5.0' : '— / 5.0';

        $satisfactionDeltaLabel = '';
        $satisfactionDeltaTone = 'neutral';
        if ($avgRating !== null && $prevStartUtc !== null && $prevEndUtc !== null) {
            $prevIds = (clone $baseQuery)
                ->whereBetween('created_at', [$prevStartUtc, $prevEndUtc])
                ->pluck('id');
            $prevAvg = ConsultationFeedback::query()
                ->whereIn('consultation_id', $prevIds)
                ->avg('rating');

            if ($prevAvg !== null) {
                $diff = round($avgRating - (float) $prevAvg, 2);
                $sign = $diff > 0 ? '+' : '';
                $satisfactionDeltaLabel = $sign.number_format($diff, 2, '.', '');
                $satisfactionDeltaTone = $diff > 0 ? 'positive' : ($diff < 0 ? 'negative' : 'neutral');
            }
        }

        // Distribusi Topik Konsultasi Pemohon
        /** @var array<string, int> $topicCounts */
        $topicCounts = [];
        foreach (ConsultationTopic::cases() as $topic) {
            $topicCounts[$topic->value] = 0;
        }
        foreach ($consultations as $item) {
            $topicValue = $item->topic->value;
            if (array_key_exists($topicValue, $topicCounts)) {
                $topicCounts[$topicValue]++;
            }
        }

        $topicDistribution = [];
        foreach (ConsultationTopic::cases() as $topic) {
            $count = $topicCounts[$topic->value];
            $pct = $totalTickets > 0 ? (int) round(($count / $totalTickets) * 100) : 0;
            $topicDistribution[] = [
                'label' => $topic->label(),
                'count' => $count,
                'percentage' => $pct,
            ];
        }

        usort($topicDistribution, static fn (array $a, array $b): int => $b['count'] <=> $a['count']);

        // Waktu Respon Rata-rata per Hari Kerja (Senin - Jumat)
        $weekdayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
        ];

        $weekdayResponses = [];
        foreach ($weekdayNames as $isoDay => $dayName) {
            $samples = $weekdayMinutes[$isoDay];
            if (count($samples) === 0) {
                $weekdayResponses[] = [
                    'day' => $dayName,
                    'value' => '—',
                    'badge' => 'Belum ada data',
                    'tone' => 'neutral',
                ];

                continue;
            }

            $avgDayMinutes = array_sum($samples) / count($samples);
            if ($avgDayMinutes <= 30.0) {
                $badge = 'Sangat Cepat';
                $tone = 'positive';
            } elseif ($avgDayMinutes <= $targetMinutes) {
                $badge = 'Sesuai SLA';
                $tone = 'positive';
            } else {
                $badge = 'Melewati SLA';
                $tone = 'negative';
            }

            $weekdayResponses[] = [
                'day' => $dayName,
                'value' => $this->formatDuration($avgDayMinutes),
                'badge' => $badge,
                'tone' => $tone,
            ];
        }

        return [
            'scope_subtitle' => $scopeSubtitle,
            'period_key' => $periodKey,
            'period_label' => $periodLabel,
            'target_days' => $targetDays,
            'target_hours' => $targetHours,
            'total_tickets' => $totalTickets,
            'total_delta_label' => $totalDeltaLabel,
            'total_delta_tone' => $totalDeltaTone,
            'total_delta_suffix' => $totalDeltaSuffix,
            'avg_response_value' => $avgResponseValue,
            'avg_response_status' => $avgResponseStatus,
            'avg_response_tone' => $avgResponseTone,
            'sla_compliance_value' => $slaComplianceValue,
            'sla_compliance_status' => $slaComplianceStatus,
            'sla_compliance_tone' => $slaComplianceTone,
            'satisfaction_value' => $satisfactionValue,
            'satisfaction_delta_label' => $satisfactionDeltaLabel,
            'satisfaction_delta_tone' => $satisfactionDeltaTone,
            'satisfaction_count' => $satisfactionCount,
            'topic_distribution' => $topicDistribution,
            'weekday_responses' => $weekdayResponses,
        ];
    }

    /**
     * @return array{0: ?Carbon, 1: ?Carbon, 2: ?Carbon, 3: ?Carbon}
     */
    protected function resolvePeriodBounds(string $periodKey): array
    {
        if ($periodKey === 'all') {
            return [null, null, null, null];
        }

        $startWib = Carbon::createFromFormat('Y-m', $periodKey, 'Asia/Jakarta')->startOfMonth();
        $endWib = $startWib->copy()->endOfMonth();

        $prevStartWib = $startWib->copy()->subMonthNoOverflow()->startOfMonth();
        $prevEndWib = $prevStartWib->copy()->endOfMonth();

        return [
            $startWib->copy()->utc(),
            $endWib->copy()->utc(),
            $prevStartWib->copy()->utc(),
            $prevEndWib->copy()->utc(),
        ];
    }

    protected function formatDuration(?float $minutes): string
    {
        if ($minutes === null) {
            return '—';
        }

        if ($minutes < 60.0) {
            return (int) round($minutes).' Menit';
        }

        return number_format($minutes / 60.0, 1, ',', '.').' Jam';
    }

    /**
     * @return array{
     *     scope_subtitle: string,
     *     period_key: string,
     *     period_label: string,
     *     target_days: int,
     *     target_hours: int,
     *     total_tickets: int,
     *     total_delta_label: string,
     *     total_delta_tone: 'positive'|'negative'|'neutral',
     *     total_delta_suffix: string,
     *     avg_response_value: string,
     *     avg_response_status: string,
     *     avg_response_tone: 'positive'|'primary'|'negative'|'neutral',
     *     sla_compliance_value: string,
     *     sla_compliance_status: string,
     *     sla_compliance_tone: 'primary'|'warning'|'neutral',
     *     satisfaction_value: string,
     *     satisfaction_delta_label: string,
     *     satisfaction_delta_tone: 'positive'|'negative'|'neutral',
     *     satisfaction_count: int,
     *     topic_distribution: list<array{label: string, count: int, percentage: int}>,
     *     weekday_responses: list<array{day: string, value: string, badge: string, tone: 'positive'|'negative'|'neutral'}>
     * }
     */
    protected function emptyData(string $periodKey, string $periodLabel, int $targetDays, int $targetHours): array
    {
        $topics = [];
        foreach (ConsultationTopic::cases() as $topic) {
            $topics[] = ['label' => $topic->label(), 'count' => 0, 'percentage' => 0];
        }

        $weekdays = [];
        foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $day) {
            $weekdays[] = ['day' => $day, 'value' => '—', 'badge' => 'Belum ada data', 'tone' => 'neutral'];
        }

        return [
            'scope_subtitle' => 'Statistik agregat operasional layanan.',
            'period_key' => $periodKey,
            'period_label' => $periodLabel,
            'target_days' => $targetDays,
            'target_hours' => $targetHours,
            'total_tickets' => 0,
            'total_delta_label' => '0%',
            'total_delta_tone' => 'neutral',
            'total_delta_suffix' => $periodKey === 'all' ? 'Seluruh periode' : 'vs bln lalu',
            'avg_response_value' => '—',
            'avg_response_status' => 'Belum ada data',
            'avg_response_tone' => 'neutral',
            'sla_compliance_value' => '—',
            'sla_compliance_status' => 'Belum ada data',
            'sla_compliance_tone' => 'neutral',
            'satisfaction_value' => '— / 5.0',
            'satisfaction_delta_label' => '',
            'satisfaction_delta_tone' => 'neutral',
            'satisfaction_count' => 0,
            'topic_distribution' => $topics,
            'weekday_responses' => $weekdays,
        ];
    }
}
