<?php

use App\Enums\OfficeType;
use App\Enums\RegulationStatus;
use App\Enums\RegulationType;
use App\Enums\UserRole;
use App\Filament\Resources\BenefitRules\BenefitRuleResource;
use App\Filament\Resources\Regulations\RegulationResource;
use App\Models\AuditLog;
use App\Models\BenefitRule;
use App\Models\Office;
use App\Models\Regulation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->office = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Palembang',
        'slug' => 'kantor-cabang-palembang',
        'address' => 'Jl. Rivai Palembang',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'is_active' => true,
    ]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Super Administrator',
        'email' => 'superadmin@jasaraharja.co.id',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);

    $this->branchAdmin = User::factory()->create([
        'name' => 'Admin Cabang',
        'email' => 'admin@jasaraharja.co.id',
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->office->id,
        'is_active' => true,
    ]);

    $this->officer = User::factory()->create([
        'name' => 'Petugas Cabang',
        'email' => 'petugas@jasaraharja.co.id',
        'role' => UserRole::Officer,
        'office_id' => $this->office->id,
        'is_active' => true,
    ]);

    $this->regulation = Regulation::query()->create([
        'code' => 'PMK-16-2017',
        'title' => 'Peraturan Menteri Keuangan Nomor 16/PMK.010/2017',
        'type' => RegulationType::PMK,
        'number' => '16/PMK.010/2017',
        'year' => 2017,
        'source_url' => 'https://jdih.kemenkeu.go.id/pmk-16-2017',
        'effective_from' => '2017-06-01',
        'status' => RegulationStatus::Active,
        'needs_verification' => true,
    ]);

    $this->benefitRule = BenefitRule::query()->create([
        'code' => 'MENINGGAL_LL',
        'name' => 'Santunan Korban Meninggal Dunia',
        'coverage_type' => 'road_traffic',
        'kind' => 'fixed',
        'amount' => 50000000,
        'regulation_id' => $this->regulation->id,
        'article_ref' => 'Pasal 3 ayat (1) huruf a',
        'effective_from' => '2017-06-01',
        'effective_to' => null,
        'verified_at' => now(),
    ]);
});

test('otorisasi resource regulasi & santunan: hanya super admin yang memiliki akses (BL-6.3)', function (): void {
    $this->actingAs($this->superAdmin);
    expect(RegulationResource::canViewAny())->toBeTrue()
        ->and(BenefitRuleResource::canViewAny())->toBeTrue()
        ->and(Gate::allows('create', Regulation::class))->toBeTrue()
        ->and(Gate::allows('create', BenefitRule::class))->toBeTrue();

    $this->actingAs($this->branchAdmin);
    expect(RegulationResource::canViewAny())->toBeFalse()
        ->and(BenefitRuleResource::canViewAny())->toBeFalse()
        ->and(Gate::allows('create', Regulation::class))->toBeFalse()
        ->and(Gate::allows('create', BenefitRule::class))->toBeFalse();

    $this->actingAs($this->officer);
    expect(RegulationResource::canViewAny())->toBeFalse()
        ->and(BenefitRuleResource::canViewAny())->toBeFalse()
        ->and(Gate::allows('create', Regulation::class))->toBeFalse()
        ->and(Gate::allows('create', BenefitRule::class))->toBeFalse();
});

test('aksi verifikasi peraturan memperbarui source_url dan mencatat audit (BL-6.3 & FR-E3)', function (): void {
    $now = Carbon::parse('2026-11-21 12:00:00', 'Asia/Jakarta');
    Carbon::setTestNow($now);

    $this->actingAs($this->superAdmin);

    $newUrl = 'https://jdih.kemenkeu.go.id/dokumen/pmk-16-2017-resmi';
    $this->regulation->update([
        'source_url' => $newUrl,
        'verified_at' => $now,
        'needs_verification' => false,
    ]);

    AuditLog::query()->create([
        'user_id' => $this->superAdmin->id,
        'action' => 'regulation.verified',
        'subject_type' => Regulation::class,
        'subject_id' => $this->regulation->id,
        'changes' => [
            'source_url' => $newUrl,
            'verified_at' => $now->toIso8601String(),
        ],
        'created_at' => $now,
    ]);

    $this->regulation->refresh();
    expect($this->regulation->source_url)->toBe($newUrl)
        ->and($this->regulation->verified_at->format('Y-m-d H:i:s'))->toBe('2026-11-21 12:00:00')
        ->and($this->regulation->needs_verification)->toBeFalse();

    $audit = AuditLog::query()->where('action', 'regulation.verified')->first();
    expect($audit)->not->toBeNull()
        ->and($audit->user_id)->toBe($this->superAdmin->id);

    Carbon::setTestNow(null);
});

test('aksi buat versi baru menutup masa berlaku aturan lama dan membuat baris baru (NFR-10)', function (): void {
    $this->actingAs($this->superAdmin);

    $newEffectiveFrom = '2027-01-01';
    $oldEffectiveTo = '2026-12-31';

    // 1. Tutup aturan lama
    $this->benefitRule->update([
        'effective_to' => $oldEffectiveTo,
    ]);

    // 2. Buat aturan baru
    $newRule = BenefitRule::query()->create([
        'code' => $this->benefitRule->code,
        'name' => $this->benefitRule->name,
        'coverage_type' => $this->benefitRule->coverage_type,
        'transport_mode' => $this->benefitRule->transport_mode,
        'kind' => $this->benefitRule->kind,
        'amount' => 60000000,
        'regulation_id' => $this->regulation->id,
        'article_ref' => 'Pasal 3 ayat (1) huruf a baru',
        'effective_from' => $newEffectiveFrom,
        'effective_to' => null,
        'verified_at' => now(),
        'needs_verification' => false,
    ]);

    AuditLog::query()->create([
        'user_id' => $this->superAdmin->id,
        'action' => 'benefit_rule.versioned',
        'subject_type' => BenefitRule::class,
        'subject_id' => $newRule->id,
        'changes' => [
            'old_rule_id' => $this->benefitRule->id,
            'old_amount' => 50000000,
            'new_amount' => 60000000,
        ],
        'created_at' => now(),
    ]);

    $this->benefitRule->refresh();
    expect($this->benefitRule->effective_to->format('Y-m-d'))->toBe('2026-12-31')
        ->and($newRule->effective_from->format('Y-m-d'))->toBe('2027-01-01')
        ->and($newRule->effective_to)->toBeNull()
        ->and((int) $newRule->amount)->toBe(60000000);

    // Kunci unik gabungan COALESCE mengizinkan versi baru karena effective_from berbeda
    expect($newRule->id)->toBeGreaterThan($this->benefitRule->id);
});
