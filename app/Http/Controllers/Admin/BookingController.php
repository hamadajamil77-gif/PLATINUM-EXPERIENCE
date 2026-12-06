<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'event'])
            ->withCount('items')
            ->latest();

        // البحث برقم الحجز أو اسم العميل أو البريد
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // التصفية حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // التصفية حسب الفعالية
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        $bookings = $query->paginate(15)->withQueryString();

        $events = Event::orderBy('title_ar')->get();

        $stats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        return view('admin.bookings.index', compact(
            'bookings',
            'events',
            'stats'
        ));
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function show(Booking $booking)
    {
        $booking->load([
            'user',
            'event',
            'items.ticketType',
            'items.seat',
        ]);

        return view('admin.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        abort(404);
    }

    public function update(Request $request, Booking $booking)
    {
        abort(404);
    }

    public function destroy(Booking $booking)
    {
        return redirect()
            ->route('admin.bookings.index')
            ->with('error', 'لا يمكن حذف سجل الحجز من لوحة الإدارة حفاظاً على السجلات المالية.');
    }
}
