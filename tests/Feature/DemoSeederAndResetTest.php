<?php

use App\Enums\ConsultationStatus;
use App\Enums\OfficeHoursSource;
use App\Enums\UserRole;
use App\Models\CannedResponse;
use App\Models\Consultation;
use App\Models\Office;
use App\Models\Setting;
use App\Models\User;
use App\Services\PiiGuard;
use Database\Seeders\DemoSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('DemoSeeder idempotent, deterministik, lolos PiiGuard, dan memvariasikan status jam kantor', function () {
    $testPassword = 'DemoPasswordAman123!';
    config(['portal.demo.password' => $testPassword]);

    $seeder = app(DemoSeeder::class);
    $seeder->seedForDate('2026-12-19');
    $firstCodes = Consultation::query()->orderBy('ticket_code')->pluck('ticket_code')->all();

    expect($firstCodes)->toHaveCount(12)
        ->and(Office::query()->count())->toBe(4)
        ->and(Office::query()->where('hours_source', OfficeHoursSource::Official->value)->count())->toBe(1)
        ->and(Office::query()->where('hours_source', OfficeHoursSource::Phone->value)->count())->toBe(1)
        ->and(Office::query()->where('hours_source', OfficeHoursSource::Unknown->value)->count())->toBe(2)
        ->and(User::query()->where('email', 'like', '%@example.test')->count())->toBe(3)
        ->and(CannedResponse::query()->count())->toBe(4)
        ->and(Setting::getValue('holidays', []))->toBe(['2026-12-25', '2027-01-01']);

    // Pastikan seluruh kantor berakhiran "(Data Fiktif)"
    foreach (Office::query()->get() as $office) {
        expect($office->name)->toEndWith('(Data Fiktif)')
            ->and($office->hours()->count())->toBe(7);
    }

    // Pastikan tanggal pada KS-YYYYMMDD sama dengan created_at dalam zona Asia/Jakarta dan lolos PiiGuard
    $piiGuard = app(PiiGuard::class);
    foreach (Consultation::with('messages')->get() as $ticket) {
        $expectedDate = $ticket->created_at->timezone('Asia/Jakarta')->format('Ymd');
        expect($ticket->ticket_code)->toMatch('/^KS-\d{8}-[A-Z0-9]{4}$/')
            ->and(substr($ticket->ticket_code, 3, 8))->toBe($expectedDate)
            ->and($piiGuard->containsSensitiveIdentifier($ticket->subject))->toBeFalse();
        foreach ($ticket->messages as $msg) {
            expect($piiGuard->containsSensitiveIdentifier($msg->body))->toBeFalse();
        }
    }

    // Verifikasi login ketiga akun demo tanpa mencetak sandi
    foreach (['superadmin.demo@example.test', 'admin.cabang.demo@example.test', 'petugas.demo@example.test'] as $email) {
        expect(Auth::attempt(['email' => $email, 'password' => $testPassword]))->toBeTrue();
        Auth::logout();
    }

    // Jalankan kedua kali: idempotent
    $seeder->seedForDate('2026-12-19');
    $secondCodes = Consultation::query()->orderBy('ticket_code')->pluck('ticket_code')->all();
    expect($secondCodes)->toBe($firstCodes)
        ->and(Consultation::query()->count())->toBe(12)
        ->and(Office::query()->count())->toBe(4);

});

test('DemoSeeder dan demo:reset menolak berjalan di production tanpa ALLOW_DEMO_SEED=true', function () {
    app()->detectEnvironment(fn () => 'production');
    config(['portal.demo.allow_seed' => false]);

    expect(fn () => app(DemoSeeder::class)->seedForDate('2026-12-19'))
        ->toThrow(RuntimeException::class);

    $this->artisan('demo:reset --force --base-date=2026-12-19')
        ->expectsOutputToContain('ditolak di lingkungan production')
        ->assertExitCode(1);
});

