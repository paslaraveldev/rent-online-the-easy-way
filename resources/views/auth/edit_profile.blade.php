@extends('layouts.guest')

@section('title', 'Update Profile')

@section('content')
    <div class="container" style="max-width: 600px; margin: 50px auto;">
        <h1 class="text-2xl font-bold">Update Profile</h1>

        @if (session('success'))
            <div class="alert-success" style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" class="form-control"
                    value="{{ old('username', $user->username) }}" required>
                @error('username') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="first_name">First Name</label>
                <input type="text" name="first_name" id="first_name" class="form-control"
                    value="{{ old('first_name', $user->first_name) }}" required>
                @error('first_name') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="last_name">Last Name</label>
                <input type="text" name="last_name" id="last_name" class="form-control"
                    value="{{ old('last_name', $user->last_name) }}" required>
                @error('last_name') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="email">Email (Optional)</label>
                <input type="email" name="email" id="email" class="form-control"
                    value="{{ old('email', $user->email) }}">
                @error('email') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="phone_number1">Phone Number 1</label>
                <input type="text" name="phone_number1" id="phone_number1" class="form-control"
                    value="{{ old('phone_number1', $user->phone_number1) }}" required>
                @error('phone_number1') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="phone_number2">Phone Number 2 (Optional)</label>
                <input type="text" name="phone_number2" id="phone_number2" class="form-control"
                    value="{{ old('phone_number2', $user->phone_number2) }}">
                @error('phone_number2') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="phone_number3">Phone Number 3 (Optional)</label>
                <input type="text" name="phone_number3" id="phone_number3" class="form-control"
                    value="{{ old('phone_number3', $user->phone_number3) }}">
                @error('phone_number3') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="profile_image">Profile Image (Optional)</label>
                <input type="file" name="profile_image" id="profile_image" class="form-control">
                @error('profile_image') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror

                @if ($user->profile_image)
                    <div style="margin-top: 10px;">
                        <strong>Current Image:</strong><br>
                        <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Profile Image" width="100">
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-add"
                style="padding: 10px 20px; background: #e67e22; color: white; border: none; border-radius: 5px;">Update Profile</button>
        </form>
    </div>
@endsection
