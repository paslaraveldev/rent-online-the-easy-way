@extends('layouts.customers')

@section('title', 'Hotels & Restaurants')

@section('content')
<div class="container">
    <h1 style="text-align: center; margin: 20px 0; color: #2c3e50;">Hotels & Restaurants</h1>
    @include('partials.listings', ['listings' => $listings, 'sectionId' => 'hotels-restaurants'])
</div>
@endsection