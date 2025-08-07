@extends('layouts.admin')

@section('title', 'Edit Team Member')

@section('content')
    <div class="dashboard-section">
        <div class="header">
            <h1 class="text-2xl font-bold">Edit Team Member</h1>
        </div>
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('team.update', $team) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $team->name) }}" required>
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="position">Position</label>
                <input type="text" name="position" id="position" class="form-control" value="{{ old('position', $team->position) }}" required>
                @error('position')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="interests_or_hobbies">Interests or Hobbies</label>
                <textarea name="interests_or_hobbies" id="interests_or_hobbies" class="form-control">{{ old('interests_or_hobbies', $team->interests_or_hobbies) }}</textarea>
                @error('interests_or_hobbies')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="image">Profile Image (Max 5MB)</label>
                <input type="file" name="image" id="image" class="form-control">
                @if ($team->image)
                    <img src="{{ asset('storage/' . $team->image) }}" alt="{{ $team->name }}" class="mt-2 w-24 h-24 rounded-full object-cover">
                @endif
                @error('image')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-add mr-2">Update</button>
                <a href="{{ route('team.index') }}" class="btn btn-edit">Cancel</a>
            </div>
        </form>
    </div>
@endsection