<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Listing;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Mail\BookingReceipt;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Auth;
use App\Notifications\NewBookingNotification; 
use App\Notifications\BookingStatusUpdatedNotification; 

class BookingsController extends Controller
{
     // Display all bookings (for guests and owners)
    public function index()
    {
        $user = Auth::user();

        // Fetch guest and owner bookings, including days spent
        $guestBookings = Booking::where('user_id', $user->id)
            ->with('listing')
            ->get()
            ->map(function ($booking) {
                $booking->days_spent = $this->calculateDays($booking->check_in, $booking->check_out);
                return $booking;
            });

        $ownerBookings = Booking::whereIn('listing_id', $user->listings->pluck('id'))
            ->with(['listing', 'user'])
            ->get()
            ->map(function ($booking) {
                $booking->days_spent = $this->calculateDays($booking->check_in, $booking->check_out);
                return $booking;
            });

        return view('bookings.index', compact('guestBookings', 'ownerBookings'));
    }

    // Show form to create a booking for a specific listing
    public function create(Listing $listing)
    {
        return view('bookings.create', compact('listing'));
    }

    // Store a new booking
    public function store(Request $request, Listing $listing)
    {
        $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        // Check availability
        $overlapping = Booking::where('listing_id', $listing->id)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($request) {
                $query->whereBetween('check_in', [$request->check_in, $request->check_out])
                      ->orWhereBetween('check_out', [$request->check_in, $request->check_out])
                      ->orWhere(function ($query) use ($request) {
                          $query->where('check_in', '<=', $request->check_in)
                                ->where('check_out', '>=', $request->check_out);
                      });
            })->exists();

        if ($overlapping || !$listing->availability) {
            return redirect()->back()->withErrors(['listing' => 'This listing is not available for the selected dates.']);
        }

        // Calculate days spent & total cost
        $daysSpent = $this->calculateDays($request->check_in, $request->check_out);
        $totalCost = $this->calculateTotalCost($listing->price, $listing->unit, $daysSpent);

        // Store booking
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'listing_id' => $listing->id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'total_cost' => $totalCost,
            'status' => 'pending',
        ]);

        // Notify the listing owner
        $listing->user->notify(new NewBookingNotification($booking));

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully! Awaiting owner confirmation.');
    }

    // Show a specific booking
    public function show(Booking $booking)
    {
        $this->authorizeBooking($booking);
        return view('bookings.show', compact('booking'));
    }

    // Update booking status (for owners)
    public function update(Request $request, Booking $booking)
    {
        $this->authorizeBooking($booking, true); // Only owners can update

        $request->validate([
            'status' => 'required|in:confirmed,cancelled',
        ]);

        $oldStatus = $booking->status; // Store the old status
        $booking->update([
            'status' => $request->status,
        ]);

        // If status changed, notify guest and owner
        if ($oldStatus !== $request->status) {
            $booking->user->notify(new BookingStatusUpdatedNotification($booking)); // Notify guest
            $booking->listing->user->notify(new BookingStatusUpdatedNotification($booking)); // Notify owner
        }

        // If status changed to 'confirmed', send the receipt email
        if ($request->status === 'confirmed' && $oldStatus !== 'confirmed') {
            Mail::to($booking->user->email)->send(new BookingReceipt($booking));
        }

        // If cancelled, make listing available again
        if ($request->status === 'cancelled' && !$booking->listing->availability) {
            $booking->listing->update(['availability' => true]);
        }

        return redirect()->route('bookings.index')->with('success', 'Booking status updated successfully!');
    }

    // Delete a booking (for guests, only if pending)
    public function destroy(Booking $booking)
    {
        $this->authorizeBooking($booking);

        if ($booking->status !== 'pending') {
            return redirect()->back()->withErrors(['booking' => 'Only pending bookings can be deleted.']);
        }

        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully!');
    }

    // CALCULATE DAYS 
    private function calculateDays($checkIn, $checkOut)
    {
        $checkInDate = Carbon::parse($checkIn);
        $checkOutDate = Carbon::parse($checkOut);
        return max(1, $checkInDate->diffInDays($checkOutDate)); // At least 1 day
    }

    // Helper method to calculate total cost
    private function calculateTotalCost($price, $unit, $daysSpent)
    {
        switch (strtolower($unit)) {
            case 'per night':
            case 'per day':
                return $daysSpent * $price;
            case 'per week':
                return ceil($daysSpent / 7) * $price;
            case 'per month':
                return ceil($daysSpent / 30) * $price;
            default:
                return 0; // Unknown unit
        }
    }

    // Helper method to authorize actions
    private function authorizeBooking(Booking $booking, $ownerOnly = false)
    {
        $user = Auth::user();
        $isOwner = $user->listings->pluck('id')->contains($booking->listing_id);
        $isGuest = $booking->user_id === $user->id;

        if ($ownerOnly && !$isOwner) {
            abort(403, 'Only the listing owner can perform this action.');
        } elseif (!$isOwner && !$isGuest) {
            abort(403, 'You are not authorized to perform this action.');
        }
    }
    
}
