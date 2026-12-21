<?php

use App\Actions\Consultation\CreateConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Consultations\Pages\ListConsultations;
use App\Filament\Resources\Consultations\Pages\ViewConsultation;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\AuditLog;
use App\Models\ConsultationStatusHistory;
use App\Models\Office;
use App\Models\Setting;
use App\Models\User;
use App\Providers\Filament\AdminPanelProvider;
use App\Services\SlaService;
use Database\Seeders\SettingSeeder;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Tables\Columns\Column;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Setting::query()->updateOrCreate(['key' => 'sla_first_response_days'], ['value' => 1]);
    Setting::query()->updateOrCreate(['key' => 'holidays'], ['value' => []]);

    $this->officeA = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Palembang',
        'slug' => 'kantor-cabang-palembang',
        'address' => 'Jl. Simulasi Palembang No. 1',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'hours_source' => 'official',
        'is_active' => true,
    ]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Staf Admin Pusat',
        'email' => 'pusat.tema@simulasi.test',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);
    $this->superAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->branchAdmin = User::factory()->create([
        'name' => 'Staf Admin Kantor',
        'email' => 'cabang.tema@simulasi.test',
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);
    $this->branchAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->officer = User::factory()->create([
        'name' => 'Staf Petugas Layanan',
        'email' => 'petugas.tema@simulasi.test',
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);
});

afterEach(function (): void {
    Carbon::setTestNow(null);
});

test('panel admin mengaktifkan topNavigation, brandName sesuai spesifikasi, kendali logo kondisional, dan merender dasbor serta daftar tiket untuk setiap peran tanpa footer publik atau NIM', function (): void {
    $panel = Filament::getPanel('admin');

    expect($panel->hasTopNavigation())->toBeTrue()
        ->and($panel->getBrandName())->toBe('Portal Kantor Cabang, Panel Petugas');

    // Default APP_SHOW_OFFICIAL_LOGO=false -> fallback inisial netral di bar biru
    config(['branding.show_official_logo' => false]);
    $fallbackBrandHtml = (string) (new AdminPanelProvider(app()))->panel(Panel::make())->getBrandLogo();
    expect($fallbackBrandHtml)->toContain('data-branding-placeholder="admin-topbar"')
        ->and($fallbackBrandHtml)->not->toContain('jasa-raharja-logo');

    // Saat APP_SHOW_OFFICIAL_LOGO=true dan berkas ada -> brandLogo berisi URL berkas logo
    $tempLogoRel = 'images/merek/admin-temp-logo-test.svg';
    $tempLogoAbs = public_path($tempLogoRel);
    File::ensureDirectoryExists(dirname($tempLogoAbs));
    File::put($tempLogoAbs, '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>');

    try {
        config([
            'branding.show_official_logo' => true,
            'branding.logo_path' => $tempLogoRel,
        ]);

        $configuredPanel = (new AdminPanelProvider(app()))->panel(Panel::make());
        expect((string) $configuredPanel->getBrandLogo())->toContain($tempLogoRel);
    } finally {
        File::delete($tempLogoAbs);
        config(['branding.show_official_logo' => false]);
    }

    // Render halaman dasbor (/admin) dan daftar konsultasi (/admin/consultations) sebagai super_admin, branch_admin, dan officer
    foreach ([$this->superAdmin, $this->branchAdmin, $this->officer] as $actor) {
        $this->actingAs($actor);

        foreach (['/admin', '/admin/consultations'] as $adminUri) {
            $html = (string) $this->get($adminUri)->assertStatus(200)->getContent();

            expect($html)->toContain('Portal Kantor Cabang, Panel Petugas')
                ->and($html)->toContain('fi-topbar')
                ->and($html)->not->toContain('Kanal resmi PT Jasa Raharja (Persero)')
                ->and($html)->not->toContain('Tentang portal ini')
                ->and($html)->not->toContain('Pemberitahuan Prototipe Penelitian')
                ->and($html)->not->toContain('062440833380');
        }
    }
});

