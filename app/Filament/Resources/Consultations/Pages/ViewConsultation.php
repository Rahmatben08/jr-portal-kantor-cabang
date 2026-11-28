<?php

namespace App\Filament\Resources\Consultations\Pages;

use App\Actions\Consultation\AddInternalNoteAction;
use App\Actions\Consultation\AssignConsultationAction;
use App\Actions\Consultation\CloseConsultationAction;
use App\Actions\Consultation\EscalateConsultationAction;
use App\Actions\Consultation\ReplyConsultationAction;
use App\Enums\ConsultationStatus;
use App\Filament\Resources\Consultations\ConsultationResource;
use App\Models\AuditLog;
use App\Models\CannedResponse;
use App\Models\Consultation;
use App\Models\Office;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;

class ViewConsultation extends ViewRecord
{
    protected static string $resource = ConsultationResource::class;

    protected string $view = 'filament.resources.consultations.pages.view-consultation';

    protected function consultation(): Consultation
    {
        $record = $this->getRecord();
        if (! $record instanceof Consultation) {
            throw new \LogicException('Record halaman detail konsultasi bukan instance Consultation.');
        }

        return $record;
    }

    public function mount(int|string $record): void
    {
        parent::mount($record);

        $consultation = $this->consultation();

        // Pemeriksaan otorisasi ketat (AC-C5.3)
        abort_unless(auth()->user()?->can('view', $consultation), 403);

        // Catat jejak audit pembukaan detail tiket (AC-E3.1) tanpa data pribadi
        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => 'consultation.viewed',
            'subject_type' => Consultation::class,
            'subject_id' => $consultation->id,
            'changes' => null,
            'ip_hash' => request()?->ip() ? hash('sha256', request()->ip()) : null,
            'created_at' => Carbon::now('Asia/Jakarta'),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('assign_to_me')
                ->label('Ambil Tiket Ini')
                ->icon(Heroicon::OutlinedUserPlus)
                ->color('primary')
                ->visible(fn (): bool => ! $this->consultation()->isClosed() && $this->consultation()->assigned_to !== auth()->id())
                ->action(function (): void {
                    app(AssignConsultationAction::class)->execute($this->consultation(), auth()->user());
                    $this->consultation()->refresh();

                    Notification::make()
                        ->title('Tiket berhasil ditugaskan kepada Anda.')
                        ->success()
                        ->send();
                }),

            Action::make('reply')
                ->label('Kirim Balasan Publik')
                ->icon(Heroicon::OutlinedChatBubbleLeftEllipsis)
                ->color('success')
                ->visible(fn (): bool => ! $this->consultation()->isClosed())
                ->modalHeading('Kirim Tanggapan Resmi ke Penanya')
                ->modalDescription('Balasan ini akan dapat dibaca langsung oleh penanya di portal publik melalui fitur lacak tiket.')
                ->form([
                    Select::make('canned_response_id')
                        ->label('Gunakan Templat Balasan Siap Pakai (Opsional)')
                        ->options(function () {
                            $user = auth()->user();
                            return CannedResponse::query()
                                ->where(function ($q) use ($user) {
                                    $q->whereNull('office_id');
                                    if ($user?->office_id) {
                                        $q->orWhere('office_id', $user->office_id);
                                    }
                                })
                                ->pluck('title', 'id');
                        })
                        ->live()
                        ->afterStateUpdated(function ($state, $set) {
                            if ($state) {
                                $canned = CannedResponse::find($state);
                                if ($canned) {
                                    $set('body', $canned->body);
                                }
                            }
                        }),

                    Textarea::make('body')
                        ->label('Isi Tanggapan')
                        ->placeholder('Tuliskan rincian penjelasan santunan secara jelas, sopan, dan transparan...')
                        ->required()
                        ->rows(6),

                    Select::make('status')
                        ->label('Status Tiket Setelah Dibalas')
                        ->options([
                            ConsultationStatus::Answered->value => 'Telah Dijawab (Pertanyaan selesai dijelaskan)',
                            ConsultationStatus::WaitingRequester->value => 'Menunggu Penanya (Perlu kelengkapan informasi dari penanya)',
                        ])
                        ->default(ConsultationStatus::Answered->value)
                        ->required(),
                ])
                ->action(function (array $data): void {
                    app(ReplyConsultationAction::class)->execute(
                        $this->consultation(),
                        $data['body'],
                        'officer',
                        auth()->user(),
                        $data['status']
                    );

                    $this->consultation()->refresh();

                    Notification::make()
                        ->title('Tanggapan berhasil dikirim dan email notifikasi telah diteruskan ke penanya.')
                        ->success()
                        ->send();
                }),

            Action::make('add_internal_note')
                ->label('Catatan Internal')
                ->icon(Heroicon::OutlinedLockClosed)
                ->color('warning')
                ->visible(fn (): bool => ! $this->consultation()->isClosed())
                ->modalHeading('Tambah Catatan Internal Petugas (Hanya Staf)')
                ->modalDescription('Catatan ini bersifat rahasia kedinasan dan TIDAK AKAN PERNAH ditampilkan kepada penanya di portal publik.')
                ->form([
                    Textarea::make('body')
                        ->label('Isi Catatan Koordinasi')
                        ->placeholder('Contoh: Sudah koordinasi dengan RS Bhayangkara perihal resume medis...')
                        ->required()
                        ->rows(4),
                ])
                ->action(function (array $data): void {
                    app(AddInternalNoteAction::class)->execute(
                        $this->consultation(),
                        $data['body'],
                        auth()->user()
                    );

                    $this->consultation()->refresh();

                    Notification::make()
                        ->title('Catatan internal staf berhasil disimpan.')
                        ->success()
                        ->send();
                }),

            Action::make('escalate')
                ->label('Eskalasi Kantor')
                ->icon(Heroicon::OutlinedArrowRightCircle)
                ->color('gray')
                ->visible(fn (): bool => ! $this->consultation()->isClosed())
                ->modalHeading('Eskalasi / Alihkan Tiket ke Kantor Lain (FR-C6)')
                ->modalDescription('Tiket akan dialihkan ke kantor tujuan. Staf kantor saat ini akan kehilangan hak akses terhadap tiket ini.')
                ->form([
                    Select::make('to_office_id')
                        ->label('Kantor Cabang / Perwakilan Tujuan')
                        ->options(function () {
                            return Office::query()
                                ->where('id', '!=', $this->consultation()->office_id)
                                ->where('is_active', true)
                                ->pluck('name', 'id');
                        })
                        ->searchable()
                        ->required(),

                    Textarea::make('note')
                        ->label('Alasan Pengalihan / Eskalasi (Wajib Diisi)')
                        ->placeholder('Contoh: TKP kecelakaan dan domisili ahli waris berada di bawah yurisdiksi kantor tujuan...')
                        ->required()
                        ->rows(3),
                ])
                ->action(function (array $data): void {
                    $toOffice = Office::findOrFail($data['to_office_id']);

                    app(EscalateConsultationAction::class)->execute(
                        $this->consultation(),
                        (int) $data['to_office_id'],
                        $data['note'],
                        auth()->user()
                    );

                    Notification::make()
                        ->title("Tiket berhasil dialihkan ke {$toOffice->name}.")
                        ->success()
                        ->send();

                    $this->redirect(ConsultationResource::getUrl('index'));
                }),

            Action::make('close_ticket')
                ->label('Tutup Tiket')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->color('danger')
                ->visible(fn (): bool => ! $this->consultation()->isClosed())
                ->modalHeading('Tutup Konsultasi')
                ->modalDescription('Setelah ditutup, tiket ini tidak dapat dibalas lagi oleh penanya.')
                ->form([
                    Textarea::make('note')
                        ->label('Catatan Penutupan Konsultasi')
                        ->placeholder('Contoh: Seluruh pertanyaan telah terjawab lengkap dan pemohon diarahkan ke kantor terdekat.')
                        ->required()
                        ->rows(3),
                ])
                ->action(function (array $data): void {
                    app(CloseConsultationAction::class)->execute(
                        $this->consultation(),
                        auth()->user(),
                        $data['note']
                    );

                    $this->consultation()->refresh();

                    Notification::make()
                        ->title('Tiket konsultasi telah resmi ditutup.')
                        ->success()
                        ->send();
                }),

            Action::make('anonymize')
                ->label('Anonimkan Tiket (UU PDP)')
                ->icon(Heroicon::OutlinedShieldExclamation)
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Anonimisasi Data Pribadi Segera (FR-C10)')
                ->modalDescription('Tindakan ini akan menghapus seluruh data pribadi pemohon (nama, kontak, subjek, dan riwayat pesan) secara permanen sesuai amanat UU No. 27/2022. Data agregat statistik akan tetap dipertahankan. Tindakan ini tidak dapat dibatalkan.')
                ->modalSubmitActionLabel('Ya, Hapus Data Pribadi Sekarang')
                ->visible(fn (): bool => auth()->user()?->isSuperAdmin() && $this->consultation()->anonymized_at === null)
                ->action(function (): void {
                    Artisan::call('consultations:anonymize-one', [
                        'code' => $this->consultation()->ticket_code,
                    ]);

                    $this->consultation()->refresh();

                    Notification::make()
                        ->title('Seluruh data pribadi pada tiket berhasil dianonimkan sesuai UU PDP.')
                        ->success()
                        ->send();
                }),
        ];
    }
}
