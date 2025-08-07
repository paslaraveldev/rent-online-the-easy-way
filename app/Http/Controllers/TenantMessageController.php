<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantMessageController extends Controller
{
     // Display the tenant's inbox and sent messages
        public function index()
        {
            $user = Auth::user();
            $receivedMessages = $user->receivedMessages()
                                     ->with('sender')
                                     ->latest()
                                     ->paginate(10);
            $sentMessages = $user->sentMessages()
                                 ->with('receiver')
                                 ->latest()
                                 ->paginate(10);

            return view('partials.tenant-messages', compact('receivedMessages', 'sentMessages'));
        }

        // Show a specific message thread
        public function show($id)
        {
            $message = Message::with(['sender', 'receiver', 'replies'])->findOrFail($id);
            if ($message->receiver_id !== Auth::id()) {
                return redirect()->route('tenant.messages.index')->with('error', 'Unauthorized access.');
            }
            return view('partials.tenant-message-show', compact('message'));
        }

        // Send a new message (in-app)
        public function store(Request $request)
        {
            $request->validate([
                'receiver_id' => 'required|exists:users,id',
                'content' => 'required|string|max:500',
            ]);

            $message = Message::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $request->receiver_id,
                'content' => $request->content,
                'type' => 'inapp',
                'status' => 'sent',
            ]);

            return redirect()->route('tenant.messages.index')->with('success', 'Message sent successfully!');
        }

        // Reply to a message (in-app)
        public function reply(Request $request, $id)
        {
            $parentMessage = Message::findOrFail($id);
            if ($parentMessage->receiver_id !== Auth::id()) {
                return redirect()->route('tenant.messages.index')->with('error', 'Unauthorized access.');
            }

            $request->validate([
                'content' => 'required|string|max:500',
            ]);

            $reply = Message::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $parentMessage->sender_id,
                'content' => $request->content,
                'type' => 'inapp',
                'status' => 'sent',
                'parent_id' => $id,
            ]);

            return redirect()->route('tenant.messages.show', $id)->with('success', 'Reply sent successfully!');
        }

        // Send a message via WhatsApp (placeholder)
        public function sendViaWhatsApp(Request $request)
        {
            $request->validate([
                'receiver_id' => 'required|exists:users,id',
                'content' => 'required|string|max:500',
            ]);

            // Placeholder for WhatsApp integration
            $message = Message::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $request->receiver_id,
                'content' => $request->content,
                'type' => 'whatsapp',
                'status' => 'sent',
                'whatsapp_message_id' => null, // Replace with actual WhatsApp ID when implemented
            ]);

            return redirect()->route('tenant.messages.index')->with('success', 'WhatsApp message sent successfully (placeholder)!');
        }
}
