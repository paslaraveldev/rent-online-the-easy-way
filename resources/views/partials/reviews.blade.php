<div class="reviews" id="reviews">
    <h2>User Reviews & Testimonials</h2>
    @php
        $approvedTestimonials = App\Models\Testimonial::where('is_approved', true)->with('user')->latest()->get();
    @endphp
    
    @if ($approvedTestimonials->isNotEmpty())
        <div class="review-slider">
            <button class="slider-btn review-prev-btn">❮</button>
            <div class="review-slides">
                @foreach ($approvedTestimonials as $testimonial)
                    <div class="review-card">
                        <p>"{{ $testimonial->content }}"</p>
                        <p><strong>- {{ $testimonial->user->first_name }} {{ $testimonial->user->last_name }}, {{ $testimonial->user->role === 'tenant' ? 'Tenant' : ($testimonial->user->role === 'owner' ? 'Property Owner' : 'Admin') }}</strong></p>
                    </div>
                @endforeach
            </div>
            <button class="slider-btn review-next-btn">❯</button>
        </div>
    @else
        <p>No approved testimonials yet.</p>
    @endif

    @if (auth()->check())
        <div style="text-align: center; margin-top: 20px;">
            <button class="review-btn" onclick="document.getElementById('testimonial-modal').style.display='block'">Write a Testimonial</button>
            
            <!-- Testimonial Modal -->
            <div id="testimonial-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
                <div style="background: white; width: 400px; margin: 100px auto; padding: 20px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); position: relative;">
                    <span onclick="document.getElementById('testimonial-modal').style.display='none'" style="position: absolute; top: 10px; right: 10px; cursor: pointer; font-size: 20px;">×</span>
                    <h3>Write a Testimonial</h3>
                    <form action="{{ route('testimonials.store') }}" method="POST">
                        @csrf
                        <div style="margin-bottom: 10px;">
                            <label for="content">Your Testimonial:</label>
                            <textarea id="content" name="content" rows="4" required style="width: 100%; padding: 8px; border: 1px solid #dfe6e9; border-radius: 4px;" maxlength="500"></textarea>
                        </div>
                        <button type="submit" style="padding: 10px 20px; background: #8e44ad; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">Submit Testimonial</button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>