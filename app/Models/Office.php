<?php

namespace App\Models;

use App\Enums\OfficeHoursSource;
use App\Enums\OfficeType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Office extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'parent_id',
        'type',
        'name',
        'slug',
        'address',
        'city',
        'province',
        'postal_code',
        'phone',
        'email',
        'service_area',
        'latitude',
        'longitude',
        'maps_url',
        'photo_path',
        'head_position',
        'handles_claims',
        'is_active',
        'source_url',
        'verified_at',
        'hours_source',
        'hours_verified_at',
        'hours_note',
    ];

    protected function casts(): array
    {
        return [
            'type' => OfficeType::class,
            'hours_source' => OfficeHoursSource::class,
            'latitude' => 'decimal:6',
            'longitude' => 'decimal:6',
            'handles_claims' => 'boolean',
            'is_active' => 'boolean',
            'verified_at' => 'immutable_datetime',
            'hours_verified_at' => 'immutable_datetime',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function hours(): HasMany
    {
        return $this->hasMany(OfficeHour::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function cannedResponses(): HasMany
    {
        return $this->hasMany(CannedResponse::class);
    }
}
