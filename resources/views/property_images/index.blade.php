@extends('layouts.app')

@section('title', "Images for {$listing->name} - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Images for {{ $listing->name }}</h1>
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif
    <a href="{{ route('property_images.create', $listing) }}" class="btn btn-add mb-6 inline-block">Add New Image</a>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 w-full">
        @forelse ($images as $image)
            <div class="bg-white p-4 rounded-lg shadow">
                <img src="{{ asset('storage/' . $image->image_path) }}" alt="Property Image" class="w-full h-48 object-cover rounded-lg mb-2">
                <p><strong>Profile:</strong> {{ $image->is_profile ? 'Yes' : 'No' }}</p>
                <p><strong>Order:</strong> {{ $image->order }}</p>
                <div class="mt-2 flex flex-wrap gap-2">
                    <a href="{{ route('property_images.show', [$listing, $image]) }}" class="btn btn-show">View</a>
                    <a href="{{ route('property_images.edit', [$listing, $image]) }}" class="btn btn-edit">Edit</a>
                    <form action="{{ route('property_images.destroy', [$listing, $image]) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p>No images yet.</p>
        @endforelse
    </div>
    <a href="{{ route('listings.show', $listing) }}" class="btn btn-show mt-6 inline-block">Back to Listing</a>
</div>
@endsection