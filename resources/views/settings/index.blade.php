@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <div class="settings-section">
        <h1>Settings</h1>
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <h2>Profile</h2>
        <form method="POST" action="{{ route('settings.profile.update') }}">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ auth()->user()->name }}" required>
                @error('name') <span style="color: red;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ auth()->user()->email }}" required>
                @error('email') <span style="color: red;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <button type="submit">Update Profile</button>
            </div>
        </form>

        <h2>Preferences</h2>
        <form method="POST" action="{{ route('settings.update') }}">
            @csrf
            <div class="form-group">
                <h4>Notifications</h4>
                <label>
                    <input type="checkbox" name="email_notifications" {{ $setting->email_notifications ? 'checked' : '' }}>
                    Email Notifications
                </label>
                <label>
                    <input type="checkbox" name="push_notifications" {{ $setting->push_notifications ? 'checked' : '' }}>
                    Push Notifications
                </label>
            </div>
            <div class="form-group">
                <h4>Dashboard</h4>
                <label>Default Theme:
                    <select name="default_theme">
                        <option value="light" {{ $setting->default_theme === 'light' ? 'selected' : '' }}>Light</option>
                        <option value="dark" {{ $setting->default_theme === 'dark' ? 'selected' : '' }}>Dark</option>
                    </select>
                </label>
                <label>Currency:
                    <select name="currency">
                        <option value="UGX" {{ $setting->currency === 'UGX' ? 'selected' : '' }}>UGX</option>
                        <option value="USD" {{ $setting->currency === 'USD' ? 'selected' : '' }}>USD</option>
                    </select>
                </label>
            </div>
            <div class="form-group">
                <h4>Security</h4>
                <label>
                    <input type="checkbox" name="two_factor_enabled" {{ $setting->two_factor_enabled ? 'checked' : '' }}>
                    Enable 2FA
                </label>
            </div>
            <div class="form-group">
                <button type="submit">Save Settings</button>
            </div>
        </form>
    </div>
@endsection