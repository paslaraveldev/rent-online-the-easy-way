@extends('layouts.admin')

@section('title', 'Manage About Us')

@section('content')
    <div class="dashboard-section">
        <div class="header">
            <h1 class="text-2xl font-bold">Manage About Us</h1>
        </div>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('about.create') }}" class="btn btn-add mb-4">Create About Us</a>

        <div class="content-box">
            @if ($about)
                <div class="about-details">
                    <h2 class="text-xl font-semibold">{{ $about->headline }}</h2>
                    <p class="text-gray-600">{{ $about->subheadline }}</p>
                    @if ($about->hero_image)
                        <img src="{{ asset('storage/' . $about->hero_image) }}" alt="Hero Image" class="w-full max-w-lg rounded-lg mt-4">
                    @endif
                    
                    <h3 class="font-semibold mt-4">Story</h3>
                    <p>{{ $about->story_title }}</p>
                    <p>{{ $about->story_content }}</p>
                    
                    <h3 class="font-semibold mt-4">Mission</h3>
                    <p>{{ $about->mission_title }}</p>
                    <p>{{ $about->mission_content }}</p>
                    
                    <h3 class="font-semibold mt-4">Vision</h3>
                    <p>{{ $about->vision_title }}</p>
                    <p>{{ $about->vision_content }}</p>
                    
                    <h3 class="font-semibold mt-4">Offers</h3>
                    <p>{{ $about->offer_title }}</p>
                    <p><strong>For Tenants:</strong> {{ $about->tenant_offer }}</p>
                    <p><strong>For Owners:</strong> {{ $about->owner_offer }}</p>
                    
                    <h3 class="font-semibold mt-4">Our Values</h3>
                    <p>{{ $about->values_title }}</p>
                    <p>{{ $about->values }}</p>
                    
                    <h3 class="font-semibold mt-4">Call to Action</h3>
                    <p>{{ $about->cta_title }}</p>
                    <p>{{ $about->cta_content }}</p>
                    
                    <h3 class="font-semibold mt-4">Contact Information</h3>
                    <p>Email: {{ $about->contact_email }}</p>
                    <p>Phone: {{ $about->contact_phone }}</p>
                </div>
                
                <div class="actions mt-4">
                    <a href="{{ route('about.edit', $about->id) }}" class="btn btn-edit mr-2">Edit</a>
                    <form action="{{ route('about.destroy', $about->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            @else
                <p class="text-center py-4">No About Us content found.</p>
            @endif
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-show mt-4">Back to Dashboard</a>
    </div>
@endsection
