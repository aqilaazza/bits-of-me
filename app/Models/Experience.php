<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'organization',
    'category',
    'description',
    'location',
    'contributions',
    'tags',
    'details',
    'start_date',
    'end_date',
    'image',
    'display_order',
])]
class Experience extends Model
{
    /**
     * Suggested categories shown in the admin form.
     *
     * @var list<string>
     */
    public const CATEGORY_SUGGESTIONS = [
        'Internship Experience',
        'Organizational Experience',
        'Public Speaking & Events',
        'Leadership & Volunteering',
        'Professional Development',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'contributions' => 'array',
            'tags' => 'array',
            'display_order' => 'integer',
        ];
    }
}
