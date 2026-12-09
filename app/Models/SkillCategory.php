<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'label',
    'description',
    'tools_label',
    'is_featured',
    'display_order',
])]
class SkillCategory extends Model
{
    /**
     * Get the skills that belong to this category.
     */
    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class, 'category', 'name');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'display_order' => 'integer',
        ];
    }
}
