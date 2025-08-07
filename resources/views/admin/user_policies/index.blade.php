@extends('layouts.admin')

@section('title', 'Manage User Policies')

@section('content')
    <div class="dashboard-section">
        <div class="header">
            <h1 class="text-2xl font-bold">Manage User Policies</h1>
        </div>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        <a href="{{ route('admin.user-policies.create') }}" class="btn btn-add mb-4">Add New User Policy</a>
        <div class="overflow-x-auto">
            <table class="listings-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Policy</th>
                        <th>Version Agreed</th>
                        <th>Agreed</th>
                        <th>Agreed At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($userPolicies as $userPolicy)
                        <tr>
                            <td>{{ $userPolicy->user->name ?? 'N/A' }}</td>
                            <td>{{ $userPolicy->policy->title ?? 'N/A' }}</td>
                            <td>{{ $userPolicy->version_agreed ?? 'N/A' }}</td>
                            <td>{{ $userPolicy->agreed ? 'Yes' : 'No' }}</td>
                            <td>{{ $userPolicy->agreed_at ? $userPolicy->agreed_at->format('Y-m-d H:i') : 'N/A' }}</td>
                            <td>
                                <a href="{{ route('admin.user-policies.show', $userPolicy) }}" class="btn btn-show mr-2">View</a>
                                <a href="{{ route('admin.user-policies.edit', $userPolicy) }}" class="btn btn-edit mr-2">Edit</a>
                                <form action="{{ route('admin.user-policies.destroy', $userPolicy) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this user policy?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No user policies found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection