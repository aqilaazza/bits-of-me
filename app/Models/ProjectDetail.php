<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'project_id',
    'heading',
    'role',
    'timeline',
    'impact',
    'overview',
    'problem',
    'objectives',
    'solution',
    'development_process',
    'results',
])]
class ProjectDetail extends Model
{
    /**
     * Get the project that owns the case study.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
