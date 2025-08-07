@extends('layouts.customers')

@section('title', 'About Us')

@section('content')
    <div class="hero">
        <div class="hero-content">
            <h1>{{ $about->headline ?? 'About RentEasy Mbarara' }}</h1>
            <p>{{ $about->subheadline ?? 'Your trusted partner in finding the perfect rental.' }}</p>
        </div>
    </div>

    <section class="why-us">
        <h2>{{ $about->story_title ?? 'Our Story' }}</h2>
        <div class="benefit" style="max-width: 800px; margin: 0 auto;">
            <p>{!! $about ? nl2br(e($about->story_content)) : 'Learn how RentEasy started with a mission to simplify renting in Mbarara.' !!}</p>
        </div>
    </section>

    <section class="how-it-works">
        <h2>{{ $about->mission_title ?? 'Our Mission' }}</h2>
        <div class="step" style="max-width: 800px; margin: 0 auto;">
            <p>{!! $about ? nl2br(e($about->mission_content)) : 'To connect tenants with property owners seamlessly and efficiently.' !!}</p>
        </div>
    </section>

    <section class="why-us">
        <h2>{{ $about->vision_title ?? 'Our Vision' }}</h2>
        <div class="benefit" style="max-width: 800px; margin: 0 auto;">
            <p>{!! $about ? nl2br(e($about->vision_content)) : 'To be the leading rental platform in Uganda, transforming the rental experience.' !!}</p>
        </div>
    </section>

    <section class="listings">
        <h2>{{ $about->offer_title ?? 'What We Offer' }}</h2>
        <div class="listing-slider">
            <div class="listing-slides">
                <div class="listing-card">
                    <h3>For Tenants</h3>
                    <p>{!! $about ? nl2br(e($about->tenant_offer)) : 'Find verified listings, easy booking, and reliable support.' !!}</p>
                </div>
                <div class="listing-card">
                    <h3>For Owners</h3>
                    <p>{!! $about ? nl2br(e($about->owner_offer)) : 'List your property, reach tenants quickly, and manage bookings effortlessly.' !!}</p>
                </div>
            </div>
            <button class="slider-btn listing-prev-btn">❮</button>
            <button class="slider-btn listing-next-btn">❯</button>
        </div>
    </section>

    <section class="reviews">
        <h2>Our Team</h2>
        <div class="review-slider">
            <div class="review-slides">
                @if ($teamMembers->isNotEmpty())
                    @foreach ($teamMembers as $member)
                        <div class="review-card">
                            <img src="{{ $member->image ? asset('storage/' . $member->image) : 'https://via.placeholder.com/150' }}" 
                                 alt="{{ $member->name }}" 
                                 style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 10px;">
                            <h3>{{ $member->name }}</h3>
                            <p style="color: #e67e22;">{{ $member->position }}</p>
                            <p>Hobbies: {{ $member->interests_or_hobbies ? $member->interests_or_hobbies : 'Not available' }}</p>
                        </div>
                    @endforeach
                @else
                    <div class="review-card">
                        <img src="https://via.placeholder.com/150" alt="John Doe" 
                             style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 10px;">
                        <h3>John Doe</h3>
                        <p style="color: #e67e22;">Founder</p>
                        <p>Hobbies: Traveling, Reading</p>
                    </div>
                    <div class="review-card">
                        <img src="https://via.placeholder.com/150" alt="Jane Smith" 
                             style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 10px;">
                        <h3>Jane Smith</h3>
                        <p style="color: #e67e22;">Developer</p>
                        <p>Hobbies: Coding, Gaming</p>
                    </div>
                @endif
            </div>
            <button class="slider-btn review-prev-btn">❮</button>
            <button class="slider-btn review-next-btn">❯</button>
        </div>
    </section>

    <section class="reviews">
        <h2>{{ $about->values_title ?? 'Our Values' }}</h2>
        <div class="review-slider">
            <div class="review-slides">
                @if ($about && $about->values)
                    @foreach (explode("\n", $about->values) as $value)
                        @if (trim($value))
                            <div class="review-card">
                                <p>{!! nl2br(e(trim($value))) !!}</p>
                            </div>
                        @endif
                    @endforeach
                @else
                    <div class="review-card">
                        <p>Trust - Verified listings</p>
                    </div>
                    <div class="review-card">
                        <p>Convenience - Easy process</p>
                    </div>
                @endif
            </div>
            <button class="slider-btn review-prev-btn">❮</button>
            <button class="slider-btn review-next-btn">❯</button>
        </div>
    </section>

    <section class="cta-owners">
        <h2>{{ $about->cta_title ?? 'Join RentEasy Today' }}</h2>
        <p>{!! $about ? nl2br(e($about->cta_content)) : 'Whether you\'re looking for a place to stay or want to list your property, we\'re here to help.' !!}</p>
        <button onclick="window.location.href='/dashboard'">Get Started</button>
    </section>

    <section class="blog">
        <h2>Contact Us</h2>
        <div class="blog-posts">
            <div class="blog-post">
                <h3>Email</h3>
                <p>{{ $about->contact_email ?? 'info@renteasy.com' }}</p>
            </div>
            <div class="blog-post">
                <h3>Phone</h3>
                <p>{{ $about->contact_phone ?? '+256 770 559 251' }}</p>
            </div>
        </div>
    </section>

    @if (!$about)
        <div class="error-message">
            No About Us content available yet. Please check back later or contact an administrator.
        </div>
    @endif
@endsection

@section('styles')
    <style>
        /* Adjust text alignment and spacing */
        .why-us p, .how-it-works p {
            color: #2d3436;
            font-size: 16px;
            line-height: 1.6;
        }
        .listing-card h3, .review-card h3 {
            font-size: 18px;
            margin: 10px 0;
        }
        .listing-card p, .review-card p {
            font-size: 14px;
            line-height: 1.5;
            margin: 5px 0;
        }
        .review-card img {
            display: block;
            margin: 0 auto;
        }
        /* Ensure consistent card alignment */
        .benefit, .step {
            width: 100%;
            max-width: 800px;
        }
        .error-message {
            margin: 20px auto;
            max-width: 800px;
        }
    </style>
@endsection