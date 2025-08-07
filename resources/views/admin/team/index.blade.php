@extends('layouts.admin')

@section('title', 'Manage Team Members')

@section('content')
    <div class="dashboard-section">
        <div class="header">
            <h1 class="text-2xl font-bold">Manage Team Members</h1>
        </div>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        <a href="{{ route('team.create') }}" class="btn btn-add mb-4">Add New Team Member</a>
        <div class="overflow-x-auto">
            <table class="listings-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Interests/Hobbies</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teamMembers as $member)
                        <tr>
                            <td>
                                @if ($member->image)
                                    <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}" class="w-12 h-12 rounded-full object-cover">
                                @else
                                    <img src="https://via.placeholder.com/50" alt="No Image" class="w-12 h-12 rounded-full">
                                @endif
                            </td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->position }}</td>
                            <td>{{ $member->interests_or_hobbies ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('team.edit', $member) }}" class="btn btn-edit mr-2">Edit</a>
                                <form action="{{ route('team.destroy', $member) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">No team members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <a href="{{ route('about.index') }}" class="btn btn-show mt-4">Back to About Us</a>
    </div>
@endsection