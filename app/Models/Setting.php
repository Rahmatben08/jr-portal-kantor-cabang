<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    public const FOOTER_OFFICIAL_CHANNELS_CACHE_KEY = 'settings.footer_official_channels';

    /** @var list<string> */
    public const OFFICIAL_CHANNEL_KEYS = [
        'official_head_office_address',
        'official_website_url',
        'official_call_center',
        'official_sms_whatsapp',
    ];

    protected $fillable = [
        'key',
        'value',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = self::query()->where('key', $key)->first();

        return $setting !== null ? $setting->value : $default;
    }

    /**
     * Mengambil data kanal resmi untuk footer dari cache (1 kueri saat cache kosong).
     *
     * @return array<string, array{value: ?string, source_url: ?string, fetched_at: ?string}>
     */
    public static function getFooterOfficialChannels(): array
    {
        /** @var array<string, array{value: ?string, source_url: ?string, fetched_at: ?string}> $cached */
        $cached = Cache::remember(
            self::FOOTER_OFFICIAL_CHANNELS_CACHE_KEY,
            now()->addHours(6),
            function (): array {
                $rows = self::query()
                    ->whereIn('key', self::OFFICIAL_CHANNEL_KEYS)
                    ->get()
                    ->keyBy('key');

                $result = [];

                foreach (self::OFFICIAL_CHANNEL_KEYS as $key) {
                    $setting = $rows->get($key);
                    $result[$key] = self::normalizeSourcedEntry($setting?->value);
                }

                return $result;
            }
        );

        return $cached;
    }

    public static function clearFooterOfficialChannelsCache(): void
    {
        Cache::forget(self::FOOTER_OFFICIAL_CHANNELS_CACHE_KEY);
    }

    /**
     * Menormalisasi entri setting bertipe string polos atau objek bersumber.
     *
     * @return array{value: ?string, source_url: ?string, fetched_at: ?string}
     */
    protected static function normalizeSourcedEntry(mixed $raw): array
    {
        if (is_array($raw)) {
            $value = isset($raw['value']) && is_scalar($raw['value']) ? trim((string) $raw['value']) : '';
            $sourceUrl = isset($raw['source_url']) && is_scalar($raw['source_url']) ? trim((string) $raw['source_url']) : '';
            $fetchedAt = isset($raw['fetched_at']) && is_scalar($raw['fetched_at']) ? trim((string) $raw['fetched_at']) : '';

            return [
                'value' => $value !== '' ? $value : null,
                'source_url' => $sourceUrl !== '' ? $sourceUrl : null,
                'fetched_at' => $fetchedAt !== '' ? $fetchedAt : null,
            ];
        }

        if (is_scalar($raw)) {
            $value = trim((string) $raw);

            return [
                'value' => $value !== '' ? $value : null,
                'source_url' => null,
                'fetched_at' => null,
            ];
        }

        return [
            'value' => null,
            'source_url' => null,
            'fetched_at' => null,
        ];
    }
}
