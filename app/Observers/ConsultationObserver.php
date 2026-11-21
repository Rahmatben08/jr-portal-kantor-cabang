<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Consultation;
use Illuminate\Support\Facades\Auth;

class ConsultationObserver
{
    public function created(Consultation $consultation): void
    {
        // Mencatat jejak audit pembuatan tiket
        AuditLog::query()->create([
            'user_id' => Auth::id(),
            'action' => 'consultation.created',
            'subject_type' => Consultation::class,
            'subject_id' => $consultation->id,
            'changes' => [
                'ticket_code' => $consultation->ticket_code,
                'office_id' => $consultation->office_id,
                'status' => $consultation->status->value,
            ],
            'ip_hash' => request()->ip() ? hash('sha256', (string) request()->ip()) : null,
            'created_at' => now(),
        ]);
    }

    public function updated(Consultation $consultation): void
    {
        if ($consultation->wasChanged('status')) {
            AuditLog::query()->create([
                'user_id' => Auth::id(),
                'action' => 'consultation.status_changed',
                'subject_type' => Consultation::class,
                'subject_id' => $consultation->id,
                'changes' => [
                    'from' => $consultation->getOriginal('status') instanceof \BackedEnum
                        ? $consultation->getOriginal('status')->value
                        : (string) $consultation->getOriginal('status'),
                    'to' => $consultation->status->value,
                ],
                'ip_hash' => request()->ip() ? hash('sha256', (string) request()->ip()) : null,
                'created_at' => now(),
            ]);
        }
    }
}
