@extends('layouts.admin')

@section('title', 'Add User Policy')

@section('content')
    <div class="dashboard-section">
        <div class="header">
            <h1 class="text-2xl font-bold">Add New User Policy</h1>
        </div>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->has('error'))
            <div class="alert-error">
                {{ $errors->first('error') }}
            </div>
        @endif
        <form action="{{ route('admin.user-policies.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="user_id">User</label>
                <select name="user_id" id="user_id" class="form-control" required>
                    <option value="">Select a User</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('user_id')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="policy_id">Policy</label>
                <select name="policy_id" id="policy_id" class="form-control" required>
                    <option value="">Select a Policy</option>
                    @foreach ($policies as $policy)
                        <option value="{{ $policy->id }}" {{ old('policy_id') == $policy->id ? 'selected' : '' }}>{{ $policy->title }}</option>
                    @endforeach
                </select>
                @error('policy_id')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="version_agreed">Version Agreed (Optional)</label>
                <input type="text" name="version_agreed" id="version_agreed" class="form-control" value="{{ old('version_agreed') }}">
                @error('version_agreed')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="agreed">Agreed</label>
                <input type="checkbox" name="agreed" id="agreed" value="1" {{ old('agreed') ? 'checked' : '' }}>
                @error('agreed')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="agreed_at">Agreed At (Optional)</label>
                <input type="datetime-local" name="agreed_at" id="agreed_at" class="form-control" value="{{ old('agreed_at') }}">
                @error('agreed_at')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-add mr-2">Save</button>
                <a href="{{ route('admin.user-policies.index') }}" class="btn btn-edit">Cancel</a>
            </div>
        </form>
    </div>
@endsection