@extends('admin.layouts.app')

@section('title', 'إضافة مدينة جديدة')

@section('styles')
<style>
    .city-form-page {
        direction: rtl;
        color: #fff;
        max-width: 1100px;
        margin: auto;
    }

    .form-header {
        margin-bottom: 25px;
    }

    .form-header h1 {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .form-header p {
        color: #9993aa;
        font-size: 13px;
        margin: 0;
    }

    .form-card {
        background: #171321;
        border: 1px solid #ffffff12;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .form-section-title {
        display: flex;
        align-items: center;
        gap: 11px;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 22px;
        padding-bottom: 15px;
        border-bottom: 1px solid #ffffff12;
    }

    .form-section-title i {
        color: #c084fc;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
        color: #ddd6e8;
    }

    .form-group label span {
        color: #a78bfa;
        font-size: 11px;
        font-weight: 400;
    }

    .form-control {
        width: 100%;
        background: #0f0c17 !important;
        border: 1px solid #ffffff18 !important;
        border-radius: 10px !important;
        padding: 12px 14px !important;
        color: #fff !important;
        outline: none !important;
        box-shadow: none !important;
        font-size: 13px;
    }

    .form-control:focus {
        border-color: #9333ea !important;
    }

    .form-control::placeholder {
        color: #777084;
    }

    textarea.form-control {
        min-height: 115px;
        resize: vertical;
    }

    select.form-control option {
        background: #171321;
        color: #fff;
    }

    .field-error {
        color: #f87171;
        font-size: 11px;
        margin-top: 6px;
        display: block;
    }

    .upload-area {
        border: 1px dashed #9333ea70;
        background: #9333ea09;
        border-radius: 12px;
        padding: 25px;
        text-align: center;
        cursor: pointer;
        transition: .25s;
    }

    .upload-area:hover {
        background: #9333ea15;
        border-color: #a855f7;
    }

    .upload-area i {
        font-size: 30px;
        color: #c084fc;
        margin-bottom: 12px;
    }

    .upload-area h4 {
        font-size: 14px;
        margin-bottom: 7px;
    }

    .upload-area p {
        color: #9993aa;
        font-size: 11px;
        margin: 0;
    }

    .upload-area input {
        display: none;
    }

    .image-preview {
        display: none;
        max-width: 220px;
        max-height: 130px;
        object-fit: cover;
        border-radius: 10px;
        margin: 15px auto 0;
    }

    .slug-hint {
        color: #888096;
        font-size: 11px;
        margin-top: 7px;
    }

    .slug-hint span {
        color: #c084fc;
        direction: ltr;
        display: inline-block;
    }

    .status-switch {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: #0f0c17;
        border: 1px solid #ffffff15;
        padding: 15px;
        border-radius: 11px;
    }

    .status-switch strong {
        display: block;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .status-switch small {
        color: #9993aa;
        font-size: 11px;
    }

    .switch-input {
        width: 44px;
        height: 23px;
        accent-color: #9333ea;
        cursor: pointer;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-save {
        background: linear-gradient(135deg, #a855f7, #6d28d9);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 12px 23px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-save:hover {
        box-shadow: 0 8px 25px #9333ea45;
    }

    .btn-back {
        background: #ffffff0c;
        border: 1px solid #ffffff18;
        color: #ddd6e8;
        border-radius: 10px;
        padding: 12px 20px;
        text-decoration: none;
        font-size: 13px;
    }

    .btn-back:hover {
        color: #fff;
        background: #ffffff15;
    }

    @media(max-width: 700px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-card {
            padding: 18px;
        }

        .form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .form-actions a,
        .form-actions button {
            text-align: center;
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="city-form-page">

    <div class="form-header">
        <h1>إضافة مدينة جديدة</h1>
        <p>أضف مدينة جديدة إلى منصة PLATINUM EXPERIENCE</p>
    </div>

    @if($errors->any())
    <div style="background:#dc262620;color:#f87171;padding:15px;border-radius:10px;margin-bottom:20px">
        <strong>يرجى مراجعة البيانات التالية:</strong>
        <ul style="margin:8px 0 0;padding-right:20px">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.cities.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <!-- معلومات المدينة -->
        <div class="form-card">

            <div class="form-section-title">
                <i class="fa-solid fa-city"></i>
                المعلومات الأساسية
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>اسم المدينة بالعربي *</label>
                    <input type="text"
                        name="name_ar"
                        class="form-control"
                        value="{{ old('name_ar') }}"
                        placeholder="مثال: دبي"
                        required>
                    @error('name_ar') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>اسم المدينة بالإنجليزي *</label>
                    <input type="text"
                        name="name_en"
                        id="name_en"
                        class="form-control"
                        value="{{ old('name_en') }}"
                        placeholder="Example: Dubai"
                        required>
                    @error('name_en') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>الدولة بالعربي</label>
                    <input type="text"
                        name="country_ar"
                        class="form-control"
                        value="{{ old('country_ar') }}"
                        placeholder="الإمارات العربية المتحدة">
                </div>

                <div class="form-group">
                    <label>الدولة بالإنجليزي</label>
                    <input type="text"
                        name="country_en"
                        class="form-control"
                        value="{{ old('country_en') }}"
                        placeholder="United Arab Emirates">
                </div>

                <div class="form-group full">
                    <label>رابط المدينة (Slug) <span>يُنشأ تلقائياً إذا تركته فارغاً</span></label>
                    <input type="text"
                        name="slug"
                        id="slug"
                        class="form-control"
                        value="{{ old('slug') }}"
                        placeholder="dubai"
                        dir="ltr">
                    <div class="slug-hint">
                        مثال:
                        <span>platinumexperience.com/cities/dubai</span>
                    </div>
                </div>

            </div>
        </div>

        <!-- وصف المدينة -->
        <div class="form-card">

            <div class="form-section-title">
                <i class="fa-solid fa-align-right"></i>
                وصف المدينة
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>الوصف بالعربي</label>
                    <textarea name="description_ar"
                        class="form-control"
                        placeholder="اكتب نبذة عن المدينة...">{{ old('description_ar') }}</textarea>
                </div>

                <div class="form-group">
                    <label>الوصف بالإنجليزي</label>
                    <textarea name="description_en"
                        class="form-control"
                        dir="ltr"
                        placeholder="Write a description about the city...">{{ old('description_en') }}</textarea>
                </div>

            </div>
        </div>

        <!-- صورة المدينة -->
        <div class="form-card">

            <div class="form-section-title">
                <i class="fa-solid fa-image"></i>
                صورة المدينة
            </div>

            <div class="form-group">
                <label>الصورة الرئيسية <span>JPG, PNG, WEBP — حتى 5MB</span></label>

                <label class="upload-area" for="cityImage">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <h4>اضغط لاختيار صورة المدينة</h4>
                    <p>اختر صورة واضحة وعالية الجودة</p>

                    <input type="file"
                        name="image"
                        id="cityImage"
                        accept="image/jpeg,image/png,image/webp">

                    <img id="imagePreview" class="image-preview" alt="معاينة صورة المدينة">
                </label>

                @error('image') <span class="field-error">{{ $message }}</span> @enderror
            </div>

        </div>

        <!-- إعدادات العرض -->
        <div class="form-card">

            <div class="form-section-title">
                <i class="fa-solid fa-sliders"></i>
                إعدادات المدينة
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>ترتيب ظهور المدينة</label>
                    <input type="number"
                        name="sort_order"
                        class="form-control"
                        value="{{ old('sort_order', 0) }}"
                        min="0">
                </div>

                <div class="form-group">
                    <label>حالة المدينة</label>

                    <div class="status-switch">
                        <div>
                            <strong>تفعيل المدينة</strong>
                            <small>ستظهر المدينة للزوار عند تفعيلها</small>
                        </div>

                        <input type="checkbox"
                            name="is_active"
                            value="1"
                            class="switch-input"
                            {{ old('is_active', '1') ? 'checked' : '' }}>
                    </div>
                </div>

            </div>
        </div>

        <!-- الأزرار -->
        <div class="form-card">
            <div class="form-actions">

                <a href="{{ route('admin.cities.index') }}" class="btn-back">
                    <i class="fa-solid fa-arrow-right"></i>
                    العودة إلى المدن
                </a>

                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-check"></i>
                    حفظ المدينة
                </button>

            </div>
        </div>

    </form>
</div>
@endsection

@section('scripts')
<script>
    // معاينة صورة المدينة
    document.getElementById('cityImage').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');

        if (!file) {
            preview.style.display = 'none';
            preview.removeAttribute('src');
            return;
        }

        if (!file.type.startsWith('image/')) {
            alert('يرجى اختيار ملف صورة صالح');
            this.value = '';
            preview.style.display = 'none';
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    });

    // توليد slug مبدئي من الاسم الإنجليزي
    const nameInput = document.getElementById('name_en');
    const slugInput = document.getElementById('slug');
    let slugManuallyEdited = slugInput.value.trim() !== '';

    slugInput.addEventListener('input', function() {
        slugManuallyEdited = this.value.trim() !== '';
    });

    nameInput.addEventListener('input', function() {
        if (slugManuallyEdited) return;

        slugInput.value = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    });
</script>
@endsection