<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'issuer',
    'category',
    'issue_date',
    'expiry_date',
    'credential_id',
    'credential_url',
    'certificate_file',
    'image',
    'description',
    'display_order',
])]
class Certification extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'expiry_date' => 'date',
            'display_order' => 'integer',
        ];
    }
}
