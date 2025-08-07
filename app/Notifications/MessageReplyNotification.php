<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str; // Import Str class



class MessageReplyNotification extends Notification
{
   use Queueable;

    protected $message;

    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message_id' => $this->message->id,
            'sender_name' => $this->message->sender->name,
            'content' => Str::limit($this->message->content, 50),
            'parent_content' => Str::limit($this->message->parent->content, 50),
        ];
    }
}
