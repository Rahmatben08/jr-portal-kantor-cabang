<?php

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\OfficeHoursSource;
use App\Enums\OfficeType;
use App\Enums\PostType;
use App\Enums\RegulationStatus;
use App\Enums\RegulationType;
use App\Enums\UserRole;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Filament\Resources\BenefitRules\Pages\CreateBenefitRule;
use App\Filament\Resources\BenefitRules\Pages\EditBenefitRule;
use App\Filament\Resources\BenefitRules\Pages\ListBenefitRules;
use App\Filament\Resources\CannedResponses\Pages\CreateCannedResponse;
use App\Filament\Resources\CannedResponses\Pages\EditCannedResponse;
use App\Filament\Resources\CannedResponses\Pages\ListCannedResponses;
use App\Filament\Resources\Consultations\Pages\ListConsultations;
use App\Filament\Resources\Consultations\Pages\ViewConsultation;
use App\Filament\Resources\Faqs\Pages\CreateFaq;
use App\Filament\Resources\Faqs\Pages\EditFaq;
use App\Filament\Resources\Faqs\Pages\ListFaqs;
use App\Filament\Resources\Offices\Pages\CreateOffice;
use App\Filament\Resources\Offices\Pages\EditOffice;
use App\Filament\Resources\Offices\Pages\ListOffices;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\Regulations\Pages\CreateRegulation;
use App\Filament\Resources\Regulations\Pages\EditRegulation;
use App\Filament\Resources\Regulations\Pages\ListRegulations;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\BenefitRule;
use App\Models\CannedResponse;
use App\Models\Consultation;
use App\Models\Faq;
use App\Models\Office;
use App\Models\OfficeHour;
use App\Models\Post;
use App\Models\Regulation;
use App\Models\User;
use App\Services\BusinessHours;
use Carbon\Carbon;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Filament::setCurrentPanel(Filament::getPanel('admin'));

    $this->superAdmin = User::factory()->create([
        'name' => 'Admin Pusat Uji',
        'email' => 'admin.pusat.uji@example.test',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);
    $this->superAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->baseOffice = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Uji Dasar',
        'slug' => 'kantor-cabang-uji-dasar',
        'address' => 'Jl. Pengujian No. 1',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'phone' => '0711-000001',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => OfficeHoursSource::Unknown,
    ]);

    $this->baseRegulation = Regulation::query()->create([
        'code' => 'REG-DASAR-01',
        'type' => RegulationType::PMK,
        'title' => 'Peraturan Uji Dasar',
        'number' => '16',
        'year' => 2017,
        'source_url' => 'https://jdih.kemenkeu.go.id/reg-dasar-01',
        'effective_from' => '2017-06-01',
        'status' => RegulationStatus::Active,
        'needs_verification' => true,
    ]);

    $this->baseBenefitRule = BenefitRule::query()->create([
        'code' => 'BENEFIT-UJI-01',
        'name' => 'Santunan Uji Dasar',
        'coverage_type' => 'road_traffic',
        'transport_mode' => null,
        'kind' => 'fixed',
        'amount' => 50000000,
        'regulation_id' => $this->baseRegulation->id,
        'article_ref' => 'Pasal 3',
        'effective_from' => '2017-06-01',
        'needs_verification' => true,
    ]);

    $this->baseCannedResponse = CannedResponse::query()->create([
        'office_id' => $this->baseOffice->id,
        'title' => 'Templat Balasan Uji',
        'body' => 'Isi templat balasan uji.',
    ]);

    $this->baseFaq = Faq::query()->create([
        'category' => 'umum',
        'sort' => 1,
        'question' => 'Pertanyaan Uji Dasar?',
        'answer' => 'Jawaban uji dasar.',
        'is_published' => true,
    ]);

    $this->basePost = Post::query()->create([
        'type' => PostType::News,
        'office_id' => $this->baseOffice->id,
        'title' => 'Berita Uji Dasar',
        'slug' => 'berita-uji-dasar',
        'body' => '<p>Konten berita uji dasar.</p>',
        'published_at' => now(),
    ]);

    $this->editableUser = User::factory()->create([
        'name' => 'Petugas Uji Edit',
        'email' => 'petugas.edit@example.test',
        'role' => UserRole::Officer,
        'office_id' => $this->baseOffice->id,
        'is_active' => true,
    ]);

    $this->consultation = Consultation::query()->create([
        'ticket_code' => 'KS-20261128-TEST',
        'pin_hash' => hash('sha256', '123456'),
        'office_id' => $this->baseOffice->id,
        'original_office_id' => $this->baseOffice->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Uji',
        'requester_email' => 'pemohon.uji@example.test',
        'subject' => 'Pertanyaan dokumen klaim',
        'status' => ConsultationStatus::New,
        'consent_version' => '1.0',
        'consented_at' => now(),
    ]);
});

