<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorites - StayEasy Mbarara</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Your Favorites</h1>
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="py-2 px-4 text-left">Listing</th>
                        <th class="py-2 px-4 text-left">Type</th>
                        <th class="py-2 px-4 text-left">Price</th>
                        <th class="py-2 px-4 text-left">Added On</th>
                        <th class="py-2 px-4 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($favorites as $listing)
                        <tr class="border-t">
                            <td class="py-2 px-4">{{ $listing->name }}</td>
                            <td class="py-2 px-4">{{ ucfirst($listing->type) }}</td>
                            <td class="py-2 px-4">{{ number_format($listing->price, 2) }} {{ $listing->currency }}</td>
                            <td class="py-2 px-4">{{ $listing->pivot->created_at->format('M d, Y') }}</td>
                            <td class="py-2 px-4">
                                <a href="{{ route('listings.show', $listing) }}" class="text-blue-500 hover:underline">View</a>
                                <form action="{{ route('favorites.destroy', $listing) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline ml-2" onclick="return confirm('Are you sure?')">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-2 px-4 text-center">No favorites yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('listings.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded mt-6 inline-block hover:bg-gray-600">Back to Listings</a>
    </div>
</body>
</html>