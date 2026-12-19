<?php

use App\Enums\ConsultationStatus;
use App\Enums\OfficeHoursSource;
use App\Enums\UserRole;
use App\Models\Consultation;
use App\Models\Office;
use App\Models\Setting;
use App\Models\User;
use App\Services\PiiGuard;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;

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
        ->and(Setting::getValue('holidays', []))->toBe(['2026-12-25', '2027-01-01']);

    // Pastikan seluruh kantor berakhiran "(Data Fiktif)"
    foreach (Office::query()->get() as $office) {
        expect($office->name)->toEndWith('(Data Fiktif)')
            ->and($office->hours()->count())->toBe(7);
    }

    // Pastikan seluruh tiket dan pesan lolos PiiGuard
    $piiGuard = app(PiiGuard::class);
    foreach (Consultation::with('messages')->get() as $ticket) {
        expect($ticket->ticket_code)->toMatch('/^KS-\d{8}-[A-Z0-9]{4}$/')
            ->and($piiGuard->containsSensitiveIdentifier($ticket->subject))->toBeFalse();
        foreach ($ticket->messages as $msg) {
            expect($piiGuard->containsSensitiveIdentifier($msg->body))->toBeFalse();
        }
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
