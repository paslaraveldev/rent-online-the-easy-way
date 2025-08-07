<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Policy;

class AuthController extends Controller
{
   public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
{
    $request->validate([
        'username' => 'required|string|max:255|unique:users',
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'nullable|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'phone_number1' => 'required|string|max:255',
        'phone_number2' => 'nullable|string|max:255',
        'phone_number3' => 'nullable|string|max:255',
        'role' => 'required|in:owner,tenant,customer',
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // 2MB max
    ]);

    $imagePath = null;
    if ($request->hasFile('profile_image')) {
        $imagePath = $request->file('profile_image')->store('profile_images', 'public');
    }

    $user = User::create([
        'username' => $request->username,
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'phone_number1' => $request->phone_number1,
        'phone_number2' => $request->phone_number2,
        'phone_number3' => $request->phone_number3,
        'role' => $request->role,
        'profile_image' => $imagePath,
    ]);

    Auth::login($user);

    return redirect()->route('policies.accept', ['user' => $user->id])
        ->with('success', 'Registration successful! Please accept the policies.');
}


    public function showPoliciesForm($user)
    {
        $user = User::findOrFail($user);
        $policies = Policy::where('is_active', true)
                         ->whereIn('applies_to', [$user->role, 'both'])
                         ->get();
        return view('auth.policies', compact('user', 'policies'));
    }

    public function acceptPolicies(Request $request, $user)
    {
        $user = User::findOrFail($user);
        $request->validate([
            'policies' => 'required|array',
            'policies.*' => 'exists:policies,id',
        ]);

        foreach ($request->policies as $policyId) {
            $policy = Policy::find($policyId);
            $user->policies()->syncWithoutDetaching([
                $policyId => [
                    'agreed' => true,
                    'version_agreed' => $policy->version,
                    'agreed_at' => now(),
                ]
            ]);
        }

        $redirectRoute = match ($user->role) {
            'admin' => 'admin.dashboard',
            'tenant' => 'tenant.dashboard',
            'owner' => 'owner.dashboard',
            default => 'frontend.index',
        };

        return redirect()->route($redirectRoute)
            ->with('success', 'Policies accepted successfully.');
    }


        public function editProfile()
    {
        $user = Auth::user();
        return view('auth.edit_profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users,email,' . $user->id,
            'phone_number1' => 'required|string|max:255',
            'phone_number2' => 'nullable|string|max:255',
            'phone_number3' => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('profile_images', 'public');
            $user->profile_image = $imagePath;
        }

        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number1' => $request->phone_number1,
            'phone_number2' => $request->phone_number2,
            'phone_number3' => $request->phone_number3,
        ]);

        $user->save();

        return redirect()->route('frontend.index')->with('success', 'Profile updated successfully!');
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $field = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$field => $credentials['login'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (!$user->hasAcceptedAllPolicies() && $user->role !== 'admin') {
                return redirect()->route('policies.accept', ['user' => $user->id]);
            }

            $redirectRoute = match ($user->role) {
                'admin' => 'admin.dashboard',
                'tenant' => 'tenant.dashboard',
                'owner' => 'owner.dashboard',
                default => 'frontend.index',
            };

            return redirect()->route($redirectRoute)
                ->with('success', 'Login successful!');
        }

        return back()->withErrors(['login' => 'Invalid credentials'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Logged out successfully.');
    }
}
