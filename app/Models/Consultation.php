<?php

namespace App\Models;

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_code',
        'pin_hash',
        'office_id',
        'original_office_id',
        'claim_scenario_id',
        'topic',
        'requester_name',
        'requester_email',
        'requester_phone',
        'email_hash',
        'subject',
        'accident_date',
        'status',
        'assigned_to',
        'first_response_at',
        'answered_at',
        'closed_at',
        'sla_breached_at',
        'consent_version',
        'consented_at',
        'ip_hash',
        'anonymized_at',
    ];

    /**
     * Definisi cast atribut model.
     * Kolom data pribadi (PII) wajib terenkripsi menggunakan cast 'encrypted'.
     */
    protected function casts(): array
    {
        return [
            'requester_name' => 'encrypted',
            'requester_email' => 'encrypted',
            'requester_phone' => 'encrypted',
            'subject' => 'encrypted',
            'topic' => ConsultationTopic::class,
            'status' => ConsultationStatus::class,
            'accident_date' => 'date',
            'first_response_at' => 'immutable_datetime',
            'answered_at' => 'immutable_datetime',
            'closed_at' => 'immutable_datetime',
            'sla_breached_at' => 'immutable_datetime',
            'consented_at' => 'immutable_datetime',
            'anonymized_at' => 'immutable_datetime',
        ];
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    public function originalOffice(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'original_office_id');
    }

    public function claimScenario(): BelongsTo
    {
        return $this->belongsTo(ClaimScenario::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ConsultationMessage::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ConsultationStatusHistory::class);
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(ConsultationFeedback::class);
    }

    /**
     * Memeriksa apakah tiket telah selesai / ditutup atau berstatus spam.
     */
    public function isClosed(): bool
    {
        $statusVal = $this->status instanceof ConsultationStatus ? $this->status->value : $this->status;

        return in_array($statusVal, ['closed', 'spam'], true);
    }
}
