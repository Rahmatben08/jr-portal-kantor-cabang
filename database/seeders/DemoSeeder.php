<?php

namespace Database\Seeders;

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\MessageSenderType;
use App\Enums\OfficeHoursSource;
use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Models\Consultation;
use App\Models\ConsultationFeedback;
use App\Models\ConsultationMessage;
use App\Models\ConsultationStatusHistory;
use App\Models\Office;
use App\Models\OfficeHour;
use App\Models\Setting;
use App\Models\User;
use App\Services\PinService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoSeeder extends Seeder
{
    /**
     * Kumpulan karakter aman kode tiket (tanpa 0, O, 1, I) untuk generasi deterministik.
     */
    private const SAFE_CHARS = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    public function run(): void
    {
        $this->seedForDate(null);
    }

    /**
     * Menghapus hanya baris data demo berdasarkan konvensi nama "(Data Fiktif)" dan email @example.test.
     */
    public function resetDemoData(): void
    {
        DB::transaction(function (): void {
            $demoOfficeIds = Office::withTrashed()
                ->where(function ($query): void {
                    $query->where('slug', 'like', 'demo-%')
                        ->orWhere('name', 'like', '%(Data Fiktif)');
                })
                ->pluck('id')
                ->all();

            $demoEmailHashes = [];
            for ($i = 1; $i <= 20; $i++) {
                $demoEmailHashes[] = hash('sha256', "pemohon{$i}@example.test");
            }

            $demoConsultationIds = Consultation::query()
                ->whereIn('office_id', $demoOfficeIds === [] ? [-1] : $demoOfficeIds)
                ->orWhereIn('email_hash', $demoEmailHashes)
                ->pluck('id')
                ->all();

            if ($demoConsultationIds !== []) {
                DB::table('consultation_feedbacks')->whereIn('consultation_id', $demoConsultationIds)->delete();
                DB::table('consultation_status_histories')->whereIn('consultation_id', $demoConsultationIds)->delete();
                DB::table('consultation_messages')->whereIn('consultation_id', $demoConsultationIds)->delete();
                Consultation::query()->whereIn('id', $demoConsultationIds)->delete();
            }

            User::query()->where('email', 'like', '%@example.test')->delete();

            $demoSlugIds = Office::withTrashed()
                ->where('slug', 'like', 'demo-%')
                ->where('name', 'like', '%(Data Fiktif)')
                ->pluck('id')
                ->all();

            if ($demoSlugIds !== []) {
                DB::table('office_hours')->whereIn('office_id', $demoSlugIds)->delete();
                DB::table('offices')
                    ->whereIn('id', $demoSlugIds)
                    ->whereNotExists(function ($q): void {
                        $q->select(DB::raw(1))->from('consultations')->whereColumn('consultations.office_id', 'offices.id');
                    })
                    ->whereNotExists(function ($q): void {
                        $q->select(DB::raw(1))->from('users')->whereColumn('users.office_id', 'offices.id');
                    })
                    ->delete();
            }
        });
    }

    /**
     * Menjalankan pengisian data demo deterministik terhadap tanggal acuan.
     */
    public function seedForDate(?string $baseDate): void
    {
        $allowDemoSeed = (bool) config('portal.demo.allow_seed', false);

        if (app()->isProduction() && ! $allowDemoSeed) {
            throw new RuntimeException('DemoSeeder tidak boleh dijalankan di lingkungan production tanpa ALLOW_DEMO_SEED=true.');
        }

        $demoPassword = $this->resolveDemoPassword();
        $reference = $baseDate
            ? Carbon::parse($baseDate, 'Asia/Jakarta')->startOfDay()
            : Carbon::today('Asia/Jakarta');

        // 1. Settings demo: isi holidays contoh jika masih kosong
        $existingHolidays = Setting::getValue('holidays', []);
        if (! is_array($existingHolidays) || $existingHolidays === []) {
            Setting::query()->updateOrCreate(
                ['key' => 'holidays'],
                ['value' => ['2026-12-25', '2027-01-01']], // contoh demo
            );
        }

        // 2. Kantor demo (1 pusat + 3 cabang/pos, semuanya berlabel "(Data Fiktif)", jam 7 hari)
        $offices = $this->seedDemoOffices();

        // 3. Akun demo (@example.test)
        $users = $this->seedDemoUsers($offices, $demoPassword);

        // 4. 12 Tiket demo deterministik (KS-YYYYMMDD-XXXX)
        $this->seedDemoConsultations($offices, $users, $reference);
    }

    protected function resolveDemoPassword(): string
    {
        $raw = config('portal.demo.password');
        if (! is_string($raw) || mb_strlen(trim($raw)) < 12) {
            throw new RuntimeException('DEMO_PASSWORD wajib diisi minimal 12 karakter sebelum menjalankan DemoSeeder.');
        }

        return trim($raw);
    }

    /**
     * @return array{pusat: Office, palembang: Office, lahat: Office, baturaja: Office}
     */
    protected function seedDemoOffices(): array
    {
        $specs = [
            'pusat' => [
                'slug' => 'demo-pusat-fiktif',
                'type' => OfficeType::HeadOffice,
                'name' => 'PT Jasa Raharja Kantor Pusat Simulasi (Data Fiktif)',
                'address' => 'Jl. Simulasi Pusat No. 1, Jakarta (alamat fiktif)',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'phone' => '0000-0000-0000',
                'email' => null,
                'hours_source' => OfficeHoursSource::Unknown,
                'hours_note' => 'Data simulasi untuk keperluan demonstrasi penelitian.',
                'weekday_open' => null,
                'weekday_close' => null,
            ],
            'palembang' => [
                'slug' => 'demo-cabang-palembang',
                'type' => OfficeType::Branch,
                'name' => 'Kantor Cabang Simulasi Palembang (Data Fiktif)',
                'address' => 'Jl. Simulasi Raya No. 10, Palembang (alamat fiktif)',
                'city' => 'Kota Palembang',
                'province' => 'Sumatera Selatan',
                'phone' => '0000-0000-0001',
                'email' => 'cabang.palembang@example.test',
                'hours_source' => OfficeHoursSource::Official,
                'hours_note' => 'contoh tampilan lencana, data simulasi',
                'weekday_open' => '08:00:00',
                'weekday_close' => '17:00:00',
            ],
            'lahat' => [
                'slug' => 'demo-cabang-lahat',
                'type' => OfficeType::Branch,
                'name' => 'Kantor Cabang Simulasi Lahat (Data Fiktif)',
                'address' => 'Jl. Simulasi Barat No. 20, Lahat (alamat fiktif)',
                'city' => 'Kabupaten Lahat',
                'province' => 'Sumatera Selatan',
                'phone' => '0000-0000-0002',
                'email' => 'cabang.lahat@example.test',
                'hours_source' => OfficeHoursSource::Phone,
                'hours_note' => 'contoh konfirmasi telepon, data simulasi',
                'weekday_open' => '08:00:00',
                'weekday_close' => '16:00:00',
            ],
            'baturaja' => [
                'slug' => 'demo-pos-baturaja',
                'type' => OfficeType::ServicePost,
                'name' => 'Kantor Pelayanan Simulasi Baturaja (Data Fiktif)',
                'address' => 'Jl. Simulasi Selatan No. 30, Baturaja (alamat fiktif)',
                'city' => 'Kabupaten Ogan Komering Ulu',
                'province' => 'Sumatera Selatan',
                'phone' => null,
                'email' => null,
                'hours_source' => OfficeHoursSource::Unknown,
                'hours_note' => 'Data simulasi; jadwal belum terkonfirmasi.',
                'weekday_open' => null,
                'weekday_close' => null,
            ],
        ];

        $result = [];
        foreach ($specs as $key => $spec) {
            $office = Office::query()->updateOrCreate(
                ['slug' => $spec['slug']],
                [
                    'type' => $spec['type'],
                    'name' => $spec['name'],
                    'address' => $spec['address'],
                    'city' => $spec['city'],
                    'province' => $spec['province'],
                    'phone' => $spec['phone'],
                    'email' => $spec['email'],
                    'handles_claims' => true,
                    'is_active' => true,
                    'hours_source' => $spec['hours_source'],
                    'hours_note' => $spec['hours_note'],
                    'hours_verified_at' => $spec['hours_source'] === OfficeHoursSource::Official ? now() : null,
                ],
            );

            for ($day = 0; $day <= 6; $day++) {
                $isWeekday = $day >= 1 && $day <= 5;
                $isClosed = ! $isWeekday || $spec['weekday_open'] === null;

                OfficeHour::query()->updateOrCreate(
                    ['office_id' => $office->id, 'day_of_week' => $day],
                    [
                        'open_time' => $isClosed ? null : $spec['weekday_open'],
                        'close_time' => $isClosed ? null : $spec['weekday_close'],
                        'is_closed' => $isClosed,
                    ],
                );
            }

            $result[$key] = $office;
        }

        return $result;
    }

    /**
     * @param  array{pusat: Office, palembang: Office, lahat: Office, baturaja: Office}  $offices
     * @return array{super_admin: User, branch_admin: User, officer: User}
     */
    protected function seedDemoUsers(array $offices, string $demoPassword): array
    {
        $hashedPassword = Hash::make($demoPassword);
        $totpSecret = ! app()->isProduction() ? config('portal.demo.totp_secret') : null;
        $hasTotpSecret = is_string($totpSecret) && trim($totpSecret) !== '';

        $superAdmin = User::query()->updateOrCreate(
            ['email' => 'superadmin.demo@example.test'],
            [
                'name' => 'Admin Pusat Demo (Simulasi)',
                'password' => $hashedPassword,
                'role' => UserRole::SuperAdmin,
                'office_id' => null,
                'is_active' => true,
            ],
        );

        $branchAdmin = User::query()->updateOrCreate(
            ['email' => 'admin.cabang.demo@example.test'],
            [
                'name' => 'Admin Cabang Demo (Simulasi)',
                'password' => $hashedPassword,
                'role' => UserRole::BranchAdmin,
                'office_id' => $offices['palembang']->id,
                'is_active' => true,
            ],
        );

        $officer = User::query()->updateOrCreate(
            ['email' => 'petugas.demo@example.test'],
            [
                'name' => 'Petugas Layanan Demo (Simulasi)',
                'password' => $hashedPassword,
                'role' => UserRole::Officer,
                'office_id' => $offices['palembang']->id,
                'is_active' => true,
            ],
        );

        if ($hasTotpSecret) {
            $cleanSecret = trim($totpSecret);
            $superAdmin->saveAppAuthenticationSecret($cleanSecret);
            $branchAdmin->saveAppAuthenticationSecret($cleanSecret);
        }

        return [
            'super_admin' => $superAdmin,
            'branch_admin' => $branchAdmin,
            'officer' => $officer,
        ];
    }

    /**
     * @param  array{pusat: Office, palembang: Office, lahat: Office, baturaja: Office}  $offices
     * @param  array{super_admin: User, branch_admin: User, officer: User}  $users
     */
    protected function seedDemoConsultations(array $offices, array $users, Carbon $reference): void
    {
        $pinService = app(PinService::class);
        $pinHash = $pinService->hash('123456');

        $scenarios = [
            ['offset' => 0, 'office' => 'palembang', 'original' => null, 'topic' => ConsultationTopic::Documents, 'status' => ConsultationStatus::New, 'reply' => false, 'escalated' => false, 'feedback' => false, 'sla_breach' => false, 'subject' => 'Kelengkapan berkas klaim rawat inap', 'body' => 'Mohon informasi daftar dokumen yang perlu disiapkan keluarga korban untuk pengajuan santunan perawatan medis.'],
            ['offset' => 0, 'office' => 'lahat', 'original' => null, 'topic' => ConsultationTopic::Deadline, 'status' => ConsultationStatus::New, 'reply' => false, 'escalated' => false, 'feedback' => false, 'sla_breach' => false, 'subject' => 'Batas waktu pengajuan klaim kecelakaan', 'body' => 'Apakah pengajuan santunan masih berlaku jika korban baru selesai dirawat dua bulan setelah kejadian?'],
            ['offset' => 1, 'office' => 'palembang', 'original' => null, 'topic' => ConsultationTopic::Procedure, 'status' => ConsultationStatus::InProgress, 'reply' => true, 'escalated' => false, 'feedback' => false, 'sla_breach' => false, 'subject' => 'Alur pengurusan surat keterangan kepolisian', 'body' => 'Bagaimana prosedur awal pelaporan kasus kecelakaan lalu lintas agar dapat diproses di kantor perwakilan?'],
            ['offset' => 1, 'office' => 'baturaja', 'original' => null, 'topic' => ConsultationTopic::OfficeInfo, 'status' => ConsultationStatus::WaitingRequester, 'reply' => true, 'escalated' => false, 'feedback' => false, 'sla_breach' => false, 'subject' => 'Konfirmasi loket pelayanan tatap muka', 'body' => 'Apakah loket pelayanan di kantor perwakilan melayani konsultasi berkas pada hari kerja?'],
            ['offset' => 2, 'office' => 'palembang', 'original' => null, 'topic' => ConsultationTopic::StatusFollowup, 'status' => ConsultationStatus::Answered, 'reply' => true, 'escalated' => false, 'feedback' => false, 'sla_breach' => false, 'subject' => 'Tindak lanjut kuitansi perawatan rumah sakit', 'body' => 'Kami sudah menyerahkan kuitansi asli perawatan, mohon penjelasan tahapan pemeriksaan berikutnya.'],
            ['offset' => 2, 'office' => 'lahat', 'original' => 'palembang', 'topic' => ConsultationTopic::Procedure, 'status' => ConsultationStatus::InProgress, 'reply' => true, 'escalated' => true, 'feedback' => false, 'sla_breach' => false, 'subject' => 'Eskalasi wilayah kejadian kecelakaan', 'body' => 'Kejadian terjadi di wilayah Kabupaten Lahat, mohon arahan pengalihan berkas ke kantor cabang terkait.'],
            ['offset' => 3, 'office' => 'palembang', 'original' => null, 'topic' => ConsultationTopic::Documents, 'status' => ConsultationStatus::Closed, 'reply' => true, 'escalated' => false, 'feedback' => true, 'sla_breach' => false, 'subject' => 'Syarat ahli waris santunan meninggal dunia', 'body' => 'Dokumen apa saja yang perlu dibawa ahli waris sah untuk pengurusan santunan?'],
            ['offset' => 4, 'office' => 'palembang', 'original' => null, 'topic' => ConsultationTopic::Deadline, 'status' => ConsultationStatus::InProgress, 'reply' => false, 'escalated' => false, 'feedback' => false, 'sla_breach' => true, 'subject' => 'Konsultasi keterlambatan pelaporan laka', 'body' => 'Mohon informasi apakah ada pengecualian administrasi bila pelaporan sempat tertunda selama perawatan.'],
            ['offset' => 5, 'office' => 'baturaja', 'original' => null, 'topic' => ConsultationTopic::OfficeInfo, 'status' => ConsultationStatus::Answered, 'reply' => true, 'escalated' => false, 'feedback' => false, 'sla_breach' => false, 'subject' => 'Informasi jam layanan hari Jumat', 'body' => 'Mohon konfirmasi jam tutup pelayanan berkas pada hari Jumat di kantor pelayanan.'],
            ['offset' => 6, 'office' => 'lahat', 'original' => null, 'topic' => ConsultationTopic::Other, 'status' => ConsultationStatus::WaitingRequester, 'reply' => true, 'escalated' => false, 'feedback' => false, 'sla_breach' => false, 'subject' => 'Pertanyaan umum jaminan penumpang umum', 'body' => 'Apakah penumpang angkutan antar kota resmi termasuk dalam lingkup perlindungan program santunan?'],
            ['offset' => 7, 'office' => 'palembang', 'original' => null, 'topic' => ConsultationTopic::StatusFollowup, 'status' => ConsultationStatus::Closed, 'reply' => true, 'escalated' => false, 'feedback' => false, 'sla_breach' => false, 'subject' => 'Konfirmasi kelengkapan surat rujukan medis', 'body' => 'Apakah surat rujukan dari fasilitas kesehatan tingkat pertama perlu dilegalisasi ulang?'],
            ['offset' => 8, 'office' => 'lahat', 'original' => null, 'topic' => ConsultationTopic::Other, 'status' => ConsultationStatus::Spam, 'reply' => false, 'escalated' => false, 'feedback' => false, 'sla_breach' => false, 'subject' => 'Pesan promosi tidak relevan (contoh spam)', 'body' => 'Penawaran iklan produk komersial yang tidak berkaitan dengan layanan informasi santunan.'],
        ];

        foreach ($scenarios as $index => $item) {
            $num = $index + 1;
            $createdAtWib = $reference->copy()->subDays($item['offset'])->setTime(9 + ($index % 6), 15, 0);
            $createdAtUtc = $createdAtWib->copy()->setTimezone('UTC');
            $ticketCode = $this->deterministicTicketCode($createdAtWib, $num);
            $email = "pemohon{$num}@example.test";
            $office = $offices[$item['office']];
            $originalOffice = $item['original'] ? $offices[$item['original']] : null;

            $firstResponseAt = $item['reply'] ? $createdAtUtc->copy()->addHours(2) : null;
            $answeredAt = in_array($item['status'], [ConsultationStatus::Answered, ConsultationStatus::Closed], true)
                ? $createdAtUtc->copy()->addHours(3)
                : null;
            $closedAt = $item['status'] === ConsultationStatus::Closed
                ? $createdAtUtc->copy()->addHours(5)
                : null;
            $slaBreachedAt = $item['sla_breach'] ? $createdAtUtc->copy()->addDays(2) : null;

            $consultation = Consultation::query()->updateOrCreate(
                ['ticket_code' => $ticketCode],
                [
                    'pin_hash' => $pinHash,
                    'office_id' => $office->id,
                    'original_office_id' => $originalOffice?->id,
                    'topic' => $item['topic']->value,
                    'requester_name' => "Pemohon Simulasi {$num}",
                    'requester_email' => $email,
                    'requester_phone' => ($num % 2 === 0) ? '0000-0000-0000' : null,
                    'email_hash' => hash('sha256', $email),
                    'subject' => $item['subject'],
                    'status' => $item['status']->value,
                    'assigned_to' => $item['reply'] ? $users['officer']->id : null,
                    'first_response_at' => $firstResponseAt,
                    'answered_at' => $answeredAt,
                    'closed_at' => $closedAt,
                    'sla_breached_at' => $slaBreachedAt,
                    'consent_version' => '1.0',
                    'consented_at' => $createdAtUtc,
                    'ip_hash' => hash_hmac('sha256', "127.0.0.{$num}", (string) config('app.key')),
                ],
            );

            $consultation->timestamps = false;
            $consultation->created_at = $createdAtUtc->toImmutable();
            $consultation->updated_at = ($closedAt ?? $answeredAt ?? $firstResponseAt ?? $createdAtUtc)->toImmutable();
            $consultation->save();
            $consultation->timestamps = true;

            if ($consultation->messages()->count() === 0) {
                ConsultationMessage::query()->create([
                    'consultation_id' => $consultation->id,
                    'sender_type' => MessageSenderType::Requester->value,
                    'user_id' => null,
                    'body' => $item['body'],
                    'is_internal' => false,
                    'created_at' => $createdAtUtc,
                ]);

                if ($item['reply']) {
                    ConsultationMessage::query()->create([
                        'consultation_id' => $consultation->id,
                        'sender_type' => MessageSenderType::Officer->value,
                        'user_id' => $users['officer']->id,
                        'body' => 'Terima kasih atas pertanyaan Anda. Berikut penjelasan awal persyaratan berkas sesuai ketentuan yang berlaku.',
                        'is_internal' => false,
                        'created_at' => $firstResponseAt,
                    ]);
                }
            }

            if ($consultation->statusHistories()->count() === 0) {
                ConsultationStatusHistory::query()->create([
                    'consultation_id' => $consultation->id,
                    'from_status' => null,
                    'to_status' => ConsultationStatus::New->value,
                    'from_office_id' => null,
                    'to_office_id' => $originalOffice !== null ? $originalOffice->id : $office->id,
                    'user_id' => null,
                    'note' => 'Pengajuan konsultasi simulasi demo.',
                    'created_at' => $createdAtUtc,
                ]);

                if ($item['escalated'] && $originalOffice !== null) {
                    ConsultationStatusHistory::query()->create([
                        'consultation_id' => $consultation->id,
                        'from_status' => ConsultationStatus::New->value,
                        'to_status' => ConsultationStatus::InProgress->value,
                        'from_office_id' => $originalOffice->id,
                        'to_office_id' => $office->id,
                        'user_id' => $users['officer']->id,
                        'note' => 'Eskalasi simulasi sesuai wilayah kejadian.',
                        'created_at' => $createdAtUtc->copy()->addHour(),
                    ]);
                }
            }

            if ($item['feedback'] && ! $consultation->feedback()->exists()) {
                ConsultationFeedback::query()->create([
                    'consultation_id' => $consultation->id,
                    'rating' => 5,
                    'comment' => 'Penjelasan petugas simulasi jelas dan membantu.',
                    'created_at' => $closedAt ?? $createdAtUtc,
                ]);
            }
        }
    }

    protected function deterministicTicketCode(Carbon $dateWib, int $index): string
    {
        $dateStr = $dateWib->format('Ymd');
        $hash = md5("{$dateStr}-demo-{$index}");
        $chars = self::SAFE_CHARS;
        $len = strlen($chars);
        $suffix = '';

        for ($i = 0; $i < 4; $i++) {
            $byte = hexdec(substr($hash, $i * 2, 2));
            $suffix .= $chars[$byte % $len];
        }

        return "KS-{$dateStr}-{$suffix}";
    }
}
