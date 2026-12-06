<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    // عرض جميع المدن
    public function index()
    {
        $cities = City::latest()->paginate(10);

        return view('admin.cities.index', compact('cities'));
    }

    // صفحة إضافة مدينة
    public function create()
    {
        return view('admin.cities.create');
    }

    // حفظ المدينة
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:cities,slug'],
            'country_ar' => ['nullable', 'string', 'max:255'],
            'country_en' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['slug'] = Str::slug(
            $validated['slug'] ?: $validated['name_en']
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('cities', 'public');
        } else {
            unset($validated['image']);
        }

        City::create($validated);

        return redirect()
            ->route('admin.cities.index')
            ->with('success', 'تمت إضافة المدينة بنجاح');
    }

    // صفحة تعديل المدينة
    public function edit(City $city)
    {
        return view('admin.cities.edit', compact('city'));
    }

    // تحديث المدينة
    public function update(Request $request, City $city)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('cities', 'slug')->ignore($city->id),
            ],
            'country_ar' => ['nullable', 'string', 'max:255'],
            'country_en' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['slug'] = Str::slug(
            $validated['slug'] ?: $validated['name_en']
        );

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('cities', 'public');
        }

        $city->update($validated);

        return redirect()
            ->route('admin.cities.index')
            ->with('success', 'تم تحديث المدينة بنجاح');
    }

    // حذف المدينة
    public function destroy(City $city)
    {
        if ($city->venues()->exists() || $city->events()->exists()) {
            return back()->with(
                'error',
                'لا يمكن حذف المدينة لأنها مرتبطة بفعاليات أو أماكن'
            );
        }

        $city->delete();

        return redirect()
            ->route('admin.cities.index')
            ->with('success', 'تم حذف المدينة بنجاح');
    }
}
