@extends('layouts.app')

@section('title', "Booking for {$booking->listing->name} - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Booking for {{ $booking->listing->name }}</h1>
    <div class="bg-white p-6 rounded-lg shadow w-full">
        <p><strong>Guest:</strong> {{ $booking->user->first_name }} {{ $booking->user->last_name }}</p>
        <p><strong>Listing:</strong> {{ $booking->listing->name }}</p>
        <p><strong>Check-In:</strong> {{ \Carbon\Carbon::parse($booking->check_in)->toDateString() }}</p>
        <p><strong>Check-Out:</strong> {{ \Carbon\Carbon::parse($booking->check_out)->toDateString() }}</p>
        <p><strong>Duration:</strong> {{ $booking->days_spent }} days</p>
        <p><strong>Price per {{ ucfirst($booking->listing->unit) }}:</strong> {{ number_format($booking->listing->price, 2) }} {{ $booking->listing->currency }}</p>
        <p><strong>Total Cost:</strong> {{ number_format($booking->total_cost, 2) }} {{ $booking->listing->currency }}</p>
        <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
        <div class="mt-4 w-full">
            <label class="block text-sm font-medium">Location</label>
            <div id="map" class="mt-1 w-full" style="max-width: 100%; height: 300px;"></div>
        </div>
        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('listings.edit', $booking->listing) }}" class="btn btn-edit">Edit Listing</a>
            <a href="{{ route('bookings.create', $booking->listing) }}" class="btn btn-modify">Book Again</a>
            <a href="{{ route('listings.index') }}" class="btn btn-show">Back to Listings</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const map = L.map('map').setView([{{ $booking->listing->latitude }}, {{ $booking->listing->longitude }}], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    L.marker([{{ $booking->listing->latitude }}, {{ $booking->listing->longitude }}]).addTo(map)
        .bindPopup('{{ $booking->listing->name }}');
</script>
@endsection