test('label peran UserRole dan ConsultationStatus::adminLabel sesuai rancangan tanpa mengubah ConsultationStatus::label publik', function (): void {
    expect(UserRole::SuperAdmin->label())->toBe('Admin Pusat')
        ->and(UserRole::BranchAdmin->label())->toBe('Admin kantor')
        ->and(UserRole::Officer->label())->toBe('Petugas Layanan');

    // Tabel pengguna menampilkan ke-3 label resmi dan tidak memakai "Staf CS"
    $this->actingAs($this->superAdmin);
    $usersHtml = Livewire::test(ListUsers::class)
        ->assertSuccessful()
        ->html();

    expect($usersHtml)->toContain('Admin Pusat')
        ->and($usersHtml)->toContain('Admin kantor')
        ->and($usersHtml)->toContain('Petugas Layanan')
        ->and($usersHtml)->not->toContain('Staf CS');

    // ConsultationStatus::adminLabel() memakai label ringkas Figma, sedangkan label() tetap utuh
    expect(ConsultationStatus::New->adminLabel())->toBe('Baru')
        ->and(ConsultationStatus::InProgress->adminLabel())->toBe('Sedang ditangani')
        ->and(ConsultationStatus::WaitingRequester->adminLabel())->toBe('Menunggu penanya')
        ->and(ConsultationStatus::Answered->adminLabel())->toBe('Dijawab')
        ->and(ConsultationStatus::Closed->adminLabel())->toBe('Ditutup')
        ->and(ConsultationStatus::Spam->adminLabel())->toBe('Spam')
        ->and(ConsultationStatus::New->label())->toBe('Baru Masuk')
        ->and(ConsultationStatus::InProgress->label())->toBe('Sedang Diproses')
        ->and(ConsultationStatus::WaitingRequester->label())->toBe('Menunggu Balasan Pemohon')
        ->and(ConsultationStatus::Answered->label())->toBe('Sudah Dijawab')
        ->and(ConsultationStatus::Closed->label())->toBe('Ditutup')
        ->and(ConsultationStatus::Spam->label())->toBe('Spam / Ditolak');
});

test('lencana status di halaman detail tiket admin memakai adminLabel sedangkan ekspor CSV agregat tetap memakai label', function (): void {
    [$ticket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Detail Status',
        'requester_email' => 'detail.status@simulasi.test',
        'subject' => 'Uji Lencana Status Detail Tiket',
        'body' => 'Memastikan lencana status detail memakai adminLabel dan CSV tetap memakai label.',
    ]);

    $this->actingAs($this->superAdmin);

    // Status awal (New): detail tiket memakai adminLabel() = "Baru", bukan "Baru Masuk"
    $detailNewHtml = Livewire::test(ViewConsultation::class, ['record' => $ticket->getRouteKey()])
        ->assertSuccessful()
        ->html();

    expect($detailNewHtml)->toMatch('/<span[^>]*>\s*'.preg_quote(ConsultationStatus::New->adminLabel(), '/').'\s*<\/span>/')
        ->and($detailNewHtml)->not->toContain(ConsultationStatus::New->label());

    // Ekspor CSV agregat sengaja tetap memakai label() = "Baru Masuk"
    $csvResponse = $this->get('/admin/laporan/agregat-csv');
    $csvResponse->assertSuccessful();
    $csvContent = (string) $csvResponse->streamedContent();
    expect($csvContent)->toContain(ConsultationStatus::New->label());

    // Cek juga status WaitingRequester pada detail tiket: "Menunggu penanya", bukan "Menunggu Balasan Pemohon"
    $ticket->update(['status' => ConsultationStatus::WaitingRequester]);

    $detailWaitingHtml = Livewire::test(ViewConsultation::class, ['record' => $ticket->getRouteKey()])
        ->assertSuccessful()
        ->html();

    expect($detailWaitingHtml)->toContain(ConsultationStatus::WaitingRequester->adminLabel())
        ->and($detailWaitingHtml)->not->toContain(ConsultationStatus::WaitingRequester->label());
});

