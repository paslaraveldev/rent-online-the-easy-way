@extends('layouts.app')

@section('title', "{$listing->name} - StayEasy Mbarara")

@section('content')
<div class="dashboard-section" id="listings">
    <h1 class="text-3xl font-bold mb-6">{{ $listing->name }}</h1>
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="bg-white p-6 rounded-lg shadow w-full">
        <!-- Images Section -->
        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-2">Images</h2>
            <div class="flex flex-wrap gap-4">
                @if ($listing->profileImage)
                    <div class="image-card">
                        <img src="{{ asset('storage/' . $listing->profileImage->image_path) }}" alt="{{ $listing->name }} Profile" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="image-card bg-gray-200 flex items-center justify-center">
                        <p>No profile image</p>
                    </div>
                @endif
                @foreach ($listing->otherImages as $image)
                    <div class="image-card">
                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $listing->name }} Image" class="w-full h-full object-cover">
                    </div>
                @endforeach
            </div>
        </div>

        <p><strong>Category:</strong> {{ $listing->category->name }}</p>
        <p><strong>Type:</strong> {{ ucfirst($listing->type) }}</p>
        <p><strong>Description:</strong> {{ $listing->description ?? 'N/A' }}</p>
        <p><strong>Price:</strong> {{ number_format($listing->price, 2) }} {{ $listing->currency }} {{ $listing->unit }}</p>
        <p><strong>Address:</strong> {{ $listing->address }}</p>
        <p><strong>Availability:</strong> {{ $listing->availability ? 'Yes' : 'No' }}</p>
        
        <!-- Amenities Section -->
        <div class="mt-4">
            <h2 class="text-xl font-semibold mb-2">Amenities</h2>
            @if ($listing->amenities->isNotEmpty())
                <div class="flex flex-wrap gap-4">
                    @foreach ($listing->amenities as $amenity)
                        <span class="text-sm bg-gray-100 px-2 py-1 rounded truncate">{{ $amenity->name }} {{ $amenity->description ? " - " . $amenity->description : '' }}</span>
                    @endforeach
                </div>
            @else
                <p>No amenities assigned.</p>
            @endif
        </div>

        <!-- Location Section -->
        <div class="mt-4 w-full">
            <label class="block text-sm font-medium">Location</label>
            <div id="map" class="mt-1 w-full" style="max-width: 100%; height: 300px;"></div>
        </div>

        <!-- Likes Section -->
        <div class="mt-4">
            <p><strong>Likes:</strong> {{ $listing->likes()->count() }}</p>
            @auth
                <form action="{{ route('likes.toggle', $listing) }}" method="POST" class="inline">
                    @csrf
                    @if (Auth::user()->likes()->where('listing_id', $listing->id)->exists())
                        <button type="submit" class="btn btn-delete">Unlike</button>
                    @else
                        <button type="submit" class="btn btn-add">Like</button>
                    @endif
                </form>
            @else
                <p><a href="{{ route('login') }}" class="text-blue-500 hover:text-blue-700">Log in</a> to like this listing.</p>
            @endauth
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('listings.edit', $listing) }}" class="btn btn-edit">Edit</a>
            <a href="{{ route('bookings.create', $listing) }}" class="btn btn-show">Book Now</a>
            <a href="{{ route('reviews.create', $listing) }}" class="btn btn-modify">Write a Review</a>
            <form action="{{ route('favorites.toggle', $listing) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn btn-delete">
                    {{ Auth::user() && Auth::user()->favorites()->where('listing_id', $listing->id)->exists() ? 'Unfavorite' : 'Favorite' }}
                </button>
            </form>
            <form action="{{ route('favorites.store', $listing) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn btn-add {{ Auth::user() && Auth::user()->favorites()->where('listing_id', $listing->id)->exists() ? 'opacity-50 cursor-not-allowed' : '' }}"
                        {{ Auth::user() && Auth::user()->favorites()->where('listing_id', $listing->id)->exists() ? 'disabled' : '' }}>
                    Add to Favorites
                </button>
            </form>
            <a href="{{ route('property_images.index', $listing) }}" class="btn btn-show">Manage Images</a>
            <a href="{{ route('listings.index') }}" class="btn btn-show">Back to Listings</a>
        </div>

        <!-- Reviews Section -->
        <div class="mt-8">
            <h2 class="text-2xl font-bold mb-4">Reviews
                <span>
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= round($listing->average_rating) ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                    @endfor
                    ({{ number_format($listing->average_rating, 1) }})
                </span>
            </h2>
            @forelse ($listing->reviews as $review)
                <div class="bg-gray-50 p-4 rounded-lg mb-4">
                    <p>
                        <strong>{{ $review->user->name }}</strong> -
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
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
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const map = L.map('map').setView([{{ $listing->latitude }}, {{ $listing->longitude }}], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    L.marker([{{ $listing->latitude }}, {{ $listing->longitude }}]).addTo(map);
</script>
@endsection