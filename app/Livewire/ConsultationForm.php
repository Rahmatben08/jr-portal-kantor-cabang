<?php

namespace App\Livewire;

use App\Actions\Consultation\CreateConsultationAction;
use App\Enums\ConsultationTopic;
use App\Models\Office;
use App\Services\PiiGuard;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Kirim Pertanyaan Konsultasi Santunan'])]
class ConsultationForm extends Component
{
    #[Url(except: null)]
    public ?int $office_id = null;

    #[Url(except: null)]
    public ?string $kantor = null;

    public string $topic = 'documents';

    public string $subject = '';

    public string $body = '';

    public string $requester_name = '';

    public string $requester_email = '';

    public string $requester_phone = '';

    public ?string $accident_date = null;

    public bool $consent = false;

    /**
     * Kolom perangkap bot (honeypot). Wajib kosong.
     */
    public string $honeypot = '';

    public function mount(): void
    {
        // Prefill kantor dari slug query parameter
        if ($this->kantor && ! $this->office_id) {
            $matchedOffice = Office::query()
                ->where('slug', $this->kantor)
                ->where('is_active', true)
                ->first();

            if ($matchedOffice) {
                $this->office_id = $matchedOffice->id;
            }
        }
    }

    protected function rules(): array
    {
        return [
            'office_id' => ['required', 'exists:offices,id'],
            'topic' => ['required', 'string', 'in:documents,deadline,procedure,office_info,status_followup,other'],
            'subject' => ['required', 'string', 'min:5', 'max:200'],
            'body' => ['required', 'string', 'min:15', 'max:2000'],
            'requester_name' => ['required', 'string', 'min:3', 'max:100'],
            'requester_email' => ['nullable', 'email', 'max:150'],
            'requester_phone' => ['nullable', 'string', 'min:8', 'max:25'],
            'accident_date' => ['nullable', 'date', 'before_or_equal:'.now('Asia/Jakarta')->toDateString()],
            'consent' => ['accepted'],
        ];
    }

    protected function messages(): array
    {
        return [
            'office_id.required' => 'Silakan pilih kantor cabang tujuan konsultasi.',
            'office_id.exists' => 'Kantor yang dipilih tidak valid atau sedang tidak beroperasi.',
            'topic.required' => 'Silakan pilih topik pertanyaan konsultasi.',
            'subject.required' => 'Subjek pertanyaan wajib diisi.',
            'subject.min' => 'Subjek pertanyaan minimal 5 karakter.',
            'body.required' => 'Rincian pertanyaan konsultasi wajib diisi.',
            'body.min' => 'Rincian pertanyaan minimal 15 karakter agar petugas dapat memahami kronologi.',
            'requester_name.required' => 'Nama pemohon wajib diisi.',
            'requester_name.min' => 'Nama pemohon minimal 3 karakter.',
            'requester_email.email' => 'Format alamat email tidak valid.',
            'accident_date.before_or_equal' => 'Tanggal kejadian kecelakaan tidak boleh melewati hari ini.',
            'consent.accepted' => 'Anda wajib menyetujui pemrosesan data pribadi sesuai Kebijakan Privasi.',
        ];
    }

    public function submit(CreateConsultationAction $createAction, PiiGuard $piiGuard)
    {
        // 1. Pemeriksaan Honeypot Bot
        if (! empty($this->honeypot)) {
            // Deteksi bot: Beri jeda dan respons sukses palsu tanpa simpan
            return redirect()->route('public.home');
        }

        // 2. Pembatasan Laju Akses (Throttle / Rate Limiting per IP dari config/portal.php)
        $maxAttempts = (int) config('portal.consultation.submit_rate_limit_max_attempts', 5);
        $decaySeconds = (int) config('portal.consultation.submit_rate_limit_decay_seconds', 3600);
        $rateLimitKey = 'consultation_submit:'.request()->ip();

        if (RateLimiter::tooManyAttempts($rateLimitKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            $this->addError('rate_limit', "Terlalu banyak pengajuan dari perangkat Anda. Silakan tunggu {$seconds} detik sebelum mencoba kembali.");

            return;
        }

        $this->validate();

        // 3. Validasi Minimisasi Data UU PDP: Wajib minimal satu kontak balasan
        $cleanEmail = trim($this->requester_email);
        $cleanPhone = trim($this->requester_phone);

        if (empty($cleanEmail) && empty($cleanPhone)) {
            $this->addError('contact', 'Silakan isi minimal satu kontak balasan (alamat email atau nomor telepon/WA).');

            return;
        }

        // 4. Peringatan Proaktif: Tolak NIK 16 digit (ternormalisasi) dan nomor rekening berpenanda
        $hasSensitivePii = false;
        foreach (['requester_name' => $this->requester_name, 'subject' => $this->subject, 'body' => $this->body] as $field => $value) {
            if ($piiGuard->containsSensitiveIdentifier($value)) {
                $this->addError($field, $piiGuard->getRejectionMessage());
                $hasSensitivePii = true;
            }
        }

        if ($hasSensitivePii) {
            return;
        }

        // 5. Eksekusi Pembuatan Tiket
        [$consultation, $plainPin] = $createAction->execute([
            'office_id' => $this->office_id,
            'topic' => $this->topic,
            'requester_name' => $this->requester_name,
            'requester_email' => $cleanEmail ?: null,
            'requester_phone' => $cleanPhone ?: null,
            'subject' => $this->subject,
            'body' => $this->body,
            'accident_date' => $this->accident_date ?: null,
            'consent_version' => '1.0',
            'ip_address' => request()->ip(),
        ]);

        RateLimiter::hit($rateLimitKey, $decaySeconds);

        // 6. Flash Data Sekali Tampil ke Sesi (Flash Session)
        session()->flash('ticket_code', $consultation->ticket_code);
        session()->flash('plain_pin', $plainPin);
        session()->flash('office_name', $consultation->office->name);

        return redirect()->route('public.consultation.confirmation');
    }

    public function render(): View
    {
        $offices = Office::query()
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->select(['id', 'name', 'type', 'city', 'province'])
            ->get();

        $topics = ConsultationTopic::cases();

        return view('livewire.consultation-form', [
            'offices' => $offices,
            'topics' => $topics,
        ]);
    }
}
