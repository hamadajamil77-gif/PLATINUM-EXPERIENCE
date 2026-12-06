<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function show($booking)
    {
        $booking = Booking::with([
            'event.city',
            'event.venue',
            'items',
        ])->findOrFail($booking);

        return view('frontend.booking.invoice', compact('booking'));
    }
}
