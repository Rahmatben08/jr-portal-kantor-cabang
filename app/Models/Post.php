<?php

namespace App\Models;

use App\Enums\PostType;
use App\Models\Concerns\OrdersChronologically;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, OrdersChronologically, SoftDeletes;

    protected $fillable = [
        'type',
        'title',
        'slug',
        'body',
        'office_id',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => PostType::class,
            'published_at' => 'immutable_datetime',
        ];
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    /**
     * Sanitasi isi artikel dari tag berbahaya (XSS prevention).
     */
    public function setBodyAttribute(?string $value): void
    {
        if ($value === null) {
            $this->attributes['body'] = null;

            return;
        }

        // Sanitasi tag berbahaya (script, iframe, inline event handlers)
        $clean = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $value);
        $clean = preg_replace('/<iframe\b[^>]*>(.*?)<\/iframe>/is', '', $clean);
        $clean = preg_replace('/<object\b[^>]*>(.*?)<\/object>/is', '', $clean);
        $clean = preg_replace('/<embed\b[^>]*>(.*?)<\/embed>/is', '', $clean);
        $clean = preg_replace('/on\w+="[^"]*"/i', '', $clean);
        $clean = preg_replace('/on\w+=\'[^\']*\'/i', '', $clean);
        $clean = preg_replace('/href="javascript:[^"]*"/i', 'href="#"', $clean);

        $this->attributes['body'] = $clean;
    }
}
