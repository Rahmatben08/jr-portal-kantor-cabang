<?php

namespace Database\Seeders;

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\MessageSenderType;
use App\Enums\OfficeHoursSource;
use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Models\CannedResponse;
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

    /**
     * Daftar eksplisit data simulasi lama (hanya diproses bila --legacy dipakai).
     *
     * @var list<int>
     */
    private const LEGACY_OFFICE_IDS = [2, 3, 4, 5];

    /** @var list<string> */
    private const LEGACY_TICKET_CODES = [
        'KS-20261121-ZES7',
        'KS-20261215-SIM1',
        'KS-20261215-SIM2',
        'KS-20261215-SIM3',
        'KS-20261219-CJAC',
    ];

    /** @var list<string> */
    private const LEGACY_USER_EMAILS = [
        'petugas.simulasi@simulasi.test',
    ];

    public function run(): void
    {
        $this->seedForDate(null);
    }

    /**
     * Menghitung rencana penghapusan dan baris yang dipertahankan per tabel tanpa menulis ke DB.
     *
     * @return array{
     *     offices_delete: list<array{id: int, label: string}>,
     *     offices_keep: list<array{id: int, label: string}>,
     *     users_delete: list<array{id: int, label: string}>,
     *     users_keep: list<array{id: int, label: string}>,
     *     consultations_delete: list<array{id: int, label: string}>,
     *     consultations_keep: list<array{id: int, label: string}>,
     *     related_counts: array<string, int>
     * }
     */
    public function planResetDemoData(bool $includeLegacy = false): array
    {
        $demoOfficeQuery = Office::withTrashed()->where(function ($query) use ($includeLegacy): void {
            $query->where(function ($q): void {
                $q->where('slug', 'like', 'demo-%')
                    ->where('name', 'like', '%(Data Fiktif)');
            });

            if ($includeLegacy) {
                $query->orWhereIn('id', self::LEGACY_OFFICE_IDS);
            }
        });

        $deleteOfficeIds = $demoOfficeQuery->pluck('id')->all();

        $demoEmailHashes = [];
        for ($i = 1; $i <= 20; $i++) {
            $demoEmailHashes[] = hash('sha256', "pemohon{$i}@example.test");
        }

        $consultationQuery = Consultation::query()->where(function ($query) use ($deleteOfficeIds, $demoEmailHashes, $includeLegacy): void {
            if ($deleteOfficeIds !== []) {
                $query->whereIn('office_id', $deleteOfficeIds);
            } else {
                $query->whereRaw('1 = 0');
            }

            $query->orWhereIn('email_hash', $demoEmailHashes);

            if ($includeLegacy) {
                $query->orWhereIn('ticket_code', self::LEGACY_TICKET_CODES);
            }
        });

        $deleteConsultationIds = $consultationQuery->pluck('id')->all();

        $userQuery = User::query()->where(function ($query) use ($includeLegacy): void {
            $query->where('email', 'like', '%@example.test');
            if ($includeLegacy) {
                $query->orWhereIn('email', self::LEGACY_USER_EMAILS);
            }
        })->where('email', '!=', 'admin@jasaraharja.co.id');

        $deleteUserIds = $userQuery->pluck('id')->all();

        // Pastikan kantor demo yang masih dirujuk oleh konsultasi non-demo atau pengguna non-demo tidak dihapus
        $safeDeleteOfficeIds = [];
        if ($deleteOfficeIds !== []) {
            $safeDeleteOfficeIds = Office::withTrashed()
                ->whereIn('id', $deleteOfficeIds)
                ->whereNotExists(function ($q) use ($deleteConsultationIds): void {
                    $q->select(DB::raw(1))
                        ->from('consultations')
                        ->whereColumn('consultations.office_id', 'offices.id');
                    if ($deleteConsultationIds !== []) {
                        $q->whereNotIn('consultations.id', $deleteConsultationIds);
                    }
                })
                ->whereNotExists(function ($q) use ($deleteUserIds): void {
                    $q->select(DB::raw(1))
                        ->from('users')
                        ->whereColumn('users.office_id', 'offices.id');
                    if ($deleteUserIds !== []) {
                        $q->whereNotIn('users.id', $deleteUserIds);
                    }
                })
                ->pluck('id')
                ->all();
        }

        $officesDelete = Office::withTrashed()
            ->whereIn('id', $safeDeleteOfficeIds === [] ? [-1] : $safeDeleteOfficeIds)
            ->orderBy('id')
            ->get(['id', 'name'])
            ->map(fn (Office $o): array => ['id' => $o->id, 'label' => $o->name])
            ->all();

        $officesKeep = Office::withTrashed()
            ->whereNotIn('id', $safeDeleteOfficeIds === [] ? [-1] : $safeDeleteOfficeIds)
            ->orderBy('id')
            ->get(['id', 'name'])
            ->map(fn (Office $o): array => ['id' => $o->id, 'label' => $o->name])
            ->all();

        $usersDelete = User::query()
            ->whereIn('id', $deleteUserIds === [] ? [-1] : $deleteUserIds)
            ->orderBy('id')
            ->get(['id', 'email'])
            ->map(fn (User $u): array => ['id' => $u->id, 'label' => $u->email])
            ->all();

        $usersKeep = User::query()
            ->whereNotIn('id', $deleteUserIds === [] ? [-1] : $deleteUserIds)
            ->orderBy('id')
            ->get(['id', 'email'])
            ->map(fn (User $u): array => ['id' => $u->id, 'label' => $u->email])
            ->all();

        $consultationsDelete = Consultation::query()
            ->whereIn('id', $deleteConsultationIds === [] ? [-1] : $deleteConsultationIds)
            ->orderBy('id')
            ->get(['id', 'ticket_code'])
            ->map(fn (Consultation $c): array => ['id' => $c->id, 'label' => $c->ticket_code])
            ->all();

        $consultationsKeep = Consultation::query()
            ->whereNotIn('id', $deleteConsultationIds === [] ? [-1] : $deleteConsultationIds)
            ->orderBy('id')
            ->get(['id', 'ticket_code'])
            ->map(fn (Consultation $c): array => ['id' => $c->id, 'label' => $c->ticket_code])
            ->all();

        return [
            'offices_delete' => $officesDelete,
            'offices_keep' => $officesKeep,
            'users_delete' => $usersDelete,
            'users_keep' => $usersKeep,
            'consultations_delete' => $consultationsDelete,
            'consultations_keep' => $consultationsKeep,
            'related_counts' => [
                'consultation_feedbacks' => $deleteConsultationIds === [] ? 0 : DB::table('consultation_feedbacks')->whereIn('consultation_id', $deleteConsultationIds)->count(),
                'consultation_status_histories' => $deleteConsultationIds === [] ? 0 : DB::table('consultation_status_histories')->whereIn('consultation_id', $deleteConsultationIds)->count(),
                'consultation_messages' => $deleteConsultationIds === [] ? 0 : DB::table('consultation_messages')->whereIn('consultation_id', $deleteConsultationIds)->count(),
                'canned_responses' => $safeDeleteOfficeIds === [] ? 0 : DB::table('canned_responses')->whereIn('office_id', $safeDeleteOfficeIds)->count(),
                'office_hours' => $safeDeleteOfficeIds === [] ? 0 : DB::table('office_hours')->whereIn('office_id', $safeDeleteOfficeIds)->count(),
            ],
        ];
    }

    /**
     * Menghapus hanya baris data demo berdasarkan konvensi nama "(Data Fiktif)" dan email @example.test.
     */
    public function resetDemoData(bool $includeLegacy = false): void
    {
        $plan = $this->planResetDemoData($includeLegacy);
        $deleteConsultationIds = array_column($plan['consultations_delete'], 'id');
        $deleteUserIds = array_column($plan['users_delete'], 'id');
        $deleteOfficeIds = array_column($plan['offices_delete'], 'id');

        DB::transaction(function () use ($deleteConsultationIds, $deleteUserIds, $deleteOfficeIds): void {
            // Urutan penghapusan mengikuti ketergantungan foreign key tanpa menonaktifkan constraint
            if ($deleteConsultationIds !== []) {
                DB::table('consultation_feedbacks')->whereIn('consultation_id', $deleteConsultationIds)->delete();
                DB::table('consultation_status_histories')->whereIn('consultation_id', $deleteConsultationIds)->delete();
                DB::table('consultation_messages')->whereIn('consultation_id', $deleteConsultationIds)->delete();
                Consultation::query()->whereIn('id', $deleteConsultationIds)->delete();
            }

            if ($deleteOfficeIds !== []) {
                DB::table('canned_responses')->whereIn('office_id', $deleteOfficeIds)->delete();
                DB::table('office_hours')->whereIn('office_id', $deleteOfficeIds)->delete();
            }

            if ($deleteUserIds !== []) {
                User::query()->whereIn('id', $deleteUserIds)->delete();
            }

            if ($deleteOfficeIds !== []) {
                DB::table('offices')->whereIn('id', $deleteOfficeIds)->delete();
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

        // 5. 4 Templat jawaban cepat (canned_responses) netral untuk kantor cabang demo
        $this->seedDemoCannedResponses($offices['palembang']);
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
                'postal_code' => '12920',
                'latitude' => -6.224100,
                'longitude' => 106.832700,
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
                'postal_code' => '30135',
                'latitude' => -2.976074,
                'longitude' => 104.775431,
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
                'postal_code' => '31411',
                'latitude' => -3.788500,
                'longitude' => 103.541700,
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
                'postal_code' => '32111',
                'latitude' => -4.129200,
                'longitude' => 104.167000,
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
                    'postal_code' => $spec['postal_code'],
                    'latitude' => $spec['latitude'],
                    'longitude' => $spec['longitude'],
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
                'name' => 'Admin Pusat Demo (Data Fiktif)',
                'password' => $hashedPassword,
                'role' => UserRole::SuperAdmin,
                'office_id' => null,
                'is_active' => true,
            ],
        );

        $branchAdmin = User::query()->updateOrCreate(
            ['email' => 'admin.cabang.demo@example.test'],
            [
                'name' => 'Admin Cabang Demo (Data Fiktif)',
                'password' => $hashedPassword,
                'role' => UserRole::BranchAdmin,
                'office_id' => $offices['palembang']->id,
                'is_active' => true,
            ],
        );

        $officer = User::query()->updateOrCreate(
            ['email' => 'petugas.demo@example.test'],
            [
                'name' => 'Petugas Layanan Demo (Data Fiktif)',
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
                    'requester_name' => "Pemohon {$num} (Data Fiktif)",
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

    protected function seedDemoCannedResponses(Office $office): void
    {
        $templates = [
            [
                'title' => 'Kelengkapan Berkas Rawat Inap',
                'body' => 'Mohon menyiapkan surat keterangan kepolisian, kuitansi asli perawatan dari rumah sakit, serta identitas korban/keluarga saat datang ke loket layanan resmi.',
            ],
            [
                'title' => 'Penjelasan Batas Waktu 6 Bulan',
                'body' => 'Sesuai ketentuan peraturan perundang-undangan, pengajuan santunan memiliki batas waktu 6 bulan sejak tanggal kejadian kecelakaan.',
            ],
            [
                'title' => 'Konfirmasi Wilayah Kantor Pelayanan',
                'body' => 'Berkas Anda kami teruskan ke kantor cabang yang melayani lokasi kejadian kecelakaan agar pemeriksaan administrasi dapat berjalan lebih cepat.',
            ],
            [
                'title' => 'Penutupan Konsultasi Selesai',
                'body' => 'Terima kasih telah menghubungi layanan informasi pra-klaim. Apabila membutuhkan penjelasan tambahan, silakan membuka tiket baru melalui portal resmi.',
            ],
        ];

        foreach ($templates as $tpl) {
            CannedResponse::query()->updateOrCreate(
                ['office_id' => $office->id, 'title' => $tpl['title']],
                ['body' => $tpl['body']],
            );
        }
    }
}
