<?php

namespace App\Models;

use App\Models\Concerns\OrdersChronologically;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $consultation_id
 * @property string|null $from_status
 * @property string $to_status
 * @property int|null $from_office_id
 * @property int|null $to_office_id
 * @property int|null $user_id
 * @property string|null $note
 * @property CarbonImmutable|null $created_at
 * @property-read Consultation $consultation
 * @property-read Office|null $fromOffice
 * @property-read Office|null $toOffice
 * @property-read User|null $user
 */
class ConsultationStatusHistory extends Model
{
    use HasFactory, OrdersChronologically;

    public const UPDATED_AT = null;

    protected $fillable = [
        'consultation_id',
        'from_status',
        'to_status',
        'from_office_id',
        'to_office_id',
        'user_id',
        'note',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'immutable_datetime',
        ];
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function fromOffice(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'from_office_id');
    }

    public function toOffice(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'to_office_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
