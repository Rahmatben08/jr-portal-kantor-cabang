<?php

namespace App\Models;

use App\Enums\OfficeHoursSource;
use App\Enums\OfficeType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int|null $parent_id
 * @property OfficeType $type
 * @property string $name
 * @property string $slug
 * @property string $address
 * @property string $city
 * @property string $province
 * @property string|null $postal_code
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $service_area
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string|null $maps_url
 * @property string|null $photo_path
 * @property string|null $head_position
 * @property bool $handles_claims
 * @property bool $is_active
 * @property string|null $source_url
 * @property CarbonImmutable|null $verified_at
 * @property OfficeHoursSource|null $hours_source
 * @property CarbonImmutable|null $hours_verified_at
 * @property string|null $hours_note
 * @property-read self|null $parent
 * @property-read Collection<int, self> $children
 * @property-read Collection<int, OfficeHour> $hours
 * @property-read Collection<int, User> $users
 * @property-read Collection<int, Consultation> $consultations
 * @property-read Collection<int, Post> $posts
 * @property-read Collection<int, CannedResponse> $cannedResponses
 */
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

    /** @return BelongsTo<self, $this> */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /** @return HasMany<self, $this> */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /** @return HasMany<OfficeHour, $this> */
    public function hours(): HasMany
    {
        return $this->hasMany(OfficeHour::class);
    }

    /** @return HasMany<User, $this> */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /** @return HasMany<Consultation, $this> */
    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    /** @return HasMany<Post, $this> */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /** @return HasMany<CannedResponse, $this> */
    public function cannedResponses(): HasMany
    {
        return $this->hasMany(CannedResponse::class);
    }
}
