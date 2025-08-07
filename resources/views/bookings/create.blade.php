@extends('layouts.app')

@section('title', "Book {$listing->name} - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Book {{ $listing->name }}</h1>
    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('bookings.store', $listing) }}" method="POST" class="space-y-4">
        @csrf
        <div class="form-group">
            <label class="block text-sm font-medium">Check-In Date</label>
            <input type="date" name="check_in" class="mt-1 block w-full p-2 border rounded @error('check_in') error @enderror" value="{{ old('check_in') }}" required>
            @error('check_in') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label class="block text-sm font-medium">Check-Out Date</label>
            <input type="date" name="check_out" class="mt-1 block w-full p-2 border rounded @error('check_out') error @enderror" value="{{ old('check_out') }}" required>
            @error('check_out') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <p><strong>Price:</strong> {{ number_format($listing->price, 2) }} {{ $listing->currency }} {{ $listing->unit }}</p>
        </div>
        <div class="flex justify-end space-x-2">
            <a href="{{ route('listings.show', $listing) }}" class="btn btn-show">Cancel</a>
            <button type="submit" class="btn btn-add">Book Now</button>
        </div>
    </form>
</div>
@endsection