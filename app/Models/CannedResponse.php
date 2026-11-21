<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CannedResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'office_id',
        'title',
        'body',
    ];

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }
}
