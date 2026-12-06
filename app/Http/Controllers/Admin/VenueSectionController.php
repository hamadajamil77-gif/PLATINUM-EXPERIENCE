<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Venue;
use App\Models\VenueSection;
use Illuminate\Validation\Rule;

class VenueSectionController extends Controller
{
    public function index(Venue $venue)
    {
        $sections = $venue->sections()
            ->withCount('seats')
            ->orderBy('sort_order')
            ->paginate(15);

        return view('admin.venue-sections.index', compact(
            'venue',
            'sections'
        ));
    }

    public function create(Venue $venue)
    {
        return view('admin.venue-sections.create', compact('venue'));
    }

    public function store(Request $request, Venue $venue)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:20'],
            'capacity' => ['required', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $venue->sections()->create($validated);

        return redirect()
            ->route('admin.venues.sections.index', $venue)
            ->with('success', 'تمت إضافة القسم بنجاح');
    }

    public function edit(Venue $venue, VenueSection $section)
    {
        abort_unless($section->venue_id === $venue->id, 404);

        return view('admin.venue-sections.edit', compact(
            'venue',
            'section'
        ));
    }

    public function update(
        Request $request,
        Venue $venue,
        VenueSection $section
    ) {
        abort_unless($section->venue_id === $venue->id, 404);

        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:20'],
            'capacity' => ['required', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $section->update($validated);

        return redirect()
            ->route('admin.venues.sections.index', $venue)
            ->with('success', 'تم تحديث القسم بنجاح');
    }

    public function destroy(Venue $venue, VenueSection $section)
    {
        abort_unless($section->venue_id === $venue->id, 404);

        if ($section->seats()->exists()) {
            return back()->with(
                'error',
                'لا يمكن حذف القسم لأنه يحتوي على مقاعد'
            );
        }

        $section->delete();

        return redirect()
            ->route('admin.venues.sections.index', $venue)
            ->with('success', 'تم حذف القسم بنجاح');
    }
}
