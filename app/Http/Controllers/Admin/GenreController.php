<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::withCount(['artists', 'events'])
            ->orderBy('sort_order')
            ->latest()
            ->paginate(10);

        return view('admin.genres.index', compact('genres'));
    }

    public function create()
    {
        return view('admin.genres.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:genres,slug'],
            'icon' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'name_ar.required' => 'الاسم العربي مطلوب.',
            'name_en.required' => 'الاسم الإنجليزي مطلوب.',
            'slug.unique' => 'الرابط مستخدم بالفعل.',
            'image.image' => 'الملف المرفوع يجب أن يكون صورة.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 5 ميجابايت.',
        ]);

        $validated['slug'] = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name_en']);

        if (Genre::where('slug', $validated['slug'])->exists()) {
            return back()
                ->withInput()
                ->withErrors(['slug' => 'الرابط الناتج مستخدم بالفعل، اختر رابطاً آخر.']);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('genres', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Genre::create($validated);

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'تم إضافة النوع الموسيقي بنجاح.');
    }

    public function show(Genre $genre)
    {
        return redirect()->route('admin.genres.edit', $genre);
    }

    public function edit(Genre $genre)
    {
        return view('admin.genres.edit', compact('genre'));
    }

    public function update(Request $request, Genre $genre)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('genres', 'slug')->ignore($genre->id),
            ],
            'icon' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'name_ar.required' => 'الاسم العربي مطلوب.',
            'name_en.required' => 'الاسم الإنجليزي مطلوب.',
            'slug.unique' => 'الرابط مستخدم بالفعل.',
            'image.image' => 'الملف المرفوع يجب أن يكون صورة.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 5 ميجابايت.',
        ]);

        $validated['slug'] = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name_en']);

        $existingSlug = Genre::where('slug', $validated['slug'])
            ->where('id', '!=', $genre->id)
            ->exists();

        if ($existingSlug) {
            return back()
                ->withInput()
                ->withErrors(['slug' => 'الرابط الناتج مستخدم بالفعل، اختر رابطاً آخر.']);
        }

        if ($request->hasFile('image')) {
            $oldImage = $genre->image;

            $validated['image'] = $request->file('image')
                ->store('genres', 'public');

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $genre->update($validated);

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'تم تحديث النوع الموسيقي بنجاح.');
    }

    public function destroy(Genre $genre)
    {
        if ($genre->artists()->exists() || $genre->events()->exists()) {
            return back()->with(
                'error',
                'لا يمكن حذف هذا النوع لأنه مرتبط بفنانين أو فعاليات.'
            );
        }

        if ($genre->image) {
            Storage::disk('public')->delete($genre->image);
        }

        $genre->delete();

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'تم حذف النوع الموسيقي بنجاح.');
    }
}
