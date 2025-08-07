@extends('layouts.app')

@section('title', "Edit Review for {$review->listing->name} - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Edit Review for {{ $review->listing->name }}</h1>
    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('reviews.update', $review) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label class="block text-sm font-medium">Rating (1-5)</label>
            <select name="rating" class="mt-1 block w-full p-2 border rounded @error('rating') error @enderror" required>
                <option value="1" {{ old('rating', $review->rating) == 1 ? 'selected' : '' }}>1 Star</option>
                <option value="2" {{ old('rating', $review->rating) == 2 ? 'selected' : '' }}>2 Stars</option>
                <option value="3" {{ old('rating', $review->rating) == 3 ? 'selected' : '' }}>3 Stars</option>
                <option value="4" {{ old('rating', $review->rating) == 4 ? 'selected' : '' }}>4 Stars</option>
                <option value="5" {{ old('rating', $review->rating) == 5 ? 'selected' : '' }}>5 Stars</option>
            </select>
            @error('rating') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label class="block text-sm font-medium">Review</label>
            <textarea name="review" class="mt-1 block w-full p-2 border rounded @error('review') error @enderror" rows="5">{{ old('review', $review->review) }}</textarea>
            @error('review') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div class="flex justify-end space-x-2">
            <a href="{{ route('reviews.show', $review) }}" class="btn btn-show">Cancel</a>
            <button type="submit" class="btn btn-edit">Update Review</button>
        </div>
    </form>
</div>
@endsection