test('seluruh 9 resource Filament (daftar, buat, ubah/lihat), ManageSettings, dan Dashboard dapat dirender tanpa galat', function (): void {
    $this->actingAs($this->superAdmin);

    $this->get('/admin')->assertSuccessful();

    Livewire::test(ManageSettings::class)->assertSuccessful();
    Livewire::test(ListAuditLogs::class)->assertSuccessful();

    Livewire::test(ListBenefitRules::class)->assertSuccessful();
    Livewire::test(CreateBenefitRule::class)->assertSuccessful();
    Livewire::test(EditBenefitRule::class, ['record' => $this->baseBenefitRule->getRouteKey()])->assertSuccessful();

    Livewire::test(ListCannedResponses::class)->assertSuccessful();
    Livewire::test(CreateCannedResponse::class)->assertSuccessful();
    Livewire::test(EditCannedResponse::class, ['record' => $this->baseCannedResponse->getRouteKey()])->assertSuccessful();

    Livewire::test(ListConsultations::class)->assertSuccessful();
    Livewire::test(ViewConsultation::class, ['record' => $this->consultation->getRouteKey()])->assertSuccessful();

    Livewire::test(ListFaqs::class)->assertSuccessful();
    Livewire::test(CreateFaq::class)->assertSuccessful();
    Livewire::test(EditFaq::class, ['record' => $this->baseFaq->getRouteKey()])->assertSuccessful();

    Livewire::test(ListOffices::class)->assertSuccessful();
    Livewire::test(CreateOffice::class)->assertSuccessful();
    Livewire::test(EditOffice::class, ['record' => $this->baseOffice->getRouteKey()])->assertSuccessful();

    Livewire::test(ListPosts::class)->assertSuccessful();
    Livewire::test(CreatePost::class)->assertSuccessful();
    Livewire::test(EditPost::class, ['record' => $this->basePost->getRouteKey()])->assertSuccessful();

    Livewire::test(ListRegulations::class)->assertSuccessful();
    Livewire::test(CreateRegulation::class)->assertSuccessful();
    Livewire::test(EditRegulation::class, ['record' => $this->baseRegulation->getRouteKey()])->assertSuccessful();

    Livewire::test(ListUsers::class)->assertSuccessful();
    Livewire::test(CreateUser::class)->assertSuccessful();
    Livewire::test(EditUser::class, ['record' => $this->editableUser->getRouteKey()])->assertSuccessful();
});

