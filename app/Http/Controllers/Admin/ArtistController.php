<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::latest()->paginate(10);

        return view('admin.artists.index', compact('artists'));
    }

    public function create()
    {
        return view('admin.artists.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:artists,slug'],
            'bio_ar' => ['nullable', 'string'],
            'bio_en' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'country_ar' => ['nullable', 'string', 'max:255'],
            'country_en' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data = $request->except(['image', 'cover_image']);

        $data['slug'] = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->name_en ?: $request->name_ar) . '-' . Str::random(5);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('artists', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('artists/covers', 'public');
        }

        Artist::create($data);

        return redirect()
            ->route('admin.artists.index')
            ->with('success', 'تم إضافة الفنان بنجاح.');
    }

    public function show(Artist $artist)
    {
        return redirect()->route('admin.artists.edit', $artist);
    }

    public function edit(Artist $artist)
    {
        return view('admin.artists.edit', compact('artist'));
    }

    public function update(Request $request, Artist $artist)
    {
        $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('artists', 'slug')->ignore($artist->id),
            ],
            'bio_ar' => ['nullable', 'string'],
            'bio_en' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'country_ar' => ['nullable', 'string', 'max:255'],
            'country_en' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data = $request->except(['image', 'cover_image']);

        $data['slug'] = $request->filled('slug')
            ? Str::slug($request->slug)
            : $artist->slug;

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($artist->image) {
                Storage::disk('public')->delete($artist->image);
            }

            $data['image'] = $request->file('image')
                ->store('artists', 'public');
        }

        if ($request->hasFile('cover_image')) {
            if ($artist->cover_image) {
                Storage::disk('public')->delete($artist->cover_image);
            }

            $data['cover_image'] = $request->file('cover_image')
                ->store('artists/covers', 'public');
        }

        $artist->update($data);

        return redirect()
            ->route('admin.artists.index')
            ->with('success', 'تم تحديث بيانات الفنان بنجاح.');
    }

    public function destroy(Artist $artist)
    {
        if ($artist->events()->exists()) {
            return back()->with(
                'error',
                'لا يمكن حذف الفنان لأنه مرتبط بفعاليات.'
            );
        }

        if ($artist->image) {
            Storage::disk('public')->delete($artist->image);
        }

        if ($artist->cover_image) {
            Storage::disk('public')->delete($artist->cover_image);
        }

        $artist->delete();

        return redirect()
            ->route('admin.artists.index')
            ->with('success', 'تم حذف الفنان بنجاح.');
    }
}
