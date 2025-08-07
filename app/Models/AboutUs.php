<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
     // Specify the table name if it doesn't follow Laravel's naming convention
    protected $table = 'about_us';

    // Define fillable fields for mass assignment
    protected $fillable = [
        'headline',
        'subheadline',
        'hero_image',
        'story_title',
        'story_content',
        'mission_title',
        'mission_content',
        'vision_title',
        'vision_content',
        'offer_title',
        'tenant_offer',
        'owner_offer',
        'values_title',
        'values',
        'cta_title',
        'cta_content',
        'contact_email',
        'contact_phone'
    ];

    
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
