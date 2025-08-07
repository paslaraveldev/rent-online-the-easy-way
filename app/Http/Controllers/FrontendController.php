<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontendController extends Controller
{
    // Display the homepage with featured listings
    public function index(Request $request)
    {
        $query = Listing::with(['category', 'amenities', 'profileImage', 'reviews', 'likes'])
            ->where('availability', true); // Only available listings

        // Search filter
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('address', 'like', '%' . $request->search . '%');
            });
        }

        // Type filter
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Price filter
        if ($request->has('price') && $request->price !== 'all') {
            switch ($request->price) {
                case 'low':
                    $query->where('price', '<', 50000);
                    break;
                case 'mid':
                    $query->whereBetween('price', [50000, 200000]);
                    break;
                case 'high':
                    $query->where('price', '>', 200000);
                    break;
            }
        }

        $listings = $query->orderBy('created_at', 'desc')->take(3)->get(); // Limit to 3 featured listings
        $categories = Category::orderBy('name')->get();

        return view('frontend.index', compact('listings', 'categories'));
    }
}
