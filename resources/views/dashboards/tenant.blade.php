@extends('layouts.customers')

@section('title', 'Tenant Dashboard')

@section('content')
    @include('partials.hero')
    @include('partials.listings')
    @include('partials.reviews')
    @include('partials.why-us')
    @include('partials.how-it-works')
    @include('partials.cta-owners')
    <div style="text-align: center; padding: 20px;">
        <a href="{{ route('tenant.messages.index') }}" style="color: #e67e22; font-size: 18px;">Go to Messages</a>
    </div>
@endsection