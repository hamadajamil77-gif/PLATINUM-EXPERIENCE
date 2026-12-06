@extends('admin.layouts.app')

@section('title', 'إضافة مقعد جديد')

@section('styles')
<style>
    .form-card {
        background: #171326;
        border: 1px solid #302447;
        border-radius: 16px;
        padding: 25px;
        max-width: 850px;
    }

    .page-title {
        color: #fff;
        font-size: 23px;
        margin-bottom: 8px;
    }

    .page-description {
        color: #999;
        margin-bottom: 25px;
        font-size: 13px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        color: #ddd;
        margin-bottom: 9px;
        font-size: 13px;
        font-weight: 600;
    }

    .form-control-custom {
        width: 100%;
        background: #211a2d;
        border: 1px solid #403252;
        color: #fff;
        border-radius: 9px;
        padding: 12px 14px;
        outline: none;
    }

    .form-control-custom:focus {
        border-color: #a78bfa;
        box-shadow: 0 0 0 2px rgba(139, 92, 246, .15);
    }

    .form-control-custom option {
        background: #211a2d;
    }

    .form-check-custom {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #ddd;
        margin-top: 10px;
    }

    .form-check-custom input {
        width: 17px;
        height: 17px;
        accent-color: #8b5cf6;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .btn-save {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: #fff;
        border: 0;
        border-radius: 9px;
        padding: 12px 23px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-back {
        background: #292139;
        color: #ddd;
        text-decoration: none;
        border-radius: 9px;
        padding: 12px 20px;
    }

    .error-message {
        color: #fca5a5;
        font-size: 12px;
        margin-top: 6px;
    }

    @media(max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-card {
            padding: 18px;
        }
    }
</style>
@endsection

@section('content')

<div class="form-card">

    <h2 class="page-title">إضافة مقعد جديد</h2>

    <p class="page-description">
        المكان: {{ $venue->name_ar }}
        —
        القسم: {{ $section->name_ar }}
    </p>

    <form action="{{ route('admin.venues.sections.seats.store', [$venue, $section]) }}"
        method="POST">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>اسم الصف *</label>

                <input type="text"
                    name="row_label"
                    class="form-control-custom"
                    value="{{ old('row_label') }}"
                    placeholder="مثال: A"
                    required>

                @error('row_label')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>رقم المقعد *</label>

                <input type="text"
                    name="seat_number"
                    class="form-control-custom"
                    value="{{ old('seat_number') }}"
                    placeholder="مثال: 01"
                    required>

                @error('seat_number')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>رمز المقعد</label>

                <input type="text"
                    name="seat_code"
                    class="form-control-custom"
                    value="{{ old('seat_code') }}"
                    placeholder="مثال: A-01">

                @error('seat_code')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>نوع المقعد *</label>

                <select name="seat_type"
                    class="form-control-custom"
                    required>

                    <option value="standard" {{ old('seat_type', 'standard') == 'standard' ? 'selected' : '' }}>
                        عادي
                    </option>

                    <option value="vip" {{ old('seat_type') == 'vip' ? 'selected' : '' }}>
                        VIP
                    </option>

                    <option value="vvip" {{ old('seat_type') == 'vvip' ? 'selected' : '' }}>
                        VVIP
                    </option>

                    <option value="accessible" {{ old('seat_type') == 'accessible' ? 'selected' : '' }}>
                        مهيأ لذوي الإعاقة
                    </option>

                </select>

                @error('seat_type')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>الموقع الأفقي X</label>

                <input type="number"
                    step="0.01"
                    min="0"
                    name="position_x"
                    class="form-control-custom"
                    value="{{ old('position_x') }}"
                    placeholder="مثال: 120">

                @error('position_x')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>الموقع العمودي Y</label>

                <input type="number"
                    step="0.01"
                    min="0"
                    name="position_y"
                    class="form-control-custom"
                    value="{{ old('position_y') }}"
                    placeholder="مثال: 80">

                @error('position_y')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <label class="form-check-custom">
            <input type="checkbox"
                name="is_active"
                value="1"
                {{ old('is_active', '1') ? 'checked' : '' }}>

            المقعد نشط ومتاح للاستخدام
        </label>

        <div class="form-actions">

            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i>
                حفظ المقعد
            </button>

            <a href="{{ route('admin.venues.sections.seats.index', [$venue, $section]) }}"
                class="btn-back">
                رجوع للمقاعد
            </a>

        </div>

    </form>

</div>

@endsection