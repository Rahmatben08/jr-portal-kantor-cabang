<?php

namespace App\Services;

use App\Models\Office;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class BusinessHours
{
    /**
     * Menentukan status operasional kantor pada waktu tertentu (zona waktu Asia/Jakarta).
     *
     * @return array{
     *     status: 'open'|'closed'|'unknown',
     *     label: string,
     *     badge: 'success'|'danger'|'neutral',
     *     note: string|null,
     *     source_label: string
     * }
     */
    public function getStatus(Office $office, ?CarbonInterface $dateTime = null): array
    {
        $now = $dateTime ? Carbon::parse($dateTime)->setTimezone('Asia/Jakarta') : Carbon::now('Asia/Jakarta');

        $sourceLabel = $office->hours_source?->label() ?? 'Belum Terkonfirmasi';

        // Lencana Buka/Tutup hanya ditampilkan untuk data 'official' atau 'phone' yang memiliki baris jadwal
        if (! in_array($office->hours_source?->value, ['official', 'phone'], true) || $office->hours->isEmpty()) {
            return [
                'status' => 'unknown',
                'label' => 'Jadwal Belum Terkonfirmasi',
                'badge' => 'neutral',
                'note' => $office->hours_note ?: 'Disarankan menghubungi nomor kantor sebelum berkunjung.',
                'source_label' => $sourceLabel,
            ];
        }

        $dayOfWeek = $now->dayOfWeek; // 0 (Minggu) s.d. 6 (Sabtu)
        $currentTime = $now->format('H:i:s');

        $todaySchedule = $office->hours->firstWhere('day_of_week', $dayOfWeek);

        if (! $todaySchedule || $todaySchedule->is_closed || empty($todaySchedule->open_time)) {
            return [
                'status' => 'closed',
                'label' => 'Tutup Hari Ini',
                'badge' => 'danger',
                'note' => 'Kantor tidak beroperasi pada hari '.$now->locale('id')->isoFormat('dddd').'.',
                'source_label' => $sourceLabel,
            ];
        }

        $isOpen = ($currentTime >= $todaySchedule->open_time && $currentTime < $todaySchedule->close_time);

        if ($isOpen) {
            $closeFormatted = substr((string) $todaySchedule->close_time, 0, 5);

            return [
                'status' => 'open',
                'label' => "Buka (Tutup pukul {$closeFormatted} WIB)",
                'badge' => 'success',
                'note' => 'Jam layanan hari ini: '.substr((string) $todaySchedule->open_time, 0, 5)." - {$closeFormatted} WIB.",
                'source_label' => $sourceLabel,
            ];
        }

        return [
            'status' => 'closed',
            'label' => 'Sedang Tutup',
            'badge' => 'neutral',
            'note' => 'Jam operasional: '.substr((string) $todaySchedule->open_time, 0, 5).' - '.substr((string) $todaySchedule->close_time, 0, 5).' WIB.',
            'source_label' => $sourceLabel,
        ];
    }
}
