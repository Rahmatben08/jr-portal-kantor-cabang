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
        $codeKey = "consultation_lockout:{$ticketCode}";
        if (Cache::has($codeKey)) {
            return true;
        }

        if ($ip) {
            $ipKey = "consultation_lockout_ip:{$ticketCode}:".md5($ip);
            if (Cache::has($ipKey)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Mencatat percobaan PIN yang gagal dan mengunci jika mencapai batas 5 kali.
     *
     * @return int Jumlah percobaan gagal saat ini
     */
    public function recordFailedAttempt(string $ticketCode, ?string $ip = null): int
    {
        $attemptsKey = "consultation_attempts:{$ticketCode}";
        $attempts = (int) Cache::get($attemptsKey, 0) + 1;
        Cache::put($attemptsKey, $attempts, now()->addSeconds(self::LOCKOUT_DURATION_SECONDS));

        if ($ip) {
            $ipAttemptsKey = "consultation_attempts_ip:{$ticketCode}:".md5($ip);
            $ipAttempts = (int) Cache::get($ipAttemptsKey, 0) + 1;
            Cache::put($ipAttemptsKey, $ipAttempts, now()->addSeconds(self::LOCKOUT_DURATION_SECONDS));
        }

        if ($attempts >= self::MAX_ATTEMPTS) {
            $this->lockout($ticketCode, $ip);
        }

        return $attempts;
    }

    /**
     * Menerapkan penguncian sementara selama 15 menit.
     */
    public function lockout(string $ticketCode, ?string $ip = null): void
    {
        $expiresAt = now()->addSeconds(self::LOCKOUT_DURATION_SECONDS)->timestamp;

        Cache::put("consultation_lockout:{$ticketCode}", $expiresAt, now()->addSeconds(self::LOCKOUT_DURATION_SECONDS));

        if ($ip) {
            Cache::put("consultation_lockout_ip:{$ticketCode}:".md5($ip), $expiresAt, now()->addSeconds(self::LOCKOUT_DURATION_SECONDS));
        }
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
