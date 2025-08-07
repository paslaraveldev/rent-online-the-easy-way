@extends('layouts.customers')

@section('title', 'Find a Room / Apartment')

@section('content')
<div class="container">
    <h1 style="text-align: center; margin: 20px 0; color: #2c3e50;">Find a Room / Apartment</h1>
    @include('partials.listings', ['listings' => $listings, 'sectionId' => 'find-room'])
</div>
@endsection