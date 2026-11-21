<?php

namespace App\Models;

use App\Enums\RegulationStatus;
use App\Enums\RegulationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Regulation extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'type',
        'number',
        'year',
        'source_url',
        'effective_from',
        'effective_to',
        'status',
        'verified_at',
        'needs_verification',
    ];

    protected function casts(): array
    {
        return [
            'type' => RegulationType::class,
            'status' => RegulationStatus::class,
            'year' => 'integer',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'verified_at' => 'immutable_datetime',
            'needs_verification' => 'boolean',
        ];
    }

    public function benefitRules(): HasMany
    {
        return $this->hasMany(BenefitRule::class);
    }

    public function claimRules(): HasMany
    {
        return $this->hasMany(ClaimRule::class);
    }
}
