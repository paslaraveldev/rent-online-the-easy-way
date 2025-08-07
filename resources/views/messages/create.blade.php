@extends('layouts.app')

@section('title', 'Create Message - StayEasy Mbarara')

@section('content')
<div class="dashboard-section">
    <h1 class="text-3xl font-bold mb-6">{{ $parentMessage ? 'Reply to Message' : 'Create New Message' }}</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Display Parent Message if Replying -->
    @if ($parentMessage)
        <div class="bg-gray-100 p-4 rounded-lg mb-6">
            <p><strong>From:</strong> {{ $parentMessage->sender->name }}</p>
            <p><strong>Message:</strong> {{ $parentMessage->content }}</p>
            <p><strong>Sent At:</strong> {{ $parentMessage->created_at->format('M d, Y H:i') }}</p>
        </div>
    @endif

    <form action="{{ route('messages.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="form-group">
            <label for="receiver_id" class="block text-sm font-medium">Recipient</label>
            <select name="receiver_id" id="receiver_id" class="mt-1 block w-full p-2 border rounded @error('receiver_id') error @enderror" required>
                <option value="">Select a recipient</option>
                @foreach (\App\Models\User::where('id', '!=', auth()->id())->get() as $user)
                    <option value="{{ $user->id }}" {{ $parentMessage && $parentMessage->sender_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            @error('receiver_id') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="content" class="block text-sm font-medium">Message</label>
            <textarea name="content" id="content" class="mt-1 block w-full p-2 border rounded @error('content') error @enderror" rows="5" required>{{ old('content') }}</textarea>
            @error('content') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <input type="hidden" name="type" value="inapp">
        @if ($parentMessage)
            <input type="hidden" name="parent_id" value="{{ $parentMessage->id }}">
        @endif

        <div class="flex justify-end space-x-2">
            <a href="{{ route('messages.index') }}" class="btn btn-show">Cancel</a>
            <button type="submit" class="btn btn-add">{{ $parentMessage ? 'Send Reply' : 'Send Message' }}</button>
        </div>
    </form>
</div>
@endsection