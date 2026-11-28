<?php

namespace App\Console\Commands;

use App\Models\Consultation;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class AnonymizeOneConsultationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'consultations:anonymize-one {code : Kode tiket konsultasi yang ingin dianonimkan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menghapus segera data pribadi pemohon untuk satu tiket tertentu atas permintaan subjek data (UU No. 27/2022).';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $code = strtoupper(trim($this->argument('code')));

        $ticket = Consultation::query()->where('ticket_code', $code)->first();

        if (! $ticket) {
            $this->error("Tiket dengan kode [{$code}] tidak ditemukan.");

            return self::FAILURE;
        }

        if ($ticket->anonymized_at !== null) {
            $this->warn("Tiket [{$code}] sudah pernah dianonimkan sebelumnya pada {$ticket->anonymized_at->format('Y-m-d H:i:s')} WIB.");

            return self::SUCCESS;
        }

        DB::transaction(function () use ($ticket) {
            $now = Carbon::now('Asia/Jakarta');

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

            $ticket->messages()->update([
                'body' => Crypt::encryptString('[Pesan telah dihapus sesuai masa retensi UU PDP]'),
            ]);

            if ($ticket->feedback) {
                $ticket->feedback()->update([
                    'comment' => null,
                ]);
            }
        });

        $this->info("Berhasil meng-anonimkan seluruh data pribadi pada tiket [{$code}].");

        return self::SUCCESS;
    }
}
