<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\Amenity;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ListingAvailabilityNotification;

class ListingsController extends Controller
{
      public function index(Request $request)
    {
        $query = Listing::with(['category', 'amenities']);

        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $listings = $query->get();
        $categories = Category::orderBy('name')->get();

        return view('listings.index', compact('listings', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $amenities = Amenity::orderBy('name')->get();
        return view('listings.create', compact('categories', 'amenities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:apartment,hotel,restaurant',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'unit' => 'required|string|max:50',
            'address' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'availability' => 'boolean',
            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',
        ]);

        $listing = Listing::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
            'price' => $request->price,
            'currency' => $request->currency,
            'unit' => $request->unit,
            'address' => $request->address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'availability' => $request->boolean('availability', true),
            'user_id' => Auth::id(),
        ]);

        if ($request->has('amenities')) {
            $listing->amenities()->sync($request->amenities);
        }

        return redirect()->route('listings.index')->with('success', 'Listing created successfully!');
    }

    public function show(Listing $listing)
    {
        $listing->load('category', 'amenities', 'reviews.user', 'images','likes');
        return view('listings.show', compact('listing'));
    }

    public function edit(Listing $listing)
    {
        $this->authorizeListing($listing);
        $categories = Category::orderBy('name')->get();
        $amenities = Amenity::orderBy('name')->get();
        return view('listings.edit', compact('listing', 'categories', 'amenities'));
    }

    public function update(Request $request, Listing $listing)
    {
        $this->authorizeListing($listing);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:apartment,hotel,restaurant',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'unit' => 'required|string|max:50',
            'address' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'availability' => 'boolean',
            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',
        ]);

        $oldAvailability = $listing->availability; // Store old value
        $listing->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
            'price' => $request->price,
            'currency' => $request->currency,
            'unit' => $request->unit,
            'address' => $request->address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'availability' => $request->boolean('availability', $listing->availability),
        ]);

        $listing->amenities()->sync($request->amenities ?? []);

        // Notify favorited users if availability changed
        if ($listing->availability !== $oldAvailability) {
            foreach ($listing->favoritedBy as $user) {
                $user->notify(new ListingAvailabilityNotification($listing));
            }
        }

        return redirect()->route('listings.show', $listing)->with('success', 'Listing updated successfully!');
    }

    public function destroy(Listing $listing)
    {
        $this->authorizeListing($listing);
        $listing->delete();
        return redirect()->route('listings.index')->with('success', 'Listing deleted successfully!');
    }

    private function authorizeListing(Listing $listing)
    {
        if ($listing->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
