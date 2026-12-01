<?php

namespace App\Enums;

enum ConsultationStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case WaitingRequester = 'waiting_requester';
    case Answered = 'answered';
    case Closed = 'closed';
    case Spam = 'spam';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Baru Masuk',
            self::InProgress => 'Sedang Diproses',
            self::WaitingRequester => 'Menunggu Balasan Pemohon',
            self::Answered => 'Sudah Dijawab',
            self::Closed => 'Ditutup',
            self::Spam => 'Spam / Ditolak',
        };
    }

    /**
     * Label ringkas khusus tabel dan filter panel admin sesuai acuan Figma.
     */
    public function adminLabel(): string
    {
        return match ($this) {
            self::New => 'Baru',
            self::InProgress => 'Sedang ditangani',
            self::WaitingRequester => 'Menunggu penanya',
            self::Answered => 'Dijawab',
            self::Closed => 'Ditutup',
            self::Spam => 'Spam',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Closed, self::Spam], true);
    }
}
