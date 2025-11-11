<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    /**
     * Store a new booking (proefles aanvraag)
     */
    public function store(Request $request)
    {
        // ✅ Validate incoming form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email' => 'required|email',
            'birth_date' => 'required|date|before:today',
        ]);

        // ✅ Save the booking in the database
        Booking::create($validated);

        // ✅ Redirect back with success message
        return redirect()->back()->with('success', 'Bedankt! Je proefles is geboekt.');
    }

    /**
     * Optional: Display all bookings (admin view)
     */
    public function index()
    {
        $bookings = Booking::latest()->get();

        return view('bookings.index', compact('bookings'));
    }
}
