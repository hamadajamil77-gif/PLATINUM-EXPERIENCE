@extends('admin.layouts.app')

@section('title', 'إضافة قسم جديد')

@section('styles')
<style>
    .form-card {
        background: #171326;
        border: 1px solid #302447;
        border-radius: 16px;
        padding: 25px;
        max-width: 900px;
    }

    .page-heading {
        margin-bottom: 22px;
    }

    .page-heading h2 {
        color: #fff;
        font-size: 23px;
        margin-bottom: 7px;
    }

    .page-heading p {
        color: #999;
        font-size: 13px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #ddd;
        font-size: 13px;
        margin-bottom: 9px;
    }

    .form-control-custom {
        width: 100%;
        background: #0e0b18;
        color: #fff;
        border: 1px solid #382b50;
        border-radius: 9px;
        padding: 12px 14px;
        outline: none;
    }

    .form-control-custom:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 2px #8b5cf633;
    }

    .form-control-custom::placeholder {
        color: #777;
    }

    textarea.form-control-custom {
        min-height: 90px;
        resize: vertical;
    }

    .color-row {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    input[type="color"] {
        width: 55px;
        height: 43px;
        padding: 3px;
        background: #0e0b18;
        border: 1px solid #382b50;
        border-radius: 9px;
        cursor: pointer;
    }

    .checkbox-line {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #ddd;
        font-size: 13px;
        margin-top: 8px;
    }

    .checkbox-line input {
        accent-color: #8b5cf6;
        width: 17px;
        height: 17px;
    }

    .error-text {
        color: #fca5a5;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #302447;
    }

    .btn-save {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: #fff;
        border: 0;
        border-radius: 9px;
        padding: 12px 22px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-cancel {
        background: #292139;
        color: #ddd;
        border-radius: 9px;
        padding: 12px 22px;
        text-decoration: none;
    }

    @media(max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 18px;
        }
    }
</style>
@endsection

@section('content')

<div class="page-heading">
    <h2>إضافة قسم جديد</h2>
    <p>
        إضافة منطقة أو فئة مقاعد إلى:
        <strong style="color:#c4b5fd">{{ $venue->name_ar }}</strong>
    </p>
</div>

<div class="form-card">

    <form action="{{ route('admin.venues.sections.store', $venue) }}"
        method="POST">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>اسم القسم بالعربية *</label>
                <input type="text"
                    name="name_ar"
                    class="form-control-custom"
                    value="{{ old('name_ar') }}"
                    placeholder="مثال: بلاتينيوم"
                    required>

                @error('name_ar')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>اسم القسم بالإنجليزية *</label>
                <input type="text"
                    name="name_en"
                    class="form-control-custom"
                    value="{{ old('name_en') }}"
                    placeholder="Example: Platinum"
                    dir="ltr"
                    required>

                @error('name_en')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>رمز القسم</label>
                <input type="text"
                    name="code"
                    class="form-control-custom"
                    value="{{ old('code') }}"
                    placeholder="مثال: PLAT">

                @error('code')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>السعة الاستيعابية *</label>
                <input type="number"
                    name="capacity"
                    class="form-control-custom"
                    value="{{ old('capacity', 0) }}"
                    min="0"
                    required>

                @error('capacity')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>ترتيب ظهور القسم</label>
                <input type="number"
                    name="sort_order"
                    class="form-control-custom"
                    value="{{ old('sort_order', 0) }}"
                    min="0">

                @error('sort_order')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>لون القسم</label>

                <div class="color-row">
                    <input type="color"
                        name="color"
                        value="{{ old('color', '#8b5cf6') }}"
                        id="sectionColor">

                    <span id="colorValue" style="color:#aaa;font-size:12px;">
                        {{ old('color', '#8b5cf6') }}
                    </span>
                </div>

                @error('color')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group full">
                <label class="checkbox-line">
                    <input type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', '1') == '1' ? 'checked' : '' }}>

                    تفعيل القسم وإظهاره في النظام
                </label>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i>
                حفظ القسم
            </button>

            <a href="{{ route('admin.venues.sections.index', $venue) }}"
                class="btn-cancel">
                إلغاء
            </a>
        </div>

    </form>

</div>

@endsection

@section('scripts')
<script>
    const colorInput = document.getElementById('sectionColor');
    const colorValue = document.getElementById('colorValue');

    colorInput.addEventListener('input', function() {
        colorValue.textContent = this.value;
    });
</script>
@endsection