<?php

namespace Database\Seeders;

use App\Actions\Consultation\CreateConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\OfficeType;
use App\Models\ConsultationFeedback;
use App\Models\ConsultationMessage;
use App\Models\Office;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class UatScenarioSeeder extends Seeder
{
    /**
     * Mempersiapkan data uji simulasi fiktif untuk sesi pengujian UAT.
     */
    public function run(): void
    {
        $palembang = Office::query()->where('slug', 'kantor-cabang-palembang')->first();
        if (! $palembang) {
            $palembang = Office::query()->create([
                'type' => OfficeType::Branch,
                'name' => 'Kantor Cabang Palembang',
                'slug' => 'kantor-cabang-palembang',
                'address' => 'Jl. Kapten A. Rivai No. 18, Palembang',
                'city' => 'Palembang',
                'province' => 'Sumatera Selatan',
                'phone' => '0711-351224',
                'latitude' => -2.9812,
                'longitude' => 104.7562,
                'handles_claims' => true,
                'is_active' => true,
                'hours_source' => 'official',
            ]);
        }

        $createAction = app(CreateConsultationAction::class);

        // 1. Tiket Baru (Untuk Skenario UAT Petugas: Ambil Tanggung Jawab)
        if (! DB::table('consultations')->where('ticket_code', 'KS-UAT-BARU01')->exists()) {
            [$ticketBaru] = $createAction->execute([
                'office_id' => $palembang->id,
                'topic' => ConsultationTopic::Documents,
                'requester_name' => 'Peserta UAT Baru',
                'requester_email' => 'peserta.baru@simulasi.test',
                'requester_phone' => '081211112222',
                'subject' => 'Pertanyaan Kuitansi RS Mitra',
                'body' => 'Apakah kuitansi biaya tindakan IGD di RS mitra dapat diajukan dengan foto salinan legalisir?',
            ]);

            DB::table('consultations')->where('id', $ticketBaru->id)->update([
                'ticket_code' => 'KS-UAT-BARU01',
                'pin_hash' => hash('sha256', '123456'),
                'created_at' => Carbon::now()->subHours(2),
            ]);
        }

        // 2. Tiket Dalam Proses (Untuk Skenario UAT: Penambahan Balasan & Catatan Internal)
        if (! DB::table('consultations')->where('ticket_code', 'KS-UAT-PROS01')->exists()) {
            [$ticketProses] = $createAction->execute([
                'office_id' => $palembang->id,
                'topic' => ConsultationTopic::Procedure,
                'requester_name' => 'Peserta UAT Proses',
                'requester_email' => 'peserta.proses@simulasi.test',
                'requester_phone' => '081333334444',
                'subject' => 'Prosedur Santunan Luka Ringan',
                'body' => 'Bagaimana alur koordinasi Jasa Raharja dengan pihak asuransi BPJS Kesehatan?',
            ]);

            DB::table('consultations')->where('id', $ticketProses->id)->update([
                'ticket_code' => 'KS-UAT-PROS01',
                'pin_hash' => hash('sha256', '123456'),
                'status' => ConsultationStatus::InProgress->value,
                'first_response_at' => Carbon::now()->subHours(3),
                'created_at' => Carbon::now()->subHours(6),
            ]);

            ConsultationMessage::query()->create([
                'consultation_id' => $ticketProses->id,
                'sender_type' => 'officer',
                'user_id' => null,
                'body' => 'Jasa Raharja bertindak sebagai penjamin pertama (first payer) hingga batas plafon santunan perawatan.',
                'created_at' => Carbon::now()->subHours(3),
            ]);
        }

        // 3. Tiket Selesai (Untuk Skenario UAT Publik: Pemberian Bintang Rating Kepuasan)
        if (! DB::table('consultations')->where('ticket_code', 'KS-UAT-TUTUP1')->exists()) {
            [$ticketTutup] = $createAction->execute([
                'office_id' => $palembang->id,
                'topic' => ConsultationTopic::Deadline,
                'requester_name' => 'Peserta UAT Selesai',
                'requester_email' => 'peserta.selesai@simulasi.test',
                'requester_phone' => '081455556666',
                'subject' => 'Kedaluwarsa Berkas Pengajuan',
                'body' => 'Berapa lama batas maksimal pengajuan berkas setelah tanggal laporan polisi diterbitkan?',
            ]);

            DB::table('consultations')->where('id', $ticketTutup->id)->update([
                'ticket_code' => 'KS-UAT-TUTUP1',
                'pin_hash' => hash('sha256', '123456'),
                'status' => ConsultationStatus::Closed->value,
                'first_response_at' => Carbon::now()->subDays(1),
                'closed_at' => Carbon::now()->subHours(5),
                'created_at' => Carbon::now()->subDays(1),
            ]);

            ConsultationMessage::query()->create([
                'consultation_id' => $ticketTutup->id,
                'sender_type' => 'officer',
                'user_id' => null,
                'body' => 'Sesuai ketentuan UU 33/34 Tahun 1964, hak santunan kedaluwarsa jika tidak diajukan dalam waktu 6 bulan sejak kecelakaan.',
                'created_at' => Carbon::now()->subDays(1)->addHour(),
            ]);

            ConsultationFeedback::query()->create([
                'consultation_id' => $ticketTutup->id,
                'rating' => 5,
                'comment' => 'Penjelasan sangat jelas dan membantu pengurusan klaim keluarga kami.',
            ]);
        }
    }
}
