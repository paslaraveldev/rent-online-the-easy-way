@extends('layouts.app')

@section('content')
<div class="dashboard-section" id="listings">
    <h2 class="text-2xl font-bold mb-4">Edit {{ $listing->name }}</h2>
    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('listings.update', $listing) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
            <div class="form-group">
                <label for="category_id" class="block text-sm font-medium">Category</label>
                <select name="category_id" id="category_id" class="mt-1 block w-full @error('category_id') error @enderror" required>
                    <option value="">Select a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $listing->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <span class="error-message">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="name" class="block text-sm font-medium">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $listing->name) }}" class="mt-1 block w-full @error('name') error @enderror" required>
                @error('name') <span class="error-message">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="type" class="block text-sm font-medium">Type</label>
                <select name="type" id="type" class="mt-1 block w-full @error('type') error @enderror" required>
                    <option value="apartment" {{ old('type', $listing->type) == 'apartment' ? 'selected' : '' }}>Apartment</option>
                    <option value="hotel" {{ old('type', $listing->type) == 'hotel' ? 'selected' : '' }}>Hotel</option>
                    <option value="restaurant" {{ old('type', $listing->type) == 'restaurant' ? 'selected' : '' }}>Restaurant</option>
                </select>
                @error('type') <span class="error-message">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="price" class="block text-sm font-medium">Price</label>
                <input type="number" name="price" id="price" value="{{ old('price', $listing->price) }}" step="0.01" class="mt-1 block w-full @error('price') error @enderror" required>
                @error('price') <span class="error-message">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="currency" class="block text-sm font-medium">Currency</label>
                <input type="text" name="currency" id="currency" value="{{ old('currency', $listing->currency) }}" class="mt-1 block w-full @error('currency') error @enderror" required>
                @error('currency') <span class="error-message">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="unit" class="block text-sm font-medium">Unit (e.g., per night)</label>
                <input type="text" name="unit" id="unit" value="{{ old('unit', $listing->unit) }}" class="mt-1 block w-full @error('unit') error @enderror" required>
                @error('unit') <span class="error-message">{{ $message }}</span> @enderror
            </div>
            <div class="form-group md:col-span-2">
                <label for="address" class="block text-sm font-medium">Address</label>
                <input type="text" name="address" id="address" value="{{ old('address', $listing->address) }}" class="mt-1 block w-full @error('address') error @enderror" required>
                @error('address') <span class="error-message">{{ $message }}</span> @enderror
            </div>
            <div class="form-group md:col-span-2">
                <label for="description" class="block text-sm font-medium">Description</label>
                <textarea name="description" id="description" class="mt-1 block w-full @error('description') error @enderror" rows="4">{{ old('description', $listing->description) }}</textarea>
                @error('description') <span class="error-message">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-group w-full">
            <label class="block text-sm font-medium">Location (Click or drag marker to set)</label>
            <div id="map" class="mt-1 w-full" style="max-width: 100%; height: 200px;"></div>
            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $listing->latitude) }}" required>
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $listing->longitude) }}" required>
            <div class="text-sm mt-1">Latitude: <span id="lat-display">{{ old('latitude', $listing->latitude) }}</span>, Longitude: <span id="lng-display">{{ old('longitude', $listing->longitude) }}</span></div>
            @error('latitude') <span class="error-message">{{ $message }}</span> @enderror
            @error('longitude') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="flex items-center">
                <input type="checkbox" name="availability" value="1" {{ old('availability', $listing->availability) ? 'checked' : '' }} class="mr-2">
                <span class="text-sm font-medium">Available</span>
            </label>
        </div>

        <div class="form-group w-full">
            <label class="block text-sm font-medium">Amenities</label>
            <div class="flex flex-wrap gap-4 mt-1">
                @foreach ($amenities as $amenity)
                    <label class="flex items-center min-w-0">
                        <input type="checkbox" name="amenities[]" value="{{ $amenity->id }}" {{ $listing->amenities->contains($amenity->id) || in_array($amenity->id, old('amenities', [])) ? 'checked' : '' }} class="mr-2">
                        <span class="text-sm truncate">{{ $amenity->name }}</span>
                    </label>
                @endforeach
            </div>
            @error('amenities') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('listings.show', $listing) }}" class="btn btn-show">Cancel</a>
            <button type="submit" class="btn btn-edit">Update Listing</button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    const map = L.map('map').setView([{{ old('latitude', $listing->latitude) }}, {{ old('longitude', $listing->longitude) }}], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    const marker = L.marker([{{ old('latitude', $listing->latitude) }}, {{ old('longitude', $listing->longitude) }}], { draggable: true }).addTo(map);

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const latDisplay = document.getElementById('lat-display');
    const lngDisplay = document.getElementById('lng-display');

    marker.on('dragend', function (e) {
        const position = marker.getLatLng();
        latInput.value = position.lat;
        lngInput.value = position.lng;
        latDisplay.textContent = position.lat.toFixed(4);
        lngDisplay.textContent = position.lng.toFixed(4);
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        latInput.value = e.latlng.lat;
        lngInput.value = e.latlng.lng;
        latDisplay.textContent = e.latlng.lat.toFixed(4);
        lngDisplay.textContent = e.latlng.lng.toFixed(4);
    });
</script>
@endsection