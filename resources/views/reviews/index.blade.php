@extends('layouts.app')

@section('title', "Reviews - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Your Reviews</h1>
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (!Auth::user()->isOwner())
        <!-- User Reviews -->
        <h2 class="text-2xl font-semibold mb-4">My Reviews</h2>
        <div class="listings-table mb-6">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left">Listing</th>
                        <th class="px-4 py-2 text-left">Rating</th>
                        <th class="px-4 py-2 text-left">Review</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($userReviews as $review)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $review->listing->name }}</td>
                            <td class="px-4 py-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor
                            </td>
                            <td class="px-4 py-2">{{ $review->review ?? 'N/A' }}</td>
                            <td class="px-4 py-2 flex gap-2">
                                <a href="{{ route('reviews.edit', $review) }}" class="btn btn-edit">Edit</a>
                                <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-center">You haven’t reviewed any listings yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    @if (Auth::user()->isOwner())
        <!-- Owner Reviews -->
        <h2 class="text-2xl font-semibold mb-4">Reviews for My Listings</h2>
        <div class="listings-table">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left">Listing</th>
                        <th class="px-4 py-2 text-left">Reviewer</th>
                        <th class="px-4 py-2 text-left">Rating</th>
                        <th class="px-4 py-2 text-left">Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listingReviews as $review)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $review->listing->name }}</td>
                            <td class="px-4 py-2">{{ $review->user->name }}</td>
                            <td class="px-4 py-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor
                            </td>
                            <td class="px-4 py-2">{{ $review->review ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-center">No reviews for your listings yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    <a href="{{ route('listings.index') }}" class="btn btn-show mt-6 inline-block">Back to Listings</a>
</div>
@endsection