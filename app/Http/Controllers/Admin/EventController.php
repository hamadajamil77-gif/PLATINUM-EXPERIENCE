<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\City;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with(['city', 'venue'])
            ->latest()
            ->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $cities = City::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $venues = Venue::where('is_active', true)
            ->orderBy('name_ar')
            ->get();

        return view('admin.events.create', compact('cities', 'venues'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_id' => ['required', 'exists:cities,id'],
            'venue_id' => [
                'required',
                Rule::exists('venues', 'id')->where(
                    fn($query) => $query->where('city_id', $request->city_id)
                        ->where('is_active', true)
                ),
            ],
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:events,slug'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after:start_at'],
            'booking_opens_at' => ['nullable', 'date'],
            'booking_closes_at' => ['nullable', 'date', 'after:booking_opens_at'],
            'status' => ['required', Rule::in(['draft', 'published', 'cancelled'])],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'venue_id.exists' => 'المكان المختار غير تابع للمدينة المحددة أو غير نشط.',
        ]);

        $validated['slug'] = $validated['slug']
            ?: Str::slug($validated['title_en']) . '-' . Str::lower(Str::random(6));

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('events/covers', 'public');
        }

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('events/thumbnails', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Event::create($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'تمت إضافة الفعالية بنجاح');
    }

    public function show(Event $event)
    {
        $event->load(['city', 'venue']);

        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $cities = City::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $venues = Venue::where('is_active', true)
            ->orderBy('name_ar')
            ->get();

        return view('admin.events.edit', compact('event', 'cities', 'venues'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'city_id' => ['required', 'exists:cities,id'],
            'venue_id' => [
                'required',
                Rule::exists('venues', 'id')->where(
                    fn($query) => $query->where('city_id', $request->city_id)
                        ->where('is_active', true)
                ),
            ],
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('events', 'slug')->ignore($event->id),
            ],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after:start_at'],
            'booking_opens_at' => ['nullable', 'date'],
            'booking_closes_at' => ['nullable', 'date', 'after:booking_opens_at'],
            'status' => ['required', Rule::in(['draft', 'published', 'cancelled'])],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'venue_id.exists' => 'المكان المختار غير تابع للمدينة المحددة أو غير نشط.',
        ]);

        $validated['slug'] = $validated['slug'] ?: $event->slug;

        if ($request->hasFile('cover_image')) {
            if ($event->cover_image) {
                Storage::disk('public')->delete($event->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')
                ->store('events/covers', 'public');
        }

        if ($request->hasFile('thumbnail')) {
            if ($event->thumbnail) {
                Storage::disk('public')->delete($event->thumbnail);
            }

            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('events/thumbnails', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $event->update($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'تم تحديث الفعالية بنجاح');
    }

    public function destroy(Event $event)
    {
        if ($event->bookings()->exists()) {
            return back()->with('error', 'لا يمكن حذف فعالية مرتبطة بحجوزات');
        }

        if ($event->cover_image) {
            Storage::disk('public')->delete($event->cover_image);
        }

        if ($event->thumbnail) {
            Storage::disk('public')->delete($event->thumbnail);
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'تم حذف الفعالية بنجاح');
    }
}
