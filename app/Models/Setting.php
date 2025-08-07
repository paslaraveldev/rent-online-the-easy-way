<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Setting extends Model
{
        use HasFactory;

    protected $fillable = [
        'user_id',
        'email_notifications',
        'push_notifications',
        'default_theme',
        'currency',
        'two_factor_enabled',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
