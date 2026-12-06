@extends('admin.layouts.app')

@section('title', 'إضافة فعالية جديدة')

@section('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h2 {
        color: #fff;
        font-size: 24px;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #aaa;
        margin: 0;
        font-size: 13px;
    }

    .btn-back {
        background: #292139;
        color: #ddd;
        padding: 11px 17px;
        border-radius: 9px;
        text-decoration: none;
    }

    .form-card {
        background: #171323;
        border: 1px solid #302541;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .section-title {
        color: #c4a5ff;
        font-size: 17px;
        font-weight: bold;
        margin-bottom: 22px;
        padding-bottom: 13px;
        border-bottom: 1px solid #302541;
    }

    .form-label {
        color: #ddd;
        font-size: 13px;
        margin-bottom: 9px;
        display: block;
    }

    .form-control,
    .form-select {
        background: #211a30;
        border: 1px solid #403451;
        color: #fff;
        border-radius: 9px;
        padding: 12px;
        width: 100%;
    }

    .form-control:focus,
    .form-select:focus {
        background: #211a30;
        color: #fff;
        border-color: #a855f7;
        box-shadow: 0 0 0 3px rgba(168, 85, 247, .12);
    }

    .form-select option {
        background: #211a30;
        color: #fff;
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .form-control::placeholder {
        color: #81788e;
    }

    .form-check-label {
        color: #ddd;
        font-size: 13px;
    }

    .form-check-input {
        background-color: #211a30;
        border-color: #66527e;
    }

    .form-check-input:checked {
        background-color: #9333ea;
        border-color: #9333ea;
    }

    .image-upload {
        border: 1px dashed #66527e;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        background: #211a30;
    }

    .image-upload i {
        font-size: 30px;
        color: #a855f7;
        margin-bottom: 12px;
    }

    .image-upload input {
        margin-top: 12px;
        color: #bbb;
        width: 100%;
    }

    .hint {
        color: #91879e;
        font-size: 11px;
        margin-top: 7px;
    }

    .btn-submit {
        background: linear-gradient(135deg, #a855f7, #7c3aed);
        color: #fff;
        border: 0;
        border-radius: 10px;
        padding: 13px 25px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-cancel {
        background: #302541;
        color: #ddd;
        border: 0;
        border-radius: 10px;
        padding: 13px 25px;
        text-decoration: none;
    }

    .invalid-feedback {
        display: block;
        color: #fb7185;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-start;
        flex-wrap: wrap;
        margin-bottom: 30px;
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h2>إضافة فعالية جديدة</h2>
        <p>أدخل المعلومات الأساسية لإنشاء فعالية على المنصة</p>
    </div>

    <a href="{{ route('admin.events.index') }}" class="btn-back">
        <i class="fas fa-arrow-right"></i>
        العودة للفعاليات
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <strong>يرجى مراجعة البيانات التالية:</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- المعلومات الأساسية --}}
    <div class="form-card">
        <div class="section-title">
            <i class="fas fa-calendar-alt"></i>
            المعلومات الأساسية
        </div>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">اسم الفعالية بالعربية *</label>
                <input
                    type="text"
                    name="title_ar"
                    class="form-control"
                    value="{{ old('title_ar') }}"
                    placeholder="مثال: ليلة الموسيقى الكبرى"
                    required>
            </div>

            <div class="col-md-6">
                <label class="form-label">اسم الفعالية بالإنجليزية *</label>
                <input
                    type="text"
                    name="title_en"
                    class="form-control"
                    value="{{ old('title_en') }}"
                    placeholder="Example: Grand Music Night"
                    required
                    dir="ltr">
            </div>

            <div class="col-md-12">
                <label class="form-label">الرابط المختصر Slug</label>
                <input
                    type="text"
                    name="slug"
                    class="form-control"
                    value="{{ old('slug') }}"
                    placeholder="grand-music-night-2026"
                    dir="ltr">
                <div class="hint">اتركه فارغاً ليتم إنشاؤه تلقائياً.</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">المدينة *</label>
                <select name="city_id" id="city_id" class="form-select" required>
                    <option value="">اختر المدينة</option>
                    @foreach($cities as $city)
                    <option
                        value="{{ $city->id }}"
                        {{ old('city_id') == $city->id ? 'selected' : '' }}>
                        {{ $city->name_ar }} - {{ $city->name_en }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">المكان *</label>
                <select name="venue_id" id="venue_id" class="form-select" required>
                    <option value="">اختر المكان</option>
                    @foreach($venues as $venue)
                    <option
                        value="{{ $venue->id }}"
                        data-city="{{ $venue->city_id }}"
                        {{ old('venue_id') == $venue->id ? 'selected' : '' }}>
                        {{ $venue->name_ar }} - {{ $venue->name_en }}
                    </option>
                    @endforeach
                </select>
                <div class="hint">ستظهر الأماكن التابعة للمدينة المختارة فقط.</div>
            </div>

            <div class="col-md-6">
                <label class="form-label">حالة الفعالية *</label>
                <select name="status" class="form-select" required>
                    <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>مسودة</option>
                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>منشورة</option>
                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>ملغاة</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">ترتيب العرض</label>
                <input
                    type="number"
                    name="sort_order"
                    class="form-control"
                    min="0"
                    value="{{ old('sort_order', 0) }}">
            </div>

            <div class="col-md-12">
                <div class="form-check">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        class="form-check-input"
                        id="is_featured"
                        {{ old('is_featured') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_featured">
                        <i class="fas fa-star" style="color:#fbbf24"></i>
                        عرض الفعالية ضمن الفعاليات المميزة
                    </label>
                </div>
            </div>

        </div>
    </div>

    {{-- الوصف --}}
    <div class="form-card">
        <div class="section-title">
            <i class="fas fa-align-right"></i>
            وصف الفعالية
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">الوصف بالعربية</label>
                <textarea
                    name="description_ar"
                    class="form-control"
                    placeholder="اكتب تفاصيل الفعالية...">{{ old('description_ar') }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">الوصف بالإنجليزية</label>
                <textarea
                    name="description_en"
                    class="form-control"
                    dir="ltr"
                    placeholder="Write event details...">{{ old('description_en') }}</textarea>
            </div>
        </div>
    </div>

    {{-- المواعيد --}}
    <div class="form-card">
        <div class="section-title">
            <i class="fas fa-clock"></i>
            مواعيد الفعالية والحجز
        </div>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">تاريخ ووقت بداية الفعالية *</label>
                <input
                    type="datetime-local"
                    name="start_at"
                    class="form-control"
                    value="{{ old('start_at') }}"
                    required>
            </div>

            <div class="col-md-6">
                <label class="form-label">تاريخ ووقت نهاية الفعالية</label>
                <input
                    type="datetime-local"
                    name="end_at"
                    class="form-control"
                    value="{{ old('end_at') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">موعد بداية الحجز</label>
                <input
                    type="datetime-local"
                    name="booking_opens_at"
                    class="form-control"
                    value="{{ old('booking_opens_at') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">موعد إغلاق الحجز</label>
                <input
                    type="datetime-local"
                    name="booking_closes_at"
                    class="form-control"
                    value="{{ old('booking_closes_at') }}">
            </div>

        </div>
    </div>

    {{-- الصور --}}
    <div class="form-card">
        <div class="section-title">
            <i class="fas fa-images"></i>
            صور الفعالية
        </div>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="image-upload">
                    <i class="fas fa-image"></i>
                    <h6 style="color:#fff">صورة الغلاف الرئيسية</h6>
                    <p class="hint">الصورة الكبيرة التي تظهر في صفحة الفعالية</p>
                    <input
                        type="file"
                        name="cover_image"
                        accept="image/*">
                </div>
            </div>

            <div class="col-md-6">
                <div class="image-upload">
                    <i class="fas fa-photo-video"></i>
                    <h6 style="color:#fff">الصورة المصغرة</h6>
                    <p class="hint">الصورة التي تظهر في بطاقات الفعاليات</p>
                    <input
                        type="file"
                        name="thumbnail"
                        accept="image/*">
                </div>
            </div>

        </div>

        <div class="hint mt-3">
            الحد الأقصى لكل صورة 5 ميجابايت.
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-submit">
            <i class="fas fa-save"></i>
            حفظ الفعالية
        </button>

        <a href="{{ route('admin.events.index') }}" class="btn-cancel">
            إلغاء
        </a>
    </div>

</form>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const citySelect = document.getElementById('city_id');
        const venueSelect = document.getElementById('venue_id');

        const oldVenueId = @json(old('venue_id'));

        function filterVenues() {
            const cityId = citySelect.value;
            let selectedExists = false;

            Array.from(venueSelect.options).forEach(function(option, index) {
                if (index === 0) {
                    option.hidden = false;
                    return;
                }

                const matches = option.dataset.city === cityId;

                option.hidden = !matches;
                option.disabled = !matches;

                if (matches && option.value == (venueSelect.value || oldVenueId)) {
                    selectedExists = true;
                }
            });

            if (!selectedExists) {
                venueSelect.value = '';
            }
        }

        citySelect.addEventListener('change', filterVenues);

        filterVenues();

        if (oldVenueId) {
            const oldOption = Array.from(venueSelect.options).find(
                option => option.value == oldVenueId && !option.disabled
            );

            if (oldOption) {
                venueSelect.value = oldVenueId;
            }
        }
    });
</script>
@endsection