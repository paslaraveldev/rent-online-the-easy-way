<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Support\Str; // Add this import


class NewMessageNotification extends Notification
{
    use Queueable;

    protected $message;

    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast']; // Store in DB and enable real-time broadcast
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message_id' => $this->message->id,
            'sender_name' => $this->message->sender->name,
            'content' => Str::limit($this->message->content, 50),
            'sent_at' => $this->message->created_at->toDateTimeString(),
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'message_id' => $this->message->id,
            'sender_name' => $this->message->sender->name,
            'content' => Str::limit($this->message->content, 50),
            'sent_at' => $this->message->created_at->toDateTimeString(),
        ]);
    }
}
