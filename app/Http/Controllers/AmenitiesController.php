<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Amenity;


class AmenitiesController extends Controller
{
   public function index()
    {
        $amenities = Amenity::orderBy('name')->get();
        return view('amenities.index', compact('amenities'));
    }

    // Show form to create a new amenity
    public function create()
    {
        return view('amenities.create');
    }

    // Store a new amenity
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:amenities,name',
            'description' => 'nullable|string|max:1000',
        ]);

        Amenity::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('amenities.index')->with('success', 'Amenity added successfully!');
    }

    // Show a specific amenity
    public function show(Amenity $amenity)
    {
        return view('amenities.show', compact('amenity'));
    }

    // Show form to edit an amenity
    public function edit(Amenity $amenity)
    {
        return view('amenities.edit', compact('amenity'));
    }

    // Update an amenity
    public function update(Request $request, Amenity $amenity)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:amenities,name,' . $amenity->id,
            'description' => 'nullable|string|max:1000',
        ]);

        $amenity->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('amenities.index')->with('success', 'Amenity updated successfully!');
    }

    // Delete an amenity
    public function destroy(Amenity $amenity)
    {
        $amenity->delete();
        return redirect()->route('amenities.index')->with('success', 'Amenity deleted successfully!');
    }
}
