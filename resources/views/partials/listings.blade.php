<div class="listings" id="{{ $sectionId ?? 'find-room' }}">
    <h2>Featured Listings</h2>
    @if (auth()->check())
        @if (isset($listings) && $listings->isNotEmpty())
            <div class="listing-slider">
                <button class="slider-btn listing-prev-btn">❮</button>
                <div class="listing-slides">
                    @foreach ($listings as $listing)
                        <div class="listing-card">
                            <img src="{{ $listing->profileImage ? asset('storage/' . $listing->profileImage->image_path) : 'https://via.placeholder.com/300x150?text=No+Image' }}"
                                 alt="{{ $listing->name }}">
                            <h3>{{ $listing->name }}</h3>
                            <p>{{ $listing->address }} - {{ $listing->currency }} {{ number_format($listing->price, 2) }}/{{ $listing->unit }}</p>
                            <p class="stars">
                                @php
                                    $rating = round($listing->average_rating);
                                    echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
                                    echo " ($rating/5)";
                                @endphp
                            </p>
                            <div class="buttons">
                                <!-- Book Button with Modal Trigger -->
                                <button class="book-btn" onclick="document.getElementById('booking-modal-{{ $listing->id }}').style.display='block'">Book</button>

                                <!-- Booking Modal -->
                                <div id="booking-modal-{{ $listing->id }}" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
                                    <div style="background: white; width: 400px; margin: 100px auto; padding: 20px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); position: relative;">
                                        <span onclick="document.getElementById('booking-modal-{{ $listing->id }}').style.display='none'" style="position: absolute; top: 10px; right: 10px; cursor: pointer; font-size: 20px;">×</span>
                                        <h3>Book {{ $listing->name }}</h3>
                                        <form action="{{ route('tenant.bookings.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                                            <div style="margin-bottom: 10px;">
                                                <label for="check_in-{{ $listing->id }}">Check-In Date:</label>
                                                <input type="date" id="check_in-{{ $listing->id }}" name="check_in" required style="width: 100%; padding: 8px; border: 1px solid #dfe6e9; border-radius: 4px;">
                                            </div>
                                            <div style="margin-bottom: 10px;">
                                                <label for="check_out-{{ $listing->id }}">Check-Out Date:</label>
                                                <input type="date" id="check_out-{{ $listing->id }}" name="check_out" required style="width: 100%; padding: 8px; border: 1px solid #dfe6e9; border-radius: 4px;">
                                            </div>
                                            <button type="submit" style="padding: 10px 20px; background: #e67e22; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">Request Booking</button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Like Button -->
                                <form action="{{ route('tenant-likes.toggle', $listing) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="like-btn {{ $listing->isLikedBy(auth()->user()) ? 'liked' : '' }}"
                                            data-listing-id="{{ $listing->id }}">
                                        {{ $listing->isLikedBy(auth()->user()) ? 'Unlike' : 'Like' }} 
                                        (<span class="like-count">{{ $listing->likeCount() }}</span>)
                                    </button>
                                </form>
                                <button class="fav-btn" onclick="favorite(this)">Favorite</button>

                                <!-- Review Button with Modal Trigger -->
                                <button class="review-btn" onclick="document.getElementById('review-modal-{{ $listing->id }}').style.display='block'" {{ $listing->isReviewedBy(auth()->user()) ? 'disabled' : '' }}>
                                    {{ $listing->isReviewedBy(auth()->user()) ? 'Reviewed' : 'Review' }}
                                </button>

                                <!-- Review Modal -->
                                <div id="review-modal-{{ $listing->id }}" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
                                    <div style="background: white; width: 400px; margin: 100px auto; padding: 20px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); position: relative;">
                                        <span onclick="document.getElementById('review-modal-{{ $listing->id }}').style.display='none'" style="position: absolute; top: 10px; right: 10px; cursor: pointer; font-size: 20px;">×</span>
                                        <h3>Review {{ $listing->name }}</h3>
                                        <form action="{{ route('tenant.reviews.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                                            <div style="margin-bottom: 10px;">
                                                <label for="rating-{{ $listing->id }}">Rating (1-5):</label>
                                                <select id="rating-{{ $listing->id }}" name="rating" required style="width: 100%; padding: 8px; border: 1px solid #dfe6e9; border-radius: 4px;">
                                                    <option value="">Select Rating</option>
                                                    <option value="1">1 - Poor</option>
                                                    <option value="2">2 - Fair</option>
                                                    <option value="3">3 - Good</option>
                                                    <option value="4">4 - Very Good</option>
                                                    <option value="5">5 - Excellent</option>
                                                </select>
                                            </div>
                                            <div style="margin-bottom: 10px;">
                                                <label for="review-{{ $listing->id }}">Review (optional):</label>
                                                <textarea id="review-{{ $listing->id }}" name="review" rows="4" style="width: 100%; padding: 8px; border: 1px solid #dfe6e9; border-radius: 4px;"></textarea>
                                            </div>
                                            <button type="submit" style="padding: 10px 20px; background: #8e44ad; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">Submit Review</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="slider-btn listing-next-btn">❯</button>
            </div>
        @else
            <p>No listings found or data not loaded.</p>
        @endif
    @else
        <p>Please <a href="{{ route('login') }}">log in</a> to view featured listings.</p>
    @endif
</div>