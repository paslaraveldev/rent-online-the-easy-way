@extends('layouts.admin')

@section('title', 'View Policy')

@section('content')
    <div class="dashboard-section">
        <div class="header">
            <h1 class="text-2xl font-bold">Policy Details</h1>
        </div>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="form-group">
            <label class="font-bold">Title:</label>
            <p>{{ $policy->title }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Description:</label>
            <p>{{ $policy->description }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Type:</label>
            <p>{{ ucfirst($policy->type) }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Category:</label>
            <p>{{ $policy->category ?? 'N/A' }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Version:</label>
            <p>{{ $policy->version }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Priority:</label>
            <p>{{ $policy->priority }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Applies To:</label>
            <p>{{ ucfirst($policy->applies_to) }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Region:</label>
            <p>{{ $policy->region ?? 'N/A' }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Active:</label>
            <p>{{ $policy->is_active ? 'Yes' : 'No' }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Effective Date:</label>
            <p>{{ $policy->effective_date ?? 'N/A' }}</p>
        </div>
        <div class="form-group">
            <label class="font-bold">Expiration Date:</label>
            <p>{{ $policy->expiration_date ?? 'N/A' }}</p>
        </div>
        <div class="mt-4">
            <a href="{{ route('policies.edit', $policy) }}" class="btn btn-edit mr-2">Edit</a>
            <a href="{{ route('policies.index') }}" class="btn btn-show">Back to Policies</a>
        </div>
    </div>
@endsection