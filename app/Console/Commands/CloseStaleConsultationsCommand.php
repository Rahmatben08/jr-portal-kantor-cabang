<?php

namespace App\Console\Commands;

use App\Actions\Consultation\CloseConsultationAction;
use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Models\Setting;
use Illuminate\Console\Command;

class CloseStaleConsultationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'consultations:close-stale {--dry-run : Menampilkan tiket tanpa melakukan penutupan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menutup otomatis tiket berstatus waiting_requester atau answered yang tidak memiliki aktivitas melebihi batas waktu (default 14 hari).';

    /**
     * Execute the console command.
     */
    public function handle(CloseConsultationAction $closeAction): int
    {
        $days = (int) Setting::getValue('auto_close_days', 14);
        $threshold = now()->subDays($days);
        $isDryRun = (bool) $this->option('dry-run');

        $this->info("Memeriksa tiket tidak aktif dengan batas ambang {$days} hari (sebelum {$threshold->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s')} WIB)...");

        $staleTickets = Consultation::query()
            ->whereIn('status', [ConsultationStatus::WaitingRequester->value, ConsultationStatus::Answered->value])
            ->where('updated_at', '<=', $threshold->toIso8601String())
            ->get();

        $count = $staleTickets->count();

        if ($count === 0) {
            $this->info('Tidak ditemukan tiket yang memenuhi kriteria penutupan otomatis.');

            return self::SUCCESS;
        }

        if ($isDryRun) {
            $this->warn("[DRY-RUN] Ditemukan {$count} tiket yang akan ditutup:");
            foreach ($staleTickets as $ticket) {
                $this->line("- [{$ticket->ticket_code}] Status: {$ticket->status->value}, Terakhir diperbarui: {$ticket->updated_at->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s')} WIB");
            }
            $this->info('[DRY-RUN] Tidak ada data di database yang diubah.');

            return self::SUCCESS;
        }

        $closedCount = 0;
        foreach ($staleTickets as $ticket) {
            $closeAction->execute(
                $ticket,
                null,
                "Tiket ditutup otomatis oleh sistem karena tidak ada aktivitas selama {$days} hari."
            );
            $closedCount++;
        }

        $this->info("Berhasil menutup {$closedCount} tiket secara otomatis.");

        return self::SUCCESS;
    }
}
