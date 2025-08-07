@extends('layouts.app')

@section('title', "Add Image to {$listing->name} - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Add Image to {{ $listing->name }}</h1>
    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('property_images.store', $listing) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="form-group">
            <label for="image" class="block text-sm font-medium">Image File</label>
            <input type="file" name="image" id="image" class="mt-1 block w-full p-2 border rounded @error('image') error @enderror" required>
            @error('image') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label class="flex items-center">
                <input type="checkbox" name="is_profile" value="1" class="mr-2" {{ old('is_profile') ? 'checked' : '' }}>
                <span class="text-sm font-medium">Set as Profile Image</span>
            </label>
        </div>
        <div class="form-group">
            <label for="order" class="block text-sm font-medium">Order</label>
            <input type="number" name="order" id="order" value="{{ old('order', 0) }}" min="0" class="mt-1 block w-full p-2 border rounded @error('order') error @enderror">
            @error('order') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div class="flex justify-end space-x-2">
            <a href="{{ route('property_images.index', $listing) }}" class="btn btn-show">Cancel</a>
            <button type="submit" class="btn btn-add">Add Image</button>
        </div>
    </form>
</div>
@endsection