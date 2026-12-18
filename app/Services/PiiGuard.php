<?php

namespace App\Services;

class PiiGuard
{
    private const DIGIT_MAP = [
        // Full-width digits (U+FF10..U+FF19)
        '０' => '0', '１' => '1', '２' => '2', '３' => '3', '４' => '4',
        '５' => '5', '６' => '6', '７' => '7', '８' => '8', '９' => '9',
        // Arabic-Indic digits (U+0660..U+0669)
        '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
        '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        // Eastern Arabic-Indic digits (U+06F0..U+06F9)
        '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
        '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
    ];

    /**
     * Menormalisasi digit Unicode (full-width dan Arab-Indic) ke digit ASCII 0-9.
     */
    public function normalize(string $text): string
    {
        return strtr($text, self::DIGIT_MAP);
    }

    /**
     * Memeriksa apakah teks mengandung pola identitas sensitif (NIK 16 digit atau nomor rekening berpenanda).
     */
    public function containsSensitiveIdentifier(?string $text): bool
    {
        if ($text === null || trim($text) === '') {
            return false;
        }

        $normalized = $this->normalize($text);

        // 1. Urutan tepat 16 digit dengan maksimal satu pemisah opsional (spasi, titik, tanda hubung) di antara digit
        if (preg_match('/(?<!\d)\d(?:[ .-]\d|\d){15}(?!\d)/u', $normalized) === 1) {
            return true;
        }

        // 2. Nomor rekening hanya jika diawali penanda eksplisit diikuti 8+ digit
        if (preg_match('/\b(?:no\.?\s*rek(?:ening)?|norek|rekening|rek\.?)\b[\s:.\-#]*\d(?:[ .-]\d|\d){7,}/iu', $normalized) === 1) {
            return true;
        }

        return false;
    }

    /**
     * Pesan galat aman yang tidak membocorkan pola deteksi internal.
     */
    public function getRejectionMessage(): string
    {
        return 'Mohon jangan mencantumkan nomor identitas sensitif (seperti NIK/KTP atau nomor rekening) demi pelindungan privasi Anda.';
    }
}
