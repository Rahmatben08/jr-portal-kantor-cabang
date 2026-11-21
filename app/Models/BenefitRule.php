<?php

namespace App\Models;

use App\Enums\BenefitCoverageType;
use App\Enums\BenefitKind;
use App\Enums\TransportMode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BenefitRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'coverage_type',
        'transport_mode',
        'kind',
        'amount',
        'unit_note',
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
            'coverage_type' => BenefitCoverageType::class,
            'transport_mode' => TransportMode::class,
            'kind' => BenefitKind::class,
            'amount' => 'integer',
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

    public function scenarios(): BelongsToMany
    {
        return $this->belongsToMany(ClaimScenario::class, 'scenario_benefits', 'benefit_rule_id', 'scenario_id');
    }
}
