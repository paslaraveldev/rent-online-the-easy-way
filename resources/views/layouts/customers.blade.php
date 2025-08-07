<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RentEasy Mbarara - @yield('title', 'Base Template')</title>
    <style>
        /* General Styling */
        body {
            font-family: 'Poppins', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f6f9;
            color: #2d3436;
        }

        /* Header Section (Navigation Bar) */
        .navbar {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        .logo-container {
            display: flex;
            align-items: center;
        }
        .logo-img {
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }
        .logo-text { font-size: 28px; font-weight: 700; color: white; }
        .nav-links {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 6px 10px;
            transition: color 0.3s;
            font-size: 13px;
            white-space: nowrap;
        }
        .nav-links a:hover { color: #e67e22; }
        .auth-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .auth-links a {
            padding: 6px 10px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            transition: background 0.3s;
            position: relative;
            display: flex;
            align-items: center;
            gap: 5px;
            color: white;
            text-decoration: none;
            font-size: 13px;
        }
        .auth-links a:hover { background: rgba(255, 255, 255, 0.4); }
        .profile-img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }
        .auth-links .dropdown-content {
            display: none;
            position: absolute;
            background: #34495e;
            min-width: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            z-index: 1001;
            padding: 10px;
            right: 0;
            top: 100%;
        }
        .auth-links a:hover .dropdown-content { display: block; }
        .auth-links .dropdown-content p {
            margin: 8px 0;
            padding: 5px 10px;
            color: white;
            font-size: 14px;
        }
        .auth-links .dropdown-content a {
            margin: 0;
            padding: 5px 10px;
            background: none;
            color: #e67e22;
            font-size: 14px;
            text-align: left;
            border-radius: 0;
        }
        .auth-links .dropdown-content a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .auth-links .dropdown-content button {
            width: 100%;
            padding: 8px;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 5px;
            font-weight: 600;
            transition: background 0.3s;
        }
        .auth-links .dropdown-content button:hover { background: #d35400; }
        .badge {
            background: #e67e22;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            margin-left: 5px;
        }

        /* Hero Section */
        .hero {
            background: url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&h=900&q=80') no-repeat center/cover;
            padding: 120px 20px;
            text-align: center;
            color: white;
            position: relative;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }
        .hero-content { position: relative; z-index: 2; }
        .hero h1 { font-size: 48px; margin-bottom: 20px; }
        .hero p { font-size: 20px; margin-bottom: 30px; }
        .search-bar {
            background: white;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            gap: 10px;
            max-width: 800px;
            margin: 0 auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .search-bar select, .search-bar input {
            padding: 12px;
            border: 1px solid #dfe6e9;
            border-radius: 8px;
            font-size: 14px;
            width: 100%;
            max-width: 150px;
        }
        .search-bar button {
            padding: 12px 20px;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        .search-bar button:hover { background: #d35400; }

        /* Featured Listings */
        .listings {
            padding: 60px 20px;
            background: rgba(255, 255, 255, 0.95);
            text-align: center;
            position: relative;
        }
        .listings h2 { font-size: 32px; margin-bottom: 30px; color: #2c3e50; }
        .listing-slider {
            width: calc(100% - 40px);
            max-width: 960px;
            margin: 0 auto;
            overflow: hidden;
            position: relative;
        }
        .listing-slides {
            display: flex;
            flex-wrap: nowrap;
            transition: transform 0.5s ease;
        }
        .listing-card {
            flex: 0 0 calc(33.33% - 20px);
            min-width: 280px;
            max-width: 300px;
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin: 0 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
            box-sizing: border-box;
        }
        .listing-card:hover { transform: translateY(-10px); }
        .listing-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
        .listing-card h3 { font-size: 18px; margin: 10px 0; }
        .listing-card p { font-size: 14px; margin: 5px 0; }
        .listing-card .stars { color: #f39c12; }
        .listing-card .buttons button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            margin: 5px 2px;
            transition: all 0.3s;
        }
        .book-btn { background: #27ae60; color: white; }
        .book-btn:hover { background: #219653; }
        .like-btn { background: #2980b9; color: white; }
        .like-btn.liked { background: #ff4444; }
        .fav-btn { background: #f39c12; color: white; }
        .fav-btn.favorited { background: #d35400; }
        .review-btn { background: #8e44ad; color: white; }
        .review-btn:hover { background: #732d91; }

        /* User Reviews & Testimonials */
        .reviews {
            padding: 60px 20px;
            background: rgba(255, 255, 255, 0.95);
            text-align: center;
            position: relative;
        }
        .reviews h2 { font-size: 32px; margin-bottom: 30px; color: #2c3e50; }
        .review-slider {
            width: calc(100% - 40px);
            max-width: 1200px;
            margin: 0 auto;
            overflow: hidden;
            position: relative;
        }
        .review-slides {
            display: flex;
            flex-wrap: nowrap;
            transition: transform 0.5s ease;
        }
        .review-card {
            flex: 0 0 calc(25% - 20px);
            min-width: 260px;
            max-width: 280px;
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin: 0 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            box-sizing: border-box;
        }

        /* Slider Buttons */
        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: #e67e22;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 50%;
            font-size: 16px;
            transition: background 0.3s;
            z-index: 10;
        }
        .slider-btn:hover { background: #d35400; }
        .listing-prev-btn, .review-prev-btn { left: 10px; }
        .listing-next-btn, .review-next-btn { right: 10px; }

        /* Why Choose Us */
        .why-us {
            padding: 60px 20px;
            background: #f9f9f9;
            text-align: center;
        }
        .why-us h2 { font-size: 32px; margin-bottom: 30px; color: #e67e22; }
        .benefits { display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; }
        .benefit {
            background: white;
            padding: 20px;
            border-radius: 12px;
            width: 220px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* How It Works */
        .how-it-works {
            padding: 60px 20px;
            background: #f9f9f9;
            text-align: center;
        }
        .how-it-works h2 { font-size: 32px; margin-bottom: 30px; color: #2c3e50; }
        .steps { display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; }
        .step {
            background: white;
            padding: 20px;
            border-radius: 12px;
            width: 220px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* CTA for Property Owners */
        .cta-owners {
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: white;
            padding: 60px 20px;
            text-align: center;
        }
        .cta-owners h2 { font-size: 32px; margin-bottom: 20px; }
        .cta-owners button {
            padding: 12px 30px;
            background: white;
            color: #e67e22;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s, color 0.3s;
        }
        .cta-owners button:hover { background: #2c3e50; color: white; }

        /* Blog Section */
        .blog {
            padding: 60px 20px;
            background: rgba(255, 255, 255, 0.95);
            text-align: center;
        }
        .blog h2 { font-size: 32px; margin-bottom: 30px; color: #e67e22; }
        .blog-posts { display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; }
        .blog-post { width: 300px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); }

        /* Footer */
        .footer {
            background: #2c3e50;
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .footer a { color: #dfe6e9; text-decoration: none; margin: 0 15px; transition: color 0.3s; }
        .footer a:hover { color: #e67e22; }
        .social-icons img { width: 24px; margin: 0 10px; }
        .newsletter input { padding: 10px; border-radius: 5px; border: none; margin-right: 10px; }
        .newsletter button { padding: 10px 20px; background: #e67e22; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .newsletter button:hover { background: #d35400; }

        /* Success/Error Messages */
        .success-message, .error-message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            text-align: center;
        }
        .success-message { background: #d4edda; color: #155724; }
        .error-message { background: #f8d7da; color: #721c24; }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 10px; }
            .nav-links { justify-content: center; flex-wrap: wrap; }
            .auth-links { flex-wrap: wrap; justify-content: center; }
            .search-bar { flex-direction: column; }
            .search-bar select, .search-bar input { max-width: 100%; }
            .listing-slider, .review-slider { width: calc(100% - 40px); }
            .listing-card { flex: 0 0 calc(100% - 20px); max-width: calc(100% - 20px); }
            .review-card { flex: 0 0 calc(100% - 20px); max-width: calc(100% - 20px); }
            .benefits, .steps, .blog-posts { flex-direction: column; align-items: center; }
            .benefit, .step, .blog-post { width: 80%; }
            .auth-links .dropdown-content { width: 100%; right: auto; left: 0; }
        }

        @yield('styles')
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo-container">
            <img src="https://via.placeholder.com/40" alt="RentEasy Logo" class="logo-img">
            <div class="logo-text">RentEasy</div>
        </div>
        <div class="nav-links">
               <a href="{{ route('tenant.dashboard') }}">Home</a>

                <a href="{{ route('featured.rooms-apartments') }}">Find a Room / Apartment</a>
                <a href="{{ route('featured.hotels-restaurants') }}">Hotels & Restaurants</a>
                <a href="#list-property">List Your Property</a>
                <a href="/about">About Us</a>
                <a href="#contact">Contact Us</a>
        </div>
        <div class="auth-links">
            <div class="dropdown-toggle" style="position: relative; display: inline-block;">
    <div onclick="toggleDropdown()" style="cursor: pointer; display: flex; align-items: center; gap: 8px;">
        <img src="{{ auth()->user()->profile_image ? asset('storage/' . auth()->user()->profile_image) : 'https://via.placeholder.com/30' }}" 
             alt="Profile" class="profile-img" style="width: 30px; height: 30px; border-radius: 50%;">
        <span style="color: white;">{{ auth()->user()->getNameAttribute() ?? 'John Doe' }}</span>
    </div>

    <div id="dropdownContent" class="dropdown-content" style="display: none; position: absolute; top: 100%; right: 0; background: white; box-shadow: 0 2px 6px rgba(0,0,0,0.2); padding: 10px; border-radius: 6px; min-width: 200px; z-index: 100;">
        <p><strong>Name:</strong> {{ auth()->user()->getNameAttribute() ?? 'John Doe' }}</p>
        <p><strong>Email:</strong> {{ auth()->user()->email ?? 'john.doe@example.com' }}</p>
        
        <!-- Ensure the Edit Profile button links to the correct route -->
        <a href="{{ route('profile.edit') }}" class="btn btn-edit-profile" 
           style="display: inline-block; padding: 6px 12px; background: #3498db; color: white; border-radius: 4px; text-decoration: none; margin-top: 5px;">
            Edit Profile
        </a>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
    @csrf
    <button type="submit" class="btn btn-link">Logout</button>
</form>

    </div>
</div>

<script>
    // Toggle dropdown visibility
    function toggleDropdown() {
        var dropdownContent = document.getElementById("dropdownContent");
        dropdownContent.style.display = (dropdownContent.style.display === "none" || dropdownContent.style.display === "") ? "block" : "none";
    }
</script>


            <a href="{{ route('tenant.messages.index') }}"><span>✉️</span> Messages
                @php
                    $user = auth()->user();
                    $receivedMessages = $user ? $user->receivedMessages()->latest()->limit(5)->get() : collect();
                    $unreadCount = $user ? $user->receivedMessages()->where('status', 'sent')->count() : 0;
                @endphp
                @if ($unreadCount > 0)
                    <span class="badge">{{ $unreadCount }}</span>
                @endif
                <div class="dropdown-content">
                    @if ($receivedMessages->isNotEmpty())
                        @forelse ($receivedMessages as $message)
                            <p><a href="{{ route('tenant.messages.show', $message->id) }}">{{ $message->sender->name ?? 'Unknown' }}: "{{ Str::limit($message->content, 20) }}"</a></p>
                        @empty
                            <p>No new messages.</p>
                        @endforelse
                    @else
                        <p>No new messages.</p>
                        <p>Jane: "Is the room still available?"</p>
                        <p>Mary: "Payment confirmed!"</p>
                        <p>Peter: "Check-in details..."</p>
                    @endif
                    <a href="{{ route('tenant.messages.index') }}">View All</a>
                </div>
            </a>
            <a href="{{ route('notifications.index') }}"><span>🔔</span> Notifications
                @php
                    $notifications = auth()->user() ? auth()->user()->unreadNotifications : collect();
                    $notificationCount = $notifications->count();
                @endphp
                @if ($notificationCount > 0)
                    <span class="badge">{{ $notificationCount }}</span>
                @endif
                <div class="dropdown-content">
                    @if ($notifications->isNotEmpty())
                        @forelse ($notifications as $notification)
                            <p>
                                @if ($notification->type === 'App\Notifications\NewMessageNotification')
                                    {{ $notification->data['sender_name'] ?? 'Someone' }}: "{{ $notification->data['content'] }}"
                                @elseif ($notification->type === 'App\Notifications\MessageReplyNotification')
                                    {{ $notification->data['sender_name'] ?? 'Someone' }} replied: "{{ $notification->data['content'] }}"
                                @elseif ($notification->type === 'App\Notifications\NewBookingNotification')
                                    New booking for {{ $notification->data['listing_name'] }} by {{ $notification->data['guest_name'] }}
                                @elseif ($notification->type === 'App\Notifications\BookingStatusUpdatedNotification')
                                    Booking for {{ $notification->data['listing_name'] }} is now {{ $notification->data['status'] }}
                                @elseif ($notification->type === 'App\Notifications\NewReviewNotification')
                                    {{ $notification->data['reviewer_name'] }} reviewed {{ $notification->data['listing_name'] }} ({{ $notification->data['rating'] }}/5)
                                @elseif ($notification->type === 'App\Notifications\ListingAvailabilityNotification')
                                    {{ $notification->data['listing_name'] }} is now {{ $notification->data['availability'] }}
                                @else
                                    New notification received
                                @endif
                                <a href="{{ route('notifications.read', $notification->id) }}" class="text-blue-500 text-sm" onclick="markAsRead('{{ $notification->id }}'); return false;">Mark as Read</a>
                            </p>
                        @empty
                            <p>No new notifications.</p>
                        @endforelse
                    @else
                        <p>No new notifications.</p>
                        <p>New booking received</p>
                        <p>Payment processed</p>
                        <p>Review submitted</p>
                    @endif
                    <a href="{{ route('notifications.index') }}">View All</a>
                </div>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="error-message">{{ session('error') }}</div>
    @endif

    @yield('content')

    <div class="footer" id="contact">
        <div>
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
            <a href="#privacy">Privacy Policy</a>
            <a href="#faqs">FAQs</a>
        </div>
        <div class="social-icons">
            <img src="https://via.placeholder.com/24" alt="Facebook">
            <img src="https://via.placeholder.com/24" alt="Instagram">
            <img src="https://via.placeholder.com/24" alt="Twitter">
            <img src="https://via.placeholder.com/24" alt="LinkedIn">
        </div>
        <p>Contact: info@renteasy.com | +256 770 559 251</p>
        <div class="newsletter">
            <input type="email" placeholder="Subscribe to our newsletter">
            <button onclick="alert('Subscribed!')">Subscribe</button>
        </div>
        <p>© 2025 RentEasy Mbarara. All rights reserved.</p>
    </div>

    <script>

        function toggleDropdown() {
        const dropdown = document.getElementById('dropdownContent');
        dropdown.style.display = dropdown.style.display === 'none' || dropdown.style.display === '' ? 'block' : 'none';
    }

    // Close dropdown if clicked outside
    document.addEventListener('click', function (e) {
        const dropdown = document.getElementById('dropdownContent');
        const toggle = document.querySelector('.dropdown-toggle');
        if (!toggle.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
        function markAsRead(notificationId) {
            fetch(`/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to mark as read.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred.');
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Listing Slider
            const listingSlider = document.querySelector('.listing-slider');
            const listingSlides = document.querySelector('.listing-slides');
            const listingCards = document.querySelectorAll('.listing-card');
            const listingPrevBtn = document.querySelector('.listing-prev-btn');
            const listingNextBtn = document.querySelector('.listing-next-btn');
            let listingIndex = 0;
            let listingInterval = null;
            let isBookingModalOpen = false;
            let isReviewModalOpen = false;

            if (listingSlider && listingSlides && listingCards.length > 0) {
                const sliderWidth = listingSlider.offsetWidth;
                const visibleCards = window.innerWidth <= 768 ? 1 : 3;
                const totalCards = listingCards.length;
                const maxIndex = Math.ceil(totalCards / visibleCards) - 1;

                function updateListingSlider() {
                    listingSlides.style.transform = `translateX(-${listingIndex * sliderWidth}px)`;
                }

                function startListingSlider() {
                    if (!isBookingModalOpen && !isReviewModalOpen) {
                        listingInterval = setInterval(() => {
                            listingIndex++;
                            if (listingIndex > maxIndex) listingIndex = 0;
                            updateListingSlider();
                        }, 3000);
                    }
                }

                function stopListingSlider() {
                    if (listingInterval) {
                        clearInterval(listingInterval);
                        listingInterval = null;
                    }
                }

                startListingSlider();

                if (listingPrevBtn) {
                    listingPrevBtn.addEventListener('click', () => {
                        stopListingSlider();
                        listingIndex--;
                        if (listingIndex < 0) listingIndex = maxIndex;
                        updateListingSlider();
                        startListingSlider();
                    });
                }

                if (listingNextBtn) {
                    listingNextBtn.addEventListener('click', () => {
                        stopListingSlider();
                        listingIndex++;
                        if (listingIndex > maxIndex) listingIndex = 0;
                        updateListingSlider();
                        startListingSlider();
                    });
                }

                document.querySelectorAll('.book-btn').forEach(button => {
                    button.addEventListener('click', () => {
                        isBookingModalOpen = true;
                        stopListingSlider();
                    });
                });

                document.querySelectorAll('[id^="booking-modal-"]').forEach(modal => {
                    const closeButton = modal.querySelector('span');
                    const form = modal.querySelector('form');
                    if (closeButton) {
                        closeButton.addEventListener('click', () => {
                            modal.style.display = 'none';
                            isBookingModalOpen = false;
                            startListingSlider();
                        });
                    }
                    if (form) {
                        form.addEventListener('submit', () => {
                            setTimeout(() => {
                                modal.style.display = 'none';
                                isBookingModalOpen = false;
                                startListingSlider();
                            }, 100);
                        });
                    }
                });

                document.querySelectorAll('.review-btn').forEach(button => {
                    button.addEventListener('click', () => {
                        isReviewModalOpen = true;
                        stopListingSlider();
                    });
                });

                document.querySelectorAll('[id^="review-modal-"]').forEach(modal => {
                    const closeButton = modal.querySelector('span');
                    const form = modal.querySelector('form');
                    if (closeButton) {
                        closeButton.addEventListener('click', () => {
                            modal.style.display = 'none';
                            isReviewModalOpen = false;
                            startListingSlider();
                        });
                    }
                    if (form) {
                        form.addEventListener('submit', () => {
                            setTimeout(() => {
                                modal.style.display = 'none';
                                isReviewModalOpen = false;
                                startListingSlider();
                            }, 100);
                        });
                    }
                });
            }

            // Review Slider
            const reviewSlider = document.querySelector('.review-slider');
            const reviewSlides = document.querySelector('.review-slides');
            const reviewCards = document.querySelectorAll('.review-card');
            const reviewPrevBtn = document.querySelector('.review-prev-btn');
            const reviewNextBtn = document.querySelector('.review-next-btn');
            let reviewIndex = 0;
            let reviewInterval = null;

            if (reviewSlider && reviewSlides && reviewCards.length > 0) {
                const sliderWidth = reviewSlider.offsetWidth;
                const visibleCards = window.innerWidth <= 768 ? 1 : 4;
                const totalCards = reviewCards.length;
                const maxIndex = Math.ceil(totalCards / visibleCards) - 1;

                function updateReviewSlider() {
                    reviewSlides.style.transform = `translateX(-${reviewIndex * sliderWidth}px)`;
                }

                function startReviewSlider() {
                    reviewInterval = setInterval(() => {
                        reviewIndex++;
                        if (reviewIndex > maxIndex) reviewIndex = 0;
                        updateReviewSlider();
                    }, 5000);
                }

                function stopReviewSlider() {
                    if (reviewInterval) {
                        clearInterval(reviewInterval);
                        reviewInterval = null;
                    }
                }

                startReviewSlider();

                if (reviewPrevBtn) {
                    reviewPrevBtn.addEventListener('click', () => {
                        stopReviewSlider();
                        reviewIndex--;
                        if (reviewIndex < 0) reviewIndex = maxIndex;
                        updateReviewSlider();
                        startReviewSlider();
                    });
                }

                if (reviewNextBtn) {
                    reviewNextBtn.addEventListener('click', () => {
                        stopReviewSlider();
                        reviewIndex++;
                        if (reviewIndex > maxIndex) reviewIndex = 0;
                        updateReviewSlider();
                        startReviewSlider();
                    });
                }
            }

            window.book = function(listing) {
                alert(`Booking confirmed for ${listing}!`);
            };

            window.favorite = function(button) {
                button.classList.toggle('favorited');
                const isFavorited = button.classList.contains('favorited');
                alert(isFavorited ? 'Added to Favorites!' : 'Removed from Favorites!');
            };

            window.review = function(listing) {
                const rating = prompt(`Rate ${listing} (1-5 stars):`, '5');
                if (rating && rating >= 1 && rating <= 5) {
                    alert(`Thank you! You rated ${listing} ${rating}/5 stars.`);
                } else {
                    alert('Please enter a valid rating between 1 and 5.');
                }
            };

            window.toggleLike = function(listingId) {
                const button = document.querySelector(`.like-btn[data-listing-id="${listingId}"]`);
                const countSpan = button.querySelector('.like-count');
                const isLiked = button.classList.contains('liked');
                const method = isLiked ? 'DELETE' : 'POST';
                const url = `/listings/${listingId}/like`;

                fetch(url, {
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                })
                .then(response => {
                    if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
                    return response.json();
                })
                .then(data => {
                    countSpan.textContent = data.like_count;
                    button.classList.toggle('liked');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to like/unlike the listing. Please try again.');
                });
            };
        });

        @yield('scripts')
    </script>
</body>
</html>