@extends('admin.layouts.app')

@section('title', 'تعديل نوع التذكرة')

@section('styles')
<style>
    .tt-edit {
        direction: rtl;
        color: #f5f2fb;
        max-width: 1400px;
        margin: auto
    }

    .tt-edit * {
        box-sizing: border-box
    }

    .tt-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 22px;
        padding: 25px 28px;
        border: 1px solid #342744;
        border-radius: 18px;
        background: linear-gradient(115deg, #21172e 0%, #17131f 62%, #241936 100%);
        position: relative;
        overflow: hidden
    }

    .tt-top:after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(139, 92, 246, .10);
        left: -65px;
        top: -125px;
        filter: blur(3px)
    }

    .tt-top-main {
        position: relative;
        z-index: 1
    }

    .tt-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #c5a9ff;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 9px;
        letter-spacing: .3px
    }

    .tt-top h2 {
        font-size: 24px;
        font-weight: 850;
        color: #fff;
        margin: 0 0 7px
    }

    .tt-top p {
        font-size: 12px;
        color: #a79bb8;
        margin: 0
    }

    .tt-top-icon {
        position: relative;
        z-index: 1;
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: linear-gradient(145deg, #8b5cf6, #5b2da8);
        color: #fff;
        font-size: 23px;
        box-shadow: 0 10px 25px #0005
    }

    .tt-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 285px;
        gap: 18px;
        align-items: start
    }

    .tt-main-card,
    .tt-side-card {
        background: #17131f;
        border: 1px solid #30263d;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 12px 35px #0002
    }

    .tt-section {
        padding: 23px 25px;
        border-bottom: 1px solid #2a2235
    }

    .tt-section:last-child {
        border-bottom: 0
    }

    .tt-section-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 19px
    }

    .tt-section-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: #302044;
        color: #c5a5ff;
        font-size: 15px
    }

    .tt-section-head h5 {
        font-size: 14px;
        font-weight: 800;
        color: #f5efff;
        margin: 0 0 4px
    }

    .tt-section-head p {
        font-size: 11px;
        color: #8f849e;
        margin: 0
    }

    .tt-edit .form-label {
        display: block;
        color: #d9d1e4;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 8px
    }

    .tt-edit .req {
        color: #fb8eaa
    }

    .tt-edit .form-control,
    .tt-edit .form-select {
        width: 100%;
        min-height: 44px;
        border: 1px solid #40344f;
        border-radius: 9px;
        background: #211a2c;
        color: #f8f5ff;
        font-size: 12px;
        padding: 10px 12px;
        box-shadow: none
    }

    .tt-edit .form-control:focus,
    .tt-edit .form-select:focus {
        border-color: #9b75eb;
        background: #251d33;
        color: #fff;
        box-shadow: 0 0 0 3px #8b5cf622
    }

    .tt-edit .form-control::placeholder {
        color: #786d87
    }

    .tt-edit .form-select option {
        background: #211a2c;
        color: #fff
    }

    .tt-edit textarea.form-control {
        min-height: 105px;
        resize: vertical;
        line-height: 1.7
    }

    .tt-edit input[type=datetime-local] {
        color-scheme: dark
    }

    .tt-edit .invalid-feedback {
        display: block;
        color: #ff9bad;
        font-size: 11px;
        margin-top: 6px
    }

    .tt-edit .is-invalid {
        border-color: #df7188 !important
    }

    .tt-field-hint {
        font-size: 10px;
        color: #81768e;
        margin-top: 6px
    }

    .tt-switch {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 17px;
        background: #211a2c;
        border: 1px solid #40344f;
        border-radius: 11px
    }

    .tt-switch strong {
        display: block;
        color: #eee7f8;
        font-size: 12px;
        margin-bottom: 4px
    }

    .tt-switch small {
        display: block;
        color: #8f849e;
        font-size: 10px
    }

    .tt-switch .form-check {
        margin: 0;
        min-height: 0
    }

    .tt-switch .form-check-input {
        width: 2.6em;
        height: 1.35em;
        margin: 0;
        float: none;
        background-color: #493d57;
        border-color: #655675;
        cursor: pointer
    }

    .tt-switch .form-check-input:checked {
        background-color: #8b5cf6;
        border-color: #8b5cf6
    }

    .tt-side-card {
        padding: 20px;
        position: sticky;
        top: 18px
    }

    .tt-side-title {
        font-size: 12px;
        font-weight: 850;
        color: #eee7f8;
        margin: 0 0 15px
    }

    .tt-ticket-preview {
        padding: 18px;
        border-radius: 13px;
        background: linear-gradient(145deg, #2b1d40, #1d1728);
        border: 1px solid #49345f;
        margin-bottom: 16px;
        position: relative;
        overflow: hidden
    }

    .tt-ticket-preview:before {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: #9b72ed18;
        left: -35px;
        top: -45px
    }

    .tt-preview-label {
        font-size: 9px;
        color: #bba3e8;
        font-weight: 800;
        letter-spacing: .6px;
        position: relative
    }

    .tt-preview-name {
        font-size: 17px;
        font-weight: 850;
        color: #fff;
        margin: 11px 0 5px;
        position: relative;
        overflow-wrap: anywhere
    }

    .tt-preview-event {
        font-size: 10px;
        color: #b7acc6;
        position: relative;
        line-height: 1.7
    }

    .tt-preview-price {
        font-size: 23px;
        font-weight: 900;
        color: #d6c0ff;
        margin-top: 18px;
        position: relative
    }

    .tt-preview-price small {
        font-size: 10px;
        color: #a99ab9;
        font-weight: 600
    }

    .tt-info-list {
        display: grid;
        gap: 11px
    }

    .tt-info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #2d2438;
        font-size: 11px
    }

    .tt-info-row:last-child {
        border-bottom: 0;
        padding-bottom: 0
    }

    .tt-info-row span {
        color: #8e829e
    }

    .tt-info-row strong {
        color: #e4dced;
        font-weight: 750;
        text-align: left;
        overflow-wrap: anywhere
    }

    .tt-side-note {
        margin-top: 17px;
        padding: 12px;
        border-radius: 10px;
        background: #211a2b;
        color: #9e92ad;
        font-size: 10px;
        line-height: 1.8
    }

    .tt-side-note i {
        color: #b99aff;
        margin-left: 5px
    }

    .tt-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 17px 22px;
        background: #14111a;
        border-top: 1px solid #2a2235
    }

    .tt-actions-note {
        font-size: 10px;
        color: #81768e
    }

    .tt-actions-buttons {
        display: flex;
        gap: 9px;
        flex-wrap: wrap
    }

    .tt-btn {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 17px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 850;
        text-decoration: none;
        transition: .2s;
        border: 1px solid transparent
    }

    .tt-btn-save {
        background: linear-gradient(135deg, #9b73f4, #7138cf);
        color: #fff;
        box-shadow: 0 7px 18px #7138cf30
    }

    .tt-btn-save:hover {
        color: #fff;
        filter: brightness(1.1);
        transform: translateY(-1px)
    }

    .tt-btn-back {
        background: #292132;
        border-color: #453653;
        color: #d8cde5
    }

    .tt-btn-back:hover {
        background: #352941;
        color: #fff;
        border-color: #69527f
    }

    @media(max-width:1050px) {
        .tt-layout {
            grid-template-columns: minmax(0, 1fr) 245px
        }
    }

    @media(max-width:850px) {
        .tt-layout {
            grid-template-columns: 1fr
        }

        .tt-side-card {
            position: static;
            order: -1
        }

        .tt-side-card .tt-info-list {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }

        .tt-ticket-preview {
            margin-bottom: 13px
        }
    }

    @media(max-width:575px) {
        .tt-top {
            padding: 19px
        }

        .tt-top h2 {
            font-size: 19px
        }

        .tt-top-icon {
            width: 48px;
            height: 48px
        }

        .tt-section {
            padding: 19px 15px
        }

        .tt-side-card {
            padding: 15px
        }

        .tt-side-card .tt-info-list {
            grid-template-columns: 1fr
        }

        .tt-actions {
            padding: 15px;
            align-items: stretch
        }

        .tt-actions-buttons {
            width: 100%
        }

        .tt-actions-buttons>* {
            flex: 1
        }

        .tt-actions-note {
            line-height: 1.7
        }
    }
</style>
@endsection

@section('content')
<div class="tt-edit">
    <header class="tt-top">
        <div class="tt-top-main">
            <div class="tt-kicker"><i class="fa-solid fa-ticket"></i> إدارة التذاكر <span>/</span> تعديل سجل</div>
            <h2>تعديل نوع التذكرة</h2>
            <p>حدّث تفاصيل التذكرة وسعرها ومخزونها وإعدادات البيع من مكان واحد.</p>
        </div>
        <div class="tt-top-icon"><i class="fa-solid fa-pen-to-square"></i></div>
    </header>

    <form action="{{ route('admin.ticket-types.update', $ticketType) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="tt-layout">
            <div class="tt-main-card">
                <section class="tt-section">
                    <div class="tt-section-head">
                        <div class="tt-section-icon"><i class="fa-solid fa-circle-info"></i></div>
                        <div>
                            <h5>البيانات الأساسية</h5>
                            <p>اربط التذكرة بالفعالية وحدد اسمها ورمزها.</p>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">الفعالية <span class="req">*</span></label>
                            <select name="event_id" class="form-select @error('event_id') is-invalid @enderror" required>
                                <option value="">اختر الفعالية</option>
                                @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ old('event_id', $ticketType->event_id) == $event->id ? 'selected' : '' }}>  {{ $event->title_ar }} - {{ $event->title_en }}</option>
                                @endforeach
                            </select>
                            @error('event_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">اسم التذكرة بالعربي <span class="req">*</span></label>
                            <input type="text" name="name_ar" class="form-control @error('name_ar') is-invalid @enderror" value="{{ old('name_ar', $ticketType->name_ar) }}" placeholder="مثال: تذكرة كبار الشخصيات" required>
                            @error('name_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">اسم التذكرة بالإنجليزي <span class="req">*</span></label>
                            <input type="text" name="name_en" class="form-control @error('name_en') is-invalid @enderror" value="{{ old('name_en', $ticketType->name_en) }}" placeholder="Example: VIP Ticket" required>
                            @error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">كود التذكرة</label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $ticketType->code) }}" placeholder="VIP-2026">
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">ترتيب العرض <span class="req">*</span></label>
                            <input type="number" name="sort_order" min="0" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $ticketType->sort_order) }}" required>
                            @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </section>

                <section class="tt-section">
                    <div class="tt-section-head">
                        <div class="tt-section-icon"><i class="fa-solid fa-align-right"></i></div>
                        <div>
                            <h5>وصف التذكرة</h5>
                            <p>أضف تفاصيل تساعد الزائر على معرفة مميزات التذكرة.</p>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">الوصف بالعربي</label>
                            <textarea name="description_ar" class="form-control @error('description_ar') is-invalid @enderror" placeholder="اكتب وصف التذكرة بالعربية...">{{ old('description_ar', $ticketType->description_ar) }}</textarea>
                            @error('description_ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">الوصف بالإنجليزي</label>
                            <textarea name="description_en" class="form-control @error('description_en') is-invalid @enderror" placeholder="Enter ticket description...">{{ old('description_en', $ticketType->description_en) }}</textarea>
                            @error('description_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </section>

                <section class="tt-section">
                    <div class="tt-section-head">
                        <div class="tt-section-icon"><i class="fa-solid fa-coins"></i></div>
                        <div>
                            <h5>السعر والمخزون</h5>
                            <p>حدد قيمة التذكرة والكمية وحد الشراء المسموح.</p>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">السعر <span class="req">*</span></label>
                            <input type="number" name="price" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $ticketType->price) }}" required>
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">العملة <span class="req">*</span></label>
                            <select name="currency" class="form-select @error('currency') is-invalid @enderror" required>
                                @foreach(['AED' => 'درهم إماراتي', 'USD' => 'دولار أمريكي', 'SAR' => 'ريال سعودي', 'EUR' => 'يورو', 'GBP' => 'جنيه إسترليني'] as $currencyCode => $currencyName)
                                <option value="{{ $currencyCode }}" {{ old('currency', $ticketType->currency) == $currencyCode ? 'selected' : '' }}>{{ $currencyCode }} - {{ $currencyName }}</option>
                                @endforeach
                            </select>
                            @error('currency')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">الكمية المتاحة <span class="req">*</span></label>
                            <input type="number" name="quantity" min="0" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', $ticketType->quantity) }}" required>
                            @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">الحد الأقصى لكل طلب <span class="req">*</span></label>
                            <input type="number" name="per_order_limit" min="1" class="form-control @error('per_order_limit') is-invalid @enderror" value="{{ old('per_order_limit', $ticketType->per_order_limit) }}" required>
                            @error('per_order_limit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="tt-field-hint">أقصى عدد من هذه التذاكر يمكن شراؤه في طلب واحد.</div>
                        </div>
                    </div>
                </section>

                <section class="tt-section">
                    <div class="tt-section-head">
                        <div class="tt-section-icon"><i class="fa-regular fa-calendar-days"></i></div>
                        <div>
                            <h5>جدول البيع</h5>
                            <p>حدد موعد فتح وإغلاق البيع، أو اتركهما فارغين.</p>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">بداية البيع</label>
                            <input type="datetime-local" name="sales_start_at" class="form-control @error('sales_start_at') is-invalid @enderror" value="{{ old('sales_start_at', $ticketType->sales_start_at?->format('Y-m-d\TH:i')) }}">
                            @error('sales_start_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">نهاية البيع</label>
                            <input type="datetime-local" name="sales_end_at" class="form-control @error('sales_end_at') is-invalid @enderror" value="{{ old('sales_end_at', $ticketType->sales_end_at?->format('Y-m-d\TH:i')) }}">
                            @error('sales_end_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </section>

                <section class="tt-section">
                    <div class="tt-section-head">
                        <div class="tt-section-icon"><i class="fa-solid fa-toggle-on"></i></div>
                        <div>
                            <h5>حالة التذكرة</h5>
                            <p>تحكم في إتاحة هذا النوع للبيع.</p>
                        </div>
                    </div>
                    <div class="tt-switch">
                        <div><strong>تذكرة نشطة</strong><small>عند التفعيل تكون التذكرة متاحة للبيع وفق فترة البيع المحددة.</small></div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $ticketType->is_active) ? 'checked' : '' }}>
                        </div>
                    </div>
                </section>

                <footer class="tt-actions">
                    <div class="tt-actions-note"><i class="fa-solid fa-shield-halved"></i> راجع السعر والكمية قبل اعتماد التغييرات.</div>
                    <div class="tt-actions-buttons">
                        <a href="{{ route('admin.ticket-types.index') }}" class="tt-btn tt-btn-back"><i class="fa-solid fa-arrow-right"></i> رجوع</a>
                        <button type="submit" class="tt-btn tt-btn-save"><i class="fa-solid fa-check"></i> حفظ التعديلات</button>
                    </div>
                </footer>
            </div>

            <aside class="tt-side-card">
                <h6 class="tt-side-title"><i class="fa-regular fa-eye"></i> ملخص نوع التذكرة</h6>
                <div class="tt-ticket-preview">
                    <div class="tt-preview-label">PLATINUM EXPERIENCE</div>
                    <div class="tt-preview-name">{{ $ticketType->name_ar }}</div>
                    <div class="tt-preview-event">{{ $ticketType->event?->name_ar ?? 'فعالية غير محددة' }}</div>
                    <div class="tt-preview-price">{{ number_format((float) $ticketType->price, 2) }} <small>{{ $ticketType->currency }}</small></div>
                </div>
                <div class="tt-info-list">
                    <div class="tt-info-row"><span>رقم السجل</span><strong>#{{ $ticketType->id }}</strong></div>
                    <div class="tt-info-row"><span>الكمية الحالية</span><strong>{{ number_format($ticketType->quantity) }}</strong></div>
                    <div class="tt-info-row"><span>حد الطلب</span><strong>{{ $ticketType->per_order_limit }}</strong></div>
                    <div class="tt-info-row"><span>الحالة</span><strong>{{ $ticketType->is_active ? 'نشطة' : 'متوقفة' }}</strong></div>
                    <div class="tt-info-row"><span>كود التذكرة</span><strong>{{ $ticketType->code ?: '—' }}</strong></div>
                </div>
                <div class="tt-side-note"><i class="fa-solid fa-circle-info"></i> الملخص يعرض البيانات المحفوظة حالياً. ستظهر التعديلات بعد حفظ النموذج.</div>
            </aside>
        </div>
    </form>
</div>
@endsection