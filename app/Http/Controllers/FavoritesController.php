<?php

namespace App\Http\Controllers;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoritesController extends Controller
{
    // Display all favorited listings for the authenticated user
    public function index()
    {
        $favorites = Auth::user()->favorites()->with('favoritedBy')->get();
        return view('favorites.index', compact('favorites'));
    }

    // Add a listing to favorites
    public function store(Request $request, Listing $listing)
    {
        $user = Auth::user();

        if ($user->favorites()->where('listing_id', $listing->id)->exists()) {
            return redirect()->back()->with('error', 'This listing is already in your favorites.');
        }

        $user->favorites()->attach($listing->id);

        return redirect()->route('favorites.index')->with('success', 'Listing added to favorites!');
    }

    // Remove a listing from favorites
    public function destroy(Listing $listing)
    {
        $user = Auth::user();

        if (!$user->favorites()->where('listing_id', $listing->id)->exists()) {
            return redirect()->back()->with('error', 'This listing is not in your favorites.');
        }

        $user->favorites()->detach($listing->id);

        return redirect()->route('favorites.index')->with('success', 'Listing removed from favorites!');
    }

    // Toggle favorite status (convenience method)
    public function toggle(Request $request, Listing $listing)
    {
        $user = Auth::user();
        $isFavorited = $user->favorites()->where('listing_id', $listing->id)->exists();

        if ($isFavorited) {
            $user->favorites()->detach($listing->id);
            $message = 'Removed from favorites.';
        } else {
            $user->favorites()->attach($listing->id);
            $message = 'Added to favorites!';
        }

        return redirect()->back()->with('success', $message);
    }
}
