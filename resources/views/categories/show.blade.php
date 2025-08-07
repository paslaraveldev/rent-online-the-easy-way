@extends('layouts.app')

@section('title', "{$category->name} - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Category Details: {{ $category->name }}</h1>
    <div class="bg-white p-6 rounded-lg shadow w-full">
        <p><strong>Name:</strong> {{ $category->name }}</p>
        <p><strong>Description:</strong> {{ $category->description ?? 'N/A' }}</p>
        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('categories.index') }}" class="btn btn-show">Back to Categories</a>
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-edit">Edit Category</a>
            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete Category</button>
            </form>
        </div>
    </div>
</div>
@endsection