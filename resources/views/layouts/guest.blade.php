<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RentEasy Mbarara - @yield('title', 'Welcome')</title>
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
        .listing-slider { /* ... */ }
        .listing-slides { /* ... */ }
        .listing-card { /* ... */ }
        /* ... (rest of listings styles unchanged) */

        /* User Reviews & Testimonials */
        .reviews { /* ... */ }
        /* ... (rest of reviews styles unchanged) */

        /* Slider Buttons */
        .slider-btn { /* ... */ }
        /* ... (rest of slider styles unchanged) */

        /* Why Choose Us */
        .why-us { /* ... */ }
        /* ... (rest of why-us styles unchanged) */

        /* How It Works */
        .how-it-works { /* ... */ }
        /* ... (rest of how-it-works styles unchanged) */

        /* CTA for Property Owners */
        .cta-owners { /* ... */ }
        /* ... (rest of cta-owners styles unchanged) */

        /* Blog Section */
        .blog { /* ... */ }
        /* ... (rest of blog styles unchanged) */

        /* Footer */
        .footer { /* ... */ }
        /* ... (rest of footer styles unchanged) */

        /* Success/Error Messages */
        .success-message, .error-message { /* ... */ }
        /* ... (rest of message styles unchanged) */

        /* Responsive Design */
        @media (max-width: 768px) { /* ... */ }
        /* ... (rest of responsive styles unchanged) */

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
            <a href="{{ route('frontend.index') }}">Home</a>
            <a href="#find-room">Find a Room / Apartment</a>
            <a href="#hotels-restaurants">Hotels & Restaurants</a>
            <a href="#list-property">List Your Property</a>
            <a href="/about">About Us</a>
            <a href="#contact">Contact Us</a>
        </div>
       <div class="auth-links">
    @auth
        <!-- Authenticated user content unchanged -->
        <a href="#">
            <img src="https://via.placeholder.com/30" alt="Profile" class="profile-img"> Profile
            <div class="dropdown-content">
                <p>Name: {{ auth()->user()->getNameAttribute() ?? 'John Doe' }}</p>
                <p>Email: {{ auth()->user()->email ?? 'john.doe@example.com' }}</p>
                <button onclick="editProfile()">Edit Profile</button>
            </div>
        </a>
        <!-- Messages and Notifications unchanged -->
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <a href="#" onclick="this.parentElement.submit(); return false;">Logout</a>
        </form>
    @else
        <a href="{{ route('auth.login') }}">Login</a> <!-- Fixed from 'authlogin' -->
        <a href="{{ route('register') }}">Sign Up</a>
    @endauth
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
            <a href="{{ route('frontend.index') }}">Home</a>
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
        function editProfile() {
            alert('Edit Profile functionality coming soon!');
        }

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
            // Listing Slider (unchanged)
            const listingSlider = document.querySelector('.listing-slider');
            const listingSlides = document.querySelector('.listing-slides');
            const listingCards = document.querySelectorAll('.listing-card');
            const listingPrevBtn = document.querySelector('.listing-prev-btn');
            const listingNextBtn = document.querySelector('.listing-next-btn');
            let listingIndex = 0;
            let listingInterval = null;

            if (listingSlider && listingSlides && listingCards.length > 0) {
                const sliderWidth = listingSlider.offsetWidth;
                const visibleCards = window.innerWidth <= 768 ? 1 : 3;
                const totalCards = listingCards.length;
                const maxIndex = Math.ceil(totalCards / visibleCards) - 1;

                function updateListingSlider() {
                    listingSlides.style.transform = `translateX(-${listingIndex * sliderWidth}px)`;
                }

                function startListingSlider() {
                    listingInterval = setInterval(() => {
                        listingIndex++;
                        if (listingIndex > maxIndex) listingIndex = 0;
                        updateListingSlider();
                    }, 3000);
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
            }

            // Review Slider (unchanged)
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
        });

        @yield('scripts')
    </script>
</body>
</html>