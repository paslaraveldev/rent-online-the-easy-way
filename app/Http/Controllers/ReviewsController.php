<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NewReviewNotification;

class ReviewsController extends Controller
{
   // Display all reviews (for the authenticated user's reviews and their listings' reviews)
    public function index()
    {
        $user = Auth::user();
        $userReviews = Review::where('user_id', $user->id)->with('listing')->get();
        $listingReviews = Review::whereIn('listing_id', $user->listings->pluck('id'))->with(['listing', 'user'])->get();

        return view('reviews.index', compact('userReviews', 'listingReviews'));
    }

    // Show form to create a review for a specific listing
    public function create(Listing $listing)
    {
        return view('reviews.create', compact('listing'));
    }

    // Store a new review
   public function store(Request $request, Listing $listing)
    {
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'review' => 'nullable|string|max:1000',
        ]);

        if ($listing->reviews()->where('user_id', Auth::id())->exists()) {
            return redirect()->back()->withErrors(['review' => 'You have already reviewed this listing.']);
        }

        $review = Review::create([
            'user_id' => Auth::id(),
            'listing_id' => $listing->id,
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        // Notify the listing owner
        $listing->user->notify(new NewReviewNotification($review));

        return redirect()->route('listings.show', $listing)->with('success', 'Review submitted successfully!');
    }

    // Show a specific review
    public function show(Review $review)
    {
        $this->authorizeReview($review);
        return view('reviews.show', compact('review'));
    }

    // Show form to edit a review
    public function edit(Review $review)
    {
        $this->authorizeReview($review);
        return view('reviews.edit', compact('review'));
    }

    // Update a review
    public function update(Request $request, Review $review)
    {
        $this->authorizeReview($review);

        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'review' => 'nullable|string|max:1000',
        ]);

        $review->update([
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return redirect()->route('reviews.index')->with('success', 'Review updated successfully!');
    }

    // Delete a review
    public function destroy(Review $review)
    {
        $this->authorizeReview($review);
        $review->delete();
        return redirect()->route('reviews.index')->with('success', 'Review deleted successfully!');
    }

    // Helper method to authorize actions
    private function authorizeReview(Review $review)
    {
        $user = Auth::user();
        $isReviewer = $review->user_id === $user->id;
        $isOwner = $user->listings->pluck('id')->contains($review->listing_id);

        if (!$isReviewer && !$isOwner) {
            abort(403, 'You are not authorized to perform this action.');
        }
    }
}
