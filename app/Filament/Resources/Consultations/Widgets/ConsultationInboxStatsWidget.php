<?php

namespace App\Filament\Resources\Consultations\Widgets;

use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Services\SlaService;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;

class ConsultationInboxStatsWidget extends Widget
{
    protected string $view = 'filament.resources.consultations.widgets.inbox-stats';

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $user = auth()->user();
        $nowWib = Carbon::now('Asia/Jakarta');
        $todayStartUtc = $nowWib->copy()->startOfDay()->utc();
        $weekStartUtc = $nowWib->copy()->startOfWeek()->utc();

        $baseQuery = Consultation::query()->visibleTo($user);

        $newToday = (clone $baseQuery)
            ->where('status', ConsultationStatus::New->value)
            ->where('created_at', '>=', $todayStartUtc)
            ->count();

        $inProgressOnSla = (clone $baseQuery)
            ->where('status', ConsultationStatus::InProgress->value)
            ->whereNull('sla_breached_at')
            ->count();

        $slaService = app(SlaService::class);
        $activeCandidates = (clone $baseQuery)
            ->whereIn('status', [
                ConsultationStatus::New->value,
                ConsultationStatus::InProgress->value,
            ])
            ->whereNull('first_response_at')
            ->with('statusHistories')
            ->get();

        $nearSlaCount = 0;
        foreach ($activeCandidates as $ticket) {
            $eval = $slaService->evaluateFirstResponseSla($ticket, $nowWib);
            if ($eval['is_breached'] || ($eval['state'] === 'active' && $eval['remaining_business_hours'] <= 2.0)) {
                $nearSlaCount++;
            }
        }

        $completedWeekQuery = (clone $baseQuery)
            ->whereIn('status', [
                ConsultationStatus::Answered->value,
                ConsultationStatus::Closed->value,
            ])
            ->where('updated_at', '>=', $weekStartUtc);

        $completedThisWeek = (clone $completedWeekQuery)->count();
        $completedWithinSla = (clone $completedWeekQuery)->whereNull('sla_breached_at')->count();

        $compliancePercent = $completedThisWeek > 0
            ? number_format(($completedWithinSla / $completedThisWeek) * 100, 1, ',', '.').'%'
            : '100%';

        return [
            'newToday' => $newToday,
            'inProgressOnSla' => $inProgressOnSla,
            'nearSlaCount' => $nearSlaCount,
            'completedThisWeek' => $completedThisWeek,
            'compliancePercent' => $compliancePercent,
        ];
    }
}
