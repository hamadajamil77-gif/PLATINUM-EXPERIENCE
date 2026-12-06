@extends('admin.layouts.app')

@section('title', 'إعدادات الموقع')

@section('styles')
<style>
    .settings-page {
        color: #fff;
    }

    .page-header {
        margin-bottom: 25px;
    }

    .page-header h2 {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .page-header p {
        color: #aaa;
        margin: 0;
    }

    .settings-card {
        background: #171522;
        border: 1px solid #ffffff12;
        border-radius: 15px;
        padding: 23px;
        margin-bottom: 22px;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 18px;
        font-weight: 800;
        padding-bottom: 16px;
        margin-bottom: 22px;
        border-bottom: 1px solid #ffffff12;
    }

    .section-title i {
        color: #a78bfa;
    }

    .form-label {
        color: #ddd;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .form-control-custom {
        width: 100%;
        background: #211e2e;
        border: 1px solid #ffffff18;
        border-radius: 10px;
        padding: 12px 14px;
        color: #fff;
        outline: none;
    }

    .form-control-custom:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px #8b5cf622;
    }

    .form-control-custom::placeholder {
        color: #777;
    }

    .form-text-custom {
        color: #999;
        font-size: 12px;
        margin-top: 7px;
    }

    .setting-switch {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: #211e2e;
        border: 1px solid #ffffff12;
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 13px;
    }

    .setting-switch strong {
        display: block;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .setting-switch small {
        color: #999;
    }

    .setting-switch input {
        width: 20px;
        height: 20px;
        accent-color: #8b5cf6;
        flex-shrink: 0;
    }

    .logo-preview {
        width: 110px;
        height: 90px;
        object-fit: contain;
        background: #211e2e;
        border: 1px solid #ffffff18;
        border-radius: 10px;
        padding: 8px;
        margin-top: 12px;
    }

    .security-note {
        background: #f59e0b12;
        border: 1px solid #f59e0b30;
        color: #fcd34d;
        border-radius: 10px;
        padding: 14px;
        font-size: 13px;
        line-height: 1.8;
        margin-top: 15px;
    }

    .btn-save {
        background: linear-gradient(135deg, #7c3aed, #a855f7);
        border: 0;
        color: #fff;
        padding: 13px 27px;
        border-radius: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    .btn-save:hover {
        opacity: .9;
    }

    .required-note {
        color: #999;
        font-size: 12px;
        margin-bottom: 20px;
    }

    @media(max-width: 576px) {
        .settings-card {
            padding: 16px;
        }
    }
</style>
@endsection

@section('content')
<div class="settings-page">

    <div class="page-header">
        <h2>
            <i class="fa-solid fa-gear"></i>
            إعدادات الموقع
        </h2>
        <p>إدارة بيانات الموقع ووسائل التواصل والربط مع خدمات الإشعارات.</p>
    </div>

    {{-- نموذج اختبار Telegram مستقل عن نموذج الإعدادات --}}
    <form id="telegramTestForm"
        action="{{ route('admin.settings.telegram.test') }}"
        method="POST"
        style="display: none;">
        @csrf
    </form>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>يرجى مراجعة الأخطاء التالية:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- معلومات الموقع --}}
        <div class="settings-card">

            <h4 class="section-title">
                <i class="fa-solid fa-globe"></i>
                معلومات الموقع
            </h4>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">اسم الموقع</label>
                    <input type="text"
                        name="site_name"
                        class="form-control-custom"
                        value="{{ old('site_name', $settings?->site_name) }}"
                        placeholder="PLATINUM EXPERIENCE">
                </div>

                <div class="col-md-6">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email"
                        name="site_email"
                        class="form-control-custom"
                        value="{{ old('site_email', $settings?->site_email) }}"
                        placeholder="info@example.com">
                </div>

                <div class="col-md-6">
                    <label class="form-label">رقم هاتف الموقع</label>
                    <input type="text"
                        name="site_phone"
                        class="form-control-custom"
                        value="{{ old('site_phone', $settings?->site_phone) }}"
                        placeholder="+971...">
                </div>

                <div class="col-md-6">
                    <label class="form-label">عنوان الموقع</label>
                    <input type="text"
                        name="site_address"
                        class="form-control-custom"
                        value="{{ old('site_address', $settings?->site_address) }}"
                        placeholder="عنوان الشركة">
                </div>

                <div class="col-md-6">
                    <label class="form-label">شعار الموقع</label>
                    <input type="file"
                        name="site_logo"
                        class="form-control-custom"
                        accept="image/png,image/jpeg,image/webp,image/svg+xml">

                    <div class="form-text-custom">
                        PNG أو JPG أو WEBP، بحد أقصى 2 ميجابايت.
                    </div>

                    @if($settings?->site_logo)
                    <img src="{{ asset('storage/' . $settings->site_logo) }}"
                        class="logo-preview"
                        alt="شعار الموقع">
                    @endif
                </div>

            </div>
        </div>

        {{-- إعدادات WhatsApp --}}
        <div class="settings-card">

            <h4 class="section-title">
                <i class="fa-brands fa-whatsapp"></i>
                إعدادات WhatsApp
            </h4>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">مفتاح الدولة</label>
                    <input type="text"
                        name="whatsapp_country_code"
                        class="form-control-custom"
                        value="{{ old('whatsapp_country_code', $settings?->whatsapp_country_code ?? '+971') }}"
                        placeholder="+971">
                </div>

                <div class="col-md-8">
                    <label class="form-label">رقم WhatsApp</label>
                    <input type="text"
                        name="whatsapp_number"
                        class="form-control-custom"
                        value="{{ old('whatsapp_number', $settings?->whatsapp_number) }}"
                        placeholder="5XXXXXXXX">

                    <div class="form-text-custom">
                        أدخل الرقم بدون مفتاح الدولة.
                    </div>
                </div>

                <div class="col-12">
                    <label class="setting-switch">
                        <span>
                            <strong>تفعيل WhatsApp</strong>
                            <small>السماح للموقع باستخدام رقم الواتساب.</small>
                        </span>

                        <input type="checkbox"
                            name="whatsapp_enabled"
                            value="1"
                            @checked(old('whatsapp_enabled', $settings?->whatsapp_enabled ?? true))>
                    </label>
                </div>

            </div>
        </div>

        {{-- إعدادات Telegram --}}
        <div class="settings-card">

            <h4 class="section-title">
                <i class="fa-brands fa-telegram"></i>
                إعدادات Telegram Bot
            </h4>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">اسم البوت</label>
                    <input type="text"
                        name="telegram_bot_name"
                        class="form-control-custom"
                        value="{{ old('telegram_bot_name', $settings?->telegram_bot_name) }}"
                        placeholder="PLATINUM Notifications">
                </div>

                <div class="col-md-6">
                    <label class="form-label">اسم المستخدم للبوت</label>
                    <input type="text"
                        name="telegram_bot_username"
                        class="form-control-custom"
                        value="{{ old('telegram_bot_username', $settings?->telegram_bot_username) }}"
                        placeholder="@YourBot">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Bot Token</label>
                    <input type="password"
                        name="telegram_bot_token"
                        class="form-control-custom"
                        autocomplete="new-password"
                        placeholder="{{ $settings?->telegram_bot_token ? 'اتركه فارغاً للاحتفاظ بالرمز الحالي' : 'أدخل رمز البوت' }}">

                    <div class="form-text-custom">
                        لن يتم عرض الرمز المحفوظ. اترك الحقل فارغاً إذا لم ترد تغييره.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Chat ID</label>
                    <input type="text"
                        name="telegram_chat_id"
                        class="form-control-custom"
                        value="{{ old('telegram_chat_id', $settings?->telegram_chat_id) }}"
                        placeholder="معرّف المحادثة أو المجموعة">
                </div>

                <div class="col-12">
                    <label class="setting-switch">
                        <span>
                            <strong>تفعيل Telegram Bot</strong>
                            <small>السماح للنظام بإرسال الإشعارات عبر البوت.</small>
                        </span>

                        <input type="checkbox"
                            name="telegram_enabled"
                            value="1"
                            @checked(old('telegram_enabled', $settings?->telegram_enabled ?? false))>
                    </label>
                </div>

            </div>

            <div class="security-note">
                <i class="fa-solid fa-shield-halved"></i>
                رمز البوت سري. لا تشاركه مع أي شخص، ولا تضعه في رسائل أو صور أو ملفات عامة.
            </div>

            <div class="mt-3">
                <button type="submit"
                    form="telegramTestForm"
                    class="btn-save"
                    style="background: linear-gradient(135deg, #0088cc, #229ed9);">
                    <i class="fa-brands fa-telegram"></i>
                    اختبار اتصال Telegram
                </button>

                <div class="form-text-custom">
                    احفظ إعدادات البوت وفعّله أولاً قبل إجراء الاختبار.
                </div>
            </div>

        </div>

        {{-- إعدادات الإشعارات --}}
        <div class="settings-card">

            <h4 class="section-title">
                <i class="fa-solid fa-bell"></i>
                إعدادات الإشعارات
            </h4>

            <label class="setting-switch">
                <span>
                    <strong>إشعارات الحجوزات</strong>
                    <small>إرسال إشعار عند إنشاء حجز جديد.</small>
                </span>

                <input type="checkbox"
                    name="booking_notifications"
                    value="1"
                    @checked(old('booking_notifications', $settings?->booking_notifications ?? true))>
            </label>

            <label class="setting-switch">
                <span>
                    <strong>إشعارات المدفوعات</strong>
                    <small>إرسال إشعار عند تسجيل تحديث متعلق بالدفع.</small>
                </span>

                <input type="checkbox"
                    name="payment_notifications"
                    value="1"
                    @checked(old('payment_notifications', $settings?->payment_notifications ?? true))>
            </label>

            <label class="setting-switch">
                <span>
                    <strong>إشعارات التذاكر</strong>
                    <small>إرسال إشعار عند إصدار التذاكر.</small>
                </span>

                <input type="checkbox"
                    name="ticket_notifications"
                    value="1"
                    @checked(old('ticket_notifications', $settings?->ticket_notifications ?? true))>
            </label>

        </div>

        <button type="submit" class="btn-save">
            <i class="fa-solid fa-floppy-disk"></i>
            حفظ جميع الإعدادات
        </button>

    </form>

</div>
@endsection