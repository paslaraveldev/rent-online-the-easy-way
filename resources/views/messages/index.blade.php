@extends('layouts.app')

@section('title', 'Messages - StayEasy Mbarara')

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Messages</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('messages.create') }}" class="btn btn-add mb-6 inline-block">New Message</a>

    <!-- Sent Messages -->
    <h2 class="text-2xl font-semibold mb-4">Sent Messages</h2>
    <div class="bg-white p-6 rounded-lg shadow w-full overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2 text-left">To</th>
                    <th class="px-4 py-2 text-left">Content</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Sent At</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sentMessages as $message)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $message->receiver->name }}</td>
                        <td class="px-4 py-2">
                            {{ $message->content }}
                            @if ($message->parent)
                                <span class="text-sm text-gray-500">(Replying to: {{ Str::limit($message->parent->content, 50) }})</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ ucfirst($message->status) }}</td>
                        <td class="px-4 py-2">{{ $message->created_at->format('M d, Y H:i') }}</td>
                        <td class="px-4 py-2">
                            @if (!$message->parent_id)
                                <a href="{{ route('messages.create', $message->id) }}" class="btn btn-modify">Reply</a>
                            @endif
                        </td>
                    </tr>
                    @foreach ($message->replies as $reply)
                        <tr class="border-b bg-gray-100">
                            <td class="px-4 py-2 pl-8">{{ $reply->receiver->name }}</td>
                            <td class="px-4 py-2">{{ $reply->content }} <span class="text-sm text-gray-500">(Reply)</span></td>
                            <td class="px-4 py-2">{{ ucfirst($reply->status) }}</td>
                            <td class="px-4 py-2">{{ $reply->created_at->format('M d, Y H:i') }}</td>
                            <td class="px-4 py-2"></td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-2 text-center text-gray-600">No sent messages yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Received Messages -->
    <h2 class="text-2xl font-semibold mb-4 mt-6">Received Messages</h2>
    <div class="bg-white p-6 rounded-lg shadow w-full overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2 text-left">From</th>
                    <th class="px-4 py-2 text-left">Content</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Received At</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($receivedMessages as $message)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $message->sender->name }}</td>
                        <td class="px-4 py-2">
                            {{ $message->content }}
                            @if ($message->parent)
                                <span class="text-sm text-gray-500">(Replying to: {{ Str::limit($message->parent->content, 50) }})</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ ucfirst($message->status) }}</td>
                        <td class="px-4 py-2">{{ $message->created_at->format('M d, Y H:i') }}</td>
                        <td class="px-4 py-2">
                            @if (!$message->parent_id)
                                <a href="{{ route('messages.create', $message->id) }}" class="btn btn-modify">Reply</a>
                            @endif
                        </td>
                    </tr>
                    @foreach ($message->replies as $reply)
                        <tr class="border-b bg-gray-100">
                            <td class="px-4 py-2 pl-8">{{ $reply->sender->name }}</td>
                            <td class="px-4 py-2">{{ $reply->content }} <span class="text-sm text-gray-500">(Reply)</span></td>
                            <td class="px-4 py-2">{{ ucfirst($reply->status) }}</td>
                            <td class="px-4 py-2">{{ $reply->created_at->format('M d, Y H:i') }}</td>
                            <td class="px-4 py-2"></td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-2 text-center text-gray-600">No received messages yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection