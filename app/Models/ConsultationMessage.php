<?php

namespace App\Models;

use App\Enums\MessageSenderType;
use App\Models\Concerns\OrdersChronologically;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationMessage extends Model
{
    use HasFactory, OrdersChronologically;

    public const UPDATED_AT = null;

    protected $fillable = [
        'consultation_id',
        'sender_type',
        'user_id',
        'body',
        'is_internal',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'body' => 'encrypted',
            'sender_type' => MessageSenderType::class,
            'is_internal' => 'boolean',
            'created_at' => 'immutable_datetime',
        ];
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
