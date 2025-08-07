<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Booking extends Model
{
      use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'user_id',
        'listing_id',
        'check_in',
        'check_out',
        'total_cost',
        'status',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_cost' => 'decimal:2',
        'status' => 'string',
    ];

    // Relationship with the User model (guest)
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
