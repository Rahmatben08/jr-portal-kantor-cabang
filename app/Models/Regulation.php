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

    /**
     * Menghitung label sumber resmi dari host source_url tanpa kolom tambahan.
     */
    public static function sourceLabelFromUrl(?string $url): string
    {
        if ($url === null || trim($url) === '') {
            return 'JDIH';
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return match (true) {
            str_contains($host, 'jdih.kemenkeu.go.id') => 'JDIH Kemenkeu',
            str_contains($host, 'peraturan.bpk.go.id') => 'JDIH BPK',
            default => 'JDIH',
        };
    }

    /**
     * Menggabungkan label sumber unik dari kumpulan source_url.
     *
     * @param  iterable<int, string|null>  $urls
     */
    public static function sourceLabelsFromUrls(iterable $urls): string
    {
        $labels = [];
        foreach ($urls as $url) {
            if ($url === null || trim($url) === '') {
                continue;
            }
            $label = self::sourceLabelFromUrl($url);
            if (! in_array($label, $labels, true)) {
                $labels[] = $label;
            }
        }

        if ($labels === []) {
            return 'JDIH';
        }

        // Jika bercampur label spesifik + fallback 'JDIH', tampilkan label spesifik saja
        if (count($labels) > 1) {
            $specific = array_values(array_filter($labels, static fn (string $l): bool => $l !== 'JDIH'));
            if ($specific !== []) {
                $labels = $specific;
            }
        }

        return implode(' & ', $labels);
    }

    public function sourceLabel(): string
    {
        return self::sourceLabelFromUrl($this->source_url);
    }
}
