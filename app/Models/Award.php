<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'organizer',
    'level',
    'badge',
    'year',
    'description',
    'image',
    'is_featured',
    'display_order',
])]
class Award extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_featured' => 'boolean',
            'display_order' => 'integer',
        ];
    }
}
