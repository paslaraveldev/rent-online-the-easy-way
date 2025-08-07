@extends('layouts.admin')

@section('title', 'Edit Policy')

@section('content')
    <div class="dashboard-section">
        <div class="header">
            <h1 class="text-2xl font-bold">Edit Policy</h1>
        </div>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('policies.update', $policy) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $policy->title) }}" required>
                @error('title')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control" required>{{ old('description', $policy->description) }}</textarea>
                @error('description')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="type">Type</label>
                <select name="type" id="type" class="form-control" required>
                    <option value="policy" {{ old('type', $policy->type) == 'policy' ? 'selected' : '' }}>Policy</option>
                    <option value="guideline" {{ old('type', $policy->type) == 'guideline' ? 'selected' : '' }}>Guideline</option>
                </select>
                @error('type')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="category">Category (Optional)</label>
                <input type="text" name="category" id="category" class="form-control" value="{{ old('category', $policy->category) }}">
                @error('category')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="version">Version</label>
                <input type="text" name="version" id="version" class="form-control" value="{{ old('version', $policy->version) }}" required>
                @error('version')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="priority">Priority (1-10)</label>
                <input type="number" name="priority" id="priority" class="form-control" value="{{ old('priority', $policy->priority) }}" min="1" max="10" required>
                @error('priority')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="applies_to">Applies To</label>
                <select name="applies_to" id="applies_to" class="form-control" required>
                    <option value="owner" {{ old('applies_to', $policy->applies_to) == 'owner' ? 'selected' : '' }}>owner</option>
                    <option value="tenants" {{ old('applies_to', $policy->applies_to) == 'tenants' ? 'selected' : '' }}>Tenants</option>
                    <option value="both" {{ old('applies_to', $policy->applies_to) == 'both' ? 'selected' : '' }}>Both</option>
                </select>
                @error('applies_to')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="region">Region (Optional)</label>
                <input type="text" name="region" id="region" class="form-control" value="{{ old('region', $policy->region) }}">
                @error('region')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="is_active">Active</label>
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $policy->is_active) ? 'checked' : '' }}>
                @error('is_active')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="effective_date">Effective Date (Optional)</label>
                <input type="date" name="effective_date" id="effective_date" class="form-control" value="{{ old('effective_date', $policy->effective_date) }}">
                @error('effective_date')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="expiration_date">Expiration Date (Optional)</label>
                <input type="date" name="expiration_date" id="expiration_date" class="form-control" value="{{ old('expiration_date', $policy->expiration_date) }}">
                @error('expiration_date')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-add mr-2">Update</button>
                <a href="{{ route('policies.index') }}" class="btn btn-edit">Cancel</a>
            </div>
        </form>
    </div>
@endsection