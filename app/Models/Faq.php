<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faq extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category',
        'question',
        'answer',
        'sort',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'sort' => 'integer',
            'is_published' => 'boolean',
        ];
    }
}
