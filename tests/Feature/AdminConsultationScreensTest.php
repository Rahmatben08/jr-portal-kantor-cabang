<?php

use App\Actions\Consultation\AddInternalNoteAction;
use App\Actions\Consultation\CloseConsultationAction;
use App\Actions\Consultation\CreateConsultationAction;
use App\Actions\Consultation\ReplyConsultationAction;
use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\OfficeType;
use App\Enums\UserRole;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Consultations\Pages\ViewConsultation;
use App\Models\Office;
use App\Models\Setting;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Setting::query()->updateOrCreate(['key' => 'sla_first_response_days'], ['value' => 1]);
    Setting::query()->updateOrCreate(['key' => 'anonymize_after_months'], ['value' => 12]);

    $this->officeA = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Simulasi Palembang',
        'slug' => 'kantor-cabang-simulasi-palembang',
        'address' => 'Jl. Simulasi No. 1, Palembang',
        'city' => 'Kota Palembang',
        'province' => 'Sumatera Selatan',
        'is_active' => true,
    ]);

    $this->officeB = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Simulasi Lahat',
        'slug' => 'kantor-cabang-simulasi-lahat',
        'address' => 'Jl. Simulasi No. 2, Lahat',
        'city' => 'Kabupaten Lahat',
        'province' => 'Sumatera Selatan',
        'is_active' => true,
    ]);

    $this->superAdmin = User::factory()->create([
        'name' => 'Admin Pusat Simulasi',
        'email' => 'admin.pusat.b21@simulasi.test',
        'role' => UserRole::SuperAdmin,
        'office_id' => null,
        'is_active' => true,
    ]);
    $this->superAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->branchAdmin = User::factory()->create([
        'name' => 'Admin Kantor Simulasi',
        'email' => 'admin.kantor.b21@simulasi.test',
        'role' => UserRole::BranchAdmin,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);
    $this->branchAdmin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $this->officer = User::factory()->create([
        'name' => 'Petugas Layanan Simulasi',
        'email' => 'petugas.b21@simulasi.test',
        'role' => UserRole::Officer,
        'office_id' => $this->officeA->id,
        'is_active' => true,
    ]);
});

test('layar 13 Kotak Masuk menampilkan 4 kartu ringkasan dan tabel bebas PII sesuai Figma 69:71', function (): void {
    [$ticket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Fiktif B21',
        'requester_email' => 'fiktif.b21@simulasi.test',
        'requester_phone' => '081200004321',
        'subject' => 'Subjek Fiktif Rahasia B21',
        'body' => 'Pesan fiktif untuk verifikasi kotak masuk.',
    ]);

    $this->actingAs($this->branchAdmin);

    $html = (string) $this->get('/admin/consultations')
        ->assertOk()
        ->getContent();

    expect($html)
        ->toContain('Kotak Masuk Pertanyaan &amp; Konsultasi Santunan')
        ->toContain('Tiket baru hari ini')
        ->toContain('Sedang ditangani')
        ->toContain('Mendekati batas SLA')
        ->toContain('Selesai minggu ini')
        ->toContain('Ekspor Laporan (CSV)')
        ->toContain($ticket->ticket_code)
        ->toContain('Lihat detail')
        ->not->toContain('Pemohon Fiktif B21')
        ->not->toContain('Subjek Fiktif Rahasia B21');
});

