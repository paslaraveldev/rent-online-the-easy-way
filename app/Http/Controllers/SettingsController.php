<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensure only authenticated users can access
    }

    // Show the settings page
    public function index()
    {
        $setting = auth()->user()->setting;
        if (!$setting) {
            $setting = Setting::create([
                'user_id' => auth()->id(),
                'email_notifications' => true,
                'push_notifications' => false,
                'default_theme' => 'light',
                'currency' => 'UGX',
                'two_factor_enabled' => false,
            ]);
        }
        return view('settings.index', compact('setting'));
    }

    // Update settings from form submission
    public function update(Request $request)
    {
        $request->validate([
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'default_theme' => 'in:light,dark',
            'currency' => 'in:UGX,USD',
            'two_factor_enabled' => 'boolean',
        ]);

        $setting = auth()->user()->setting ?? new Setting(['user_id' => auth()->id()]);
        $setting->update($request->only([
            'email_notifications',
            'push_notifications',
            'default_theme',
            'currency',
            'two_factor_enabled',
        ]));

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully');
    }

    // Update profile (optional, for Edit Profile functionality)
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update($request->only('name', 'email'));
        return redirect()->route('settings.index')->with('success', 'Profile updated successfully');
    }
}
