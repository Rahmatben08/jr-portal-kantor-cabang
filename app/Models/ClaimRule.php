<?php

namespace App\Models;

use App\Enums\ClaimRuleUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property ClaimRuleUnit|null $value_unit
 */
class ClaimRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'value_number',
        'value_unit',
        'description',
        'regulation_id',
        'article_ref',
        'effective_from',
        'effective_to',
        'verified_at',
        'needs_verification',
    ];

    protected function casts(): array
    {
        return [
            'value_unit' => ClaimRuleUnit::class,
            'value_number' => 'integer',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'verified_at' => 'immutable_datetime',
            'needs_verification' => 'boolean',
        ];
    }

    public function regulation(): BelongsTo
    {
        return $this->belongsTo(Regulation::class);
    }
}
