<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminBookingController extends Controller
{

    public function index()
    {
        $allBookings = Booking::with('user')->orderBy('booking_time', 'desc')->get();
        return view('admin.bookings.index', compact('allBookings'));
    }

    public function confirm(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);
        return back()->with('success', 'Booking confirmed!');
    }
}