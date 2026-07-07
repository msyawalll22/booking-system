<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function store (Request $request)
    {
   
    // 1. Validation: Ensure the data is correct
        $validated = $request->validate([
            'service_type' => 'required|string|max:100',
            'booking_time' => 'required|date|after:now',
        ]);

        // 2. Create the booking in the database
        // We use Auth::id() to get the ID of the person currently logged in
        Booking::create([
            'user_id' => Auth::id(),
            'service_type' => $validated['service_type'],
            'booking_time' => $validated['booking_time'],
            'status' => 'pending',
        ]);

        // 3. Send the user back with a success message
        return back()->with('success', 'Your booking was successful!');
    }

public function index()
{
    // Fetch only the bookings belonging to the logged-in user
    // Syntax: Booking::where('user_id', current_user_id)->get();
    $myBookings = Booking::where('user_id', Auth::id())
                         ->orderBy('booking_time', 'asc')
                         ->get();

    // Pass the data to a view
    return view('bookings.index', compact('myBookings'));
}


public function destroy(Booking $booking)
{
    // 1. Security Check
    // We make sure the logged-in user actually owns this booking. 
    // Otherwise, anyone could delete anyone else's appointments!
    if ($booking->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    // 2. Perform the Delete
    $booking->delete();

    // 3. Send them back with a message
    return redirect()->route('bookings.index')->with('success', 'Booking cancelled successfully.');
}


}
