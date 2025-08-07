@extends('layouts.customers')

@section('title', 'My Reviews')

@section('content')
    <div style="padding: 60px 20px; background: rgba(255, 255, 255, 0.95); text-align: center;">
        <h2>My Reviews</h2>

        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="error-message">{{ session('error') }}</div>
        @endif

        @if ($reviews->isNotEmpty())
            <div style="max-width: 960px; margin: 0 auto;">
                <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);">
                    <thead>
                        <tr style="background: #2c3e50; color: white;">
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Listing</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Rating</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Review</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reviews as $review)
                            <tr>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $review->listing->name }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $review->rating }}/5</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $review->review ?? 'N/A' }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $review->created_at->toDateString() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $reviews->links() }}
            </div>
        @else
            <p>You haven’t submitted any reviews yet.</p>
        @endif
    </div>
@endsection