<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'category',
    'description',
    'display_order',
])]
class Skill extends Model
{
    /**
     * Get the category that owns the skill.
     */
    public function skillCategory(): BelongsTo
    {
        return $this->belongsTo(SkillCategory::class, 'category', 'name');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
        ];
    }
}
