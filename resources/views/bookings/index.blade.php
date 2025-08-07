@extends('layouts.app')

@section('title', "Bookings - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Your Bookings</h1>
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (!Auth::user()->isOwner())
        <!-- Guest Bookings -->
        <h2 class="text-2xl font-semibold mb-4">My Bookings</h2>
        <div class="listings-table mb-6">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left">Listing</th>
                        <th class="px-4 py-2 text-left">Check-In</th>
                        <th class="px-4 py-2 text-left">Check-Out</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($guestBookings as $booking)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $booking->listing->name }}</td>
                            <td class="px-4 py-2">{{ $booking->check_in }}</td>
                            <td class="px-4 py-2">{{ $booking->check_out }}</td>
                            <td class="px-4 py-2">{{ ucfirst($booking->status) }}</td>
                            <td class="px-4 py-2 flex gap-2">
                                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-show">View</a>
                                @if ($booking->status === 'pending')
                                    <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Cancel</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-2 text-center">No bookings yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    @if (Auth::user()->isOwner())
        <!-- Owner Bookings -->
        <h2 class="text-2xl font-semibold mb-4">Bookings for My Listings</h2>
        <div class="listings-table">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left">Listing</th>
                        <th class="px-4 py-2 text-left">Guest</th>
                        <th class="px-4 py-2 text-left">Check-In</th>
                        <th class="px-4 py-2 text-left">Check-Out</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ownerBookings as $booking)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $booking->listing->name }}</td>
                            <td class="px-4 py-2">{{ $booking->user->name }}</td>
                            <td class="px-4 py-2">{{ $booking->check_in }}</td>
                            <td class="px-4 py-2">{{ $booking->check_out }}</td>
                            <td class="px-4 py-2">{{ ucfirst($booking->status) }}</td>
                            <td class="px-4 py-2 flex gap-2">
                                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-show">View</a>
                                @if ($booking->status === 'pending')
                                    <form action="{{ route('bookings.update', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="confirmed">
                                        <button type="submit" class="btn btn-add" onclick="return confirm('Confirm this booking?')">Confirm</button>
                                    </form>
                                    <form action="{{ route('bookings.update', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn btn-delete" onclick="return confirm('Cancel this booking?')">Cancel</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-2 text-center">No bookings for your listings yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    <a href="{{ route('listings.index') }}" class="btn btn-show mt-6 inline-block">Back to Listings</a>
</div>
@endsection