@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('auth.login') }}" class="bg-white p-6 rounded shadow-md w-1/3 mx-auto">
    @csrf
    <div class="mb-4">
        <label for="login" class="block text-gray-700">Username or Email:</label>
        <input type="text" name="login" id="login" class="w-full p-2 border rounded" required>
    </div>

    <div class="mb-4">
        <label for="password" class="block text-gray-700">Password:</label>
        <input type="password" name="password" id="password" class="w-full p-2 border rounded" required>
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 w-full">Login</button>
</form>

<div class="text-center mt-4">
    <p>Don't have an account? 
        <a href="{{ route('register') }}" class="text-blue-500 hover:underline">Register</a>
    </p>
</div>
