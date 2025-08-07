@extends('layouts.admin')

@section('title', 'Add Team Member')

@section('content')
    <div class="dashboard-section">
        <div class="header">
            <h1 class="text-2xl font-bold">Add New Team Member</h1>
        </div>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('team.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="position">Position</label>
                <input type="text" name="position" id="position" class="form-control" value="{{ old('position') }}" required>
                @error('position')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="interests_or_hobbies">Interests or Hobbies</label>
                <textarea name="interests_or_hobbies" id="interests_or_hobbies" class="form-control">{{ old('interests_or_hobbies') }}</textarea>
                @error('interests_or_hobbies')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="image">Profile Image (Max 5MB)</label>
                <input type="file" name="image" id="image" class="form-control">
                @error('image')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-add mr-2">Save</button>
                <a href="{{ route('team.index') }}" class="btn btn-edit">Cancel</a>
            </div>
        </form>
    </div>
@endsection