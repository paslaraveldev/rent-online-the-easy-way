@extends('layouts.app')

@section('content')
<div class="dashboard-section" id="listings">
    <h2>Manage Listings</h2>
    
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <a href="{{ route('listings.create') }}" class="btn btn-add">Add New Listing</a>
    
    <div class="bulk-actions">
        <button class="btn btn-delete" onclick="bulkDelete()">Delete Selected</button>
    </div>
    
    <table class="listings-table">
        <thead>
            <tr>
                <th><input type="checkbox" id="select-all" onclick="toggleSelectAll()"></th>
                <th>Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="listings-body">
            @forelse ($listings as $listing)
                <tr>
                    <td><input type="checkbox" class="listing-checkbox"></td>
                    <td>{{ $listing->name }}</td>
                    <td>{{ number_format($listing->price, 2) }} {{ $listing->currency }}</td>
                    <td>{{ $listing->description }}</td>
                    <td>{{ $listing->status }}</td>
                    <td>
                        <a href="{{ route('listings.edit', $listing) }}" class="btn btn-edit">Edit</a>
                        <form action="{{ route('listings.destroy', $listing) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                        <!-- Optional: Add Show button if you have a show route -->
                        @if (Route::has('listings.show'))
                            <a href="{{ route('listings.show', $listing) }}" class="btn btn-show">Show</a>
                        @endif
                      
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No listings found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection