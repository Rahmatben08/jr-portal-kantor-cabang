<?php

namespace App\Console\Commands;

use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Models\User;
use App\Notifications\ConsultationSlaWarningNotification;
use App\Services\SlaService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class FlagSlaConsultationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'consultations:flag-sla {--dry-run : Menampilkan tiket tanpa mencatat pelanggaran di database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Memeriksa tiket aktif dan menandai sla_breached_at jika waktu kerja bersih telah melampaui batas SLA.';

    /**
     * Execute the console command.
     */
    public function handle(SlaService $slaService): int
    {
        $targetDays = $slaService->getTargetDays();
        $targetHours = $slaService->getTargetHours();
        $isDryRun = (bool) $this->option('dry-run');

        $this->info("Memeriksa tiket aktif terhadap target SLA ({$targetDays} hari kerja / {$targetHours} jam kerja)...");

        $activeTickets = Consultation::query()
            ->whereNull('sla_breached_at')
            ->whereIn('status', [
                ConsultationStatus::New->value,
                ConsultationStatus::InProgress->value,
                ConsultationStatus::WaitingRequester->value,
            ])
            ->get();

        $breachedTickets = [];

        foreach ($activeTickets as $ticket) {
            $evaluation = $slaService->evaluateFirstResponseSla($ticket);
            if ($evaluation['is_breached']) {
                $breachedTickets[] = [
                    'ticket' => $ticket,
                    'elapsed' => $evaluation['elapsed_business_hours'],
                ];
            }
        }

        $count = count($breachedTickets);

        if ($count === 0) {
            $this->info('Seluruh tiket aktif berada dalam batas waktu aman SLA.');

            return self::SUCCESS;
        }

        if ($isDryRun) {
            $this->warn("[DRY-RUN] Ditemukan {$count} tiket yang telah melampaui batas SLA:");
            foreach ($breachedTickets as $item) {
                /** @var Consultation $t */
                $t = $item['ticket'];
                $this->line("- [{$t->ticket_code}] Kantor: {$t->office?->name}, Terpakai: {$item['elapsed']} jam kerja (Target: {$targetHours} jam)");
            }
            $this->info('[DRY-RUN] Tidak ada stempel waktu yang disimpan di database.');

            return self::SUCCESS;
        }

        $flaggedCount = 0;
        foreach ($breachedTickets as $item) {
            /** @var Consultation $t */
            $t = $item['ticket'];
            $slaService->flagBreach($t);

            // Kirim notifikasi peringatan SLA ke petugas kantor penangan
            $officers = User::query()
                ->where('office_id', $t->office_id)
                ->where('is_active', true)
                ->get();

            if ($officers->isNotEmpty()) {
                Notification::send($officers, new ConsultationSlaWarningNotification($t, $item['elapsed']));
            }

            $flaggedCount++;
        }

        $this->info("Berhasil menandai {$flaggedCount} tiket yang melanggar batas SLA.");

        return self::SUCCESS;
    }
}
