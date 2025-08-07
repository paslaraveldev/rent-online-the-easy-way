@extends('layouts.app')

@section('title', "Categories - StayEasy Mbarara")

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">Categories</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-add mb-6 inline-block">Create New Category</a>
    
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="listings-table">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left">ID</th>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Description</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $category->id }}</td>
                        <td class="px-4 py-2">{{ $category->name }}</td>
                        <td class="px-4 py-2">{{ $category->description ?? 'N/A' }}</td>
                        <td class="px-4 py-2 flex gap-2">
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-edit">Edit</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-center">No categories yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection