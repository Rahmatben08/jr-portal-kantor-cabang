<?php

namespace Database\Seeders;

use App\Actions\Consultation\CreateConsultationAction;
use App\Enums\ConsultationTopic;
use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Models\Consultation;
use App\Models\Office;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UatScenarioSeeder extends Seeder
{
    /**
     * Mempersiapkan data simulasi fiktif (2 kantor, 2 petugas tanpa 2FA, 1 admin kantor, 1 tiket per kantor)
     * khusus untuk pengujian isolasi lintas kantor, 2FA admin, dan UAT di lingkungan lokal/testing.
     *
     * Kredensial wajib diberikan melalui variabel lingkungan UAT_OFFICER_PASSWORD dan
     * UAT_BRANCH_ADMIN_PASSWORD (harus berbeda) atau prompt interaktif; tidak ada kata sandi di kode.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('UatScenarioSeeder hanya boleh dijalankan pada lingkungan local atau testing.');
        }

        $officerPassword = $this->resolveOfficerPassword();
        $branchAdminPassword = $this->resolveBranchAdminPassword($officerPassword);

        $officeA = Office::query()->firstOrCreate(
            ['slug' => 'kantor-cabang-simulasi-a-uat'],
            [
                'type' => OfficeType::Branch,
                'name' => 'Kantor Cabang Simulasi A (Palembang - Data Fiktif UAT)',
                'address' => 'Jl. Simulasi Penelitian Blok A No. 1, Palembang (Data Fiktif UAT)',
                'city' => 'Kota Palembang',
                'province' => 'Sumatera Selatan',
                'phone' => '0711-000001 (Data Fiktif)',
                'handles_claims' => true,
                'is_active' => true,
                'hours_source' => 'unknown',
            ],
        );

        $officeB = Office::query()->firstOrCreate(
            ['slug' => 'kantor-cabang-simulasi-b-uat'],
            [
                'type' => OfficeType::Branch,
                'name' => 'Kantor Cabang Simulasi B (Surabaya - Data Fiktif UAT)',
                'address' => 'Jl. Simulasi Penelitian Blok B No. 2, Surabaya (Data Fiktif UAT)',
                'city' => 'Kota Surabaya',
                'province' => 'Jawa Timur',
                'phone' => '031-000002 (Data Fiktif)',
                'handles_claims' => true,
                'is_active' => true,
                'hours_source' => 'unknown',
            ],
        );

        $rawEmailA = getenv('UAT_OFFICER_A_EMAIL');
        $rawEmailB = getenv('UAT_OFFICER_B_EMAIL');
        $rawEmailBranchAdminA = getenv('UAT_BRANCH_ADMIN_A_EMAIL');
        $emailOfficerA = is_string($rawEmailA) && trim($rawEmailA) !== '' ? trim($rawEmailA) : 'petugas.uat.a@simulasi.test';
        $emailOfficerB = is_string($rawEmailB) && trim($rawEmailB) !== '' ? trim($rawEmailB) : 'petugas.uat.b@simulasi.test';
        $emailBranchAdminA = is_string($rawEmailBranchAdminA) && trim($rawEmailBranchAdminA) !== ''
            ? trim($rawEmailBranchAdminA)
            : 'admin.uat.a@simulasi.test';

        $officerA = User::query()->updateOrCreate(
            ['email' => $emailOfficerA],
            [
                'name' => 'Petugas UAT Kantor A (Palembang)',
                'password' => Hash::make($officerPassword),
                'role' => UserRole::Officer,
                'office_id' => $officeA->id,
                'is_active' => true,
            ],
        );

        $officerB = User::query()->updateOrCreate(
            ['email' => $emailOfficerB],
            [
                'name' => 'Petugas UAT Kantor B (Surabaya)',
                'password' => Hash::make($officerPassword),
                'role' => UserRole::Officer,
                'office_id' => $officeB->id,
                'is_active' => true,
            ],
        );

        $branchAdminA = User::query()->updateOrCreate(
            ['email' => $emailBranchAdminA],
            [
                'name' => 'Admin Kantor UAT Kantor A (Palembang)',
                'password' => Hash::make($branchAdminPassword),
                'role' => UserRole::BranchAdmin,
                'office_id' => $officeA->id,
                'is_active' => true,
            ],
        );

        $createAction = app(CreateConsultationAction::class);

        // 1. Satu tiket fiktif untuk Kantor A
        if (! Consultation::query()->where('office_id', $officeA->id)->exists()) {
            [$ticketA, $pinA] = $createAction->execute([
                'office_id' => $officeA->id,
                'topic' => ConsultationTopic::Documents,
                'requester_name' => 'Pemohon Simulasi Kantor A (Data Fiktif)',
                'requester_email' => 'pemohon.uat.a@simulasi.test',
                'requester_phone' => '081200001111',
                'subject' => 'Simulasi UAT Kelengkapan Berkas Kantor A',
                'body' => 'Pertanyaan simulasi fiktif untuk pengujian isolasi tiket Kantor A.',
            ]);

            $this->command?->info("Tiket UAT Kantor A dibuat: [{$ticketA->ticket_code}] (PIN sekali tampil: {$pinA})");
        }

        // 2. Satu tiket fiktif untuk Kantor B
        if (! Consultation::query()->where('office_id', $officeB->id)->exists()) {
            [$ticketB, $pinB] = $createAction->execute([
                'office_id' => $officeB->id,
                'topic' => ConsultationTopic::Procedure,
                'requester_name' => 'Pemohon Simulasi Kantor B (Data Fiktif)',
                'requester_email' => 'pemohon.uat.b@simulasi.test',
                'requester_phone' => '081200002222',
                'subject' => 'Simulasi UAT Prosedur Klaim Kantor B',
                'body' => 'Pertanyaan simulasi fiktif untuk pengujian isolasi tiket Kantor B.',
            ]);

            $this->command?->info("Tiket UAT Kantor B dibuat: [{$ticketB->ticket_code}] (PIN sekali tampil: {$pinB})");
        }

        $this->command?->info("Akun Petugas Kantor A: {$officerA->email} | Akun Petugas Kantor B: {$officerB->email} | Akun Admin Kantor A: {$branchAdminA->email}");
    }

    protected function resolveOfficerPassword(): string
    {
        $rawEnvPassword = getenv('UAT_OFFICER_PASSWORD');
        $fromEnv = is_string($rawEnvPassword) ? trim($rawEnvPassword) : '';
        if ($fromEnv !== '') {
            if (strlen($fromEnv) < 8) {
                throw new RuntimeException('UAT_OFFICER_PASSWORD wajib memiliki panjang minimal 8 karakter.');
            }

            return $fromEnv;
        }

        if ($this->command !== null) {
            $prompted = trim((string) $this->command->secret('Masukkan kata sandi untuk akun petugas UAT (minimal 8 karakter):'));
            if (strlen($prompted) >= 8) {
                return $prompted;
            }
        }

        throw new RuntimeException(
            'Kata sandi petugas UAT belum diset. Jalankan dengan variabel lingkungan UAT_OFFICER_PASSWORD atau gunakan terminal interaktif.'
        );
    }

    protected function resolveBranchAdminPassword(string $officerPassword): string
    {
        $rawEnvPassword = getenv('UAT_BRANCH_ADMIN_PASSWORD');
        $fromEnv = is_string($rawEnvPassword) ? trim($rawEnvPassword) : '';

        if ($fromEnv !== '') {
            if (strlen($fromEnv) < 8) {
                throw new RuntimeException('UAT_BRANCH_ADMIN_PASSWORD wajib memiliki panjang minimal 8 karakter.');
            }

            if (hash_equals($officerPassword, $fromEnv)) {
                throw new RuntimeException('UAT_BRANCH_ADMIN_PASSWORD tidak boleh sama dengan UAT_OFFICER_PASSWORD.');
            }

            return $fromEnv;
        }

        if ($this->command !== null) {
            $prompted = trim((string) $this->command->secret('Masukkan kata sandi untuk akun Admin Kantor UAT (minimal 8 karakter, berbeda dari sandi petugas):'));
            if (strlen($prompted) < 8) {
                throw new RuntimeException('Kata sandi Admin Kantor UAT minimal 8 karakter.');
            }

            if (hash_equals($officerPassword, $prompted)) {
                throw new RuntimeException('Kata sandi Admin Kantor UAT tidak boleh sama dengan kata sandi petugas UAT.');
            }

            return $prompted;
        }

        throw new RuntimeException(
            'Kata sandi Admin Kantor UAT belum diset. Jalankan dengan variabel lingkungan UAT_BRANCH_ADMIN_PASSWORD atau gunakan terminal interaktif.'
        );
    }
}
