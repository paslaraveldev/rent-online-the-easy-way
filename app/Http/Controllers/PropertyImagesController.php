<?php

namespace App\Http\Controllers;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use App\Models\Listing;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;




class PropertyImagesController extends Controller
{ public function index(Listing $listing)
    {
        $this->authorizeListing($listing);
        $images = $listing->images()->orderBy('is_profile', 'desc')->orderBy('order')->get();
        return view('property_images.index', compact('listing', 'images'));
    }

    public function create(Listing $listing)
    {
        $this->authorizeListing($listing);
        return view('property_images.create', compact('listing'));
    }

   public function store(Request $request, Listing $listing)
{
    $this->authorizeListing($listing);

    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:7168', // 7MB
        'is_profile' => 'boolean',
        'order' => 'integer|min:0|nullable',
    ]);

    try {
        $imageFile = $request->file('image');
        $filename = time() . '.' . $imageFile->getClientOriginalExtension();
        $path = 'images/listings/' . $listing->id . '/' . $filename;

        // Create a new ImageManager instance with the GD driver
        $manager = ImageManager::gd();

        // Resize the image
        $image = $manager->read($imageFile)->cover(300, 150);

        // Store the resized image
        Storage::disk('public')->put($path, (string) $image->encode());

        if ($request->boolean('is_profile')) {
            $listing->images()->where('is_profile', true)->update(['is_profile' => false]);
        }

        $listing->images()->create([
            'image_path' => $path,
            'is_profile' => $request->boolean('is_profile', false),
            'order' => $request->input('order', 0),
        ]);

        return redirect()->route('property_images.index', $listing)->with('success', 'Image added successfully!');
    } catch (\Exception $e) {
        return back()->withErrors(['image' => 'Image processing failed: ' . $e->getMessage()]);
    }
}


    public function edit(Listing $listing, PropertyImage $propertyImage)
    {
        $this->authorizeListing($listing);
        if ($propertyImage->listing_id !== $listing->id) {
            return abort(404, 'Image not found.');
        }
        return view('property_images.edit', compact('listing', 'propertyImage'));
    }

  public function update(Request $request, Listing $listing, PropertyImage $propertyImage)
{
    $this->authorizeListing($listing);

    if ($propertyImage->listing_id !== $listing->id) {
        return abort(404, 'Image not found.');
    }

    $request->validate([
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:7168',
        'is_profile' => 'boolean',
        'order' => 'integer|min:0|nullable',
    ]);

    try {
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($propertyImage->image_path);

            $imageFile = $request->file('image');
            $filename = time() . '.' . $imageFile->getClientOriginalExtension();
            $path = 'images/listings/' . $listing->id . '/' . $filename;

            $manager = ImageManager::gd();
            $image = $manager->read($imageFile)->cover(300, 150);

            Storage::disk('public')->put($path, (string) $image->encode());

            $propertyImage->image_path = $path;
        }

        if ($request->boolean('is_profile') && !$propertyImage->is_profile) {
            $listing->images()->where('id', '!=', $propertyImage->id)->update(['is_profile' => false]);
        }

        $propertyImage->update([
            'is_profile' => $request->boolean('is_profile', $propertyImage->is_profile),
            'order' => $request->input('order', $propertyImage->order),
        ]);

        return redirect()->route('property_images.index', $listing)->with('success', 'Image updated successfully!');
    } catch (\Exception $e) {
        return back()->withErrors(['image' => 'Image processing failed: ' . $e->getMessage()]);
    }
}


    public function destroy(Listing $listing, PropertyImage $propertyImage)
    {
        $this->authorizeListing($listing);
        if ($propertyImage->listing_id !== $listing->id) {
            return abort(404, 'Image not found.');
        }

        Storage::disk('public')->delete($propertyImage->image_path);
        $propertyImage->delete();

        return redirect()->route('property_images.index', $listing)->with('success', 'Image deleted successfully!');
    }

    private function authorizeListing(Listing $listing)
    {
        if ($listing->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
