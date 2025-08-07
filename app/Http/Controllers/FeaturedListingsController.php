<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;
use Illuminate\Support\Facades\Auth;

class FeaturedListingsController extends Controller
{
    public function roomsApartments(Request $request)
    {
        $listings = Listing::with(['profileImage', 'reviews', 'likes'])
            ->where('availability', true)
            ->whereIn('type', ['rental', 'apartment'])
            ->latest()
            ->limit(10)
            ->get();

        return view('featured.rooms-apartments', [
            'listings' => $listings,
            'sectionId' => 'find-room'
        ]);
    }

    public function hotelsRestaurants(Request $request)
    {
        $listings = Listing::with(['profileImage', 'reviews', 'likes'])
            ->where('availability', true)
            ->whereIn('type', ['hotel', 'restaurant'])
            ->latest()
            ->limit(10)
            ->get();

        return view('featured.hotels-restaurants', [
            'listings' => $listings,
            'sectionId' => 'hotels-restaurants'
        ]);
    }
}
