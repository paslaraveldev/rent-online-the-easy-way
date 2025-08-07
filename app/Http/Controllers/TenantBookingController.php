<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TenantBookingController extends Controller
{
    // Show all bookings for the tenant (optional)
    public function index()
    {
        $bookings = Auth::user()->bookings()->with('listing')->latest()->paginate(10);
        return view('tenants.bookings.index', compact('bookings'));
    }

    // Store a new booking request
    public function store(Request $request)
    {
        $request->validate([
            'listing_id' => 'required|exists:listings,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $listing = Listing::findOrFail($request->listing_id);

        // Calculate the duration in days
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $duration = $checkOut->diffInDays($checkIn);

        // Calculate total cost (assuming price is per day; adjust if unit is different)
        $totalCost = $listing->price * $duration;

        // Create the booking
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'listing_id' => $listing->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'total_cost' => $totalCost,
            'status' => 'pending',
        ]);

        return redirect()->route('tenant.bookings.index')->with('success', 'Booking request submitted successfully!');
    }
}
