<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Notifications\NewMessageNotification; 
use App\Notifications\MessageReplyNotification;


class MessageController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $sentMessages = $user->sentMessages()->with('receiver', 'replies')->get();
        $receivedMessages = $user->receivedMessages()->with('sender', 'replies')->get();

        return view('messages.index', compact('sentMessages', 'receivedMessages'));
    }

    public function create($parent_id = null)
    {
        $parentMessage = $parent_id ? Message::findOrFail($parent_id) : null;
        return view('messages.create', compact('parentMessage'));
    }

public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string',
            'type' => 'required|in:whatsapp,inapp',
            'parent_id' => 'nullable|exists:messages,id',
        ]);

        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'content' => $request->content,
            'type' => $request->type,
            'status' => 'sent',
            'parent_id' => $request->parent_id,
        ]);

        // Notify the receiver of the new message
        $receiver = $message->receiver; // Use relationship instead of find()
        $receiver->notify(new NewMessageNotification($message));

        // Notify the original sender if this is a reply
        if ($message->parent_id) {
            $parentMessage = $message->parent;
            $originalSender = $parentMessage->sender;
            if ($originalSender->id !== auth()->id()) {
                $originalSender->notify(new MessageReplyNotification($message));
            }
        }

        return redirect()->route('messages.index')->with('success', 'Message sent successfully!');
    }
}