test('layar 14 Detail Tiket aktif menyamarkan kontak, mendukung balasan dan catatan internal inline sesuai Figma 70:2', function (): void {
    [$ticket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Fiktif Aktif',
        'requester_email' => 'pemohon.aktif@simulasi.test',
        'requester_phone' => '081211114321',
        'subject' => 'Klarifikasi Kuitansi Fiktif',
        'body' => 'Mohon penjelasan persyaratan kuitansi perawatan.',
    ]);

    app(AddInternalNoteAction::class)->execute($ticket, 'Catatan koordinasi internal fiktif.', $this->officer);
    app(ReplyConsultationAction::class)->execute($ticket, 'Tanggapan resmi petugas fiktif.', 'officer', $this->officer, ConsultationStatus::InProgress->value);

    $this->actingAs($this->officer);

    $component = Livewire::test(ViewConsultation::class, ['record' => $ticket->getRouteKey()])
        ->assertSuccessful()
        ->assertSee('Kembali ke kotak masuk')
        ->assertSee('Klarifikasi Kuitansi Fiktif')
        ->assertSee('Informasi pemohon (Privasi UU PDP)')
        ->assertSee('0812-****-4321 (disamarkan)')
        ->assertSee('p***@simulasi.test (disamarkan)')
        ->assertSee('Catatan internal · Hanya staf')
        ->assertSee('Tulis balasan atau catatan internal')
        ->assertSee('Kirim balasan ke pemohon')
        ->assertSee('Simpan catatan internal')
        ->assertSee('Tandai tiket selesai');

    // Uji aksi inline balasan & catatan internal
    $component
        ->set('replyBody', 'Catatan internal tambahan melalui form inline.')
        ->call('saveInlineInternalNote')
        ->assertHasNoErrors();

    expect($ticket->messages()->where('is_internal', true)->count())->toBe(2);

    $component
        ->set('replyBody', 'Balasan publik resmi melalui form inline.')
        ->set('replyStatus', ConsultationStatus::Answered->value)
        ->call('sendInlineReply')
        ->assertHasNoErrors();

    $ticket->refresh();
    expect($ticket->status)->toBe(ConsultationStatus::Answered);
});

test('layar 14b Detail Tiket Ditutup menampilkan arsip terkunci tanpa form balasan sesuai Figma 142:78', function (): void {
    [$ticket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Pemohon Fiktif Ditutup',
        'requester_email' => 'ditutup@simulasi.test',
        'subject' => 'Tiket Fiktif Selesai',
        'body' => 'Pertanyaan fiktif sebelum ditutup.',
    ]);

    app(CloseConsultationAction::class)->execute($ticket, $this->officer, 'Pemohon telah menerima penjelasan berkas.');

    $this->actingAs($this->officer);

    Livewire::test(ViewConsultation::class, ['record' => $ticket->getRouteKey()])
        ->assertSuccessful()
        ->assertSee('Tiket konsultasi #'.$ticket->ticket_code)
        ->assertSee('Konsultasi Anda sudah selesai')
        ->assertSee('Riwayat percakapan · Arsip terkunci')
        ->assertSee('Masih ada yang ingin ditanyakan?')
        ->assertDontSee('Kirim balasan ke pemohon');
});

