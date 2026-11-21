<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClaimScenario extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'sort',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'scenario_documents', 'scenario_id', 'document_id')
            ->withPivot(['is_required', 'note', 'sort'])
            ->orderByPivot('sort');
    }

    public function benefitRules(): BelongsToMany
    {
        return $this->belongsToMany(BenefitRule::class, 'scenario_benefits', 'scenario_id', 'benefit_rule_id');
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }
}
