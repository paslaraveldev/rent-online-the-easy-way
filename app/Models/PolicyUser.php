<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PolicyUser extends Model
{
     protected $table = 'policy_users';

    protected $fillable = [
        'user_id',
        'policy_id',
        'version_agreed',
        'agreed',
        'agreed_at',
    ];

    protected $casts = [
        'agreed' => 'boolean',
        'agreed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function policy()
    {
        return $this->belongsTo(Policy::class);
    }
}
