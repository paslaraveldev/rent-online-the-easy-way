<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Listing;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantReviewController extends Controller
{
    // Show all reviews for the tenant (optional)
    public function index()
    {
        $reviews = Auth::user()->reviews()->with('listing')->latest()->paginate(10);
        return view('tenants.reviews.index', compact('reviews'));
    }

    // Store a new review
    public function store(Request $request)
{
    $request->validate([
        'listing_id' => 'required|exists:listings,id',
        'rating' => 'required|integer|between:1,5',
        'review' => 'nullable|string|max:1000',
    ]);

    $listing = Listing::findOrFail($request->listing_id);

    if (Review::where('user_id', Auth::id())->where('listing_id', $listing->id)->exists()) {
        return redirect()->back()->with('error', 'You have already reviewed this listing.');
    }

    Review::create([
        'user_id' => Auth::id(),
        'listing_id' => $listing->id,
        'rating' => $request->rating,
        'review' => $request->review,
    ]);

    return redirect()->route('tenant.reviews.index')->with('success', 'Review submitted successfully!');

    }
}
