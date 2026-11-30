<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait OrdersChronologically
{
    /**
     * Mengurutkan baris secara kronologis menaik (ASC) dengan tie-breaker id berkualifikasi (ASC).
     *
     * @param  Builder<$this>  $query
     * @return Builder<$this>
     */
    public function scopeChronological(Builder $query, string $column = 'created_at'): Builder
    {
        return $query
            ->orderBy($query->qualifyColumn($column), 'asc')
            ->orderBy($query->qualifyColumn('id'), 'asc');
    }

    /**
     * Mengurutkan baris dari yang terbaru (DESC) dengan tie-breaker id berkualifikasi (DESC).
     *
     * @param  Builder<$this>  $query
     * @return Builder<$this>
     */
    public function scopeLatestChronological(Builder $query, string $column = 'created_at'): Builder
    {
        return $query
            ->orderBy($query->qualifyColumn($column), 'desc')
            ->orderBy($query->qualifyColumn('id'), 'desc');
    }
}
