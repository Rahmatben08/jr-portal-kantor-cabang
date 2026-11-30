<?php

namespace App\Models;

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Models\Concerns\OrdersChronologically;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $ticket_code
 * @property string $pin_hash
 * @property int $office_id
 * @property int|null $original_office_id
 * @property int|null $claim_scenario_id
 * @property ConsultationTopic $topic
 * @property string|null $requester_name
 * @property string|null $requester_email
 * @property string|null $requester_phone
 * @property string|null $email_hash
 * @property string|null $subject
 * @property Carbon|null $accident_date
 * @property ConsultationStatus $status
 * @property int|null $assigned_to
 * @property CarbonImmutable|null $first_response_at
 * @property CarbonImmutable|null $answered_at
 * @property CarbonImmutable|null $closed_at
 * @property CarbonImmutable|null $sla_breached_at
 * @property string $consent_version
 * @property CarbonImmutable|null $consented_at
 * @property string|null $ip_hash
 * @property CarbonImmutable|null $anonymized_at
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Office|null $office
 * @property-read Office|null $originalOffice
 * @property-read ClaimScenario|null $claimScenario
 * @property-read User|null $assignedUser
 * @property-read Collection<int, ConsultationMessage> $messages
 * @property-read Collection<int, ConsultationStatusHistory> $statusHistories
 * @property-read ConsultationFeedback|null $feedback
 */
class Consultation extends Model
{
    use HasFactory, OrdersChronologically;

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

    /** @return BelongsTo<Office, $this> */
    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    /** @return BelongsTo<Office, $this> */
    public function originalOffice(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'original_office_id');
    }

    /** @return BelongsTo<ClaimScenario, $this> */
    public function claimScenario(): BelongsTo
    {
        return $this->belongsTo(ClaimScenario::class);
    }

    /** @return BelongsTo<User, $this> */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /** @return HasMany<ConsultationMessage, $this> */
    public function messages(): HasMany
    {
        return $this->hasMany(ConsultationMessage::class);
    }

    /** @return HasMany<ConsultationStatusHistory, $this> */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(ConsultationStatusHistory::class);
    }

    /** @return HasOne<ConsultationFeedback, $this> */
    public function feedback(): HasOne
    {
        return $this->hasOne(ConsultationFeedback::class);
    }

    /**
     * Memeriksa apakah tiket telah selesai / ditutup atau berstatus spam.
     */
    public function isClosed(): bool
    {
        return in_array($this->status, [ConsultationStatus::Closed, ConsultationStatus::Spam], true);
    }

    /**
     * Scope terpusat pembatas akses tiket berdasarkan peran dan kantor pengguna (fail-closed).
     *
     * @param  Builder<$this>  $query
     * @return Builder<$this>
     */
    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if (! $user || ! $user->is_active) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->isSuperAdmin()) {
            return $query;
        }

        if ($user->office_id !== null) {
            return $query->where($query->qualifyColumn('office_id'), $user->office_id);
        }

        return $query->whereRaw('1 = 0');
    }

    /**
     * Memeriksa apakah instance tiket ini boleh diakses/ditangani oleh pengguna staf terkait.
     */
    public function isVisibleTo(?User $user): bool
    {
        if (! $user || ! $user->is_active) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->office_id !== null && $user->office_id === $this->office_id;
    }
}
