@extends('layouts.customers')

@section('title', 'Message Thread')

@section('content')
    <div class="message-thread" style="padding: 60px 20px; background: rgba(255, 255, 255, 0.95); text-align: center;">
        <h2>Message Thread</h2>

        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="error-message">{{ session('error') }}</div>
        @endif

        <div style="max-width: 600px; margin: 20px auto; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); text-align: left;">
            <p><strong>From: {{ $message->sender->name }}</strong></p>
            <p>{{ $message->content }}</p>
            <p><small>{{ $message->created_at->diffForHumans() }}</small></p>

            @if ($message->replies->isNotEmpty())
                <h3>Replies</h3>
                @foreach ($message->replies as $reply)
                    <div style="margin-left: 20px; padding: 10px; border-left: 2px solid #e67e22;">
                        <p><strong>{{ $reply->sender->name }}:</strong> {{ $reply->content }}</p>
                        <p><small>{{ $reply->created_at->diffForHumans() }}</small></p>
                    </div>
                @endforeach
            @endif

            <!-- Reply Form -->
            <form action="{{ route('tenant.messages.reply', $message->id) }}" method="POST" style="margin-top: 20px;">
                @csrf
                <textarea name="content" placeholder="Type your reply..." required style="width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #dfe6e9; border-radius: 8px; resize: vertical;"></textarea>
                <button type="submit" style="padding: 12px 20px; background: #e67e22; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">Reply</button>
            </form>
        </div>

        <a href="{{ route('tenant.messages.index') }}" style="color: #e67e22;">Back to Inbox</a>
    </div>
@endsection