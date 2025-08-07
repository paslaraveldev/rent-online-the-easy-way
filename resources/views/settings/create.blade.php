<!DOCTYPE html>
<html lang="en" data-theme="{{ auth()->user()->setting->default_theme ?? 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - RentEasy Mbarara</title>
    <style>
        :root {
            --bg-color: #ecf0f1;
            --text-color: #333;
            --card-bg: white;
            --shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            --table-header-bg: #2c3e50;
            --table-header-text: white;
            --sidebar-bg: #2c3e50;
            --sidebar-text: white;
            --accent-color: #e67e22;
            --button-hover: #d35400;
            --table-border: #ddd;
            --nav-bg: #3498db;
            --nav-text: white;
            --nav-hover: #e67e22;
        }

        [data-theme="dark"] {
            --bg-color: #2c3e50;
            --text-color: #ecf0f1;
            --card-bg: #34495e;
            --shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            --table-header-bg: #1a252f;
            --table-header-text: #ecf0f1;
            --sidebar-bg: #1a252f;
            --sidebar-text: #ecf0f1;
            --accent-color: #e67e22;
            --button-hover: #d35400;
            --table-border: #4a6278;
            --nav-bg: #2980b9;
            --nav-text: #ecf0f1;
            --nav-hover: #e67e22;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: all 0.3s ease;
        }

        .top-navbar {
            background-color: var(--nav-bg);
            color: var(--nav-text);
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            box-shadow: var(--shadow);
            z-index: 100;
        }

        .nav-items { display: flex; align-items: center; gap: 15px; }
        .nav-item { position: relative; cursor: pointer; color: var(--nav-text); }
        .nav-item:hover { color: var(--nav-hover); }
        .nav-item span { font-size: 20px; margin-right: 5px; }

        .sidebar {
            width: 250px;
            background-color: var(--sidebar-bg);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .sidebar h2 { color: var(--sidebar-text); margin: 0 0 20px; font-size: 24px; }
        .sidebar a {
            display: block;
            color: var(--sidebar-text);
            text-decoration: none;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .sidebar a:hover, .sidebar a.active { background-color: var(--accent-color); }

        .main-content {
            margin-left: 250px;
            margin-top: 60px;
            padding: 20px;
            min-height: calc(100vh - 100px);
        }
        .settings-section {
            background-color: var(--card-bg);
            padding: 20px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }
        .settings-section h1 { margin-top: 0; color: var(--table-header-bg); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input[type="checkbox"] { margin-right: 5px; }
        .form-group select, .form-group input[type="text"], .form-group input[type="email"] {
            width: 100%;
            padding: 8px;
            border: 1px solid var(--table-border);
            border-radius: 5px;
            background-color: var(--card-bg);
            color: var(--text-color);
        }
        .form-group button {
            padding: 10px 20px;
            background-color: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-group button:hover { background-color: #219653; }
        .success { color: #27ae60; margin-bottom: 10px; }
        .footer {
            background-color: var(--nav-bg);
            color: var(--nav-text);
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            left: 250px;
            right: 0;
            box-shadow: var(--shadow);
        }
        .footer a { color: var(--nav-text); text-decoration: none; margin: 0 5px; }
        .footer a:hover { color: var(--nav-hover); }
    </style>
</head>
<body>
    <!-- Top Navbar -->
    <div class="top-navbar">
        <div class="nav-items">
            <div class="nav-item"><span>🔔</span> Notifications</div>
            <div class="nav-item"><span>✉️</span> Messages</div>
            <div class="nav-item"><span>👤</span> {{ auth()->user()->name }}</div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>RentEasy Dashboard</h2>
        <a href="{{ url('/dashboard') }}">Dashboard</a>
        <a href="{{ url('/listings') }}">Manage Listings</a>
        <a href="{{ url('/bookings') }}">Bookings</a>
        <a href="{{ url('/reviews') }}">Reviews</a>
        <a href="{{ url('/messages') }}">Messages</a>
        <a href="{{ url('/analytics') }}">Analytics</a>
        <a href="{{ route('settings.index') }}" class="active">Settings</a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="settings-section">
            <h1>Settings</h1>
            @if (session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            <!-- Profile Settings -->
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

            <!-- General Settings -->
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
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>© 2025 RentEasy Mbarara. All rights reserved.</p>
        <p>
            <a href="#terms">Terms</a> | 
            <a href="#privacy">Privacy</a> | 
            <a href="#contact">Contact Us</a> | 
            Version 1.0.0
        </p>
    </div>
</body>
</html>