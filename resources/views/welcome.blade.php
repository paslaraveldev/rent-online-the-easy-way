<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StayEasy Mbarara - Find Your Stay</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* Keep your existing styles unchanged */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        .hero { background: url('https://images.unsplash.com/photo-1596436889106-be35e843f974?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') no-repeat center/cover; height: 60vh; color: white; text-align: center; padding: 100px 20px; position: relative; }
        .hero::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); }
        .hero-content { position: relative; z-index: 1; }
        .hero h1 { font-size: 2.5em; margin-bottom: 10px; }
        .hero p { font-size: 1.2em; margin-bottom: 20px; }
        .cta-btn { background: #28A745; color: white; padding: 12px 30px; border: none; border-radius: 8px; font-size: 1.1em; cursor: pointer; transition: background 0.3s; }
        .cta-btn:hover { background: #218838; }
        .search-bar { padding: 20px; background: #f5f5f5; text-align: center; }
        .search-bar input, .search-bar select { width: 60%; max-width: 300px; padding: 10px; font-size: 1em; border: 1px solid #ccc; border-radius: 5px; margin: 5px; }
        .search-bar button { padding: 10px 20px; margin: 5px; background: #28A745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        #map-section { padding: 40px 20px; text-align: center; }
        #map { height: 400px; width: 80%; max-width: 1000px; margin: 20px auto; border: 1px solid #ddd; border-radius: 5px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .listings { padding: 40px 20px; display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; }
        .listing-card { background: white; width: 300px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); overflow: hidden; text-align: center; padding-bottom: 10px; }
        .listing-card img { width: 100%; height: 150px; object-fit: cover; }
        .listing-card h3 { font-size: 1.2em; margin: 10px 0; }
        .listing-card p { color: #555; margin-bottom: 10px; }
        .listing-card .status { font-size: 0.8em; padding: 2px 8px; border-radius: 12px; margin-left: 5px; }
        .available { background: #28A745; color: white; }
        .booked { background: #dc3545; color: white; }
        .rating { color: #FFC107; font-size: 0.9em; margin: 5px 0; }
        .listing-card a, .listing-card button { color: #28A745; text-decoration: none; font-size: 0.9em; background: none; border: none; cursor: pointer; margin: 5px; }
        .listing-card button:hover { color: #218838; }
        .favorite-btn.favorited { color: #dc3545; }
        .like-btn.liked { color: #dc3545; }
        .comments { font-size: 0.8em; color: #555; margin-top: 5px; text-align: left; padding: 0 10px; }
        #booking-form { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 16px rgba(0,0,0,0.2); z-index: 1000; width: 90%; max-width: 400px; }
        #booking-form h3 { margin-bottom: 15px; color: #28A745; }
        #booking-form input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        #booking-form button { background: #28A745; color: white; padding: 10px; border: none; border-radius: 5px; width: 100%; cursor: pointer; }
        #booking-form button:hover { background: #218838; }
        .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999; }
        .benefits { padding: 40px 20px; background: #f5f5f5; text-align: center; }
        .benefits-grid { display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; margin-top: 20px; }
        .benefit-item { width: 200px; }
        .benefit-item i { font-size: 2em; color: #28A745; margin-bottom: 10px; }
        .testimonials { padding: 40px 20px; text-align: center; }
        .testimonial { font-style: italic; color: #555; margin: 10px 0; }
        footer { background: #333; color: white; padding: 20px; text-align: center; }
        footer a { color: #FFC107; text-decoration: none; }
        @media (max-width: 768px) {
            .hero h1 { font-size: 1.8em; }
            .hero p { font-size: 1em; }
            .search-bar input, .search-bar select { width: 80%; }
            #map { height: 300px; }
            .listing-card { width: 100%; }
            #booking-form { width: 95%; }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Find Your Stay in Mbarara – Map It Out!</h1>
            <p>Rooms, Apartments, Hotels & Bites – All in One Place</p>
            <button class="cta-btn" onclick="document.querySelector('.search-bar').scrollIntoView()">Start Searching Now</button>
        </div>
    </section>

    <!-- Search Bar -->
    <section class="search-bar">
        <form method="GET" action="{{ route('frontend.index') }}">
            <input type="text" id="search-input" name="search" value="{{ request('search') }}" placeholder="Search for rooms, hotels, or restaurants…">
            <input type="text" id="start-point" placeholder="Enter starting point (e.g., Kakoba) or use your location">
            <select id="type-filter" name="type">
                <option value="all" {{ request('type') == 'all' || !request('type') ? 'selected' : '' }}>All Types</option>
                <option value="apartment" {{ request('type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                <option value="hotel" {{ request('type') == 'hotel' ? 'selected' : '' }}>Hotel</option>
                <option value="restaurant" {{ request('type') == 'restaurant' ? 'selected' : '' }}>Restaurant</option>
            </select>
            <select id="price-filter" name="price">
                <option value="all" {{ request('price') == 'all' || !request('price') ? 'selected' : '' }}>All Prices</option>
                <option value="low" {{ request('price') == 'low' ? 'selected' : '' }}>Below UGX 50,000</option>
                <option value="mid" {{ request('price') == 'mid' ? 'selected' : '' }}>UGX 50,000 - 200,000</option>
                <option value="high" {{ request('price') == 'high' ? 'selected' : '' }}>Above UGX 200,000</option>
            </select>
            <button type="submit">Search</button>
        </form>
    </section>

    <!-- Map Section -->
    <section id="map-section">
        <h2>Explore Mbarara Locations</h2>
        <div id="map"></div>
    </section>

    <!-- Featured Listings -->
    <section class="listings">
        @forelse ($listings as $listing)
            <div class="listing-card" data-id="{{ $listing->id }}">
                @if ($listing->profileImage)
                    <img src="{{ asset('storage/' . $listing->profileImage->image_path) }}" alt="{{ $listing->name }}">
                @else
                    <img src="https://via.placeholder.com/300x150" alt="{{ $listing->name }}">
                @endif
                <h3>{{ $listing->name }}</h3>
                <p>{{ number_format($listing->price, 0) }} {{ $listing->currency }}/{{ $listing->unit }} - {{ $listing->address }} <span class="status available">Available</span></p>
                <div class="rating">
                    @for ($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= round($listing->average_rating) ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                    @endfor
                    ({{ number_format($listing->average_rating, 1) }} - {{ $listing->reviews->count() }} reviews)
                </div>
                @auth
                    <form action="{{ route('likes.toggle', $listing) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="like-btn {{ Auth::user()->likes()->where('listing_id', $listing->id)->exists() ? 'liked' : '' }}">
                            👍 <span class="like-count">{{ $listing->likes()->count() }}</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="like-btn">👍 <span class="like-count">{{ $listing->likes()->count() }}</span></a>
                @endauth
                <a href="{{ route('listings.show', $listing) }}">View Comments</a>
                <a href="#map" onclick="showDirections({{ $listing->latitude }}, {{ $listing->longitude }})">Show Directions</a>
                <a href="{{ route('bookings.create', $listing) }}" class="book-btn">Book Now</a>
                <button onclick="chatWithHotel('+256700123456')">Chat Now</button> <!-- Replace with dynamic phone later -->
                @auth
                    <form action="{{ route('favorites.toggle', $listing) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="favorite-btn {{ Auth::user()->favorites()->where('listing_id', $listing->id)->exists() ? 'favorited' : '' }}">❤️</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="favorite-btn">❤️</a>
                @endauth
                <a href="#" onclick="showTip('{{ $listing->address }} is a great spot!')">Local Tip</a>
            </div>
        @empty
            <p>No listings available at the moment.</p>
        @endforelse
    </section>

    <!-- Booking Form (Static for now, integrate with BookingsController later) -->
    <div class="overlay" id="overlay" onclick="hideBookingForm()"></div>
    <div id="booking-form">
        <h3>Book Your Stay</h3>
        <input type="text" id="user-name" placeholder="Your Name">
        <input type="tel" id="user-phone" placeholder="Your Phone (e.g., +256...)">
        <input type="date" id="check-in" placeholder="Check-in Date">
        <button onclick="sendBooking()">Submit Booking</button>
    </div>

    <!-- Benefits -->
    <section class="benefits">
        <h2>Why Choose StayEasy?</h2>
        <div class="benefits-grid">
            <div class="benefit-item"><i class="fas fa-money-bill-wave"></i><p>Affordable Options</p></div>
            <div class="benefit-item"><i class="fas fa-map-pin"></i><p>Local Expertise</p></div>
            <div class="benefit-item"><i class="fas fa-map"></i><p>Map Navigation</p></div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials">
        <h2>What People Say</h2>
        <p class="testimonial">"Found a great room in minutes! – John, Mbarara"</p>
        <p class="testimonial">"Best hotel deals ever! – Sarah, Visitor"</p>
    </section>

    <!-- Footer -->
    <footer>
        <p>Contact: <a href="tel:+256123456789">WhatsApp +256-123-456-789</a> | "Your Mbarara Stay, Sorted"</p>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script>
        // Initialize Leaflet Map
        var map = L.map('map').setView([-0.6167, 30.65], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Add Markers dynamically
        const markers = [
            @foreach ($listings as $listing)
                L.marker([{{ $listing->latitude }}, {{ $listing->longitude }}]).bindPopup('{{ $listing->name }} - {{ $listing->price }} {{ $listing->currency }}/{{ $listing->unit }} - {{ $listing->address }}'),
            @endforeach
        ];
        markers.forEach(marker => marker.addTo(map));

        // Add Routing Control
        let routingControl = L.Routing.control({
            waypoints: [],
            routeWhileDragging: true,
            geocoder: L.Control.Geocoder.nominatim(),
            lineOptions: { styles: [{ color: '#28A745', weight: 4 }] },
            showAlternatives: true,
            altLineOptions: { styles: [{ color: '#888', weight: 4, dashArray: '10, 10' }] }
        }).addTo(map);

        function getUserLocation(callback) {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => callback([position.coords.latitude, position.coords.longitude]),
                    () => callback(null)
                );
            } else {
                callback(null);
            }
        }

        const geocoder = L.Control.Geocoder.nominatim();

        function showDirections(lat, lon) {
            const endLatLng = [lat, lon];
            const startInput = document.getElementById('start-point').value.trim();

            map.setView(endLatLng, 15);

            if (startInput) {
                geocoder.geocode(startInput, (results) => {
                    if (results && results.length > 0) {
                        const startLatLng = [results[0].center.lat, results[0].center.lng];
                        routingControl.setWaypoints([L.latLng(startLatLng[0], startLatLng[1]), L.latLng(endLatLng[0], endLatLng[1])]);
                    } else {
                        alert('Starting point not found. Using default.');
                        routingControl.setWaypoints([L.latLng(-0.6167, 30.65), L.latLng(endLatLng[0], endLatLng[1])]);
                    }
                });
            } else {
                getUserLocation((startLatLng) => {
                    if (startLatLng) {
                        routingControl.setWaypoints([L.latLng(startLatLng[0], startLatLng[1]), L.latLng(endLatLng[0], endLatLng[1])]);
                    } else {
                        alert('Unable to get location. Using default.');
                        routingControl.setWaypoints([L.latLng(-0.6167, 30.65), L.latLng(endLatLng[0], endLatLng[1])]);
                    }
                });
            }
        }

        routingControl.on('routesfound', function (e) {
            const routes = e.routes;
            const summary = routes[0].summary;
            const distance = (summary.totalDistance / 1000).toFixed(1);
            const time = Math.round(summary.totalTime / 60);
            alert(`Route found!\nDistance: ${distance} km\nEstimated Time: ${time} minutes`);
        });

        // Booking Functions (Static WhatsApp for now)
        let currentHotelNumber = '';
        function showBookingForm(hotel, phoneNumber) {
            document.getElementById('booking-form').style.display = 'block';
            document.getElementById('overlay').style.display = 'block';
            document.getElementById('booking-form').dataset.hotel = hotel;
            currentHotelNumber = phoneNumber;
        }

        function hideBookingForm() {
            document.getElementById('booking-form').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';
        }

        function sendBooking() {
            const name = document.getElementById('user-name').value;
            const phone = document.getElementById('user-phone').value;
            const checkIn = document.getElementById('check-in').value;
            const hotel = document.getElementById('booking-form').dataset.hotel;

            if (!name || !phone || !checkIn) {
                alert('Please fill in all fields!');
                return;
            }

            const message = `New Booking for ${hotel}\nName: ${name}\nPhone: ${phone}\nCheck-in: ${checkIn}`;
            const whatsappUrl = `https://wa.me/${currentHotelNumber}?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
            hideBookingForm();
        }

        function chatWithHotel(phoneNumber) {
            const message = 'Hi, I have a question about your listing!';
            const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        }

        function showTip(tip) {
            alert(tip);
        }
    </script>
</body>
</html>