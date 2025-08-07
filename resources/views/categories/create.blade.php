@extends('layouts.app')

@section('title', "Create New Category - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Create New Category</h1>
    
    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="form-group">
            <label for="name" class="block text-sm font-medium">Category Name</label>
            <input type="text" name="name" id="name" class="mt-1 block w-full p-2 border rounded @error('name') error @enderror" value="{{ old('name') }}" required>
            @error('name') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div class="form-group">
            <label for="description" class="block text-sm font-medium">Description (optional)</label>
            <textarea name="description" id="description" class="mt-1 block w-full p-2 border rounded @error('description') error @enderror" rows="4">{{ old('description') }}</textarea>
            @error('description') <span class="error-message">{{ $message }}</span> @enderror
        </div>
        <div class="flex justify-end space-x-2">
            <a href="{{ route('categories.index') }}" class="btn btn-show">Cancel</a>
            <button type="submit" class="btn btn-add">Create Category</button>
        </div>
    </form>
</div>
@endsection