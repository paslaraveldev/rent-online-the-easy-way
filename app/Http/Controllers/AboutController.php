<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class AboutController extends Controller
{
 // Display the About Us page for guests (Public View)
    public function index()
    {
        $about = AboutUs::first();
        $teamMembers = Team::all(); // Fetch all team members independently
        return view('about', compact('about', 'teamMembers'));
    }

    // Display the About Us page for admin (Admin View)
    public function adminIndex()
    {
        $about = AboutUs::first();
        return view('admin.about.index', compact('about'));
    }

    // Show the form to create a new About Us entry (Admin)
    public function create()
    {
        if (AboutUs::exists()) {
            return redirect()->route('about.edit', AboutUs::first()->id)
                ->with('info', 'An About Us entry already exists. You can edit it.');
        }
        return view('admin.about.create');
    }

    // Store a new About Us entry (Admin)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'headline' => 'required|string|max:255',
            'subheadline' => 'required|string|max:255',
            'hero_image' => 'nullable|image|max:2048',
            'story_title' => 'required|string|max:255',
            'story_content' => 'required|string',
            'mission_title' => 'required|string|max:255',
            'mission_content' => 'required|string',
            'vision_title' => 'required|string|max:255',
            'vision_content' => 'required|string',
            'offer_title' => 'required|string|max:255',
            'tenant_offer' => 'required|string',
            'owner_offer' => 'required|string',
            'values_title' => 'required|string|max:255',
            'values' => 'required|string',
            'cta_title' => 'required|string|max:255',
            'cta_content' => 'required|string',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:255',
        ]);

        if ($request->hasFile('hero_image')) {
            $validated['hero_image'] = $request->file('hero_image')->store('about', 'public');
        }

        $about = AboutUs::create($validated);

        return redirect()->route('about.edit', $about->id)
            ->with('success', 'About Us content created successfully.');
    }

    // Show the form to edit the About Us entry (Admin)
    public function edit($id)
    {
        $about = AboutUs::findOrFail($id);
        return view('admin.about.edit', compact('about'));
    }

    // Update the About Us entry (Admin)
    public function update(Request $request, $id)
    {
        $about = AboutUs::findOrFail($id);

        $validated = $request->validate([
            'headline' => 'required|string|max:255',
            'subheadline' => 'required|string|max:255',
            'hero_image' => 'nullable|image|max:2048',
            'story_title' => 'required|string|max:255',
            'story_content' => 'required|string',
            'mission_title' => 'required|string|max:255',
            'mission_content' => 'required|string',
            'vision_title' => 'required|string|max:255',
            'vision_content' => 'required|string',
            'offer_title' => 'required|string|max:255',
            'tenant_offer' => 'required|string',
            'owner_offer' => 'required|string',
            'values_title' => 'required|string|max:255',
            'values' => 'required|string',
            'cta_title' => 'required|string|max:255',
            'cta_content' => 'required|string',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:255',
        ]);

        if ($request->hasFile('hero_image')) {
            if ($about->hero_image) {
                Storage::disk('public')->delete($about->hero_image);
            }
            $validated['hero_image'] = $request->file('hero_image')->store('about', 'public');
        }

        $about->update($validated);

        return redirect()->route('about.edit', $about->id)
            ->with('success', 'About Us content updated successfully.');
    }

    // Delete the About Us entry (Admin)
    public function destroy($id)
    {
        $about = AboutUs::findOrFail($id);
        
        if ($about->hero_image) {
            Storage::disk('public')->delete($about->hero_image);
        }
        $about->delete();

        return redirect()->route('about.adminIndex')->with('success', 'About Us content deleted successfully.');
    }

    // Show the About Us entry (Admin - Detailed view)
    public function show($id)
    {
        $about = AboutUs::findOrFail($id);
        return view('admin.about.show', compact('about'));
    }
}