test('layar 14c Detail Tiket Dianonimkan memisahkan lencana Ditutup dan pita retensi sesuai Figma 142:140', function (): void {
    [$ticket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Pemohon Akan Anonim',
        'requester_email' => 'anonim@simulasi.test',
        'requester_phone' => '081233334444',
        'subject' => 'Subjek Akan Anonim',
        'body' => 'Pesan akan dianonimkan.',
    ]);

    app(CloseConsultationAction::class)->execute($ticket, $this->superAdmin, 'Selesai untuk arsip retensi.');
    $ticket->update([
        'requester_name' => '[DIANONIMKAN]',
        'requester_email' => null,
        'requester_phone' => null,
        'subject' => '[DIANONIMKAN]',
        'anonymized_at' => now(),
    ]);

    $this->actingAs($this->superAdmin);

    Livewire::test(ViewConsultation::class, ['record' => $ticket->getRouteKey()])
        ->assertSuccessful()
        ->assertSee('Tiket konsultasi #'.$ticket->ticket_code)
        ->assertSee('Ditutup')
        ->assertSee('Keterangan retensi: Data pribadi pemohon pada tiket yang telah ditutup ini sudah dianonimkan (retensi 12 bulan selesai).')
        ->assertSee('Masa penyimpanan 12 bulan telah berakhir')
        ->assertSee('Dihapus untuk melindungi privasi')
        ->assertSee('Pertanyaan telah dibersihkan dari data pribadi untuk arsip statistik pelayanan publik.')
        ->assertDontSee('Pemohon Akan Anonim')
        ->assertDontSee('anonim@simulasi.test');

    // Jika super_admin mengubah masa retensi menjadi 24 bulan di ManageSettings, halaman detail tiket dan /privasi wajib mengikuti 24 bulan
    Livewire::test(ManageSettings::class)
        ->set('anonymize_after_months', 24)
        ->call('save')
        ->assertHasNoErrors();

    Livewire::test(ViewConsultation::class, ['record' => $ticket->getRouteKey()])
        ->assertSuccessful()
        ->assertSee('Keterangan retensi: Data pribadi pemohon pada tiket yang telah ditutup ini sudah dianonimkan (retensi 24 bulan selesai).')
        ->assertSee('Masa penyimpanan 24 bulan telah berakhir')
        ->assertDontSee('retensi 12 bulan selesai');

    $this->get('/privasi')
        ->assertOk()
        ->assertSee('Disimpan maksimal 24 bulan')
        ->assertSee('disimpan maksimal 24 bulan setelah tiket ditutup')
        ->assertDontSee('12 bulan');
});

test('layar 14d Dialog Konfirmasi eskalasi, tutup tiket, dan anonimisasi wajib centang sesuai Figma 142:209', function (): void {
    [$ticket] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => 'Pemohon Fiktif Modal',
        'requester_email' => 'modal@simulasi.test',
        'subject' => 'Uji Dialog Konfirmasi 14d',
        'body' => 'Pesan fiktif untuk uji 3 dialog konfirmasi.',
    ]);

    $this->actingAs($this->superAdmin);

    // 1. Anonimisasi wajib mencentang checkbox persetujuan konsekuensi hukum
    Livewire::test(ViewConsultation::class, ['record' => $ticket->getRouteKey()])
        ->callAction('anonymize', data: [
            'confirm_anonymize' => false,
        ])
        ->assertHasActionErrors(['confirm_anonymize']);

    $ticket->refresh();
    expect($ticket->anonymized_at)->toBeNull();

    // 2. Tutup tiket lewat modal 14d berhasil
    Livewire::test(ViewConsultation::class, ['record' => $ticket->getRouteKey()])
        ->callAction('close_ticket', data: [
            'note' => 'Kebutuhan pemohon telah ditangani lengkap.',
        ])
        ->assertHasNoActionErrors();

    $ticket->refresh();
    expect($ticket->isClosed())->toBeTrue();

    // 3. Anonimisasi dengan centang persetujuan berhasil
    Livewire::test(ViewConsultation::class, ['record' => $ticket->getRouteKey()])
        ->callAction('anonymize', data: [
            'confirm_anonymize' => true,
        ])
        ->assertHasNoActionErrors();

    $ticket->refresh();
    expect($ticket->anonymized_at)->not->toBeNull();

    // 4. Eskalasi tiket aktif lewat modal 14d memindahkan kantor & mencabut akses kantor asal
    [$ticketEscalate] = app(CreateConsultationAction::class)->execute([
        'office_id' => $this->officeA->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Pemohon Fiktif Eskalasi',
        'requester_email' => 'eskalasi@simulasi.test',
        'subject' => 'Uji Eskalasi 14d',
        'body' => 'TKP berada di wilayah Lahat.',
    ]);

    Livewire::test(ViewConsultation::class, ['record' => $ticketEscalate->getRouteKey()])
        ->callAction('escalate', data: [
            'to_office_id' => $this->officeB->id,
            'note' => 'TKP kecelakaan berada di wilayah hukum Lahat.',
        ])
        ->assertHasNoActionErrors();

    $ticketEscalate->refresh();
    expect($ticketEscalate->office_id)->toBe($this->officeB->id);
});
