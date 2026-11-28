<?php

namespace App\Filament\Widgets;

use App\Enums\ConsultationTopic;
use App\Models\Consultation;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopicChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Distribusi Topik Konsultasi Santunan';

    public function getData(): array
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

        $counts = $query
            ->select('topic', DB::raw('count(*) as total'))
            ->groupBy('topic')
            ->pluck('total', 'topic')
            ->all();

        $labels = [];
        $data = [];

        foreach (ConsultationTopic::cases() as $topic) {
            $labels[] = $topic->label();
            $data[] = $counts[$topic->value] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Tiket',
                    'data' => $data,
                    'backgroundColor' => [
                        '#0B4F8A',
                        '#3B82F6',
                        '#D97706',
                        '#16A34A',
                        '#8B5CF6',
                        '#6B7280',
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
