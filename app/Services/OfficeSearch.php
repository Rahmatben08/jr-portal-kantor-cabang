<?php

namespace App\Services;

use App\Models\Office;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class OfficeSearch
{
    /**
     * Menjalankan pencarian kantor cabang dengan dukungan toleransi salah ketik dan filter.
     */
    public function search(
        ?string $keyword = null,
        ?string $province = null,
        ?string $city = null,
        ?string $type = null,
        int $perPage = 12
    ): LengthAwarePaginator {
        $query = Office::query()
            ->with(['parent', 'hours'])
            ->where('is_active', true);

        // Filter Provinsi
        if (! empty($province)) {
            $query->where('province', $province);
        }

        // Filter Kota
        if (! empty($city)) {
            $query->where('city', $city);
        }

        // Filter Tipe Kantor
        if (! empty($type)) {
            $query->where('type', $type);
        }

        // Pencarian Teks Penuh & Toleran Salah Ketik (PostgreSQL tsvector & pg_trgm dengan indeks fungsional)
        if (! empty($keyword)) {
            $cleanKeyword = trim($keyword);
            $normalizedKeyword = mb_strtolower($cleanKeyword);

            $query->where(function (Builder $q) use ($cleanKeyword, $normalizedKeyword): void {
                $q->whereRaw("search_vector @@ plainto_tsquery('indonesian', public.immutable_unaccent(?))", [$cleanKeyword])
                    ->orWhereRaw('public.immutable_unaccent(lower(name)) % public.immutable_unaccent(?)', [$normalizedKeyword])
                    ->orWhereRaw('public.immutable_unaccent(lower(city)) % public.immutable_unaccent(?)', [$normalizedKeyword])
                    ->orWhereRaw('public.immutable_unaccent(lower(address)) % public.immutable_unaccent(?)', [$normalizedKeyword]);
            });

            // Urutkan berdasarkan kemiripan terbaik
            $query->orderByRaw("
                ts_rank(search_vector, plainto_tsquery('indonesian', public.immutable_unaccent(?))) DESC,
                greatest(
                    similarity(public.immutable_unaccent(lower(name)), public.immutable_unaccent(?)),
                    similarity(public.immutable_unaccent(lower(city)), public.immutable_unaccent(?))
                ) DESC
            ", [$cleanKeyword, $normalizedKeyword, $normalizedKeyword]);
        } else {
            // Urutan default: Kantor Pusat duluan, lalu Kantor Cabang, lalu nama
            $query->orderByRaw("
                CASE
                    WHEN type = 'head_office' THEN 1
                    WHEN type = 'regional' THEN 2
                    WHEN type = 'branch' THEN 3
                    ELSE 4
                END ASC, name ASC
            ");
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Mengambil daftar opsi filter provinsi, kota, dan tipe kantor dengan cache 24 jam.
     *
     * @return array{provinces: list<string>, cities: list<string>, types: list<array{value: string, label: string}>}
     */
    public function getFilterOptions(): array
    {
        return Cache::remember('offices_filter_options', 86400, function (): array {
            $provinces = Office::query()
                ->where('is_active', true)
                ->distinct()
                ->orderBy('province')
                ->pluck('province')
                ->all();

            $cities = Office::query()
                ->where('is_active', true)
                ->distinct()
                ->orderBy('city')
                ->pluck('city')
                ->all();

            $types = [
                ['value' => 'head_office', 'label' => 'Kantor Pusat'],
                ['value' => 'regional', 'label' => 'Kantor Wilayah'],
                ['value' => 'branch', 'label' => 'Kantor Cabang'],
                ['value' => 'service_post', 'label' => 'Kantor Pelayanan'],
            ];

            return [
                'provinces' => $provinces,
                'cities' => $cities,
                'types' => $types,
            ];
        });
    }
}
