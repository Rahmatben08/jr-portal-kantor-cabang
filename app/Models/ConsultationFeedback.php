<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationFeedback extends Model
{
    use HasFactory;

    protected $table = 'consultation_feedbacks';

    public const UPDATED_AT = null;

    protected $fillable = [
        'consultation_id',
        'rating',
        'comment',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'comment' => 'encrypted',
            'created_at' => 'immutable_datetime',
        ];
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }
}
