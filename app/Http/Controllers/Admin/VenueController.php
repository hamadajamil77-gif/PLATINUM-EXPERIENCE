<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Venue;
use App\Models\City;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class VenueController extends Controller
{
    public function index()
    {
       
        $venues = Venue::with('city')
            ->withCount('sections')
            ->latest()
            ->paginate(10);

        return view('admin.venues.index', compact('venues'));
    }

    public function create()
    {
        $cities = City::where('is_active', true)
            ->orderBy('name_ar')
            ->get();

        return view('admin.venues.create', compact('cities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_id' => ['required', 'exists:cities,id'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:venues,slug'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'address_ar' => ['nullable', 'string', 'max:255'],
            'address_en' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:5120'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'timezone' => ['required', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug(
            $validated['slug'] ?: $validated['name_en']
        );

        $validated['capacity'] = $validated['capacity'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('venues', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('venues/covers', 'public');
        }

        Venue::create($validated);

        return redirect()
            ->route('admin.venues.index')
            ->with('success', 'تمت إضافة المكان بنجاح');
    }

    public function edit(Venue $venue)
    {
        $cities = City::orderBy('name_ar')->get();

        return view('admin.venues.edit', compact('venue', 'cities'));
    }

    public function update(Request $request, Venue $venue)
    {
        $validated = $request->validate([
            'city_id' => ['required', 'exists:cities,id'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('venues', 'slug')->ignore($venue->id),
            ],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'address_ar' => ['nullable', 'string', 'max:255'],
            'address_en' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:5120'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'timezone' => ['required', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug(
            $validated['slug'] ?: $validated['name_en']
        );

        $validated['capacity'] = $validated['capacity'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($venue->image) {
                Storage::disk('public')->delete($venue->image);
            }

            $validated['image'] = $request->file('image')
                ->store('venues', 'public');
        }

        if ($request->hasFile('cover_image')) {
            if ($venue->cover_image) {
                Storage::disk('public')->delete($venue->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')
                ->store('venues/covers', 'public');
        }

        $venue->update($validated);

        return redirect()
            ->route('admin.venues.index')
            ->with('success', 'تم تحديث المكان بنجاح');
    }

    public function destroy(Venue $venue)
    {
        if ($venue->events()->exists()) {
            return back()->with(
                'error',
                'لا يمكن حذف المكان لأنه مرتبط بفعاليات'
            );
        }

        if ($venue->image) {
            Storage::disk('public')->delete($venue->image);
        }

        if ($venue->cover_image) {
            Storage::disk('public')->delete($venue->cover_image);
        }

        $venue->delete();

        return redirect()
            ->route('admin.venues.index')
            ->with('success', 'تم حذف المكان بنجاح');
    }
}
