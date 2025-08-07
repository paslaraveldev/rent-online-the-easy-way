@extends('layouts.guest')

@section('title', 'Find Your Stay')

@section('content')
    @include('partials.hero')
    @include('partials.listings')
    @include('partials.why-us')
    @include('partials.reviews')
    @include('partials.how-it-works')
    @include('partials.cta-owners')
    @include('partials.blog')
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Listings Auto-Slider
            const listingSlider = document.querySelector('.listing-slider');
            const listingSlides = document.querySelector('.listing-slides');
            const listingCards = document.querySelectorAll('.listing-card');
            let listingIndex = 0;

            if (listingSlider && listingSlides && listingCards.length > 0) {
                const cardWidth = 300; // Fixed width (280px + 20px margin)
                const visibleCards = window.innerWidth <= 768 ? 1 : 3;
                const totalCards = listingCards.length;
                const maxIndex = totalCards - visibleCards;

                console.log('Listing Slider - Cards:', totalCards, 'Visible:', visibleCards, 'Max Index:', maxIndex);

                function slideListings() {
                    listingIndex++;
                    if (listingIndex > maxIndex) listingIndex = 0;
                    listingSlides.style.transform = `translateX(-${listingIndex * cardWidth}px)`;
                    console.log('Listing Slide to:', listingIndex);
                }

                setInterval(slideListings, 3000); // Slide every 3 seconds
            } else {
                console.error('Listing slider failed: Elements not found or no cards');
            }

            // Reviews Manual Slider
            const reviewSlider = document.querySelector('.slider');
            const reviewSlides = document.querySelector('.slides');
            const reviewCards = document.querySelectorAll('.a href="javascript:void(0)" onclick="slideReviews(-1)"review-card');
            let reviewIndex = 0;

            if (reviewSlider && reviewSlides && reviewCards.length > 0) {
                const cardWidth = 300; // Fixed width (280px + 20px margin)
                const visibleCards = window.innerWidth <= 768 ? 1 : 3;
                const totalCards = reviewCards.length;
                const maxIndex = totalCards - visibleCards;

                console.log('Review Slider - Cards:', totalCards, 'Visible:', visibleCards, 'Max Index:', maxIndex);

                window.slideReviews = function(direction) {
                    reviewIndex += direction;
                    if (reviewIndex < 0) reviewIndex = 0;
                    if (reviewIndex > maxIndex) reviewIndex = maxIndex;
                    reviewSlides.style.transform = `translateX(-${reviewIndex * cardWidth}px)`;
                    console.log('Review Slide to:', reviewIndex);
                };
            } else {
                console.error('Review slider failed: Elements not found or no cards');
            }

            // Interactive Functions
            window.book = function(listing) { alert(`Booking confirmed for ${listing}!`); };
            window.like = function(button) {
                button.style.backgroundColor = button.style.backgroundColor === 'grey' ? '#2980b9' : 'grey';
                alert('Liked!');
            };
            window.favorite = function(button) {
                button.style.backgroundColor = button.style.backgroundColor === 'grey' ? '#f39c12' : 'grey';
                alert('Added to Favorites!');
            };
            window.review = function(listing) {
                const rating = prompt(`Rate ${listing} (1-5 stars):`, '5');
                if (rating && rating >= 1 && rating <= 5) alert(`Thank you! You rated ${listing} ${rating}/5 stars.`);
                else alert('Please enter a valid rating between 1 and 5.');
            };
        });
    </script>
@endsection