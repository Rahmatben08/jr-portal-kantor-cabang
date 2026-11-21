<?php

namespace App\Services;

use App\Models\Consultation;
use Illuminate\Support\Carbon;

class TicketCodeGenerator
{
    /**
     * Kumpulan karakter alfanumerik aman (menghindari karakter ambigu seperti 0, O, 1, I).
     */
    protected const SAFE_CHARS = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    /**
     * Menghasilkan kode tiket unik dengan format: KS-YYYYMMDD-XXXX
     *
     * @param Carbon|null $date
     * @return string
     */
    public function generate(?Carbon $date = null): string
    {
        $dateStr = ($date ?? Carbon::now('Asia/Jakarta'))->format('Ymd');

        do {
            $randomSuffix = $this->generateRandomSuffix(4);
            $ticketCode = "KS-{$dateStr}-{$randomSuffix}";
        } while (Consultation::query()->where('ticket_code', $ticketCode)->exists());

        return $ticketCode;
    }

    /**
     * Menghasilkan string acak sepanjang $length dari SAFE_CHARS.
     */
    protected function generateRandomSuffix(int $length = 4): string
    {
        $charsLength = strlen(self::SAFE_CHARS);
        $result = '';

        for ($i = 0; $i < $length; $i++) {
            $index = random_int(0, $charsLength - 1);
            $result .= self::SAFE_CHARS[$index];
        }

        return $result;
    }
}
