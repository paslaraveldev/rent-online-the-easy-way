@extends('layouts.app')

@section('title', "Review for {$review->listing->name} - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Review for {{ $review->listing->name }}</h1>
    <div class="bg-white p-6 rounded-lg shadow w-full">
        <p><strong>Reviewer:</strong> {{ $review->user->name }}</p>
        <p><strong>Rating:</strong> {{ $review->rating }}/5</p>
        <p><strong>Review:</strong> {{ $review->review ?? 'No comment provided.' }}</p>
        <p><strong>Posted on:</strong> {{ $review->created_at->format('M d, Y') }}</p>
        <div class="mt-6 flex flex-wrap gap-2">
            @if (Auth::id() === $review->user_id)
                <a href="{{ route('reviews.edit', $review) }}" class="btn btn-edit">Edit</a>
                <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            @endif
            <a href="{{ route('reviews.index') }}" class="btn btn-show">Back to Reviews</a>
        </div>
    </div>
</div>
@endsection