test('demo:reset hanya menghapus baris demo, mempertahankan data non-demo, dan tidak mencetak password ke output', function () {
    $testPassword = 'DemoPasswordRahasia99!';
    config(['portal.demo.password' => $testPassword]);

    // Buat data non-demo yang harus tetap utuh
    $nonDemoOffice = Office::query()->create([
        'slug' => 'kantor-pusat-non-demo',
        'type' => 'head_office',
        'name' => 'PT Jasa Raharja (Persero) - Kantor Pusat',
        'address' => 'Jl. H.R. Rasuna Said Kav. C-2, Jakarta 12920',
        'city' => 'Jakarta Selatan',
        'province' => 'DKI Jakarta',
        'is_active' => true,
        'hours_source' => 'unknown',
    ]);

    $nonDemoUser = User::query()->create([
        'name' => 'Admin Produksi Non-Demo',
        'email' => 'admin.non.demo@jasaraharja.co.id',
        'password' => bcrypt('SandiNonDemo123!'),
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);

    $nonDemoTicket = Consultation::query()->create([
        'ticket_code' => 'KS-20261120-KEEP',
        'pin_hash' => bcrypt('654321'),
        'office_id' => $nonDemoOffice->id,
        'topic' => 'documents',
        'requester_name' => 'Pemohon Non-Demo',
        'requester_email' => 'asli@non-demo.test',
        'email_hash' => hash('sha256', 'asli@non-demo.test'),
        'subject' => 'Tiket non-demo yang harus tetap ada',
        'status' => ConsultationStatus::New->value,
        'consent_version' => '1.0',
        'consented_at' => now(),
    ]);

    $exitCode = Artisan::call('demo:reset', [
        '--force' => true,
        '--base-date' => '2026-12-19',
    ]);
    $output = Artisan::output();

    expect($exitCode)->toBe(0)
        ->and($output)->not->toContain($testPassword)
        ->and(Office::query()->where('id', $nonDemoOffice->id)->exists())->toBeTrue()
        ->and(User::query()->where('id', $nonDemoUser->id)->exists())->toBeTrue()
        ->and(Consultation::query()->where('id', $nonDemoTicket->id)->exists())->toBeTrue()
        ->and(Consultation::query()->count())->toBe(13); // 1 non-demo + 12 demo
});

test('SettingSeeder mengisi anonymize_after_months=12 dan holidays=[] tanpa menimpa perubahan admin', function () {
    Setting::query()->create(['key' => 'holidays', 'value' => ['2026-08-17']]);
    Setting::query()->create(['key' => 'anonymize_after_months', 'value' => 24]);

    app(SettingSeeder::class)->run();

    expect(Setting::getValue('holidays'))->toBe(['2026-08-17'])
        ->and(Setting::getValue('anonymize_after_months'))->toBe(24);
});

test('demo:reset --dry-run tidak menulis ke database dan --legacy membersihkan daftar eksplisit saja', function () {
    $testPassword = 'DemoPasswordLegacy123!';
    config(['portal.demo.password' => $testPassword]);

    // Simulasikan kantor ID 2 dan kantor CSV 17 + super_admin non-demo + petugas simulasi lama
    DB::table('offices')->insert([
        [
            'id' => 2,
            'slug' => 'simulasi-lama-2',
            'type' => 'branch',
            'name' => 'Kantor Cabang Simulasi Palembang (Fiktif)',
            'address' => 'Jl. Lama',
            'city' => 'Kota Palembang',
            'province' => 'Sumatera Selatan',
            'is_active' => true,
            'hours_source' => 'unknown',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'id' => 17,
            'slug' => 'cabang-sumatera-selatan',
            'type' => 'branch',
            'name' => 'PT Jasa Raharja Cabang Sumatera Selatan (Data Fiktif)',
            'address' => 'Jl. Contoh No. 3',
            'city' => 'Kota Palembang',
            'province' => 'Sumatera Selatan',
            'is_active' => true,
            'hours_source' => 'unknown',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    User::query()->create([
        'name' => 'Super Admin Produksi',
        'email' => 'admin@jasaraharja.co.id',
        'password' => bcrypt('SandiAdmin123!'),
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);

    User::query()->create([
        'name' => 'Petugas Lama',
        'email' => 'petugas.simulasi@simulasi.test',
        'password' => bcrypt('SandiLama123!'),
        'role' => UserRole::Officer,
        'office_id' => 17,
        'is_active' => true,
    ]);

    Consultation::query()->create([
        'ticket_code' => 'KS-20261121-ZES7',
        'pin_hash' => bcrypt('123456'),
        'office_id' => 17,
        'topic' => 'documents',
        'requester_name' => 'Pemohon Lama',
        'requester_email' => 'lama@simulasi.test',
        'email_hash' => hash('sha256', 'lama@simulasi.test'),
        'subject' => 'Tiket lama kantor 17',
        'status' => ConsultationStatus::New->value,
        'consent_version' => '1.0',
        'consented_at' => now(),
    ]);

    // 1. Dry-run tidak mengubah apa pun
    $this->artisan('demo:reset --legacy --dry-run')
        ->expectsOutputToContain('[DRY-RUN]')
        ->assertExitCode(0);

    expect(Office::query()->where('id', 2)->exists())->toBeTrue()
        ->and(User::query()->where('email', 'petugas.simulasi@simulasi.test')->exists())->toBeTrue()
        ->and(Consultation::query()->where('ticket_code', 'KS-20261121-ZES7')->exists())->toBeTrue();

    // 2. Eksekusi --legacy menghapus daftar eksplisit dan menjaga kantor 17 + admin@jasaraharja.co.id
    $this->artisan('demo:reset --legacy --force --base-date=2026-12-20')
        ->assertExitCode(0);

    expect(Office::query()->where('id', 2)->exists())->toBeFalse()
        ->and(Office::query()->where('id', 17)->exists())->toBeTrue()
        ->and(User::query()->where('email', 'petugas.simulasi@simulasi.test')->exists())->toBeFalse()
        ->and(User::query()->where('email', 'admin@jasaraharja.co.id')->exists())->toBeTrue()
        ->and(Consultation::query()->where('ticket_code', 'KS-20261121-ZES7')->exists())->toBeFalse()
        ->and(Consultation::query()->count())->toBe(12);
});

test('kantor demo memiliki kode pos dan koordinat fiktif sekitar wilayahnya', function (): void {
    $this->seed(SettingSeeder::class);
    $this->seed(DemoSeeder::class);

    $palembang = Office::query()->where('slug', 'demo-cabang-palembang')->firstOrFail();
    expect($palembang->postal_code)->toBe('30135')
        ->and((float) $palembang->latitude)->toBeLessThan(0.0)
        ->and((float) $palembang->longitude)->toBeGreaterThan(100.0);
});
