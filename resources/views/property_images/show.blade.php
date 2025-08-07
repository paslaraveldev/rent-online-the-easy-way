@extends('layouts.app')

@section('title', "Image for {$listing->name} - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Image for {{ $listing->name }}</h1>
    <div class="bg-white p-6 rounded-lg shadow w-full">
        <img src="{{ asset('storage/' . $propertyImage->image_path) }}" alt="Property Image" class="w-full h-64 object-cover rounded-lg mb-4">
        <p><strong>Profile:</strong> {{ $propertyImage->is_profile ? 'Yes' : 'No' }}</p>
        <p><strong>Order:</strong> {{ $propertyImage->order }}</p>
        <p><strong>Uploaded:</strong> {{ $propertyImage->created_at->format('M d, Y') }}</p>
        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('property_images.edit', [$listing, $propertyImage]) }}" class="btn btn-edit">Edit</a>
            <form action="{{ route('property_images.destroy', [$listing, $propertyImage]) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('property_images.index', $listing) }}" class="btn btn-show">Back to Images</a>
        </div>
    </div>
</div>
@endsection