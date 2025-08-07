<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $listing->name }} - StayEasy Mbarara</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
    <style>
        #map { height: 300px; width: 100%; }
        .star-filled { color: #facc15; }
        .star-empty { color: #d1d5db; }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">{{ $listing->name }}</h1>
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
                {{ session('success') }}
            </div>
        @endif
        <div class="bg-white p-6 rounded-lg shadow">
            <p><strong>Type:</strong> {{ ucfirst($listing->type) }}</p>
            <p><strong>Description:</strong> {{ $listing->description ?? 'N/A' }}</p>
            <p><strong>Price:</strong> {{ number_format($listing->price, 2) }} {{ $listing->currency }} {{ $listing->unit }}</p>
            <p><strong>Address:</strong> {{ $listing->address }}</p>
            <p><strong>Availability:</strong> {{ $listing->availability ? 'Yes' : 'No' }}</p>
            <div class="mt-4">
                <label class="block text-gray-700">Location</label>
                <div id="map"></div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-6">
                <a href="{{ route('listings.edit', $listing) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Edit</a>
                <a href="{{ route('bookings.create', $listing) }}" class="bg-blue-500 text-white px-4 py-2 rounded ml-2 hover:bg-blue-600">Book Now</a>
                <a href="{{ route('reviews.create', $listing) }}" class="bg-purple-500 text-white px-4 py-2 rounded ml-2 hover:bg-purple-600">Write a Review</a>
                <form action="{{ route('favorites.toggle', $listing) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded ml-2 hover:bg-red-600">
                        {{ Auth::user()->favorites()->where('listing_id', $listing->id)->exists() ? 'Unfavorite' : 'Favorite' }}
                    </button>
                </form>
                <a href="{{ route('listings.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded ml-2 hover:bg-gray-600">Back to Listings</a>
            </div>

            <!-- Display Reviews -->
            <div class="mt-8">
                <h2 class="text-2xl font-bold mb-4">Reviews 
                    <span>
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= round($listing->average_rating) ? 'star-filled' : 'star-empty' }}"></i>
                        @endfor
                        ({{ number_format($listing->average_rating, 1) }})
                    </span>
                </h2>
                @forelse ($listing->reviews as $review)
                    <div class="bg-gray-50 p-4 rounded-lg mb-4">
                        <p>
                            <strong>{{ $review->user->name }}</strong> - 
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $review->rating ? 'star-filled' : 'star-empty' }}"></i>
                            @endfor
                        </p>
                        <p>{{ $review->review ?? 'No comment provided.' }}</p>
                        <p class="text-sm text-gray-500">Posted on {{ $review->created_at->format('M d, Y') }}</p>
                    </div>
                @empty
                    <p>No reviews yet.</p>
                @endforelse
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map').setView([{{ $listing->latitude }}, {{ $listing->longitude }}], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
        L.marker([{{ $listing->latitude }}, {{ $listing->longitude }}]).addTo(map);
    </script>
</body>
</html>