<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EventImageController extends Controller
{
    /**
     * عرض صور الفعالية
     */
    public function index(Event $event)
    {
        $images = $event->images()
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('admin.events.images.index', compact(
            'event',
            'images'
        ));
    }

    /**
     * رفع صور متعددة للفعالية
     */
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'images' => ['required', 'array', 'max:20'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'images.required' => 'يرجى اختيار صورة واحدة على الأقل.',
            'images.array' => 'صيغة الصور غير صحيحة.',
            'images.max' => 'يمكن رفع 20 صورة كحد أقصى في المرة الواحدة.',
            'images.*.image' => 'الملف المحدد يجب أن يكون صورة.',
            'images.*.mimes' => 'الصيغ المسموحة: JPG, JPEG, PNG, WEBP.',
            'images.*.max' => 'حجم الصورة يجب ألا يتجاوز 5 ميجابايت.',
        ]);

        $nextOrder = (int) $event->images()->max('sort_order') + 1;
        $hasPrimary = $event->images()->exists();

        foreach ($request->file('images') as $image) {
            $path = $image->store(
                'events/' . $event->id . '/gallery',
                'public'
            );

            $event->images()->create([
                'image' => $path,
                'is_primary' => !$hasPrimary,
                'sort_order' => $nextOrder,
            ]);

            $hasPrimary = true;
            $nextOrder++;
        }

        return back()->with('success', 'تم رفع صور الفعالية بنجاح.');
    }

    /**
     * تعديل واستبدال صورة موجودة
     */
    public function update(Request $request, Event $event, EventImage $image)
    {
        $eventImage = $event->images()
            ->findOrFail($image->id);

        $request->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'image.required' => 'يرجى اختيار الصورة الجديدة.',
            'image.image' => 'الملف المحدد يجب أن يكون صورة.',
            'image.mimes' => 'الصيغ المسموحة: JPG, JPEG, PNG, WEBP.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 5 ميجابايت.',
        ]);

        // رفع الصورة الجديدة
        $newPath = $request->file('image')->store(
            'events/' . $event->id . '/gallery',
            'public'
        );

        // حفظ مسار الصورة القديمة
        $oldPath = $eventImage->image;

        // تحديث الصورة في قاعدة البيانات
        $eventImage->update([
            'image' => $newPath,
        ]);

        // حذف الصورة القديمة بعد نجاح التحديث
        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return back()->with('success', 'تم استبدال الصورة بنجاح.');
    }

    /**
     * تحديد الصورة الرئيسية
     */
    public function setPrimary(Event $event, EventImage $image)
    {
        $eventImage = $event->images()
            ->findOrFail($image->id);

        DB::transaction(function () use ($event, $eventImage) {
            $event->images()->update([
                'is_primary' => false,
            ]);

            $eventImage->update([
                'is_primary' => true,
            ]);
        });

        return back()->with('success', 'تم تحديد الصورة الرئيسية بنجاح.');
    }

    /**
     * حذف صورة
     */
    public function destroy(Event $event, EventImage $image)
    {
        $eventImage = $event->images()
            ->findOrFail($image->id);

        $wasPrimary = $eventImage->is_primary;
        $oldPath = $eventImage->image;

        $eventImage->delete();

        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        if ($wasPrimary) {
            $nextImage = $event->images()
                ->orderBy('sort_order')
                ->first();

            if ($nextImage) {
                $nextImage->update([
                    'is_primary' => true,
                ]);
            }
        }

        return back()->with('success', 'تم حذف الصورة بنجاح.');
    }
}