test('HTML daftar tiket admin termasuk atribut wire:snapshot bebas PII, hanya ticket_code yang searchable, dan tanpa kolom toggleable tersembunyi', function (): void {
    [$ticket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'NAMA_PEMOHON_RAHASIA_9988',
        'requester_email' => 'rahasia.9988@simulasi.test',
        'requester_phone' => '081299887766',
        'subject' => 'SUBJEK_RAHASIA_TIKET_9988',
        'body' => 'ISI_PESAN_RAHASIA_TIKET_9988',
    ]);

    $this->actingAs($this->officer);

    $fullHtml = (string) $this->get('/admin/consultations')->assertStatus(200)->getContent();
    $decodedHtml = html_entity_decode($fullHtml, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    $forbiddenPiiTokens = [
        'NAMA_PEMOHON_RAHASIA_9988',
        'rahasia.9988@simulasi.test',
        '081299887766',
        'SUBJEK_RAHASIA_TIKET_9988',
        'ISI_PESAN_RAHASIA_TIKET_9988',
    ];

    foreach ($forbiddenPiiTokens as $piiToken) {
        expect($fullHtml)->not->toContain($piiToken)
            ->and($decodedHtml)->not->toContain($piiToken);
    }

    // Periksa secara eksplisit seluruh payload JSON wire:snapshot di halaman daftar tiket
    preg_match_all('/wire:snapshot="([^"]+)"/', $fullHtml, $matches);
    expect($matches[1])->not->toBeEmpty();

    foreach ($matches[1] as $encodedSnapshot) {
        $snapshotJson = html_entity_decode($encodedSnapshot, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        foreach ($forbiddenPiiTokens as $piiToken) {
            expect($snapshotJson)->not->toContain($piiToken);
        }
    }

    // Pastikan kode tiket, label topik enum, dan label status ringkas tampil dalam Bahasa Indonesia
    expect($fullHtml)->toContain($ticket->ticket_code)
        ->and($fullHtml)->toContain(ConsultationTopic::Documents->label())
        ->and($fullHtml)->toContain(ConsultationStatus::New->adminLabel())
        ->and($fullHtml)->toContain('Lihat detail');

    // Verifikasi struktur objek Table: hanya ticket_code yang searchable, 0 kolom toggleable, 0 kolom PII
    $component = Livewire::test(ListConsultations::class)->assertSuccessful();
    $table = $component->instance()->getTable();
    $columns = $table->getColumns();

    $columnNames = array_keys($columns);
    $searchableColumns = collect($columns)
        ->filter(fn (Column $col): bool => $col->isSearchable())
        ->keys()
        ->values()
        ->all();

    $toggleableColumns = collect($columns)
        ->filter(fn (Column $col): bool => $col->isToggleable())
        ->keys()
        ->values()
        ->all();

    expect($searchableColumns)->toBe(['ticket_code'])
        ->and($toggleableColumns)->toBe([])
        ->and($columnNames)->not->toContain('subject')
        ->and($columnNames)->not->toContain('body')
        ->and($columnNames)->not->toContain('requester_name')
        ->and($columnNames)->not->toContain('requester_email')
        ->and($columnNames)->not->toContain('requester_phone');
});

test('algoritma tunggal SlaService menghitung penanda hari kerja untuk kasus normal, akhir pekan, hari libur, dijeda, melewati batas, selesai, serta konsisten dengan isBreached dan flag-sla', function (): void {
    $slaService = app(SlaService::class);

    // 0. Kunci usang sla_response_hours diabaikan oleh SlaService dan tidak dihapus diam-diam oleh ManageSettings::save()
    Setting::query()->updateOrCreate(['key' => 'sla_first_response_days'], ['value' => 1]);
    Setting::query()->updateOrCreate(['key' => 'sla_response_hours'], ['value' => 999]);

    expect($slaService->getTargetDays())->toBe(1)
        ->and($slaService->getTargetHours())->toBe(9);

    $this->actingAs($this->superAdmin);
    Livewire::test(ManageSettings::class)
        ->set('sla_first_response_days', 1)
        ->call('save')
        ->assertHasNoErrors();

    expect(Setting::query()->where('key', 'sla_response_hours')->exists())->toBeTrue();

    // 1. Kasus Normal (Senin 23 Nov 2026 pukul 10:00 WIB, target 2 hari kerja -> batas Rabu 25 Nov 2026 pukul 10:00 WIB)
    Setting::query()->updateOrCreate(['key' => 'sla_first_response_days'], ['value' => 2]);
    Carbon::setTestNow(Carbon::parse('2026-11-23 10:00:00', 'Asia/Jakarta')->utc());

    [$normalTicket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Pemohon SLA Normal',
        'requester_email' => 'normal.sla@simulasi.test',
        'subject' => 'Subjek SLA Normal',
        'body' => 'Isi pesan SLA normal.',
    ]);

    $evalNormal = $slaService->evaluateFirstResponseSla(
        $normalTicket,
        Carbon::parse('2026-11-23 14:00:00', 'Asia/Jakarta')->utc(),
    );

    expect($evalNormal['state'])->toBe('active')
        ->and($evalNormal['is_breached'])->toBeFalse()
        ->and($evalNormal['remaining_business_days'])->toBe(2)
        ->and($evalNormal['deadline_wib']->format('Y-m-d H:i'))->toBe('2026-11-25 10:00')
        ->and($evalNormal['label'])->toContain('Batas respons: 25 Nov 2026 WIB')
        ->and($evalNormal['label'])->toContain('Sisa 2 hari kerja');

    // 2. Kasus Akhir Pekan (Jumat 27 Nov 2026 pukul 10:00 WIB, target 1 hari kerja -> Sabtu & Minggu dilewati -> batas Senin 30 Nov 2026 pukul 10:00 WIB)
    Setting::query()->updateOrCreate(['key' => 'sla_first_response_days'], ['value' => 1]);
    Carbon::setTestNow(Carbon::parse('2026-11-27 10:00:00', 'Asia/Jakarta')->utc());

    [$weekendTicket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon SLA Akhir Pekan',
        'requester_email' => 'weekend.sla@simulasi.test',
        'subject' => 'Subjek SLA Akhir Pekan',
        'body' => 'Isi pesan SLA akhir pekan.',
    ]);

    $evalWeekend = $slaService->evaluateFirstResponseSla(
        $weekendTicket,
        Carbon::parse('2026-11-27 15:00:00', 'Asia/Jakarta')->utc(),
    );

    expect($evalWeekend['is_breached'])->toBeFalse()
        ->and($evalWeekend['deadline_wib']->format('Y-m-d H:i'))->toBe('2026-11-30 10:00')
        ->and($evalWeekend['label'])->toContain('Batas respons: 30 Nov 2026 WIB')
        ->and($evalWeekend['label'])->toContain('Sisa 1 hari kerja');

    // 3. Kasus Hari Libur (settings.holidays = ['2026-11-24'], tiket dibuat Senin 23 Nov 10:00 WIB -> Selasa libur dilewati -> batas Rabu 25 Nov 10:00 WIB)
    Setting::query()->updateOrCreate(['key' => 'holidays'], ['value' => ['2026-11-24']]);
    Carbon::setTestNow(Carbon::parse('2026-11-23 10:00:00', 'Asia/Jakarta')->utc());

    [$holidayTicket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Deadline,
        'requester_name' => 'Pemohon SLA Libur',
        'requester_email' => 'holiday.sla@simulasi.test',
        'subject' => 'Subjek SLA Libur',
        'body' => 'Isi pesan SLA libur.',
    ]);

    $evalHoliday = $slaService->evaluateFirstResponseSla(
        $holidayTicket,
        Carbon::parse('2026-11-23 15:00:00', 'Asia/Jakarta')->utc(),
    );

    expect($evalHoliday['is_breached'])->toBeFalse()
        ->and($evalHoliday['deadline_wib']->format('Y-m-d H:i'))->toBe('2026-11-25 10:00')
        ->and($evalHoliday['label'])->toContain('Batas respons: 25 Nov 2026 WIB')
        ->and($evalHoliday['label'])->toContain('Sisa 1 hari kerja');

    // 4. Kasus Dijeda (waiting_requester) menggeser batas respons:
    // Pada Senin 23 Nov 12:00 WIB masuk waiting_requester -> saat masih dijeda label tampil "Dijeda (menunggu penanya)"
    Setting::query()->updateOrCreate(['key' => 'holidays'], ['value' => []]);
    $pauseStartUtc = Carbon::parse('2026-11-23 12:00:00', 'Asia/Jakarta')->utc();
    Carbon::setTestNow($pauseStartUtc);

    $holidayTicket->update(['status' => ConsultationStatus::WaitingRequester]);
    ConsultationStatusHistory::query()->create([
        'consultation_id' => $holidayTicket->id,
        'from_status' => ConsultationStatus::New->value,
        'to_status' => ConsultationStatus::WaitingRequester->value,
        'created_at' => $pauseStartUtc,
    ]);

    $evalPaused = $slaService->evaluateFirstResponseSla(
        $holidayTicket->fresh(),
        Carbon::parse('2026-11-23 16:00:00', 'Asia/Jakarta')->utc(),
    );

    expect($evalPaused['state'])->toBe('paused')
        ->and($evalPaused['is_breached'])->toBeFalse()
        ->and($evalPaused['label'])->toBe('Dijeda (menunggu penanya)');

    // Keluar dari jeda pada Selasa 24 Nov 12:00 WIB (jeda 1 hari kerja penuh = 9 jam kerja) -> batas respons bergeser ke Rabu 25 Nov 10:00 WIB
    $pauseEndUtc = Carbon::parse('2026-11-24 12:00:00', 'Asia/Jakarta')->utc();
    Carbon::setTestNow($pauseEndUtc);

    $holidayTicket->update(['status' => ConsultationStatus::InProgress]);
    ConsultationStatusHistory::query()->create([
        'consultation_id' => $holidayTicket->id,
        'from_status' => ConsultationStatus::WaitingRequester->value,
        'to_status' => ConsultationStatus::InProgress->value,
        'created_at' => $pauseEndUtc,
    ]);

    $evalResumed = $slaService->evaluateFirstResponseSla(
        $holidayTicket->fresh(),
        Carbon::parse('2026-11-24 15:00:00', 'Asia/Jakarta')->utc(),
    );

    expect($evalResumed['state'])->toBe('active')
        ->and($evalResumed['is_breached'])->toBeFalse()
        ->and($evalResumed['deadline_wib']->format('Y-m-d H:i'))->toBe('2026-11-25 10:00')
        ->and($evalResumed['label'])->toContain('Batas respons: 25 Nov 2026 WIB')
        ->and($evalResumed['label'])->toContain('Sisa 1 hari kerja');

    // 5. Kasus Selesai (tiket normal dijawab dalam batas waktu sebelum tenggat)
    $normalTicket->update([
        'status' => ConsultationStatus::Answered,
        'first_response_at' => Carbon::parse('2026-11-23 11:00:00', 'Asia/Jakarta')->utc(),
    ]);

    $evalCompleted = $slaService->evaluateFirstResponseSla($normalTicket->fresh());
    expect($evalCompleted['state'])->toBe('completed')
        ->and($evalCompleted['is_breached'])->toBeFalse()
        ->and($evalCompleted['label'])->toBe('Selesai');

    // 6. Kasus Melewati Batas SLA & Konsistensi antara tampilan tabel, isBreached(), dan perintah consultations:flag-sla
    $afterDeadlineUtc = Carbon::parse('2026-11-25 10:01:00', 'Asia/Jakarta')->utc();
    Carbon::setTestNow($afterDeadlineUtc);

    $evalBreached = $slaService->evaluateFirstResponseSla($holidayTicket->fresh());
    expect($evalBreached['state'])->toBe('breached')
        ->and($evalBreached['is_breached'])->toBeTrue()
        ->and($evalBreached['label'])->toBe('Melewati batas SLA')
        ->and($slaService->isBreached($holidayTicket->fresh()))->toBeTrue();

    // Tampilan tabel merender "Melewati batas SLA" dan "Selesai"
    $tableHtml = Livewire::test(ListConsultations::class)->assertSuccessful()->html();
    expect($tableHtml)->toContain('Melewati batas SLA')
        ->and($tableHtml)->toContain('Selesai');

    // Perintah consultations:flag-sla menandai tiket yang melewati batas dan tidak menandai tiket yang sudah selesai
    expect($holidayTicket->fresh()->sla_breached_at)->toBeNull();
    $this->artisan('consultations:flag-sla')->assertExitCode(0);
    expect($holidayTicket->fresh()->sla_breached_at)->not->toBeNull()
        ->and($normalTicket->fresh()->sla_breached_at)->toBeNull();
});

