@extends('layouts.app')

@section('title', "{$amenity->name} - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">{{ $amenity->name }}</h1>
    <div class="bg-white p-6 rounded-lg shadow w-full">
        <p><strong>Name:</strong> {{ $amenity->name }}</p>
        <p><strong>Description:</strong> {{ $amenity->description ?? 'N/A' }}</p>
        <p><strong>Created:</strong> {{ $amenity->created_at->format('M d, Y') }}</p>
        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('amenities.edit', $amenity) }}" class="btn btn-edit">Edit</a>
            <form action="{{ route('amenities.destroy', $amenity) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('amenities.index') }}" class="btn btn-show">Back to Amenities</a>
        </div>
    </div>
</div>
@endsection