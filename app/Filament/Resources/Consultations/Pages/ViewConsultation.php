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
use App\Models\Setting;
use App\Services\SlaService;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;

class ViewConsultation extends ViewRecord
{
    protected static string $resource = ConsultationResource::class;

    protected string $view = 'filament.resources.consultations.pages.view-consultation';

    public string $replyBody = '';

    public string $replyStatus = ConsultationStatus::Answered->value;

    public ?string $selectedCannedResponseId = null;

    public function getTitle(): string|Htmlable
    {
        return 'Tiket #'.$this->consultation()->ticket_code;
    }

    public function getHeading(): string|Htmlable
    {
        return '';
    }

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
            'ip_hash' => AuditLog::hashCurrentRequestIp(),
            'created_at' => now(),
        ]);
    }

    public function updatedSelectedCannedResponseId(?string $value): void
    {
        if (blank($value)) {
            return;
        }

        $user = auth()->user();
        $canned = CannedResponse::query()
            ->whereKey((int) $value)
            ->where(function ($query) use ($user): void {
                $query->whereNull('office_id');
                if ($user?->office_id) {
                    $query->orWhere('office_id', $user->office_id);
                }
            })
            ->first();

        if ($canned instanceof CannedResponse) {
            $this->replyBody = $canned->body;
        }
    }

    public function sendInlineReply(): void
    {
        $consultation = $this->consultation();
        abort_unless(auth()->user()?->can('update', $consultation), 403);

        if ($consultation->isClosed()) {
            return;
        }

        $this->validate([
            'replyBody' => ['required', 'string', 'min:3'],
            'replyStatus' => ['required', 'in:'.ConsultationStatus::Answered->value.','.ConsultationStatus::WaitingRequester->value],
        ], [
            'replyBody.required' => 'Isi balasan wajib ditulis sebelum dikirim.',
            'replyBody.min' => 'Isi balasan minimal 3 karakter.',
        ]);

        app(ReplyConsultationAction::class)->execute(
            $consultation,
            trim($this->replyBody),
            'officer',
            auth()->user(),
            $this->replyStatus,
        );

        $this->replyBody = '';
        $this->selectedCannedResponseId = null;
        $consultation->refresh();

        Notification::make()
            ->title('Tanggapan berhasil dikirim dan email notifikasi telah diteruskan ke penanya.')
            ->success()
            ->send();
    }

    public function saveInlineInternalNote(): void
    {
        $consultation = $this->consultation();
        abort_unless(auth()->user()?->can('update', $consultation), 403);

        if ($consultation->isClosed()) {
            return;
        }

        $this->validate([
            'replyBody' => ['required', 'string', 'min:3'],
        ], [
            'replyBody.required' => 'Isi catatan internal wajib ditulis sebelum disimpan.',
            'replyBody.min' => 'Isi catatan internal minimal 3 karakter.',
        ]);

        app(AddInternalNoteAction::class)->execute(
            $consultation,
            trim($this->replyBody),
            auth()->user(),
        );

        $this->replyBody = '';
        $this->selectedCannedResponseId = null;
        $consultation->refresh();

        Notification::make()
            ->title('Catatan internal staf berhasil disimpan.')
            ->success()
            ->send();
    }

    /**
     * @return Collection<int, CannedResponse>
     */
    public function getAvailableCannedResponses(): Collection
    {
        $user = auth()->user();

        return CannedResponse::query()
            ->where(function ($query) use ($user): void {
                $query->whereNull('office_id');
                if ($user?->office_id) {
                    $query->orWhere('office_id', $user->office_id);
                }
            })
            ->orderBy('title')
            ->get();
    }

    /**
     * @return array{state: string, is_breached: bool, label: string, color: string}
     */
    public function getSlaSummary(): array
    {
        $eval = app(SlaService::class)->evaluateFirstResponseSla($this->consultation());

        return [
            'state' => $eval['state'],
            'is_breached' => $eval['is_breached'],
            'label' => $eval['label'],
            'color' => $eval['color'],
        ];
    }

    public function getAnonymizationMonths(): int
    {
        return max(1, (int) Setting::getValue('anonymize_after_months', 12));
    }

    public static function maskPhone(?string $phone): string
    {
        if (blank($phone)) {
            return '—';
        }

        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($digits) < 6) {
            return str_repeat('*', max(4, strlen($digits))).' (disamarkan)';
        }

        $prefix = substr($digits, 0, 4);
        $suffix = substr($digits, -4);

        return "{$prefix}-****-{$suffix} (disamarkan)";
    }

    public static function maskEmail(?string $email): string
    {
        if (blank($email)) {
            return '—';
        }

        $parts = explode('@', trim($email), 2);
        if (count($parts) !== 2) {
            return '*** (disamarkan)';
        }

        $local = $parts[0];
        $domain = $parts[1];
        $visible = mb_substr($local, 0, 1);

        return "{$visible}***@{$domain} (disamarkan)";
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
                        ->options(fn () => $this->getAvailableCannedResponses()->pluck('title', 'id'))
                        ->live()
                        ->afterStateUpdated(function ($state, $set): void {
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
                ->label('Alihkan ke cabang lain')
                ->icon(Heroicon::OutlinedArrowRightCircle)
                ->color('gray')
                ->visible(fn (): bool => ! $this->consultation()->isClosed())
                ->modalWidth(Width::Medium)
                ->modalHeading('Alihkan ke cabang lain?')
                ->modalDescription('Tiket akan ditangani cabang tujuan. Setelah dialihkan, cabang Anda tidak lagi memiliki akses penanganan tiket ini.')
                ->modalCancelActionLabel('Batal')
                ->modalSubmitActionLabel('Ya, alihkan tiket')
                ->modalSubmitAction(fn (Action $action): Action => $action->color('primary'))
                ->form([
                    Select::make('to_office_id')
                        ->label('Cabang tujuan')
                        ->options(function () {
                            return Office::query()
                                ->where('id', '!=', $this->consultation()->office_id)
                                ->where('is_active', true)
                                ->pluck('name', 'id');
                        })
                        ->searchable()
                        ->required(),

                    Textarea::make('note')
                        ->label('Alasan pengalihan')
                        ->placeholder('Tuliskan alasan pengalihan ke cabang tujuan...')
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
                ->label('Tandai tiket selesai')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->color('success')
                ->visible(fn (): bool => ! $this->consultation()->isClosed())
                ->modalWidth(Width::Medium)
                ->modalHeading('Tiket sudah selesai?')
                ->modalDescription('Periksa kembali bahwa kebutuhan pemohon sudah ditangani. Setelah tiket ditutup, percakapan berakhir dan pemohon akan menerima notifikasi penyelesaian.')
                ->modalCancelActionLabel('Batal')
                ->modalSubmitActionLabel('Ya, tutup tiket')
                ->modalSubmitAction(fn (Action $action): Action => $action->color('primary'))
                ->form([
                    Textarea::make('note')
                        ->label('Catatan penyelesaian')
                        ->placeholder('Tuliskan catatan penyelesaian konsultasi...')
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
                ->label('Anonimkan data pemohon')
                ->icon(Heroicon::OutlinedShieldExclamation)
                ->color('danger')
                ->modalWidth(Width::Medium)
                ->modalHeading('Anonimkan data pemohon?')
                ->modalDescription('Nama, nomor kontak, dan email pemohon akan dihapus permanen dari basis data. Tindakan ini tidak dapat dibatalkan dan data tidak dapat dipulihkan.')
                ->modalCancelActionLabel('Batal')
                ->modalSubmitActionLabel('Anonimkan permanen')
                ->modalSubmitAction(fn (Action $action): Action => $action->color('danger'))
                ->form([
                    Checkbox::make('confirm_anonymize')
                        ->label('Saya memahami konsekuensi hukum dan bahwa data tidak dapat dipulihkan.')
                        ->accepted()
                        ->required(),
                ])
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
