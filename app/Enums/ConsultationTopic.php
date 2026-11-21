<?php

namespace App\Enums;

enum ConsultationTopic: string
{
    case Documents = 'documents';
    case Deadline = 'deadline';
    case Procedure = 'procedure';
    case OfficeInfo = 'office_info';
    case StatusFollowup = 'status_followup';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Documents => 'Dokumen Persyaratan Klaim',
            self::Deadline => 'Batas Waktu Pengajuan / Kadaluarsa',
            self::Procedure => 'Prosedur & Alur Pengajuan Santunan',
            self::OfficeInfo => 'Informasi Kantor & Jam Layanan',
            self::StatusFollowup => 'Tindak Lanjut & Pertanyaan Konsultasi',
            self::Other => 'Pertanyaan Lainnya',
        };
    }
}
