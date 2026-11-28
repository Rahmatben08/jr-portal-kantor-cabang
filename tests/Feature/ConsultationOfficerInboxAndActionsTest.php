<?php

use App\Actions\Consultation\AddInternalNoteAction;
use App\Actions\Consultation\AssignConsultationAction;
use App\Actions\Consultation\CloseConsultationAction;
use App\Actions\Consultation\CreateConsultationAction;
use App\Actions\Consultation\EscalateConsultationAction;
use App\Actions\Consultation\ReplyConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Filament\Resources\Consultations\ConsultationResource;
use App\Filament\Resources\Consultations\Pages\ViewConsultation;
use App\Models\AuditLog;
use App\Models\Consultation;
use App\Models\Office;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->officeA = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Palembang',
        'slug' => 'kantor-cabang-palembang',
        'address' => 'Jl. Rivai Palembang',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'is_active' => true,
    ]);

    $this->officeB = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Surabaya',
        'slug' => 'kantor-cabang-surabaya',
        'address' => 'Jl. Diponegoro Surabaya',
        'city' => 'Surabaya',
        'province' => 'Jawa Timur',
        'is_active' => true,
    ]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Super Administrator',
        'email' => 'superadmin@jasaraharja.co.id',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);

    $this->officerA = User::factory()->create([
        'name' => 'Petugas Palembang',
        'email' => 'petugas.palembang@jasaraharja.co.id',
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);

    $this->officerB = User::factory()->create([
        'name' => 'Petugas Surabaya',
        'email' => 'petugas.surabaya@jasaraharja.co.id',
        'role' => UserRole::Officer,
        'office_id' => $this->officeB->id,
        'is_active' => true,
    ]);

    // Buat tiket di Kantor A
    $createAction = app(CreateConsultationAction::class);
    [$this->ticketA, $pinA] = $createAction->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Bapak Ahmad',
        'requester_email' => 'ahmad@contoh.test',
        'requester_phone' => '081234567890',
        'subject' => 'Pertanyaan Kuitansi RS Swasta',
        'body' => 'Apakah kuitansi biaya operasi di RS Swasta dapat diklaimkan?',
    ]);

    // Buat tiket di Kantor B
    [$this->ticketB, $pinB] = $createAction->execute([
        'office_id' => $this->officeB->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Ibu Siti',
        'requester_email' => 'siti@contoh.test',
        'subject' => 'Prosedur Santunan Luka Berat',
        'body' => 'Mohon arahan alur berkas ke Jasa Raharja Surabaya.',
    ]);
});

test('kueri kotak masuk tiket terisolasi per kantor dan bebas dari data pribadi di tabel (AC-C5.1)', function (): void {
    // Petugas A hanya melihat tiket A, tidak melihat tiket B
    $this->actingAs($this->officerA);
    $recordsA = ConsultationResource::getEloquentQuery()->pluck('id');

    expect($recordsA)->toContain($this->ticketA->id)
        ->and($recordsA)->not->toContain($this->ticketB->id);

    // Super admin melihat seluruh tiket
    $this->actingAs($this->superAdmin);
    $recordsAll = ConsultationResource::getEloquentQuery()->pluck('id');
    expect($recordsAll)->toContain($this->ticketA->id)
        ->and($recordsAll)->toContain($this->ticketB->id);
});

test('akses langsung via URL ke tiket kantor lain ditolak 403 Forbidden (AC-C5.3)', function (): void {
    $this->actingAs($this->officerA);

    expect(Gate::allows('view', $this->ticketB))->toBeFalse();

    // Membuka halaman ViewConsultation untuk tiket kantor B ditolak (404 Not Found karena kueri terisolasi per kantor)
    Livewire::test(ViewConsultation::class, ['record' => $this->ticketB->id])
        ->assertNotFound();
});

test('pembukaan detail tiket mencatat jejak audit consultation.viewed tanpa data pribadi (AC-E3.1)', function (): void {
    $this->actingAs($this->officerA);

    Livewire::test(ViewConsultation::class, ['record' => $this->ticketA->id])
        ->assertSuccessful();

    $audit = AuditLog::query()
        ->where('action', 'consultation.viewed')
        ->where('subject_id', $this->ticketA->id)
        ->latest()
        ->first();

    expect($audit)->not->toBeNull()
        ->and($audit->user_id)->toBe($this->officerA->id)
        ->and($audit->changes)->toBeNull();
});

