@extends('admin.layouts.app')

@section('title', 'إضافة مكان جديد')

@section('content')

<style>
    .page-header {
        margin-bottom: 25px;
    }

    .page-header h1 {
        color: #fff;
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #aaa;
        font-size: 13px;
        margin: 0;
    }

    .back-btn {
        display: inline-block;
        color: #c4b5fd;
        text-decoration: none;
        margin-bottom: 17px;
        font-size: 13px;
    }

    .form-card {
        background: #171321;
        border: 1px solid #30263e;
        border-radius: 17px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .section-title {
        color: #c4b5fd;
        font-size: 16px;
        font-weight: 800;
        padding-bottom: 14px;
        border-bottom: 1px solid #30263e;
        margin-bottom: 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group.full {
        grid-column: 1/-1;
    }

    .form-group label {
        display: block;
        color: #ddd;
        font-size: 13px;
        margin-bottom: 9px;
        font-weight: 600;
    }

    .form-group label span {
        color: #f87171;
    }

    .form-control {
        width: 100%;
        background: #100d18;
        border: 1px solid #3b3150;
        color: #fff;
        padding: 13px 14px;
        border-radius: 10px;
        outline: none;
        font-size: 13px;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px #8b5cf622;
    }

    textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    select.form-control {
        cursor: pointer;
    }

    .hint {
        display: block;
        color: #888;
        font-size: 11px;
        margin-top: 7px;
    }

    .image-box {
        background: #100d18;
        border: 1px dashed #66518b;
        border-radius: 13px;
        padding: 18px;
        text-align: center;
    }

    .image-box input {
        width: 100%;
        color: #aaa;
        font-size: 12px;
    }

    .image-preview {
        display: none;
        width: 100%;
        max-height: 190px;
        object-fit: cover;
        border-radius: 10px;
        margin-top: 15px;
    }

    .checkbox-row {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #ddd;
        font-size: 13px;
    }

    .checkbox-row input {
        width: 18px;
        height: 18px;
        accent-color: #8b5cf6;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .save-btn {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: #fff;
        border: 0;
        padding: 13px 25px;
        border-radius: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .cancel-btn {
        background: #30263e;
        color: #ddd;
        padding: 13px 22px;
        border-radius: 11px;
        text-decoration: none;
        font-size: 13px;
    }

    .error-text {
        color: #f87171;
        font-size: 11px;
        margin-top: 6px;
    }

    @media(max-width:700px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 16px;
        }

        .form-group.full {
            grid-column: auto;
        }
    }
</style>

<a href="{{ route('admin.venues.index') }}" class="back-btn">
    <i class="fa-solid fa-arrow-right"></i>
    العودة إلى الأماكن
</a>

<div class="page-header">
    <h1>إضافة مسرح أو مكان جديد</h1>
    <p>أدخل بيانات المكان الذي ستقام فيه الفعاليات والحفلات.</p>
</div>

@if($errors->any())
<div style="background:#451f2b;color:#fb7185;padding:15px;border-radius:10px;margin-bottom:20px;">
    <strong>يرجى مراجعة البيانات التالية:</strong>
    <ul style="margin:10px 20px 0;">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form
    action="{{ route('admin.venues.store') }}"
    method="POST"
    enctype="multipart/form-data">
    @csrf

    <!-- المعلومات الأساسية -->
    <div class="form-card">

        <div class="section-title">
            <i class="fa-solid fa-building"></i>
            المعلومات الأساسية
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label>اسم المكان بالعربي <span>*</span></label>
                <input
                    type="text"
                    name="name_ar"
                    class="form-control"
                    value="{{ old('name_ar') }}"
                    placeholder="مثال: دبي أوبرا"
                    required>
                @error('name_ar')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>اسم المكان بالإنجليزي <span>*</span></label>
                <input
                    type="text"
                    name="name_en"
                    id="name_en"
                    class="form-control"
                    value="{{ old('name_en') }}"
                    placeholder="Example: Dubai Opera"
                    required>
                @error('name_en')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>المدينة <span>*</span></label>
                <select name="city_id" class="form-control" required>
                    <option value="">اختر المدينة</option>

                    @foreach($cities as $city)
                    <option
                        value="{{ $city->id }}"
                        {{ old('city_id') == $city->id ? 'selected' : '' }}>
                        {{ $city->name_ar }} - {{ $city->name_en }}
                    </option>
                    @endforeach
                </select>
                @error('city_id')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Slug</label>
                <input
                    type="text"
                    name="slug"
                    id="slug"
                    class="form-control"
                    value="{{ old('slug') }}"
                    placeholder="dubai-opera">
                <small class="hint">يتم توليده تلقائياً من الاسم الإنجليزي إذا تركته فارغاً.</small>
            </div>

            <div class="form-group full">
                <label>الوصف بالعربي</label>
                <textarea
                    name="description_ar"
                    class="form-control"
                    placeholder="اكتب وصفاً مختصراً عن المكان...">{{ old('description_ar') }}</textarea>
            </div>

            <div class="form-group full">
                <label>الوصف بالإنجليزي</label>
                <textarea
                    name="description_en"
                    class="form-control"
                    placeholder="Write a short description...">{{ old('description_en') }}</textarea>
            </div>

        </div>
    </div>

    <!-- العنوان -->
    <div class="form-card">

        <div class="section-title">
            <i class="fa-solid fa-location-dot"></i>
            العنوان والموقع الجغرافي
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label>العنوان بالعربي</label>
                <input
                    type="text"
                    name="address_ar"
                    class="form-control"
                    value="{{ old('address_ar') }}"
                    placeholder="مثال: وسط مدينة دبي">
            </div>

            <div class="form-group">
                <label>العنوان بالإنجليزي</label>
                <input
                    type="text"
                    name="address_en"
                    class="form-control"
                    value="{{ old('address_en') }}"
                    placeholder="Downtown Dubai">
            </div>

            <div class="form-group">
                <label>خط العرض Latitude</label>
                <input
                    type="number"
                    step="any"
                    name="latitude"
                    class="form-control"
                    value="{{ old('latitude') }}"
                    placeholder="25.1972">
            </div>

            <div class="form-group">
                <label>خط الطول Longitude</label>
                <input
                    type="number"
                    step="any"
                    name="longitude"
                    class="form-control"
                    value="{{ old('longitude') }}"
                    placeholder="55.2744">
            </div>

            <div class="form-group">
                <label>المنطقة الزمنية <span>*</span></label>
                <select name="timezone" class="form-control" required>
                    <option value="Asia/Dubai" {{ old('timezone', 'Asia/Dubai') == 'Asia/Dubai' ? 'selected' : '' }}>
                        Asia/Dubai
                    </option>
                    <option value="Asia/Riyadh" {{ old('timezone') == 'Asia/Riyadh' ? 'selected' : '' }}>
                        Asia/Riyadh
                    </option>
                    <option value="Asia/Qatar" {{ old('timezone') == 'Asia/Qatar' ? 'selected' : '' }}>
                        Asia/Qatar
                    </option>
                    <option value="Asia/Kuwait" {{ old('timezone') == 'Asia/Kuwait' ? 'selected' : '' }}>
                        Asia/Kuwait
                    </option>
                    <option value="Asia/Muscat" {{ old('timezone') == 'Asia/Muscat' ? 'selected' : '' }}>
                        Asia/Muscat
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>السعة الجماهيرية</label>
                <input
                    type="number"
                    min="0"
                    name="capacity"
                    class="form-control"
                    value="{{ old('capacity', 0) }}"
                    placeholder="مثال: 15000">
                <small class="hint">العدد الأقصى للأشخاص الذين يستوعبهم المكان.</small>
            </div>

        </div>
    </div>

    <!-- الصور -->
    <div class="form-card">

        <div class="section-title">
            <i class="fa-solid fa-images"></i>
            صور المكان
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label>الصورة الرئيسية</label>

                <div class="image-box">
                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                        onchange="previewImage(this, 'imagePreview')">

                    <img id="imagePreview" class="image-preview" alt="معاينة الصورة">
                </div>

                @error('image')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>صورة الغلاف</label>

                <div class="image-box">
                    <input
                        type="file"
                        name="cover_image"
                        accept="image/*"
                        onchange="previewImage(this, 'coverPreview')">

                    <img id="coverPreview" class="image-preview" alt="معاينة الغلاف">
                </div>

                @error('cover_image')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    <!-- الإعدادات -->
    <div class="form-card">

        <div class="section-title">
            <i class="fa-solid fa-gear"></i>
            إعدادات النشر
        </div>

        <label class="checkbox-row">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
            نشر المكان وإظهاره في الموقع
        </label>

    </div>

    <div class="form-actions">
        <a href="{{ route('admin.venues.index') }}" class="cancel-btn">
            إلغاء
        </a>

        <button type="submit" class="save-btn">
            <i class="fa-solid fa-floppy-disk"></i>
            حفظ المكان
        </button>
    </div>

</form>

<script>
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);

        if (input.files && input.files[0]) {
            preview.src = URL.createObjectURL(input.files[0]);
            preview.style.display = 'block';
        } else {
            preview.removeAttribute('src');
            preview.style.display = 'none';
        }
    }

    const nameInput = document.getElementById('name_en');
    const slugInput = document.getElementById('slug');

    nameInput.addEventListener('input', function() {
        if (slugInput.dataset.manual === 'true') return;

        slugInput.value = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-|-$/g, '');
    });

    slugInput.addEventListener('input', function() {
        this.dataset.manual = this.value.trim() !== '' ? 'true' : 'false';
    });
</script>

@endsection