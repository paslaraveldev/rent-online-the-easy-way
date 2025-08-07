@extends('layouts.app')

@section('title', 'Notifications - StayEasy Mbarara')

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Notifications</h1>
    <div class="flex justify-end mb-4">
        <form action="{{ route('notifications.readAll') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-modify">Mark All as Read</button>
        </form>
    </div>
    <div class="bg-white p-6 rounded-lg shadow w-full">
        @forelse ($notifications as $notification)
            <div class="border-b py-2 {{ $notification->read_at ? 'text-gray-500' : 'font-bold' }}">
                <p>
                    @if ($notification->type === 'App\Notifications\NewMessageNotification')
                        {{ $notification->data['sender_name'] }} sent you a message: "{{ $notification->data['content'] }}"
                    @elseif ($notification->type === 'App\Notifications\MessageReplyNotification')
                        {{ $notification->data['sender_name'] }} replied: "{{ $notification->data['content'] }}"
                    @elseif ($notification->type === 'App\Notifications\NewBookingNotification')
                        New booking for {{ $notification->data['listing_name'] }} by {{ $notification->data['guest_name'] }}
                    @elseif ($notification->type === 'App\Notifications\BookingStatusUpdatedNotification')
                        Booking for {{ $notification->data['listing_name'] }} is now {{ $notification->data['status'] }}
                    @elseif ($notification->type === 'App\Notifications\NewReviewNotification')
                        {{ $notification->data['reviewer_name'] }} reviewed {{ $notification->data['listing_name'] }} ({{ $notification->data['rating'] }}/5)
                    @elseif ($notification->type === 'App\Notifications\ListingAvailabilityNotification')
                        {{ $notification->data['listing_name'] }} is now {{ $notification->data['availability'] ? 'available' : 'unavailable' }}
                    @else
                        Unknown notification type
                    @endif
                </p>
                <p class="text-sm">{{ $notification->created_at->diffForHumans() }}</p>
                @if (!$notification->read_at)
                    <a href="{{ route('notifications.read', $notification->id) }}" class="text-blue-500 text-sm">Mark as Read</a>
                @endif
            </div>
        @empty
            <p>No notifications yet.</p>
        @endforelse
    </div>
</div>
@endsection