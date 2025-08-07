<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Policy;


class PolicyController extends Controller
{
   // Middleware to restrict access to authenticated admins
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || auth()->user()->role !== 'admin') {
                abort(403, 'Unauthorized action. Only admins can manage policies.');
            }
            return $next($request);
        });
    }

    // Display a listing of policies
    public function index()
    {
        $policies = Policy::all();
        return view('admin.policies.index', compact('policies'));
    }

    // Show the form for creating a new policy
    public function create()
    {
        return view('admin.policies.create');
    }

    // Store a newly created policy in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:policy,guideline',
            'category' => 'nullable|string|max:255',
            'version' => 'required|string|max:10',
            'priority' => 'required|integer|min:1|max:10',
            'applies_to' => 'required|in:owner,tenants,both',
            'region' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean', // Changed to nullable to allow absence
            'effective_date' => 'nullable|date',
            'expiration_date' => 'nullable|date|after_or_equal:effective_date',
        ]);

        // Explicitly set is_active to false if not present in request
        $validated['is_active'] = $request->has('is_active') ? true : false;

        Policy::create($validated);

        return redirect()->route('policies.index')->with('success', 'Policy created successfully.');
    }

    // Display the specified policy
    public function show(Policy $policy)
    {
        return view('admin.policies.show', compact('policy'));
    }

    // Show the form for editing the specified policy
    public function edit(Policy $policy)
    {
        return view('admin.policies.edit', compact('policy'));
    }

    // Update the specified policy in storage
    public function update(Request $request, Policy $policy)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:policy,guideline',
            'category' => 'nullable|string|max:255',
            'version' => 'required|string|max:10',
            'priority' => 'required|integer|min:1|max:10',
            'applies_to' => 'required|in:owner,tenants,both',
            'region' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean', // Changed to nullable to allow absence
            'effective_date' => 'nullable|date',
            'expiration_date' => 'nullable|date|after_or_equal:effective_date',
        ]);

        // Explicitly set is_active to false if not present in request
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $policy->update($validated);

        return redirect()->route('policies.index')->with('success', 'Policy updated successfully.');
    }

    // Remove the specified policy from storage
    public function destroy(Policy $policy)
    {
        $policy->delete();
        return redirect()->route('policies.index')->with('success', 'Policy deleted successfully.');
    }
}