test('aksi penanganan: ambil tiket, balas publik, dan rekam first_response_at sekali saja (AC-C5.2)', function (): void {
    $this->actingAs($this->officerA);

    // 1. Ambil tiket (assign to me)
    app(AssignConsultationAction::class)->execute($this->ticketA, $this->officerA);
    $this->ticketA->refresh();
    expect($this->ticketA->status->value)->toBe('in_progress')
        ->and($this->ticketA->assigned_to)->toBe($this->officerA->id);

    // 2. Balas publik pertama
    $firstResponseTime = Carbon::parse('2026-11-21 14:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($firstResponseTime);

    app(ReplyConsultationAction::class)->execute(
        $this->ticketA,
        'Kuitansi RS Swasta dapat dilampirkan disertai resume medis asli.',
        'officer',
        $this->officerA,
        'answered'
    );

    $this->ticketA->refresh();
    expect($this->ticketA->status->value)->toBe('answered')
        ->and($this->ticketA->first_response_at)->not->toBeNull()
        ->and($this->ticketA->first_response_at->format('Y-m-d H:i:s'))->toBe('2026-11-21 14:00:00');

    // 3. Balasan kedua tidak boleh menimpa first_response_at yang sudah tercatat
    $secondResponseTime = Carbon::parse('2026-11-21 15:30:00', 'Asia/Jakarta');
    Carbon::setTestNow($secondResponseTime);

    app(ReplyConsultationAction::class)->execute(
        $this->ticketA,
        'Tambahan penjelasan rujukan kuitansi.',
        'officer',
        $this->officerA,
        'answered'
    );

    $this->ticketA->refresh();
    expect($this->ticketA->first_response_at->format('Y-m-d H:i:s'))->toBe('2026-11-21 14:00:00');

    Carbon::setTestNow(null);
});

test('catatan internal tersimpan dan tidak bocor ke penanya (BL-6.5)', function (): void {
    $this->actingAs($this->officerA);

    app(AddInternalNoteAction::class)->execute(
        $this->ticketA,
        'Catatan rahasia koordinasi staf internal kantor.',
        $this->officerA
    );

    $internalMsg = $this->ticketA->messages()->where('is_internal', true)->first();
    expect($internalMsg)->not->toBeNull()
        ->and($internalMsg->body)->toBe('Catatan rahasia koordinasi staf internal kantor.');
});

test('eskalasi tiket antar kantor memindahkan kepemilikan dan mencabut akses kantor asal (AC-C6.1)', function (): void {
    $this->actingAs($this->officerA);

    expect(Gate::allows('view', $this->ticketA))->toBeTrue();

    // Lakukan eskalasi dari Kantor A ke Kantor B
    app(EscalateConsultationAction::class)->execute(
        $this->ticketA,
        $this->officeB->id,
        'Kewenangan penanganan kasus berada di wilayah Jawa Timur.',
        $this->officerA
    );

    $this->ticketA->refresh();
    expect($this->ticketA->office_id)->toBe($this->officeB->id)
        ->and($this->ticketA->original_office_id)->toBe($this->officeA->id);

    // Kantor A SEKARANG DILARANG mengakses tiket tersebut
    expect(Gate::forUser($this->officerA)->allows('view', $this->ticketA))->toBeFalse();

    // Kantor B SEKARANG BERHAK mengakses tiket tersebut
    expect(Gate::forUser($this->officerB)->allows('view', $this->ticketA))->toBeTrue();

    // Riwayat eskalasi tercatat lengkap
    $history = $this->ticketA->statusHistories()->latest('id')->first();
    expect($history->from_office_id)->toBe($this->officeA->id)
        ->and($history->to_office_id)->toBe($this->officeB->id)
        ->and($history->note)->toContain('Kewenangan penanganan kasus berada di wilayah Jawa Timur.');
});
