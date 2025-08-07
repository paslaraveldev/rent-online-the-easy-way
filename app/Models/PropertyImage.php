<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class PropertyImage extends Model
{
   use HasFactory;

    protected $table = 'property_images';

    protected $fillable = [
        'listing_id',
        'image_path',
        'is_profile',
        'order',
    ];

    protected $casts = [
        'is_profile' => 'boolean',
    ];

    public function listing()
    {
        return $this->belongsTo(Listing::class, 'listing_id');
    }
}
