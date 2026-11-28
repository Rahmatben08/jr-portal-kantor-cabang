<?php

namespace App\Http\Controllers;

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Models\AuditLog;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    /**
     * Mengekspor laporan statistik agregat konsultasi dalam format CSV murni bebas data pribadi (FR-E5).
     */
    public function exportAggregateCsv(Request $request): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user && $user->is_active && ($user->isSuperAdmin() || $user->isBranchAdmin()), 403);

        $query = DB::table('consultations')
            ->join('offices', 'consultations.office_id', '=', 'offices.id')
            ->leftJoin('consultation_feedbacks', 'consultations.id', '=', 'consultation_feedbacks.consultation_id')
            ->select([
                'offices.name as office_name',
                'consultations.topic',
                'consultations.status',
                DB::raw('count(consultations.id) as total_tickets'),
                DB::raw('round(avg(extract(epoch from (consultations.first_response_at - consultations.created_at)) / 3600)::numeric, 1) as avg_response_hours'),
                DB::raw('round(avg(consultation_feedbacks.rating)::numeric, 1) as avg_rating'),
            ])
            ->groupBy('offices.name', 'consultations.topic', 'consultations.status')
            ->orderBy('offices.name')
            ->orderBy('consultations.topic');

        if (! $user->isSuperAdmin()) {
            abort_if($user->office_id === null, 403);
            $query->where('consultations.office_id', $user->office_id);
            $auditScope = $user->office_id;
        } else {
            $officeFilter = $request->integer('office_id');
            if ($officeFilter > 0) {
                $query->where('consultations.office_id', $officeFilter);
                $auditScope = $officeFilter;
            } else {
                $auditScope = 'all';
            }
        }

        $records = $query->get();

        // Catat jejak audit ekspor laporan (AC-E3.1)
        AuditLog::query()->create([
            'user_id' => $user->id,
            'action' => 'report.exported_csv',
            'subject_type' => Consultation::class,
            'subject_id' => null,
            'changes' => [
                'scope' => $auditScope,
                'total_rows' => $records->count(),
            ],
            'ip_hash' => $request->ip() ? hash('sha256', $request->ip()) : null,
            'created_at' => Carbon::now('Asia/Jakarta'),
        ]);

        $fileName = 'laporan-agregat-konsultasi-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');

            // Header agregat murni bebas PII (AC-E5.1)
            fputcsv($handle, [
                'nama_kantor',
                'topik',
                'status',
                'jumlah_tiket',
                'rata_rata_respons_jam',
                'rata_rata_rating',
            ]);

            foreach ($records as $row) {
                $topicValue = (string) $row->topic;
                $topicLabel = ConsultationTopic::tryFrom($topicValue)?->label() ?? $topicValue;

                $statusValue = (string) $row->status;
                $statusLabel = ConsultationStatus::tryFrom($statusValue)?->label() ?? $statusValue;

                fputcsv($handle, [
                    $row->office_name,
                    $topicLabel,
                    $statusLabel,
                    $row->total_tickets,
                    $row->avg_response_hours ?? '0.0',
                    $row->avg_rating ?? '0.0',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
