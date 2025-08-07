@extends('layouts.guest')

@section('title', 'Accept Policies')

@section('content')
    <div class="hero" style="background: #f4f4f4; padding: 40px 0; text-align: center;">
        <div class="hero-content">
            <h1>Accept Our Policies</h1>
            <p>Please review and accept the following policies to continue.</p>
        </div>
    </div>

    <div class="container" style="padding: 20px; max-width: 800px; margin: 20px auto;">
        @if (session('success'))
            <div style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
        @endif
        <form action="{{ route('policies.accept', $user->id) }}" method="POST">
            @csrf
            @forelse ($policies as $policy)
                <div style="margin-bottom: 20px; border: 1px solid #ddd; padding: 15px; border-radius: 5px;">
                    <h3>{{ $policy->title }} (Version: {{ $policy->version }})</h3>
                    <p>{{ $policy->description }}</p>
                    <label>
                        <input type="checkbox" name="policies[]" value="{{ $policy->id }}" required>
                        I agree to this policy
                    </label>
                </div>
            @empty
                <p>No active policies to accept.</p>
            @endforelse
            <button type="submit" style="padding: 10px 20px; background: #e67e22; color: white; border: none; border-radius: 5px;">Accept Policies</button>
        </form>
    </div>
@endsection