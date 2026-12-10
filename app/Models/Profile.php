<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'full_name',
    'headline',
    'biography',
    'profile_photo',
    'about_image',
    'about_portrait',
    'email',
    'location',
    'whatsapp',
    'availability',
    'cv_file',
    'social_links',
    'about_paragraphs',
    'about_facts',
    'interests',
])]
class Profile extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'about_paragraphs' => 'array',
            'about_facts' => 'array',
            'interests' => 'array',
        ];
    }
}
