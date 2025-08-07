<?php

namespace App\Http\Controllers;
use App\Models\Policy;
use App\Models\PolicyUser;
use App\Models\User;

use Illuminate\Http\Request;

class UserPolicyController extends Controller
{ public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || auth()->user()->role !== 'admin') {
                abort(403, 'Unauthorized action. Only admins can manage user policies.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $userPolicies = PolicyUser::with(['user', 'policy'])->get();
        return view('admin.user_policies.index', compact('userPolicies'));
    }

    public function create()
    {
        $users = User::all();
        $policies = Policy::all();
        return view('admin.user_policies.create', compact('users', 'policies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'policy_id' => 'required|exists:policies,id',
            'version_agreed' => 'nullable|string|max:10',
            'agreed' => 'boolean',
            'agreed_at' => 'nullable|date',
        ]);

        $exists = PolicyUser::where('user_id', $validated['user_id'])
                            ->where('policy_id', $validated['policy_id'])
                            ->exists();

        if ($exists) {
            return redirect()->back()->withErrors(['error' => 'This user has already agreed to this policy.']);
        }

        PolicyUser::create($validated);

        return redirect()->route('admin.user-policies.index')
                         ->with('success', 'User policy agreement created successfully.');
    }

    public function show(PolicyUser $userPolicy)
    {
        $userPolicy->load(['user', 'policy']);
        return view('admin.user_policies.show', compact('userPolicy'));
    }

    public function edit(PolicyUser $userPolicy)
    {
        $users = User::all();
        $policies = Policy::all();
        return view('admin.user_policies.edit', compact('userPolicy', 'users', 'policies'));
    }

    public function update(Request $request, PolicyUser $userPolicy)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'policy_id' => 'required|exists:policies,id',
            'version_agreed' => 'nullable|string|max:10',
            'agreed' => 'boolean',
            'agreed_at' => 'nullable|date',
        ]);

        $exists = PolicyUser::where('user_id', $validated['user_id'])
                            ->where('policy_id', $validated['policy_id'])
                            ->where('id', '!=', $userPolicy->id)
                            ->exists();

        if ($exists) {
            return redirect()->back()->withErrors(['error' => 'Another agreement already exists for this user and policy.']);
        }

        $userPolicy->update($validated);

        return redirect()->route('admin.user-policies.index')
                         ->with('success', 'User policy agreement updated successfully.');
    }

    public function destroy(PolicyUser $userPolicy)
    {
        $userPolicy->delete();
        return redirect()->route('admin.user-policies.index')
                         ->with('success', 'User policy agreement deleted successfully.');
    }

    public function hasAcceptedPolicies()
{
    // Example: assumes a 'policies_accepted' boolean column or similar logic
    return $this->policies_accepted === true; // Adjust based on your DB schema
}
}
