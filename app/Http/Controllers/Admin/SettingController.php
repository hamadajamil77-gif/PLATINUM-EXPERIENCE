<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\TelegramNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    private function authorizeSettings(Request $request): void
    {
        if (
            !$request->user()->hasRole('Super Admin') &&
            !$request->user()->can('manage_settings')
        ) {
            abort(403, 'ليس لديك صلاحية إدارة إعدادات الموقع.');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeSettings($request);

        $settings = Setting::first();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $this->authorizeSettings($request);

        $validated = $request->validate([
            'site_name' => ['nullable', 'string', 'max:255'],
            'site_email' => ['nullable', 'email', 'max:255'],
            'site_phone' => ['nullable', 'string', 'max:30'],
            'site_address' => ['nullable', 'string', 'max:1000'],
            'site_logo' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,svg',
                'max:2048',
            ],
            'whatsapp_country_code' => ['nullable', 'string', 'max:8'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'whatsapp_enabled' => ['nullable', 'boolean'],

            'telegram_bot_name' => ['nullable', 'string', 'max:255'],
            'telegram_bot_username' => ['nullable', 'string', 'max:255'],
            'telegram_bot_token' => ['nullable', 'string', 'max:500'],
            'telegram_chat_id' => ['nullable', 'string', 'max:255'],
            'telegram_enabled' => ['nullable', 'boolean'],

            'booking_notifications' => ['nullable', 'boolean'],
            'payment_notifications' => ['nullable', 'boolean'],
            'ticket_notifications' => ['nullable', 'boolean'],
        ]);

        $settings = Setting::firstOrNew();

        if ($request->hasFile('site_logo')) {
            if ($settings->site_logo) {
                Storage::disk('public')->delete($settings->site_logo);
            }

            $validated['site_logo'] = $request->file('site_logo')
                ->store('settings', 'public');
        }

        $booleanFields = [
            'whatsapp_enabled',
            'telegram_enabled',
            'booking_notifications',
            'payment_notifications',
            'ticket_notifications',
        ];

        foreach ($booleanFields as $field) {
            $validated[$field] = $request->boolean($field);
        }

        if (empty($validated['telegram_bot_token'])) {
            unset($validated['telegram_bot_token']);
        }

        $settings->fill($validated);
        $settings->save();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'تم حفظ إعدادات الموقع بنجاح.');
    }

    public function testTelegram(
        Request $request,
        TelegramNotificationService $telegram
    ) {
        $this->authorizeSettings($request);

        $settings = Setting::first();

        if (
            !$settings ||
            !$settings->telegram_enabled ||
            blank($settings->telegram_bot_token) ||
            blank($settings->telegram_chat_id)
        ) {
            return back()->with(
                'error',
                'يرجى تفعيل Telegram وإكمال بيانات البوت أولاً.'
            );
        }

        $sent = $telegram->send(
            'اختبار اتصال Telegram بنجاح - PLATINUM EXPERIENCE'
        );

        if (!$sent) {
            return back()->with(
                'error',
                'تعذر إرسال رسالة الاختبار. تحقق من إعدادات البوت والاتصال.'
            );
        }

        return back()->with(
            'success',
            'تم إرسال رسالة الاختبار إلى Telegram بنجاح.'
        );
    }
}
