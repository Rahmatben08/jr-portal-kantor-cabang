<?php

namespace App\Console\Commands;

use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class AnonymizeConsultationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'consultations:anonymize {--dry-run : Menampilkan tiket tanpa melakukan anonimisasi}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menghapus data pribadi (PII) tiket yang telah ditutup melewati masa retensi (default 12 bulan) sesuai UU No. 27/2022.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $months = (int) Setting::getValue('anonymize_after_months', 12);
        $threshold = now()->subMonths($months);
        $isDryRun = (bool) $this->option('dry-run');

        $this->info("Memeriksa tiket ditutup lebih dari {$months} bulan (ditutup sebelum {$threshold->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s')} WIB)...");

        $tickets = Consultation::query()
            ->where('status', ConsultationStatus::Closed->value)
            ->whereNotNull('closed_at')
            ->where('closed_at', '<=', $threshold->toIso8601String())
            ->whereNull('anonymized_at')
            ->get();

        $count = $tickets->count();

        if ($count === 0) {
            $this->info('Tidak ditemukan tiket ditutup yang memenuhi batas masa retensi untuk dianonimkan.');

            return self::SUCCESS;
        }

        if ($isDryRun) {
            $this->warn("[DRY-RUN] Ditemukan {$count} tiket yang akan dianonimkan data pribadinya:");
            foreach ($tickets as $t) {
                $this->line("- [{$t->ticket_code}] Ditutup pada: {$t->closed_at->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s')} WIB, Kantor: {$t->office?->name}");
            }
            $this->info('[DRY-RUN] Tidak ada data yang diubah.');

            return self::SUCCESS;
        }

        $anonymizedCount = 0;
        foreach ($tickets as $ticket) {
            $this->anonymizeTicket($ticket);
            $anonymizedCount++;
        }

        $this->info("Berhasil meng-anonimkan {$anonymizedCount} tiket sesuai mandat UU PDP.");

        return self::SUCCESS;
    }

    /**
     * Menjalankan prosedur anonimisasi satu tiket.
     */
    public function anonymizeTicket(Consultation $ticket): void
    {
        DB::transaction(function () use ($ticket) {
            $now = now();

            // 1. Anonimkan data identitas pada tabel consultations
            $ticket->update([
                'requester_name' => 'Anonim (Dihapus sesuai UU PDP)',
                'requester_email' => null,
                'requester_phone' => null,
                'subject' => '[Subjek dianonimkan]',
                'accident_date' => null,
                'email_hash' => null,
                'ip_hash' => null,
                'pin_hash' => 'ANONYMIZED',
                'anonymized_at' => $now,
            ]);

            // 2. Anonimkan isi seluruh pesan percakapan
            $ticket->messages()->update([
                'body' => Crypt::encryptString('[Pesan telah dihapus sesuai masa retensi UU PDP]'),
            ]);

            // 3. Hapus komentar umpan balik tetapi pertahankan nilai rating untuk statistik
            if ($ticket->feedback) {
                $ticket->feedback()->update([
                    'comment' => null,
                ]);
            }
        });
    }
}
