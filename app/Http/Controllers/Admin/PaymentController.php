<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Event;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with([
            'booking.user',
            'booking.event',
        ])->latest();

        // البحث برقم الدفع أو الحجز
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('provider_reference', 'like', "%{$search}%")
                    ->orWhereHas('booking', function ($bookingQuery) use ($search) {
                        $bookingQuery->where('booking_number', 'like', "%{$search}%");
                    });
            });
        }

        // فلترة الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فلترة الفعالية
        if ($request->filled('event_id')) {
            $eventId = $request->event_id;

            $query->whereHas('booking', function ($bookingQuery) use ($eventId) {
                $bookingQuery->where('event_id', $eventId);
            });
        }

        $payments = $query->paginate(15)->withQueryString();

        $events = Event::orderBy('title_ar')->get();

        $stats = [
            'total' => Payment::count(),
            'paid' => Payment::where('status', 'paid')->count(),
            'pending' => Payment::where('status', 'pending')->count(),
            'failed' => Payment::where('status', 'failed')->count(),
            'total_amount' => Payment::where('status', 'paid')->sum('amount'),
        ];

        return view('admin.payments.index', compact(
            'payments',
            'events',
            'stats'
        ));
    }

    public function show(Payment $payment)
    {
        $payment->load([
            'booking.user',
            'booking.event',
            'booking.items.ticketType',
            'booking.items.seat',
        ]);

        return view('admin.payments.show', compact('payment'));
    }
}
