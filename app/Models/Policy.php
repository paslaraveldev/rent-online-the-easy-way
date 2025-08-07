<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
        protected $fillable = [
        'title',
        'description',
        'type',
        'category',
        'version',
        'priority',
        'applies_to',
        'region',
        'is_active',
        'effective_date',
        'expiration_date',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'effective_date' => 'date',
        'expiration_date' => 'date',
    ];
}
