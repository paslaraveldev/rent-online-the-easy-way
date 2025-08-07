<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Import the HasFactory trait


class Listing extends Model
{
      use HasFactory;

    protected $fillable = ['user_id', 'name', 'address', 'price', 'currency', 'unit'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'listing_id');
    }

    // Updated to use PropertyImage instead of Image
    public function profileImage()
    {
        return $this->hasOne(PropertyImage::class, 'listing_id')->where('is_profile', true);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'listing_id');
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'likes', 'listing_id', 'user_id')->withTimestamps();
    }

    public function isLikedBy($user)
    {
        return $user ? $this->likes()->where('user_id', $user->id)->exists() : false;
    }

    public function likeCount()
    {
        return $this->likes()->count();
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?: 0;
    }

    public function isReviewedBy($user)
    {
        return $user ? $this->reviews()->where('user_id', $user->id)->exists() : false;
    }
   
}
