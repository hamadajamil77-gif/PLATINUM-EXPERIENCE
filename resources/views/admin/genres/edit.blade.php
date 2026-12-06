@extends('admin.layouts.app')

@section('title', 'تعديل النوع الموسيقي')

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
        font-size: 23px;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #999;
        font-size: 13px;
        margin: 0;
    }

    .back-btn {
        background: #292235;
        color: #ddd;
        padding: 10px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
    }

    .form-card {
        background: #191522;
        border: 1px solid #302640;
        border-radius: 13px;
        padding: 25px;
    }

    .section-title {
        color: #c4a7ff;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #302640;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        color: #ddd;
        font-size: 13px;
        font-weight: 600;
    }

    .form-group label span {
        color: #f87171;
    }

    .form-control {
        width: 100%;
        background: #211b2c;
        border: 1px solid #40334f;
        border-radius: 8px;
        padding: 12px 13px;
        color: #fff;
        outline: none;
        font-size: 13px;
        transition: .2s;
    }

    .form-control:focus {
        border-color: #9865e8;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, .12);
    }

    .form-control::placeholder {
        color: #777;
    }

    .form-control[type="file"] {
        padding: 10px;
    }

    .form-control[type="file"]::file-selector-button {
        background: #49336a;
        color: #fff;
        border: none;
        padding: 7px 12px;
        border-radius: 5px;
        margin-left: 10px;
        cursor: pointer;
    }

    .form-hint {
        color: #888;
        font-size: 11px;
    }

    .error-message {
        color: #fb7185;
        font-size: 11px;
    }

    .current-image {
        width: 150px;
        height: 115px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid #514064;
        margin-bottom: 10px;
    }

    .image-preview {
        display: none;
        width: 150px;
        height: 115px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid #9865e8;
        margin-top: 10px;
    }

    .no-image {
        width: 150px;
        height: 115px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #292235;
        color: #9876c5;
        border-radius: 9px;
        margin-bottom: 10px;
        font-size: 30px;
    }

    .checkbox-group {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
        padding: 17px;
        background: #211b2c;
        border: 1px solid #40334f;
        border-radius: 9px;
    }

    .checkbox-item {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #ddd;
        font-size: 13px;
        cursor: pointer;
    }

    .checkbox-item input {
        width: 17px;
        height: 17px;
        accent-color: #9865e8;
        cursor: pointer;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #302640;
    }

    .submit-btn {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: #fff;
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .cancel-btn {
        background: #302b38;
        color: #ddd;
        padding: 12px 22px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
    }

    @media(max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 17px;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions button,
        .form-actions a {
            text-align: center;
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h2>تعديل النوع الموسيقي</h2>
        <p>تعديل بيانات: {{ $genre->name_ar }}</p>
    </div>

    <a href="{{ route('admin.genres.index') }}" class="back-btn">
        <i class="fa-solid fa-arrow-right"></i>
        العودة للأنواع الموسيقية
    </a>
</div>

<div class="form-card">

    <form
        action="{{ route('admin.genres.update', $genre) }}"
        method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h3 class="section-title">
            <i class="fa-solid fa-music"></i>
            المعلومات الأساسية
        </h3>

        <div class="form-grid">

            <div class="form-group">
                <label>الاسم بالعربي <span>*</span></label>
                <input
                    type="text"
                    name="name_ar"
                    class="form-control"
                    value="{{ old('name_ar', $genre->name_ar) }}"
                    required>
                @error('name_ar')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>الاسم بالإنجليزي <span>*</span></label>
                <input
                    type="text"
                    name="name_en"
                    class="form-control"
                    value="{{ old('name_en', $genre->name_en) }}"
                    required
                    dir="ltr">
                @error('name_en')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full">
                <label>الرابط المختصر (Slug)</label>
                <input
                    type="text"
                    name="slug"
                    class="form-control"
                    value="{{ old('slug', $genre->slug) }}"
                    dir="ltr">
                @error('slug')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>الأيقونة</label>
                <input
                    type="text"
                    name="icon"
                    class="form-control"
                    value="{{ old('icon', $genre->icon) }}"
                    placeholder="fa-solid fa-music"
                    dir="ltr">
                <span class="form-hint">اسم أيقونة Font Awesome.</span>
                @error('icon')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>ترتيب العرض</label>
                <input
                    type="number"
                    name="sort_order"
                    class="form-control"
                    value="{{ old('sort_order', $genre->sort_order) }}"
                    min="0">
                @error('sort_order')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <h3 class="section-title">
            <i class="fa-solid fa-image"></i>
            صورة النوع الموسيقي
        </h3>

        <div class="form-grid">

            <div class="form-group full">
                <label>الصورة الحالية</label>

                @if($genre->image)
                <img
                    src="{{ asset('storage/' . $genre->image) }}"
                    class="current-image"
                    alt="{{ $genre->name_ar }}">
                @else
                <div class="no-image">
                    <i class="fa-solid fa-music"></i>
                </div>
                <span class="form-hint">لا توجد صورة حالية.</span>
                @endif
            </div>

            <div class="form-group full">
                <label>استبدال الصورة</label>

                <input
                    type="file"
                    name="image"
                    id="genreImage"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp">

                <span class="form-hint">
                    اترك الحقل فارغاً للاحتفاظ بالصورة الحالية.
                    الصيغ المدعومة JPG, PNG, WEBP — الحد الأقصى 5 ميجابايت.
                </span>

                <img
                    id="imagePreview"
                    class="image-preview"
                    alt="معاينة الصورة الجديدة">

                @error('image')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <h3 class="section-title">
            <i class="fa-solid fa-sliders"></i>
            إعدادات العرض
        </h3>

        <div class="form-grid">
            <div class="form-group full">
                <div class="checkbox-group">

                    <label class="checkbox-item">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $genre->is_active) ? 'checked' : '' }}>
                        النوع الموسيقي نشط
                    </label>

                </div>
            </div>
        </div>

        <div class="form-actions">

            <a href="{{ route('admin.genres.index') }}" class="cancel-btn">
                إلغاء
            </a>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-floppy-disk"></i>
                حفظ التعديلات
            </button>

        </div>

    </form>

</div>

@endsection

@section('scripts')
<script>
    document.getElementById('genreImage').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.removeAttribute('src');
            preview.style.display = 'none';
        }
    });
</script>
@endsection