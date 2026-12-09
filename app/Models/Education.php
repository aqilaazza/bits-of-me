<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'institution',
    'degree',
    'major',
    'faculty',
    'logo',
    'location',
    'start_date',
    'end_date',
    'gpa',
    'description',
    'achievements',
    'display_order',
])]
class Education extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'educations';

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
            'gpa' => 'decimal:2',
            'achievements' => 'array',
            'display_order' => 'integer',
        ];
    }
}
