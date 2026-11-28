<?php

namespace App\Filament\Widgets;

use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Models\ConsultationFeedback;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected static ?int $sort = 1;

    public function getStats(): array
    {
        $user = auth()->user();
        if (! $user) {
            return [];
        }

        $query = Consultation::query();
        if (! $user->isSuperAdmin()) {
            if ($user->office_id === null) {
                $query->whereRaw('1 = 0');
            } else {
                $query->where('office_id', $user->office_id);
            }
        }

        // 1. Tiket Aktif (Baru & Dalam Proses)
        $activeCount = (clone $query)
            ->whereIn('status', [ConsultationStatus::New->value, ConsultationStatus::InProgress->value])
            ->count();

        // 2. Tiket Melanggar SLA
        $slaBreachCount = (clone $query)
            ->whereNotNull('sla_breached_at')
            ->whereNotIn('status', [ConsultationStatus::Closed->value, ConsultationStatus::Spam->value])
            ->count();

        // 3. Rata-rata Waktu Respons Pertama (Jam)
        $avgResponseHours = (clone $query)
            ->whereNotNull('first_response_at')
            ->selectRaw('AVG(EXTRACT(EPOCH FROM (first_response_at - created_at)) / 3600) as avg_hours')
            ->value('avg_hours');

        $avgResponseFormatted = $avgResponseHours !== null
            ? number_format((float) $avgResponseHours, 1, ',', '.') . ' Jam'
            : '-';

        // 4. Rata-rata Penilaian Kepuasan (1-5 Bintang)
        $consultationIds = (clone $query)->pluck('id');
        $avgRating = ConsultationFeedback::query()
            ->whereIn('consultation_id', $consultationIds)
            ->avg('rating');

        $avgRatingFormatted = $avgRating !== null
            ? number_format((float) $avgRating, 1, ',', '.') . ' / 5.0'
            : '-';

        $scopeLabel = $user->isSuperAdmin() ? 'Nasional' : ($user->office?->name ?? 'Cabang');

        return [
            Stat::make('Tiket Aktif Antrean', $activeCount)
                ->description("Status Baru & Diproses ({$scopeLabel})")
                ->color($activeCount > 10 ? 'warning' : 'primary'),

            Stat::make('Melewati Batas SLA', $slaBreachCount)
                ->description('Perlu penanganan segera')
                ->color($slaBreachCount > 0 ? 'danger' : 'success'),

            Stat::make('Rata-rata Respons Pertama', $avgResponseFormatted)
                ->description('Dari waktu pengajuan')
                ->color('info'),

            Stat::make('Rata-rata Kepuasan', $avgRatingFormatted)
                ->description('Umpan balik penanya')
                ->color('success'),
        ];
    }
}
