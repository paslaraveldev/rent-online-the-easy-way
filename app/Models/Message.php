<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Message extends Model
{
      use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'content',
        'type',
        'status',
        'whatsapp_message_id',
        'parent_id',
    ];

    protected $casts = [
        'type' => 'string',
        'status' => 'string',
    ];

    // Sender of the message
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Receiver of the message
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // Parent message (the message this is replying to)
    public function parent()
    {
        return $this->belongsTo(Message::class, 'parent_id');
    }

    // Replies to this message
    public function replies()
    {
        return $this->hasMany(Message::class, 'parent_id');
    }
}
