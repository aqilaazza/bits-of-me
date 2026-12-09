<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'title',
    'slug',
    'category',
    'short_description',
    'full_description',
    'thumbnail',
    'project_url',
    'github_url',
    'technologies',
    'status',
    'is_featured',
    'display_order',
])]
class Project extends Model
{
    /**
     * Get the project's case study details.
     */
    public function detail(): HasOne
    {
        return $this->hasOne(ProjectDetail::class);
    }

    /**
     * Get the project's gallery images.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'technologies' => 'array',
            'is_featured' => 'boolean',
            'display_order' => 'integer',
        ];
    }
}
