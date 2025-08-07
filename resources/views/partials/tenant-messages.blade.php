@extends('layouts.customers')

@section('title', 'Tenant Messages')

@section('content')
    <div class="messages" style="padding: 60px 20px; background: rgba(255, 255, 255, 0.95); text-align: center;">
        <h2>Your Messages</h2>

        @if (session('success'))
            <div class="success-message" style="padding: 10px; margin: 10px 0; border-radius: 5px; background: #d4edda; color: #155724;">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="error-message" style="padding: 10px; margin: 10px 0; border-radius: 5px; background: #f8d7da; color: #721c24;">{{ session('error') }}</div>
        @endif

        <!-- Action Buttons -->
        <div style="margin-bottom: 20px;">
            <button onclick="document.getElementById('new-message-form').style.display='block'" style="padding: 12px 20px; background: #e67e22; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; margin-right: 10px;">Create New Message</button>
            <button onclick="document.getElementById('whatsapp-message-form').style.display='block'" style="padding: 12px 20px; background: #25D366; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">Send via WhatsApp</button>
        </div>

        <!-- New Message Form (Hidden by Default) -->
        <div id="new-message-form" style="display: none; max-width: 600px; margin: 20px auto; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);">
            <h3>Send a New Message</h3>
            <form action="{{ route('tenant.messages.store') }}" method="POST">
                @csrf
                <select name="receiver_id" required style="width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #dfe6e9; border-radius: 8px;">
                    <option value="">Select Recipient</option>
                    @foreach (App\Models\User::where('id', '!=', Auth::id())->get() as $user)
                        <option value="{{ $user->id }}">{{ $user->getNameAttribute() }}</option>
                    @endforeach
                </select>
                <textarea name="content" placeholder="Type your message..." required style="width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #dfe6e9; border-radius: 8px; resize: vertical;"></textarea>
                <button type="submit" style="padding: 12px 20px; background: #e67e22; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">Send</button>
            </form>
        </div>

        <!-- WhatsApp Message Form (Hidden by Default) -->
        <div id="whatsapp-message-form" style="display: none; max-width: 600px; margin: 20px auto; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);">
            <h3>Send via WhatsApp</h3>
            <form action="{{ route('tenant.messages.whatsapp') }}" method="POST">
                @csrf
                <select name="receiver_id" required style="width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #dfe6e9; border-radius: 8px;">
                    <option value="">Select Recipient</option>
                    @foreach (App\Models\User::where('id', '!=', Auth::id())->get() as $user)
                        <option value="{{ $user->id }}">{{ $user->getNameAttribute() }}</option>
                    @endforeach
                </select>
                <textarea name="content" placeholder="Type your WhatsApp message..." required style="width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #dfe6e9; border-radius: 8px; resize: vertical;"></textarea>
                <button type="submit" style="padding: 12px 20px; background: #25D366; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">Send via WhatsApp</button>
            </form>
        </div>

        <!-- Received Messages Table -->
        <h3 style="margin-top: 40px;">Received Messages</h3>
        @if ($receivedMessages->isNotEmpty())
            <div style="max-width: 960px; margin: 0 auto;">
                <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);">
                    <thead>
                        <tr style="background: #2c3e50; color: white;">
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">From</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Message</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Status</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Date</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($receivedMessages as $message)
                            <tr>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $message->sender->getNameAttribute() }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ Str::limit($message->content, 50) }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">
                                    <span style="padding: 5px 10px; border-radius: 5px; color: white; 
                                        {{ ($message->status == 'sent' ? 'background: #e67e22' : ($message->status == 'delivered' ? 'background: #f39c12' : 'background: #27ae60')) }};">
                                        {{ ucfirst($message->status) }}
                                    </span>
                                </td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $message->created_at->diffForHumans() }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">
                                    <a href="{{ route('tenant.messages.show', $message->id) }}" style="padding: 8px 12px; background: #2980b9; color: white; border: none; border-radius: 5px; text-decoration: none;">Reply</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $receivedMessages->links() }}
            </div>
        @else
            <p>No received messages found.</p>
        @endif

        <!-- Sent Messages Table -->
        <h3 style="margin-top: 40px;">Sent Messages</h3>
        @if ($sentMessages->isNotEmpty())
            <div style="max-width: 960px; margin: 0 auto;">
                <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);">
                    <thead>
                        <tr style="background: #2c3e50; color: white;">
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">To</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Message</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Status</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sentMessages as $message)
                            <tr>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $message->receiver->getNameAttribute() }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ Str::limit($message->content, 50) }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">
                                    <span style="padding: 5px 10px; border-radius: 5px; color: white; 
                                        {{ ($message->status == 'sent' ? 'background: #e67e22' : ($message->status == 'delivered' ? 'background: #f39c12' : 'background: #27ae60')) }};">
                                        {{ ucfirst($message->status) }}
                                    </span>
                                </td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $message->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $sentMessages->links() }}
            </div>
        @else
            <p>No sent messages found.</p>
        @endif
    </div>
@endsection