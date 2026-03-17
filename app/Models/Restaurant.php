<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = [
        'name',
        'address',
        'category',
        'rating',
        'visited_at',
        'memo',
        'is_revisit',
    ];

    protected function casts(): array
    {
        return [
            'visited_at' => 'date',
            'rating' => 'decimal:1',
            'is_revisit' => 'boolean',
        ];
    }
}