test('form BUAT dan UBAH Kantor memiliki default hours_source unknown dan menyimpan setiap case valid OfficeType serta OfficeHoursSource lolos CHECK PostgreSQL', function (): void {
    $this->actingAs($this->superAdmin);

    Livewire::test(CreateOffice::class)
        ->assertSchemaStateSet([
            'hours_source' => OfficeHoursSource::Unknown->value,
        ]);

    $types = OfficeType::cases();
    $hoursSources = OfficeHoursSource::cases();

    expect($types)->toHaveCount(4)
        ->and($hoursSources)->toHaveCount(4);

    foreach ($types as $index => $officeType) {
        $hoursSource = $hoursSources[$index];
        $slug = "uji-kantor-{$officeType->value}-{$hoursSource->value}";

        Livewire::test(CreateOffice::class)
            ->fillForm([
                'type' => $officeType->value,
                'name' => "Kantor Uji {$officeType->label()}",
                'slug' => $slug,
                'handles_claims' => true,
                'is_active' => true,
                'address' => 'Jl. Pengujian Enum No. '.($index + 1),
                'city' => 'Palembang',
                'province' => 'Sumatera Selatan',
                'phone' => '0711-00010'.$index,
                'hours_source' => $hoursSource->value,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $saved = Office::query()->where('slug', $slug)->first();
        expect($saved)->not->toBeNull()
            ->and($saved->type)->toBe($officeType)
            ->and($saved->hours_source)->toBe($hoursSource);

        // Uji halaman UBAH untuk memutar ke case enum valid berikutnya dan lolos CHECK DB
        $nextType = $types[($index + 1) % count($types)];
        $nextHoursSource = $hoursSources[($index + 1) % count($hoursSources)];

        Livewire::test(EditOffice::class, ['record' => $saved->getRouteKey()])
            ->fillForm([
                'type' => $nextType->value,
                'hours_source' => $nextHoursSource->value,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $saved->refresh();
        expect($saved->type)->toBe($nextType)
            ->and($saved->hours_source)->toBe($nextHoursSource);
    }
});

test('form BUAT dan UBAH Regulasi memakai label enum yang disetujui dan menyimpan setiap case valid RegulationType serta RegulationStatus lolos CHECK PostgreSQL', function (): void {
    $this->actingAs($this->superAdmin);

    expect(RegulationStatus::options())->toBe([
        'active' => 'Berlaku',
        'superseded' => 'Dicabut atau digantikan',
        'unknown' => 'Belum diketahui',
    ]);

    $types = RegulationType::cases();
    $statuses = RegulationStatus::cases();

    expect($types)->toHaveCount(4)
        ->and($statuses)->toHaveCount(3);

    foreach ($types as $index => $regulationType) {
        $status = $statuses[$index % count($statuses)];
        $code = 'REG-UJI-'.strtoupper($regulationType->value).'-'.$index;

        Livewire::test(CreateRegulation::class)
            ->fillForm([
                'code' => $code,
                'type' => $regulationType->value,
                'title' => "Peraturan Uji {$regulationType->label()}",
                'number' => (string) ($index + 1),
                'year' => 2024,
                'source_url' => 'https://jdih.kemenkeu.go.id/dokumen-uji-'.$index,
                'effective_from' => '2024-01-01',
                'status' => $status->value,
                'needs_verification' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $saved = Regulation::query()->where('code', $code)->first();
        expect($saved)->not->toBeNull()
            ->and($saved->type)->toBe($regulationType)
            ->and($saved->status)->toBe($status);

        // Uji halaman UBAH untuk memutar ke case enum valid berikutnya dan lolos CHECK DB
        $nextType = $types[($index + 1) % count($types)];
        $nextStatus = $statuses[($index + 1) % count($statuses)];

        Livewire::test(EditRegulation::class, ['record' => $saved->getRouteKey()])
            ->fillForm([
                'type' => $nextType->value,
                'status' => $nextStatus->value,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $saved->refresh();
        expect($saved->type)->toBe($nextType)
            ->and($saved->status)->toBe($nextStatus);
    }
});

test('kantor dengan hours_source unknown tidak menampilkan tabel jam operasional maupun badge Buka atau Tutup', function (): void {
    $unknownOffice = Office::query()->create([
        'type' => OfficeType::ServicePost,
        'name' => 'Kantor Pelayanan Sumber Unknown',
        'slug' => 'kantor-pelayanan-sumber-unknown',
        'address' => 'Jl. Pengujian Unknown No. 9',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
        'phone' => '0711-000999',
        'handles_claims' => true,
        'is_active' => true,
        'hours_source' => OfficeHoursSource::Unknown,
        'hours_note' => '08.00 - 16.00 WIB (catatan uji)',
    ]);

    foreach (range(1, 5) as $day) {
        OfficeHour::query()->create([
            'office_id' => $unknownOffice->id,
            'day_of_week' => $day,
            'open_time' => '08:00:00',
            'close_time' => '16:00:00',
            'is_closed' => false,
        ]);
    }

    $mondayWorkHours = Carbon::parse('2026-11-23 10:00:00', 'Asia/Jakarta');
    $status = app(BusinessHours::class)->getStatus($unknownOffice->load('hours'), $mondayWorkHours);

    expect($status['status'])->toBe('unknown');

    $detailResponse = $this->get('/kantor/'.$unknownOffice->slug);
    $detailResponse->assertSuccessful()
        ->assertDontSee('08:00 WIB')
        ->assertDontSee('16:00 WIB')
        ->assertDontSee('Jam Buka')
        ->assertDontSee('Jam Tutup')
        ->assertDontSee('Buka (Tutup pukul')
        ->assertDontSee('Tutup Hari Ini')
        ->assertDontSee('Sedang Tutup');

    $directoryResponse = $this->get('/kantor');
    $directoryResponse->assertSuccessful()
        ->assertSee('Kantor Pelayanan Sumber Unknown')
        ->assertDontSee('08.00 - 16.00 WIB (catatan uji)');
});
