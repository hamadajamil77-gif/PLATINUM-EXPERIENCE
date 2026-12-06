<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TicketType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketTypeController extends Controller
{
    public function index()
    {
        $ticketTypes = TicketType::with('event')
            ->orderBy('sort_order')
            ->latest()
            ->paginate(10);

        return view('admin.ticket-types.index', compact('ticketTypes'));
    }

    public function create()
    {
        $events = Event::orderBy('title_ar')->get();

        return view('admin.ticket-types.create', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'quantity' => ['required', 'integer', 'min:0'],
            'per_order_limit' => ['required', 'integer', 'min:1'],
            'sales_start_at' => ['nullable', 'date'],
            'sales_end_at' => ['nullable', 'date', 'after_or_equal:sales_start_at'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        TicketType::create($validated);

        return redirect()
            ->route('admin.ticket-types.index')
            ->with('success', 'تم إضافة نوع التذكرة بنجاح.');
    }

    public function show(TicketType $ticketType)
    {
        return redirect()->route('admin.ticket-types.edit', $ticketType);
    }

    public function edit(TicketType $ticketType)
    {
        $events = Event::orderBy('title_ar')->get();

        return view('admin.ticket-types.edit', compact('ticketType', 'events'));
    }

    public function update(Request $request, TicketType $ticketType)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'quantity' => ['required', 'integer', 'min:0'],
            'per_order_limit' => ['required', 'integer', 'min:1'],
            'sales_start_at' => ['nullable', 'date'],
            'sales_end_at' => ['nullable', 'date', 'after_or_equal:sales_start_at'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $ticketType->update($validated);

        return redirect()
            ->route('admin.ticket-types.index')
            ->with('success', 'تم تحديث نوع التذكرة بنجاح.');
    }

    public function destroy(TicketType $ticketType)
    {
        $hasBookings = DB::table('booking_items')
            ->where('ticket_type_id', $ticketType->id)
            ->exists();

        if ($hasBookings) {
            return redirect()
                ->route('admin.ticket-types.index')
                ->with('error', 'لا يمكن حذف نوع التذكرة لأنه مرتبط بحجوزات سابقة. يمكنك إيقافه بدلاً من حذفه.');
        }

        $ticketType->delete();

        return redirect()
            ->route('admin.ticket-types.index')
            ->with('success', 'تم حذف نوع التذكرة بنجاح.');
    }
}
