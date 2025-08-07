@extends('layouts.admin')

@section('title', 'Manage Policies')

@section('content')
    <div class="dashboard-section">
        <div class="header">
            <h1 class="text-2xl font-bold">Manage Policies</h1>
        </div>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        <a href="{{ route('policies.create') }}" class="btn btn-add mb-4">Add New Policy</a>
        <div class="overflow-x-auto">
            <table class="listings-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Applies To</th>
                        <th>Priority</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($policies as $policy)
                        <tr>
                            <td>{{ $policy->title }}</td>
                            <td>{{ ucfirst($policy->type) }}</td>
                            <td>{{ $policy->category ?? 'N/A' }}</td>
                            <td>{{ ucfirst($policy->applies_to) }}</td>
                            <td>{{ $policy->priority }}</td>
                            <td>{{ $policy->is_active ? 'Yes' : 'No' }}</td>
                            <td>
                                <a href="{{ route('policies.show', $policy) }}" class="btn btn-show mr-2">View</a>
                                <a href="{{ route('policies.edit', $policy) }}" class="btn btn-edit mr-2">Edit</a>
                                <form action="{{ route('policies.destroy', $policy) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this policy?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">No policies found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection