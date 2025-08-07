@extends('layouts.customers')

@section('title', 'Show About Us')

@section('content')
    <div style="padding: 20px; max-width: 800px; margin: 0 auto;">
        <h1>About Us Details</h1>
        <p><strong>Headline:</strong> {{ $about->headline }}</p>
        <p><strong>Subheadline:</strong> {{ $about->subheadline }}</p>
        @if ($about->hero_image)
            <p><strong>Hero Image:</strong><br><img src="{{ asset('storage/' . $about->hero_image) }}" alt="Hero Image" style="max-width: 300px;"></p>
        @endif
        <p><strong>Story Title:</strong> {{ $about->story_title }}</p>
        <p><strong>Story Content:</strong> {!! nl2br(e($about->story_content)) !!}</p>
        <p><strong>Mission Title:</strong> {{ $about->mission_title }}</p>
        <p><strong>Mission Content:</strong> {!! nl2br(e($about->mission_content)) !!}</p>
        <p><strong>Vision Title:</strong> {{ $about->vision_title }}</p>
        <p><strong>Vision Content:</strong> {!! nl2br(e($about->vision_content)) !!}</p>
        <p><strong>Offer Title:</strong> {{ $about->offer_title }}</p>
        <p><strong>Tenant Offer:</strong> {!! nl2br(e($about->tenant_offer)) !!}</p>
        <p><strong>Owner Offer:</strong> {!! nl2br(e($about->owner_offer)) !!}</p>
        <p><strong>Values Title:</strong> {{ $about->values_title }}</p>
        <p><strong>Values:</strong> {!! nl2br(e($about->values)) !!}</p>
        <p><strong>CTA Title:</strong> {{ $about->cta_title }}</p>
        <p><strong>CTA Content:</strong> {!! nl2br(e($about->cta_content)) !!}</p>
        <p><strong>Contact Email:</strong> {{ $about->contact_email }}</p>
        <p><strong>Contact Phone:</strong> {{ $about->contact_phone }}</p>
        <a href="{{ route('about.edit') }}" style="padding: 10px 20px; background: #e67e22; color: white; border-radius: 5px; text-decoration: none;">Edit</a>
        <form action="{{ route('about.destroy') }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" style="padding: 10px 20px; background: #ff4444; color: white; border: none; border-radius: 5px;" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    </div>
@endsection