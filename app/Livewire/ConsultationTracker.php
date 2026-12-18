<?php

namespace App\Livewire;

use App\Actions\Consultation\ReplyConsultationAction;
use App\Actions\Consultation\SubmitFeedbackAction;
use App\Models\Consultation;
use App\Models\Setting;
use App\Services\PiiGuard;
use App\Services\PinService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Lacak Status & Percakapan Konsultasi'])]
class ConsultationTracker extends Component
{
    /**
     * Kode tiket (dapat di-prefill dari query URL ?kode=...).
     */
    #[Url(as: 'kode', except: '')]
    public string $ticket_code = '';

    /**
     * PIN rahasia 6 digit yang dimasukkan pengguna.
     */
    public string $pin = '';

    /**
     * Input pesan tanggapan lanjutan pemohon.
     */
    public string $reply_body = '';

    /**
     * Input rating kepuasan layanan (1-5).
     */
    public int $feedback_rating = 5;

    /**
     * Komentar ulasan kepuasan layanan opsional.
     */
    public string $feedback_comment = '';

    /**
     * ID konsultasi yang sedang aktif di sesi pelacakan.
     */
    public ?int $consultation_id = null;

    /**
     * Status penguncian sementara (5x gagal berturut-turut).
     */
    public bool $isLocked = false;

    /**
     * Sisa durasi penguncian sementara dalam detik.
     */
    public int $lockoutSeconds = 0;

    public function mount(PinService $pinService): void
    {
        $this->ticket_code = strtoupper(trim($this->ticket_code));

        // Periksa apakah sudah ada sesi pelacakan aktif yang belum kedaluwarsa (30 menit)
        $sessionConsultationId = session('tracked_consultation_id');
        $sessionExpiresAt = session('tracked_consultation_expires_at');

        if ($sessionConsultationId && $sessionExpiresAt && now()->timestamp < $sessionExpiresAt) {
            $consultation = Consultation::query()->find($sessionConsultationId);
            if ($consultation) {
                // Perpanjang sesi 30 menit
                session(['tracked_consultation_expires_at' => now()->addMinutes(30)->timestamp]);
                $this->consultation_id = $consultation->id;
                $this->ticket_code = $consultation->ticket_code;

                return;
            }
        }

        if ($this->ticket_code !== '' && $pinService->isLockedOut($this->ticket_code, request()->ip())) {
            $this->isLocked = true;
            $this->lockoutSeconds = $pinService->lockoutRemainingSeconds($this->ticket_code, request()->ip());
        }
    }

    /**
     * Verifikasi kode tiket dan PIN pemohon.
     */
    public function verify(PinService $pinService): void
    {
        $this->ticket_code = strtoupper(trim($this->ticket_code));
        $this->pin = trim($this->pin);

        $this->validate([
            'ticket_code' => ['required', 'string', 'min:8', 'max:30'],
            'pin' => ['required', 'string', 'size:6'],
        ], [
            'ticket_code.required' => 'Kode tiket wajib diisi.',
            'pin.required' => 'PIN 6-digit rahasia wajib diisi.',
            'pin.size' => 'PIN harus terdiri dari tepat 6 digit angka.',
        ]);

        $ip = request()->ip();

        // 1. Cek penguncian sementara (Lockout 5x gagal)
        if ($pinService->isLockedOut($this->ticket_code, $ip)) {
            $this->isLocked = true;
            $this->lockoutSeconds = $pinService->lockoutRemainingSeconds($this->ticket_code, $ip);
            $this->addError('verification', $pinService->getLockoutMessage());

            return;
        }

        // 2. Cari tiket berdasarkan kode
        $consultation = Consultation::query()
            ->where('ticket_code', $this->ticket_code)
            ->first();

        // 3. Verifikasi PIN dengan mitigasi anti-enumerasi (Pesan identik untuk kode salah maupun PIN salah)
        if (! $consultation || ! $pinService->verify($consultation, $this->pin)) {
            $attempts = $pinService->recordFailedAttempt($this->ticket_code, $ip);

            if ($attempts >= (int) config('portal.consultation.pin_max_attempts_per_ip', PinService::MAX_ATTEMPTS)) {
                $this->isLocked = true;
                $this->lockoutSeconds = $pinService->lockoutRemainingSeconds($this->ticket_code, $ip);
                $this->addError('verification', $pinService->getLockoutMessage());
            } else {
                $this->isLocked = false;
                $this->lockoutSeconds = 0;
                $this->addError('verification', $pinService->getGenericMismatchMessage());
            }

            return;
        }

        // 4. Verifikasi Berhasil: Bersihkan catatan percobaan gagal
        $pinService->clearAttempts($this->ticket_code, $ip);
        $this->isLocked = false;
        $this->lockoutSeconds = 0;

        // Simpan otorisasi di sesi selama 30 menit
        session([
            'tracked_consultation_id' => $consultation->id,
            'tracked_consultation_expires_at' => now()->addMinutes(30)->timestamp,
        ]);

        $this->consultation_id = $consultation->id;
        $this->pin = ''; // Kosongkan input PIN dari memori komponen
        $this->resetErrorBag();
    }

