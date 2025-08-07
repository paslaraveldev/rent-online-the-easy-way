@extends('layouts.app')

@section('title', "Edit {$amenity->name} - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Edit {{ $amenity->name }}</h1>
    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('amenities.update', $amenity) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name" class="block text-sm font-medium">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $amenity->name) }}" class="mt-1 block w-full p-2 border rounded @error('name') error @enderror" required>
            @error('name') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label for="description" class="block text-sm font-medium">Description (optional)</label>
            <textarea name="description" id="description" class="mt-1 block w-full p-2 border rounded @error('description') error @enderror" rows="4">{{ old('description', $amenity->description) }}</textarea>
            @error('description') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div class="flex justify-end space-x-2">
            <a href="{{ route('amenities.index') }}" class="btn btn-show">Cancel</a>
            <button type="submit" class="btn btn-edit">Update Amenity</button>
        </div>
    </form>
</div>
@endsection