@extends('layouts.customers')

@section('title', 'Edit About Us')

@section('content')
    <div style="padding: 20px; max-width: 800px; margin: 0 auto;">
        <h1>Edit About Us Content</h1>
        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif
        <form action="{{ route('about.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 15px;">
                <label>Headline</label>
                <input type="text" name="headline" value="{{ old('headline', $about->headline) }}" class="form-control" required>
                @error('headline') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Subheadline</label>
                <input type="text" name="subheadline" value="{{ old('subheadline', $about->subheadline) }}" class="form-control" required>
                @error('subheadline') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Hero Image</label>
                <input type="file" name="hero_image" class="form-control">
                @if ($about->hero_image)
                    <img src="{{ asset('storage/' . $about->hero_image) }}" alt="Current Image" style="max-width: 200px; margin-top: 10px;">
                @endif
                @error('hero_image') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Story Title</label>
                <input type="text" name="story_title" value="{{ old('story_title', $about->story_title) }}" class="form-control" required>
                @error('story_title') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Story Content</label>
                <textarea name="story_content" class="form-control" required>{{ old('story_content', $about->story_content) }}</textarea>
                @error('story_content') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Mission Title</label>
                <input type="text" name="mission_title" value="{{ old('mission_title', $about->mission_title) }}" class="form-control" required>
                @error('mission_title') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Mission Content</label>
                <textarea name="mission_content" class="form-control" required>{{ old('mission_content', $about->mission_content) }}</textarea>
                @error('mission_content') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Vision Title</label>
                <input type="text" name="vision_title" value="{{ old('vision_title', $about->vision_title) }}" class="form-control" required>
                @error('vision_title') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Vision Content</label>
                <textarea name="vision_content" class="form-control" required>{{ old('vision_content', $about->vision_content) }}</textarea>
                @error('vision_content') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Offer Title</label>
                <input type="text" name="offer_title" value="{{ old('offer_title', $about->offer_title) }}" class="form-control" required>
                @error('offer_title') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Tenant Offer</label>
                <textarea name="tenant_offer" class="form-control" required>{{ old('tenant_offer', $about->tenant_offer) }}</textarea>
                @error('tenant_offer') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Owner Offer</label>
                <textarea name="owner_offer" class="form-control" required>{{ old('owner_offer', $about->owner_offer) }}</textarea>
                @error('owner_offer') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Values Title</label>
                <input type="text" name="values_title" value="{{ old('values_title', $about->values_title) }}" class="form-control" required>
                @error('values_title') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Values (Plain text, one per line)</label>
                <textarea name="values" class="form-control" required placeholder="Trust - Verified listings&#10;Convenience - Easy process">{{ old('values', $about->values) }}</textarea>
                @error('values') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>CTA Title</label>
                <input type="text" name="cta_title" value="{{ old('cta_title', $about->cta_title) }}" class="form-control" required>
                @error('cta_title') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>CTA Content</label>
                <textarea name="cta_content" class="form-control" required>{{ old('cta_content', $about->cta_content) }}</textarea>
                @error('cta_content') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Contact Email</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $about->contact_email) }}" class="form-control" required>
                @error('contact_email') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div style="margin-bottom: 15px;">
                <label>Contact Phone</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $about->contact_phone) }}" class="form-control" required>
                @error('contact_phone') <span class="error">{{ $message }}</span> @enderror
            </div>
            <button type="submit" style="padding: 10px 20px; background: #e67e22; color: white; border: none; border-radius: 5px;">Update</button>
        </form>
    </div>
@endsection