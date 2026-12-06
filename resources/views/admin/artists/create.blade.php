@extends('admin.layouts.app')

@section('title', 'إضافة فنان جديد')

@section('styles')
<style>
    .form-card {
        background: #171525;
        border: 1px solid #302943;
        border-radius: 15px;
        padding: 25px;
        max-width: 1000px;
        margin: auto;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .page-header h2 {
        color: #fff;
        margin: 0;
        font-size: 23px;
    }

    .back-btn {
        color: #ddd;
        background: #29233a;
        padding: 10px 16px;
        border-radius: 9px;
        text-decoration: none;
    }

    .form-section {
        color: #a78bfa;
        font-size: 17px;
        margin: 25px 0 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #302943;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-group {
        margin-bottom: 17px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #ddd;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        background: #211c32;
        border: 1px solid #403653;
        border-radius: 9px;
        padding: 12px 14px;
        color: #fff;
        outline: none;
    }

    .form-control:focus {
        border-color: #9b72ef;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, .12);
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .form-control::placeholder {
        color: #857b99;
    }

    .image-preview {
        display: none;
        max-width: 180px;
        max-height: 150px;
        object-fit: cover;
        border-radius: 10px;
        margin-top: 12px;
        border: 1px solid #55466f;
    }

    .checkbox-group {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
        margin-top: 15px;
    }

    .checkbox-item {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #ddd;
    }

    .checkbox-item input {
        width: 17px;
        height: 17px;
        accent-color: #8b5cf6;
    }

    .error-text {
        color: #f87171;
        font-size: 12px;
        margin-top: 6px;
    }

    .submit-btn {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: #fff;
        border: 0;
        border-radius: 10px;
        padding: 13px 25px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 25px;
    }

    .submit-btn:hover {
        opacity: .9;
    }

    @media(max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .form-card {
            padding: 17px;
        }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <h2>
        <i class="fas fa-user-plus"></i>
        إضافة فنان جديد
    </h2>

    <a href="{{ route('admin.artists.index') }}" class="back-btn">
        <i class="fas fa-arrow-right"></i>
        رجوع للفنانين
    </a>
</div>

<div class="form-card">

    <form action="{{ route('admin.artists.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h4 class="form-section">المعلومات الأساسية</h4>

        <div class="form-grid">

            <div class="form-group">
                <label>اسم الفنان بالعربية *</label>
                <input
                    type="text"
                    name="name_ar"
                    class="form-control"
                    value="{{ old('name_ar') }}"
                    required>
                @error('name_ar') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>اسم الفنان بالإنجليزية *</label>
                <input
                    type="text"
                    name="name_en"
                    class="form-control"
                    value="{{ old('name_en') }}"
                    required>
                @error('name_en') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group full">
                <label>الرابط المختصر (Slug) - اختياري</label>
                <input
                    type="text"
                    name="slug"
                    class="form-control"
                    value="{{ old('slug') }}"
                    placeholder="artist-name">
                @error('slug') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>الدولة بالعربية</label>
                <input
                    type="text"
                    name="country_ar"
                    class="form-control"
                    value="{{ old('country_ar') }}">
                @error('country_ar') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>الدولة بالإنجليزية</label>
                <input
                    type="text"
                    name="country_en"
                    class="form-control"
                    value="{{ old('country_en') }}">
                @error('country_en') <div class="error-text">{{ $message }}</div> @enderror
            </div>

        </div>

        <h4 class="form-section">النبذة التعريفية</h4>

        <div class="form-grid">

            <div class="form-group">
                <label>النبذة بالعربية</label>
                <textarea name="bio_ar" class="form-control">{{ old('bio_ar') }}</textarea>
                @error('bio_ar') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>النبذة بالإنجليزية</label>
                <textarea name="bio_en" class="form-control">{{ old('bio_en') }}</textarea>
                @error('bio_en') <div class="error-text">{{ $message }}</div> @enderror
            </div>

        </div>

        <h4 class="form-section">صور الفنان</h4>

        <div class="form-grid">

            <div class="form-group">
                <label>الصورة الشخصية</label>
                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp"
                    onchange="previewImage(this, 'artistPreview')">
                <img id="artistPreview" class="image-preview" alt="معاينة الصورة">
                @error('image') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>صورة الغلاف</label>
                <input
                    type="file"
                    name="cover_image"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp"
                    onchange="previewImage(this, 'coverPreview')">
                <img id="coverPreview" class="image-preview" alt="معاينة الغلاف">
                @error('cover_image') <div class="error-text">{{ $message }}</div> @enderror
            </div>

        </div>

        <h4 class="form-section">روابط التواصل والموقع</h4>

        <div class="form-grid">

            <div class="form-group">
                <label>Instagram</label>
                <input
                    type="url"
                    name="instagram"
                    class="form-control"
                    value="{{ old('instagram') }}"
                    placeholder="https://instagram.com/...">
                @error('instagram') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Facebook</label>
                <input
                    type="url"
                    name="facebook"
                    class="form-control"
                    value="{{ old('facebook') }}"
                    placeholder="https://facebook.com/...">
                @error('facebook') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>YouTube</label>
                <input
                    type="url"
                    name="youtube"
                    class="form-control"
                    value="{{ old('youtube') }}"
                    placeholder="https://youtube.com/...">
                @error('youtube') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>الموقع الإلكتروني</label>
                <input
                    type="url"
                    name="website"
                    class="form-control"
                    value="{{ old('website') }}"
                    placeholder="https://example.com">
                @error('website') <div class="error-text">{{ $message }}</div> @enderror
            </div>

        </div>

        <h4 class="form-section">إعدادات الفنان</h4>

        <div class="checkbox-group">

            <label class="checkbox-item">
                <input type="checkbox" name="is_active" value="1" checked>
                فنان نشط
            </label>

            <label class="checkbox-item">
                <input type="checkbox" name="is_featured" value="1">
                فنان مميز
            </label>

        </div>

        <button type="submit" class="submit-btn">
            <i class="fas fa-save"></i>
            حفظ الفنان
        </button>

    </form>

</div>

@endsection

@section('scripts')
<script>
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);

        if (input.files && input.files[0]) {
            preview.src = URL.createObjectURL(input.files[0]);
            preview.style.display = 'block';
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    }
</script>
@endsection