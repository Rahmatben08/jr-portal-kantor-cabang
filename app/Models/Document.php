<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'is_original_required',
        'is_conditional',
        'condition_note',
    ];

    protected function casts(): array
    {
        return [
            'is_original_required' => 'boolean',
            'is_conditional' => 'boolean',
        ];
    }

    public function scenarios(): BelongsToMany
    {
        return $this->belongsToMany(ClaimScenario::class, 'scenario_documents', 'document_id', 'scenario_id')
            ->withPivot(['is_required', 'note', 'sort']);
    }
}
