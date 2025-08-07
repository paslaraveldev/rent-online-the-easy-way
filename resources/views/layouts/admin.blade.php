
<!DOCTYPE html>
<html lang="en" data-theme="{{ auth()->user()->setting->default_theme ?? 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RentEasy Mbarara - Owner Dashboard')</title>
    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Font Awesome for Stars -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" />
    <style>
        /* Default Light Theme Variables */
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
            --analytics-bg: #f9f9f9;
            --nav-bg: #3498db;
            --nav-text: white;
            --nav-hover: #e67e22;
            --input-border: #ccc;
            --input-focus: #3498db;
            --error-color: #e3342f;
        }

        /* Dark Theme Variables */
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
            --analytics-bg: #3d566e;
            --nav-bg: #2980b9;
            --nav-text: #ecf0f1;
            --nav-hover: #e67e22;
            --input-border: #5a738e;
            --input-focus: #66b0ff;
            --error-color: #ff6b6b;
        }

        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: all 0.3s ease;
            overflow-x: hidden;
        }

        /* Top Navbar */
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
        .nav-search {
            padding: 5px 10px;
            border: 1px solid var(--table-border);
            border-radius: 5px;
            background-color: var(--card-bg);
            color: var(--text-color);
            width: 200px;
        }
        .nav-items {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .nav-item {
            position: relative;
            cursor: pointer;
            color: var(--nav-text);
        }
        .nav-item:hover {
            color: var(--nav-hover);
        }
        .nav-item span {
            font-size: 20px;
            margin-right: 5px;
        }
        .nav-item .badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background-color: var(--accent-color);
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
        }
        .nav-item .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            top: 30px;
            background-color: var(--card-bg);
            box-shadow: var(--shadow);
            border-radius: 5px;
            padding: 10px;
            width: 250px;
            z-index: 101;
        }
        .nav-item:hover .dropdown-content {
            display: block;
        }
        .nav-item .dropdown-content p {
            margin: 5px 0;
            font-size: 14px;
        }
        .nav-item .dropdown-content a {
            color: var(--text-color);
            text-decoration: none;
            display: block;
            margin: 5px 0;
        }
        .nav-item .dropdown-content a:hover {
            color: var(--accent-color);
        }

        /* Profile Dropdown */
        .profile-dropdown .profile-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        .profile-dropdown .dropdown-content .profile-info {
            text-align: center;
        }
        .profile-dropdown .dropdown-content .profile-info img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .profile-dropdown .dropdown-content .profile-info p {
            margin: 5px 0;
            font-size: 14px;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: var(--sidebar-bg);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
            box-sizing: border-box;
            z-index: 200; /* Ensure sidebar stays above content */
        }
        .sidebar h2 {
            color: var(--sidebar-text);
            margin: 0 0 20px;
            font-size: 24px;
        }
        .sidebar a {
            display: block;
            color: var(--sidebar-text);
            text-decoration: none;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: var(--accent-color);
        }

        /* Main Content */
        .main-content {
            margin-left: 250px; /* Offset by sidebar width */
            margin-top: 60px; /* Offset by navbar height */
            padding: 20px;
            min-height: calc(100vh - 100px);
            width: calc(100% - 250px); /* Ensure it fits beside sidebar */
            box-sizing: border-box;
        }
        .dashboard-section {
            background-color: var(--card-bg);
            padding: 20px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            overflow-x: auto;
        }
        .dashboard-section h2 {
            margin-top: 0;
            color: var(--table-header-bg);
        }

        /* Map Styling */
        #map {
            height: 300px;
            width: 100%;
            max-width: 100%;
        }

        /* Image Card for Show View */
        .image-card {
            height: 150px;
            overflow: hidden;
        }
        .image-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Button Styles */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-size: 14px;
        }
        .btn-add {
            background-color: #27ae60;
        }
        .btn-add:hover {
            background-color: #219653;
        }
        .btn-edit {
            background-color: #2980b9;
        }
        .btn-edit:hover {
            background-color: #2471a3;
        }
        .btn-delete {
            background-color: var(--accent-color);
        }
        .btn-delete:hover {
            background-color: var(--button-hover);
        }
        .btn-show {
            background-color: #8e44ad;
        }
        .btn-show:hover {
            background-color: #7d3c98;
        }
        .btn-modify {
            background-color: #f1c40f;
            color: #333;
        }
        .btn-modify:hover {
            background-color: #d4ac0d;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 15px;
            width: 100%;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--text-color);
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--input-border);
            border-radius: 5px;
            background-color: var(--card-bg);
            color: var(--text-color);
            font-size: 14px;
            box-sizing: border-box;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--input-focus);
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
        }
        .form-group input.error,
        .form-group select.error,
        .form-group textarea.error {
            border-color: var(--error-color);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .form-group input[type="checkbox"] {
            width: auto;
            margin-right: 8px;
            accent-color: var(--accent-color);
        }
        .form-group .error-message {
            color: var(--error-color);
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }

        /* Additional Styles */
        .alert-success {
            background-color: #dff0d8;
            color: #3c763d;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            width: 100%;
            box-sizing: border-box;
        }
        .alert-error {
            background-color: #f8d7da;
            border-left: 4px solid var(--error-color);
            color: var(--error-color);
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            width: 100%;
            box-sizing: border-box;
        }

        /* Dashboard Specific Styles */
        .header {
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 24px;
            color: var(--text-color);
        }
        .analytics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .analytics-card {
            background-color: var(--analytics-bg);
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            box-shadow: var(--shadow);
        }
        .analytics-card h3 {
            margin: 0 0 10px;
            font-size: 16px;
            color: var(--text-color);
        }
        .analytics-card p {
            margin: 0;
            font-size: 24px;
            color: var(--accent-color);
        }
        .listings-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .listings-table th, .listings-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid var(--table-border);
        }
        .listings-table th {
            background-color: var(--table-header-bg);
            color: var(--table-header-text);
        }
        .listings-table button {
            padding: 5px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        .edit-btn {
            background-color: #2980b9;
            color: white;
        }
        .edit-btn:hover {
            background-color: #2471a3;
        }
        .delete-btn {
            background-color: var(--accent-color);
            color: white;
        }
        .delete-btn:hover {
            background-color: var(--button-hover);
        }
        .approve-btn {
            background-color: #27ae60;
            color: white;
        }
        .approve-btn:hover {
            background-color: #219653;
        }
        .bulk-actions {
            margin: 10px 0;
        }

        /* Footer */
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
        .footer a {
            color: var(--nav-text);
            text-decoration: none;
            margin: 0 5px;
        }
        .footer a:hover {
            color: var(--nav-hover);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            .top-navbar, .main-content, .footer {
                margin-left: 200px;
                left: 200px;
                width: calc(100% - 200px);
            }
            .main-content {
                padding: 10px;
            }
            .dashboard-section {
                padding: 15px;
            }
            .nav-search {
                width: 100px;
            }
            .profile-toggle span:not(:first-child) {
                display: none;
            }
            .analytics-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 480px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .top-navbar, .main-content, .footer {
                margin-left: 0;
                left: 0;
                width: 100%;
            }
            .main-content {
                margin-top: 120px; /* Adjust for taller navbar on mobile */
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>RentEasy Dashboard</h2>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('listings.index') }}" class="{{ request()->is('listings*') ? 'active' : '' }}">Manage Listings</a>
        <a href="{{ route('bookings.index') }}" class="{{ request()->is('bookings*') ? 'active' : '' }}">Bookings</a>
        <a href="{{ route('amenities.index') }}" class="{{ request()->is('amenities*') ? 'active' : '' }}">Amenities</a>
        <a href="{{ route('favorites.index') }}" class="{{ request()->is('favorites*') ? 'active' : '' }}">Favorites</a>
        <a href="{{ route('reviews.index') }}" class="{{ request()->is('reviews*') ? 'active' : '' }}">Reviews</a>
        <a href="{{ url('/messages') }}" class="{{ request()->is('messages*') ? 'active' : '' }}">Messages</a>
        <a href="{{ url('/analytics') }}" class="{{ request()->is('analytics*') ? 'active' : '' }}">Analytics</a>
        <a href="{{ url('/help') }}" class="{{ request()->is('help*') ? 'active' : '' }}">Help</a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>

    <!-- Top Navbar -->
    <div class="top-navbar">
        <input type="text" placeholder="Search listings, bookings..." class="nav-search">
        <div class="nav-items">
            <div class="nav-item" id="notifications">
                <span>🔔</span> Notifications
                @php
                    $notifications = auth()->user() ? auth()->user()->unreadNotifications : collect();
                    $notificationCount = $notifications->count();
                @endphp
                <span class="badge">{{ $notificationCount }}</span>
                <div class="dropdown-content">
                    @forelse ($notifications as $notification)
                        <p>
                            @if ($notification->type === 'App\Notifications\NewMessageNotification')
                                {{ $notification->data['sender_name'] }}: "{{ $notification->data['content'] }}"
                            @elseif ($notification->type === 'App\Notifications\MessageReplyNotification')
                                {{ $notification->data['sender_name'] }} replied: "{{ $notification->data['content'] }}"
                            @elseif ($notification->type === 'App\Notifications\NewBookingNotification')
                                New booking for {{ $notification->data['listing_name'] }} by {{ $notification->data['guest_name'] }}
                            @elseif ($notification->type === 'App\Notifications\BookingStatusUpdatedNotification')
                                Booking for {{ $notification->data['listing_name'] }} is now {{ $notification->data['status'] }}
                            @elseif ($notification->type === 'App\Notifications\NewReviewNotification')
                                {{ $notification->data['reviewer_name'] }} reviewed {{ $notification->data['listing_name'] }} ({{ $notification->data['rating'] }}/5)
                            @elseif ($notification->type === 'App\Notifications\ListingAvailabilityNotification')
                                {{ $notification->data['listing_name'] }} is now {{ $notification->data['availability'] }}
                            @endif
                            <a href="{{ route('notifications.read', $notification->id) }}" class="text-blue-500 text-sm" onclick="markAsRead('{{ $notification->id }}'); return false;">Mark as Read</a>
                        </p>
                    @empty
                        <p>No new notifications.</p>
                    @endforelse
                    <a href="{{ route('notifications.index') }}">View All</a>
                </div>
            </div>
            <!-- Messages Dropdown -->
            <div class="nav-item" id="messages">
                <span>✉️</span> Messages
                @php
                    $user = auth()->user();
                    $receivedMessages = $user ? $user->receivedMessages()->latest()->limit(5)->get() : collect();
                    $unreadCount = $user ? $user->receivedMessages()->where('status', 'sent')->count() : 0;
                @endphp
                <span class="badge">{{ $unreadCount }}</span>
                <div class="dropdown-content">
                    @forelse ($receivedMessages as $message)
                        <p>{{ $message->sender->name }}: "{{ Str::limit($message->content, 20) }}"</p>
                    @empty
                        <p>No new messages.</p>
                    @endforelse
                    <a href="{{ route('messages.index') }}">View All</a>
                </div>
            </div>
            <!-- Profile Dropdown -->
            <div class="nav-item profile-dropdown" id="profile">
                <div class="profile-toggle">
                    <span>👤</span>
                    <img src="https://via.placeholder.com/40" alt="Profile" class="profile-pic">
                    <span>{{ auth()->user()->name ?? 'John Doe' }}</span>
                </div>
                <div class="dropdown-content">
                    <div class="profile-info">
                        <img src="https://via.placeholder.com/60" alt="Profile" class="profile-pic">
                        <p><strong>{{ auth()->user()->name ?? 'John Doe' }}</strong></p>
                        <p>{{ auth()->user()->email ?? 'john.doe@renteasy.com' }}</p>
                        <a href="{{ route('settings.index') }}"><button class="btn btn-edit">Edit Profile</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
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

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Laravel Echo and Pusher JS (ensure these are included in your resources/js/bootstrap.js) -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Mark as Read function
        function markAsRead(notificationId) {
            fetch('/notifications/' + notificationId + '/read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
            }).then(response => {
                if (response.ok) {
                    location.reload(); // Refresh to update count and dropdown
                }
            });
        }

        // Real-time notification listeners with Laravel Echo
        @if(auth()->check())
            Echo.private('App.Models.User.' + {{ auth()->id() }})
                .notification((notification) => {
                    let message = '';
                    switch (notification.type) {
                        case 'App\\Notifications\\NewMessageNotification':
                            message = `${notification.sender_name}: "${notification.content}"`;
                            break;
                        case 'App\\Notifications\\MessageReplyNotification':
                            message = `${notification.sender_name} replied: "${notification.content}"`;
                            break;
                        case 'App\\Notifications\\NewBookingNotification':
                            message = `New booking for ${notification.listing_name} by ${notification.guest_name}`;
                            break;
                        case 'App\\Notifications\\BookingStatusUpdatedNotification':
                            message = `Booking for ${notification.listing_name} is now ${notification.status}`;
                            break;
                        case 'App\\Notifications\\NewReviewNotification':
                            message = `${notification.reviewer_name} reviewed ${notification.listing_name} (${notification.rating}/5)`;
                            break;
                        case 'App\\Notifications\\ListingAvailabilityNotification':
                            message = `${notification.listing_name} is now ${notification.availability}`;
                            break;
                    }
                    alert(message); // Simple alert for now; could be replaced with a custom UI update
                    location.reload(); // Refresh to update the dropdown
                });
        @endif
    </script>
    @yield('scripts')
</body>
</html>