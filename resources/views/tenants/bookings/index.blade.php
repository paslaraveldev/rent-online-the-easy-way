@extends('layouts.customers')

@section('title', 'My Bookings')

@section('content')
    <div style="padding: 60px 20px; background: rgba(255, 255, 255, 0.95); text-align: center;">
        <h2>My Bookings</h2>

        @if (session('success'))
            <div style="padding: 10px; margin: 10px 0; border-radius: 5px; background: #d4edda; color: #155724;">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div style="padding: 10px; margin: 10px 0; border-radius: 5px; background: #f8d7da; color: #721c24;">{{ session('error') }}</div>
        @endif

        @if ($bookings->isNotEmpty())
            <div style="max-width: 960px; margin: 0 auto;">
                <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);">
                    <thead>
                        <tr style="background: #2c3e50; color: white;">
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Listing</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Check-In</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Check-Out</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Total Cost</th>
                            <th style="padding: 10px; border-bottom: 1px solid #dfe6e9;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $booking->listing->name }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $booking->check_in->toDateString() }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $booking->check_out->toDateString() }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ $booking->listing->currency }} {{ number_format($booking->total_cost, 2) }}</td>
                                <td style="padding: 10px; border-bottom: 1px solid #dfe6e9;">{{ ucfirst($booking->status) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $bookings->links() }}
            </div>
        @else
            <p>No bookings found.</p>
        @endif
    </div>
@endsection