    /**
     * Keluar dari sesi pelacakan tiket aktif.
     */
    public function logout(): void
    {
        session()->forget(['tracked_consultation_id', 'tracked_consultation_expires_at']);
        $this->consultation_id = null;
        $this->pin = '';
        $this->reply_body = '';
    }

    /**
     * Pemohon mengirimkan pesan tanggapan lanjutan.
     */
    public function sendReply(ReplyConsultationAction $replyAction, PiiGuard $piiGuard): void
    {
        $consultation = $this->getActiveConsultation();
        if (! $consultation) {
            $this->logout();

            return;
        }

        $this->validate([
            'reply_body' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'reply_body.required' => 'Pesan tanggapan tidak boleh kosong.',
            'reply_body.min' => 'Pesan tanggapan minimal 5 karakter.',
        ]);

        // Cegah pengiriman identitas sensitif (NIK / nomor rekening) pada tanggapan
        if ($piiGuard->containsSensitiveIdentifier($this->reply_body)) {
            $this->addError('reply_body', $piiGuard->getRejectionMessage());

            return;
        }

        $replyAction->execute($consultation, $this->reply_body, 'requester');

        $this->reply_body = '';
        session()->flash('reply_success', 'Tanggapan Anda berhasil terkirim ke petugas kantor.');
    }

    /**
     * Pemohon mengirimkan penilaian kepuasan layanan.
     */
    public function submitRating(SubmitFeedbackAction $feedbackAction, PiiGuard $piiGuard): void
    {
        $consultation = $this->getActiveConsultation();
        if (! $consultation) {
            $this->logout();

            return;
        }

        $this->validate([
            'feedback_rating' => ['required', 'integer', 'between:1,5'],
            'feedback_comment' => ['nullable', 'string', 'max:500'],
        ]);

        if ($piiGuard->containsSensitiveIdentifier($this->feedback_comment)) {
            $this->addError('feedback_comment', $piiGuard->getRejectionMessage());

            return;
        }

        $feedbackAction->execute($consultation, $this->feedback_rating, $this->feedback_comment);

        $this->feedback_comment = '';
        session()->flash('feedback_success', 'Terima kasih, penilaian kepuasan Anda telah berhasil kami catat.');
    }

    protected function getActiveConsultation(): ?Consultation
    {
        if (! $this->consultation_id) {
            return null;
        }

        $sessionExpiresAt = session('tracked_consultation_expires_at');
        if (! $sessionExpiresAt || now()->timestamp >= $sessionExpiresAt) {
            return null;
        }

        return Consultation::query()
            ->with(['office', 'feedback'])
            ->find($this->consultation_id);
    }

    public function render(): View
    {
        $consultation = $this->getActiveConsultation();

        $messages = collect();
        $statusHistories = collect();

        if ($consultation) {
            // ATURAN MUTLAK AC-C3.1: HANYA ambil pesan publik (is_internal = false)
            // Catatan internal petugas dilarang keras dibaca atau dimuat ke view pemohon
            $messages = $consultation->messages()
                ->where('is_internal', false)
                ->chronological()
                ->get();

            $statusHistories = $consultation->statusHistories()
                ->latestChronological()
                ->get();
        }

        return view('livewire.consultation-tracker', [
            'consultation' => $consultation,
            'messages' => $messages,
            'statusHistories' => $statusHistories,
            'officialCallCenter' => Setting::getFooterOfficialChannels()['official_call_center']['value'],
        ]);
    }
}
