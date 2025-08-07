<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';

    protected $fillable = [
        'user_id',
        'listing_id',
        'rating',
        'review',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    // Relationship with the User model (reviewer)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship with the Listing model
    public function listing()
    {
        return $this->belongsTo(Listing::class, 'listing_id');
    }
}