test('perintah settings:cleanup-legacy-sla dan SettingSeeder membersihkan kunci SLA usang secara idempoten dengan jejak audit tanpa data pribadi', function (): void {
    Setting::query()->updateOrCreate(['key' => 'sla_first_response_days'], ['value' => 1]);
    Setting::query()->updateOrCreate(['key' => 'sla_response_hours'], ['value' => 24]);
    Setting::query()->updateOrCreate(['key' => 'sla_first_response_hours'], ['value' => 24]);

    $this->artisan('settings:cleanup-legacy-sla')->assertExitCode(0);

    expect(Setting::query()->where('key', 'sla_response_hours')->exists())->toBeFalse()
        ->and(Setting::query()->where('key', 'sla_first_response_hours')->exists())->toBeFalse()
        ->and((int) Setting::getValue('sla_first_response_days', 0))->toBe(1);

    $audit = AuditLog::query()
        ->where('action', 'settings.legacy_sla_keys_cleaned')
        ->latestChronological()
        ->first();

    expect($audit)->not->toBeNull()
        ->and($audit->user_id)->toBeNull()
        ->and($audit->subject_type)->toBe(Setting::class)
        ->and($audit->subject_id)->toBeNull()
        ->and($audit->ip_hash)->toBeNull()
        ->and($audit->changes)->toEqual([
            'deleted_keys' => ['sla_first_response_hours', 'sla_response_hours'],
            'deleted_count' => 2,
            'channel' => 'artisan_cli',
        ]);

    // Jalankan ulang (idempoten): tidak menambah baris audit baru
    $auditCountAfterFirst = AuditLog::query()->where('action', 'settings.legacy_sla_keys_cleaned')->count();
    $this->artisan('settings:cleanup-legacy-sla')->assertExitCode(0);
    expect(AuditLog::query()->where('action', 'settings.legacy_sla_keys_cleaned')->count())->toBe($auditCountAfterFirst);

    // SettingSeeder juga memanggil pembersihan kunci SLA usang
    Setting::query()->updateOrCreate(['key' => 'sla_response_hours'], ['value' => 48]);
    $this->seed(SettingSeeder::class);

    expect(Setting::query()->where('key', 'sla_response_hours')->exists())->toBeFalse()
        ->and(AuditLog::query()->where('action', 'settings.legacy_sla_keys_cleaned')->count())->toBe($auditCountAfterFirst + 1);
});
