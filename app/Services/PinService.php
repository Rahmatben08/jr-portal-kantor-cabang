<?php

namespace App\Services;

use App\Models\Consultation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class PinService
{
    /**
     * Jumlah maksimal percobaan gagal sebelum tiket/IP dikunci sementara.
     */
    public const MAX_ATTEMPTS = 5;

    /**
     * Durasi penguncian sementara dalam satuan detik (15 menit).
     */
    public const LOCKOUT_DURATION_SECONDS = 900;

    /**
     * Menghasilkan PIN 6 digit acak yang aman secara kriptografis.
     */
    public function generate(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Menghasilkan hash satu arah untuk PIN keamanan tiket.
     */
    public function hash(string $pin): string
    {
        return Hash::make($pin);
    }

    /**
     * Memverifikasi apakah PIN cocok dengan hash yang tersimpan.
     */
    public function verify(Consultation $consultation, string $pin): bool
    {
        return Hash::check($pin, $consultation->pin_hash);
    }

    /**
     * Memeriksa apakah pelacakan tiket sedang dalam masa penguncian sementara (lockout).
     */
    public function isLockedOut(string $ticketCode, ?string $ip = null): bool
    {
        if (Cache::has("consultation_lockout:{$ticketCode}")) {
            return true;
        }

        if ($ip !== null && $ip !== '') {
            if (Cache::has("consultation_lockout_ip:{$ticketCode}:".md5($ip))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Mencatat percobaan PIN yang gagal dan mengunci jika mencapai batas percobaan.
     * Kunci utama: kombinasi kode tiket + IP (5x gagal). Pengaman kedua: total per kode tiket (15x gagal).
     *
     * @return int Jumlah percobaan gagal saat ini pada kunci aktif
     */
    public function recordFailedAttempt(string $ticketCode, ?string $ip = null): int
    {
        $maxPerIp = (int) config('portal.consultation.pin_max_attempts_per_ip', self::MAX_ATTEMPTS);
        $maxPerTicket = (int) config('portal.consultation.pin_max_attempts_per_ticket', 15);
        $lockoutSeconds = (int) config('portal.consultation.pin_lockout_seconds', self::LOCKOUT_DURATION_SECONDS);
        $ttl = now()->addSeconds($lockoutSeconds);

        $ticketAttemptsKey = "consultation_attempts:{$ticketCode}";
        $ticketAttempts = (int) Cache::get($ticketAttemptsKey, 0) + 1;
        Cache::put($ticketAttemptsKey, $ticketAttempts, $ttl);

        if ($ip !== null && $ip !== '') {
            $ipAttemptsKey = "consultation_attempts_ip:{$ticketCode}:".md5($ip);
            $ipAttempts = (int) Cache::get($ipAttemptsKey, 0) + 1;
            Cache::put($ipAttemptsKey, $ipAttempts, $ttl);

            if ($ipAttempts >= $maxPerIp) {
                $this->lockoutIp($ticketCode, $ip, $lockoutSeconds);
            }

            if ($ticketAttempts >= $maxPerTicket) {
                $this->lockoutTicket($ticketCode, $lockoutSeconds);
            }

            return $ipAttempts;
        }

        if ($ticketAttempts >= $maxPerIp) {
            $this->lockoutTicket($ticketCode, $lockoutSeconds);
        }

        return $ticketAttempts;
    }

    /**
     * Menerapkan penguncian sementara selama 15 menit.
     */
    public function lockout(string $ticketCode, ?string $ip = null): void
    {
        $lockoutSeconds = (int) config('portal.consultation.pin_lockout_seconds', self::LOCKOUT_DURATION_SECONDS);

        if ($ip !== null && $ip !== '') {
            $this->lockoutIp($ticketCode, $ip, $lockoutSeconds);

            return;
        }

        $this->lockoutTicket($ticketCode, $lockoutSeconds);
    }

    protected function lockoutIp(string $ticketCode, string $ip, int $lockoutSeconds): void
    {
        $expiresAt = now()->addSeconds($lockoutSeconds)->timestamp;
        Cache::put("consultation_lockout_ip:{$ticketCode}:".md5($ip), $expiresAt, now()->addSeconds($lockoutSeconds));
    }

    protected function lockoutTicket(string $ticketCode, int $lockoutSeconds): void
    {
        $expiresAt = now()->addSeconds($lockoutSeconds)->timestamp;
        Cache::put("consultation_lockout:{$ticketCode}", $expiresAt, now()->addSeconds($lockoutSeconds));
    }

    /**
     * Mengembalikan sisa waktu penguncian sementara dalam satuan detik.
     */
    public function lockoutRemainingSeconds(string $ticketCode, ?string $ip = null): int
    {
        $candidates = [];

        $codeVal = Cache::get("consultation_lockout:{$ticketCode}");
        if (is_int($codeVal)) {
            $candidates[] = max(0, $codeVal - now()->timestamp);
        } elseif ($codeVal === true) {
            $candidates[] = self::LOCKOUT_DURATION_SECONDS;
        }

        if ($ip) {
            $ipVal = Cache::get("consultation_lockout_ip:{$ticketCode}:".md5($ip));
            if (is_int($ipVal)) {
                $candidates[] = max(0, $ipVal - now()->timestamp);
            } elseif ($ipVal === true) {
                $candidates[] = self::LOCKOUT_DURATION_SECONDS;
            }
        }

        return $candidates === [] ? 0 : max($candidates);
    }

    /**
     * Menghapus catatan percobaan gagal saat verifikasi berhasil.
     */
    public function clearAttempts(string $ticketCode, ?string $ip = null): void
    {
        Cache::forget("consultation_attempts:{$ticketCode}");
        Cache::forget("consultation_lockout:{$ticketCode}");

        if ($ip) {
            Cache::forget("consultation_attempts_ip:{$ticketCode}:".md5($ip));
            Cache::forget("consultation_lockout_ip:{$ticketCode}:".md5($ip));
        }
    }

    /**
     * Pesan galat standar anti-enumerasi (identik untuk kode salah maupun PIN salah).
     */
    public function getGenericMismatchMessage(): string
    {
        return 'Kode tiket atau PIN yang Anda masukkan tidak sesuai.';
    }

    /**
     * Pesan galat saat sistem dalam masa jeda penguncian 5x gagal.
     */
    public function getLockoutMessage(): string
    {
        return 'Pelacakan dijeda dulu karena sudah 5 kali tidak cocok. Silakan coba lagi 15 menit lagi.';
    }
}
