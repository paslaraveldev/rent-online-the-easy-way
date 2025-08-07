@extends('layouts.admin')

@section('title', 'View User Policy')

@section('content')
    <div class="dashboard-section">
        <div class="header">
            <h1 class="text-2xl font-bold">User Policy Details</h1>
        </div>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="form-group">
            <label class="font-bold">User:</label>
            <p>{{ $userPolicy->user->name ?? 'N/A' }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Policy:</label>
            <p>{{ $userPolicy->policy->title ?? 'N/A' }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Version Agreed:</label>
            <p>{{ $userPolicy->version_agreed ?? 'N/A' }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Agreed:</label>
            <p>{{ $userPolicy->agreed ? 'Yes' : 'No' }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Agreed At:</label>
            <p>{{ $userPolicy->agreed_at ? $userPolicy->agreed_at->format('Y-m-d H:i') : 'N/A' }}</p>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.user-policies.edit', $userPolicy) }}" class="btn btn-edit mr-2">Edit</a>
            <a href="{{ route('admin.user-policies.index') }}" class="btn btn-show">Back to User Policies</a>
        </div>
    </div>
@endsection