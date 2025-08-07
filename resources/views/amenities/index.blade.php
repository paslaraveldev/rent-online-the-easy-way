@extends('layouts.app')

@section('title', "Amenities - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Amenities</h1>
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif
    <a href="{{ route('amenities.create') }}" class="btn btn-add mb-6 inline-block">Add New Amenity</a>
    <div class="listings-table">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Description</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($amenities as $amenity)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $amenity->name }}</td>
                        <td class="px-4 py-2">{{ $amenity->description ?? 'N/A' }}</td>
                        <td class="px-4 py-2 flex gap-2">
                            <a href="{{ route('amenities.show', $amenity) }}" class="btn btn-show">View</a>
                            <a href="{{ route('amenities.edit', $amenity) }}" class="btn btn-edit">Edit</a>
                            <form action="{{ route('amenities.destroy', $amenity) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-2 text-center">No amenities yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection