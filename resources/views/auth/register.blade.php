@extends('layouts.guest')

@section('title', 'Register')

@section('content')
    <div class="container" style="max-width: 600px; margin: 50px auto;">
        <h1 class="text-2xl font-bold">Register</h1>
        @if (session('success'))
            <div class="alert-success" style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
        @endif
        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" class="form-control" value="{{ old('username') }}" required>
                @error('username') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="first_name">First Name</label>
                <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name') }}" required>
                @error('first_name') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="last_name">Last Name</label>
                <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name') }}" required>
                @error('last_name') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="email">Email (Optional)</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
                @error('email') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
                @error('password') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="phone_number1">Phone Number 1</label>
                <input type="text" name="phone_number1" id="phone_number1" class="form-control" value="{{ old('phone_number1') }}" required>
                @error('phone_number1') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="phone_number2">Phone Number 2 (Optional)</label>
                <input type="text" name="phone_number2" id="phone_number2" class="form-control" value="{{ old('phone_number2') }}">
                @error('phone_number2') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="phone_number3">Phone Number 3 (Optional)</label>
                <input type="text" name="phone_number3" id="phone_number3" class="form-control" value="{{ old('phone_number3') }}">
                @error('phone_number3') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="profile_image">Profile Image (Optional)</label>
                <input type="file" name="profile_image" id="profile_image" class="form-control">
                @error('profile_image') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="role">Role</label>
                <select name="role" id="role" class="form-control" required>
                    <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>Owner</option>
                    <option value="tenant" {{ old('role') == 'tenant' ? 'selected' : '' }}>Tenant</option>
                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                </select>
                @error('role') <span class="error-message" style="color: red;">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="btn btn-add" style="padding: 10px 20px; background: #e67e22; color: white; border: none; border-radius: 5px;">Register</button>
        </form>
    </div>
@endsection