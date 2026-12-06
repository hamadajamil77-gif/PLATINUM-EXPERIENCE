@extends('admin.layouts.app')

@section('title', 'إضافة نوع تذكرة')

@section('styles')
<style>
    .ticket-page {
        direction: rtl;
        color: #f7f4ff;
        max-width: 1180px;
        margin: 0 auto;
        padding-bottom: 35px;
    }

    .ticket-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 26px 30px;
        margin-bottom: 22px;
        border: 1px solid rgba(178, 139, 255, .2);
        border-radius: 18px;
        background:
            radial-gradient(circle at 8% 10%, rgba(139, 92, 246, .22), transparent 34%),
            linear-gradient(125deg, #211832, #15111f 70%);
    }

    .ticket-hero::after {
        content: "";
        position: absolute;
        left: -45px;
        bottom: -100px;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(196, 165, 255, .12);
        border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(196, 165, 255, .025), 0 0 0 48px rgba(196, 165, 255, .02);
        pointer-events: none;
    }

    .hero-copy, .hero-actions {
        position: relative;
        z-index: 1;
    }

    .hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #c4a5ff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
        margin-bottom: 9px;
    }

    .ticket-hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(22px, 3vw, 29px);
        font-weight: 800;
    }

    .ticket-hero p {
        margin: 8px 0 0;
        color: #aaa1b9;
        font-size: 13px;
    }

    .hero-back {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 16px;
        border: 1px solid #514263;
        border-radius: 10px;
        color: #eee6ff;
        background: rgba(255,255,255,.04);
        text-decoration: none;
        font-size: 13px;
        white-space: nowrap;
        transition: .2s ease;
    }

    .hero-back:hover {
        color: #fff;
        border-color: #a78bfa;
        background: rgba(139, 92, 246, .13);
    }

    .ticket-alert {
        padding: 13px 16px;
        margin-bottom: 18px;
        border: 1px solid rgba(248, 113, 113, .25);
        border-radius: 11px;
        color: #fecaca;
        background: rgba(127, 29, 29, .16);
        font-size: 13px;
    }

    .ticket-form {
        display: grid;
        gap: 17px;
    }

    .form-section {
        padding: 23px;
        border: 1px solid #30283f;
        border-radius: 16px;
        background: linear-gradient(145deg, #1b1726, #17131f);
        box-shadow: 0 12px 30px rgba(0,0,0,.10);
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 17px;
        margin-bottom: 20px;
        border-bottom: 1px solid rgba(196, 165, 255, .12);
    }

    .section-icon {
        display: grid;
        place-items: center;
        flex: 0 0 42px;
        width: 42px;
        height: 42px;
        border: 1px solid rgba(167, 139, 250, .24);
        border-radius: 12px;
        color: #c4a5ff;
        background: rgba(139, 92, 246, .13);
        font-size: 16px;
    }

    .section-heading h2 {
        margin: 0;
        color: #fff;
        font-size: 16px;
        font-weight: 750;
    }

    .section-heading p {
        margin: 4px 0 0;
        color: #91889f;
        font-size: 11px;
    }

    .ticket-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px 20px;
    }

    .field-full {
        grid-column: 1 / -1;
    }

    .ticket-field label {
        display: block;
        margin-bottom: 8px;
        color: #e5def0;
        font-size: 12px;
        font-weight: 650;
    }

    .required-mark {
        color: #f0abfc;
        margin-right: 3px;
    }

    .ticket-field .form-control,
    .ticket-field .form-select {
        width: 100%;
        min-height: 46px;
        padding: 10px 13px;
        border: 1px solid #40364f;
        border-radius: 10px;
        color: #f8f5ff;
        background-color: #211b2d;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .ticket-field textarea.form-control {
        min-height: 112px;
        resize: vertical;
        line-height: 1.8;
    }

    .ticket-field .form-control::placeholder {
        color: #777083;
    }

    .ticket-field .form-control:focus,
    .ticket-field .form-select:focus {
        color: #fff;
        background-color: #241d32;
        border-color: #9b7af5;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, .14);
        outline: none;
    }

    .ticket-field .form-select option {
        color: #fff;
        background: #211b2d;
    }

    .ticket-field input[type="datetime-local"] {
        color-scheme: dark;
    }

    .field-hint {
        display: block;
        margin-top: 6px;
        color: #8f879b;
        font-size: 10px;
    }

    .ticket-field .is-invalid {
        border-color: #f87171;
    }

    .ticket-field .invalid-feedback {
        display: block;
        margin-top: 6px;
        color: #fca5a5;
        font-size: 11px;
    }

    .ticket-switch {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 17px;
        border: 1px solid #40364f;
        border-radius: 12px;
        background: #211b2d;
    }

    .ticket-switch strong {
        display: block;
        color: #f4efff;
        font-size: 13px;
    }

    .ticket-switch small {
        display: block;
        margin-top: 4px;
        color: #92899e;
        font-size: 11px;
    }

    .ticket-switch .form-check {
        margin: 0;
        min-height: auto;
    }

    .ticket-switch .form-check-input {
        float: none;
        width: 2.7em;
        height: 1.4em;
        margin: 0;
        cursor: pointer;
        border-color: #625477;
        background-color: #40364f;
    }

    .ticket-switch .form-check-input:checked {
        border-color: #8b5cf6;
        background-color: #8b5cf6;
    }

    .form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 17px 20px;
        border: 1px solid #30283f;
        border-radius: 14px;
        background: #17131f;
    }

    .footer-note {
        color: #91889f;
        font-size: 11px;
    }

    .footer-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .btn-ticket-save,
    .btn-ticket-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 43px;
        padding: 10px 19px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
    }

    .btn-ticket-save {
        border: 1px solid #8b5cf6;
        color: #fff;
        background: linear-gradient(120deg, #8b5cf6, #6d3bd1);
        box-shadow: 0 7px 18px rgba(109, 59, 209, .2);
    }

    .btn-ticket-save:hover {
        color: #fff;
        filter: brightness(1.1);
        transform: translateY(-1px);
    }

    .btn-ticket-cancel {
        border: 1px solid #494052;
        color: #d7cfe2;
        background: #262130;
    }

    .btn-ticket-cancel:hover {
        color: #fff;
        border-color: #75658b;
        background: #30283f;
    }

    @media (max-width: 700px) {
        .ticket-page { padding: 0 2px 25px; }
        .ticket-hero { align-items: flex-start; flex-direction: column; padding: 22px; }
        .hero-actions { width: 100%; }
        .hero-back { justify-content: center; width: 100%; }
        .form-section { padding: 17px; }
        .ticket-grid { grid-template-columns: 1fr; gap: 14px; }
        .field-full { grid-column: auto; }
        .form-footer { align-items: stretch; flex-direction: column; }
        .footer-actions { width: 100%; }
        .btn-ticket-save, .btn-ticket-cancel { flex: 1; }
    }
</style>
@endsection

@section('content')
<div class="ticket-page">

    <div class="ticket-hero">
        <div class="hero-copy">
            <div class="hero-kicker">
                <i class="fa-solid fa-ticket"></i>
                إدارة التذاكر
            </div>
            <h1>إضافة نوع تذكرة جديد</h1>
            <p>أنشئ فئة التذكرة وحدد الفعالية والسعر والكمية وموعد إتاحة البيع.</p>
        </div>

        <div class="hero-actions">
            <a href="{{ route('admin.ticket-types.index') }}" class="hero-back">
                <i class="fa-solid fa-arrow-right"></i>
                العودة إلى أنواع التذاكر
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="ticket-alert">
            <i class="fa-solid fa-circle-exclamation ms-1"></i>
            يوجد بعض الحقول التي تحتاج إلى مراجعة. تأكد من البيانات الموضحة أسفل الحقول.
        </div>
    @endif

    <form action="{{ route('admin.ticket-types.store') }}" method="POST" class="ticket-form">
        @csrf

        <section class="form-section">
            <div class="section-heading">
                <div class="section-icon"><i class="fa-solid fa-calendar-star"></i></div>
                <div>
                    <h2>الفعالية ومعلومات التذكرة</h2>
                    <p>حدد الفعالية واسم الفئة التي ستظهر للمشترين</p>
                </div>
            </div>

            <div class="ticket-grid">
                <div class="ticket-field field-full">
                    <label for="event_id">الفعالية <span class="required-mark">*</span></label>
                    <select id="event_id" name="event_id" class="form-select @error('event_id') is-invalid @enderror" required>
                        <option value="">اختر الفعالية المرتبطة بالتذكرة</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->title_ar }} - {{ $event->title_en }}
                            </option>
                        @endforeach
                    </select>
                    @error('event_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="ticket-field">
                    <label for="name_ar">اسم التذكرة بالعربي <span class="required-mark">*</span></label>
                    <input id="name_ar" type="text" name="name_ar"
                           class="form-control @error('name_ar') is-invalid @enderror"
                           value="{{ old('name_ar') }}" placeholder="مثال: تذكرة كبار الشخصيات" required>
                    @error('name_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="ticket-field">
                    <label for="name_en">اسم التذكرة بالإنجليزي <span class="required-mark">*</span></label>
                    <input id="name_en" type="text" name="name_en"
                           class="form-control @error('name_en') is-invalid @enderror"
                           value="{{ old('name_en') }}" placeholder="Example: VIP Ticket" required>
                    @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="ticket-field">
                    <label for="code">كود التذكرة</label>
                    <input id="code" type="text" name="code"
                           class="form-control @error('code') is-invalid @enderror"
                           value="{{ old('code') }}" placeholder="مثال: VIP">
                    @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="ticket-field">
                    <label for="sort_order">ترتيب العرض <span class="required-mark">*</span></label>
                    <input id="sort_order" type="number" name="sort_order" min="0"
                           class="form-control @error('sort_order') is-invalid @enderror"
                           value="{{ old('sort_order', 0) }}" required>
                    @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        <section class="form-section">
            <div class="section-heading">
                <div class="section-icon"><i class="fa-solid fa-align-right"></i></div>
                <div>
                    <h2>وصف التذكرة</h2>
                    <p>أضف تفاصيل ومميزات هذه الفئة باللغتين</p>
                </div>
            </div>

            <div class="ticket-grid">
                <div class="ticket-field">
                    <label for="description_ar">الوصف بالعربي</label>
                    <textarea id="description_ar" name="description_ar"
                              class="form-control @error('description_ar') is-invalid @enderror"
                              placeholder="اكتب وصف التذكرة ومميزاتها">{{ old('description_ar') }}</textarea>
                    @error('description_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="ticket-field">
                    <label for="description_en">الوصف بالإنجليزي</label>
                    <textarea id="description_en" name="description_en"
                              class="form-control @error('description_en') is-invalid @enderror"
                              placeholder="Enter ticket description">{{ old('description_en') }}</textarea>
                    @error('description_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        <section class="form-section">
            <div class="section-heading">
                <div class="section-icon"><i class="fa-solid fa-coins"></i></div>
                <div>
                    <h2>السعر والمخزون</h2>
                    <p>حدد قيمة التذكرة وعدد التذاكر المتاحة وحد الشراء</p>
                </div>
            </div>

            <div class="ticket-grid">
                <div class="ticket-field">
                    <label for="price">السعر <span class="required-mark">*</span></label>
                    <input id="price" type="number" name="price" step="0.01" min="0"
                           class="form-control @error('price') is-invalid @enderror"
                           value="{{ old('price', 0) }}" required>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="ticket-field">
                    <label for="currency">العملة <span class="required-mark">*</span></label>
                    <select id="currency" name="currency" class="form-select @error('currency') is-invalid @enderror" required>
                        <option value="AED" {{ old('currency', 'AED') == 'AED' ? 'selected' : '' }}>AED - درهم إماراتي</option>
                        <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD - دولار أمريكي</option>
                        <option value="SAR" {{ old('currency') == 'SAR' ? 'selected' : '' }}>SAR - ريال سعودي</option>
                        <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR - يورو</option>
                        <option value="GBP" {{ old('currency') == 'GBP' ? 'selected' : '' }}>GBP - جنيه إسترليني</option>
                    </select>
                    @error('currency') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="ticket-field">
                    <label for="quantity">الكمية المتاحة <span class="required-mark">*</span></label>
                    <input id="quantity" type="number" name="quantity" min="0"
                           class="form-control @error('quantity') is-invalid @enderror"
                           value="{{ old('quantity', 0) }}" required>
                    @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="field-hint">إجمالي عدد التذاكر المتاح لهذه الفئة.</small>
                </div>

                <div class="ticket-field">
                    <label for="per_order_limit">الحد الأقصى لكل طلب <span class="required-mark">*</span></label>
                    <input id="per_order_limit" type="number" name="per_order_limit" min="1"
                           class="form-control @error('per_order_limit') is-invalid @enderror"
                           value="{{ old('per_order_limit', 10) }}" required>
                    @error('per_order_limit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="field-hint">أقصى عدد يمكن للعميل اختياره في الطلب الواحد.</small>
                </div>
            </div>
        </section>

        <section class="form-section">
            <div class="section-heading">
                <div class="section-icon"><i class="fa-regular fa-clock"></i></div>
                <div>
                    <h2>فترة بيع التذاكر</h2>
                    <p>يمكنك ترك التواريخ فارغة إذا لم ترغب بتحديد فترة للبيع</p>
                </div>
            </div>

            <div class="ticket-grid">
                <div class="ticket-field">
                    <label for="sales_start_at">بداية البيع</label>
                    <input id="sales_start_at" type="datetime-local" name="sales_start_at"
                           class="form-control @error('sales_start_at') is-invalid @enderror"
                           value="{{ old('sales_start_at') }}">
                    @error('sales_start_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="ticket-field">
                    <label for="sales_end_at">نهاية البيع</label>
                    <input id="sales_end_at" type="datetime-local" name="sales_end_at"
                           class="form-control @error('sales_end_at') is-invalid @enderror"
                           value="{{ old('sales_end_at') }}">
                    @error('sales_end_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        <section class="form-section">
            <div class="section-heading">
                <div class="section-icon"><i class="fa-solid fa-toggle-on"></i></div>
                <div>
                    <h2>حالة التذكرة</h2>
                    <p>تحكم في إتاحة هذه الفئة للبيع</p>
                </div>
            </div>

            <div class="ticket-switch">
                <div>
                    <strong>تفعيل نوع التذكرة</strong>
                    <small>عند التفعيل تصبح الفئة نشطة حسب فترة البيع المحددة.</small>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                           {{ old('is_active', true) ? 'checked' : '' }}>
                </div>
            </div>
        </section>

        <div class="form-footer">
            <div class="footer-note">
                <i class="fa-solid fa-circle-info ms-1"></i>
                الحقول المعلّمة بالنجمة مطلوبة.
            </div>
            <div class="footer-actions">
                <a href="{{ route('admin.ticket-types.index') }}" class="btn-ticket-cancel">إلغاء</a>
                <button type="submit" class="btn-ticket-save">
                    <i class="fa-solid fa-floppy-disk"></i>
                    حفظ نوع التذكرة
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
