<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Event;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with([
            'bookingItem.booking.user',
            'bookingItem.booking.event',
            'bookingItem.ticketType',
            'bookingItem.seat',
        ])->latest();

        // البحث برقم التذكرة أو رقم الحجز
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhereHas('bookingItem.booking', function ($bookingQuery) use ($search) {
                        $bookingQuery->where('booking_number', 'like', "%{$search}%");
                    });
            });
        }

        // التصفية حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // التصفية حسب الفعالية
        if ($request->filled('event_id')) {
            $eventId = $request->event_id;

            $query->whereHas('bookingItem.booking', function ($bookingQuery) use ($eventId) {
                $bookingQuery->where('event_id', $eventId);
            });
        }

        $tickets = $query->paginate(15)->withQueryString();

        $events = Event::orderBy('title_ar')->get();

        $stats = [
            'total' => Ticket::count(),
            'valid' => Ticket::where('status', 'valid')->count(),
            'used' => Ticket::where('status', 'used')->count(),
            'cancelled' => Ticket::where('status', 'cancelled')->count(),
        ];

        return view('admin.tickets.index', compact(
            'tickets',
            'events',
            'stats'
        ));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load([
            'bookingItem.booking.user',
            'bookingItem.booking.event',
            'bookingItem.ticketType',
            'bookingItem.seat',
        ]);

        return view('admin.tickets.show', compact('ticket'));
    }
}
