<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'role', 'username', 'password',
        'phone_number1', 'phone_number2', 'phone_number3','profile_image',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function policies()
    {
        return $this->belongsToMany(Policy::class, 'policy_users')
                    ->withPivot('agreed', 'version_agreed', 'agreed_at')
                    ->withTimestamps();
    }

    public function hasAcceptedAllPolicies()
    {
        $requiredPolicies = Policy::where('is_active', true)
                                 ->whereIn('applies_to', [$this->role, 'both'])
                                 ->count();
        $acceptedPolicies = $this->policies()->where('agreed', true)->count();
        return $acceptedPolicies >= $requiredPolicies;
    }

    public function isOwner()
    {
        return $this->listings()->exists();
    }

    public function listings()
    {
        return $this->hasMany(Listing::class, 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'user_id');
    }

    public function favorites()
    {
        return $this->belongsToMany(Listing::class, 'favorites', 'user_id', 'listing_id')->withTimestamps();
    }

    public function likes()
    {
        return $this->belongsToMany(Listing::class, 'likes', 'user_id', 'listing_id')->withTimestamps();
    }

    public function setting()
    {
        return $this->hasOne(Setting::class);
    }

    public function getNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

      public function isAdmin()
    {
        return $this->role === 'admin'; // Check if the user's role is admin
    }
    

    

    public function isTenant()
    {
        return $this->role === 'tenant'; // Or any other logic you want for tenant
    }

       public function testimonials()
    {
        return $this->hasMany(Testimonial::class, 'user_id');
    }
}

