@extends('admin.layouts.app')

@section('title', 'إنشاء المقاعد تلقائياً')

@section('styles')
<style>
    .bulk-card {
        max-width: 900px;
        background: #171326;
        border: 1px solid #302447;
        border-radius: 16px;
        padding: 25px;
    }

    .page-title {
        color: #fff;
        font-size: 23px;
        margin-bottom: 8px;
    }

    .page-description {
        color: #999;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .info-box {
        background: #211a2d;
        border: 1px solid #403252;
        border-radius: 10px;
        padding: 15px;
        color: #bbb;
        margin-bottom: 25px;
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
    }

    .info-box strong {
        color: #fff;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .form-group {
        margin-bottom: 12px;
    }

    .form-group label {
        display: block;
        color: #ddd;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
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

    .hint {
        color: #888;
        font-size: 11px;
        margin-top: 6px;
    }

    .preview-box {
        background: #211a2d;
        border: 1px solid #403252;
        border-radius: 12px;
        padding: 18px;
        margin-top: 20px;
    }

    .preview-box h4 {
        color: #a78bfa;
        font-size: 15px;
        margin-bottom: 12px;
    }

    .preview-number {
        color: #fff;
        font-size: 25px;
        font-weight: 800;
    }

    .preview-label {
        color: #999;
        font-size: 12px;
    }

    .form-check-custom {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #ddd;
        margin-top: 20px;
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
            gap: 5px;
        }

        .bulk-card {
            padding: 18px;
        }
    }
</style>
@endsection

@section('content')

<div class="bulk-card">

    <h2 class="page-title">
        <i class="fas fa-magic" style="color:#a78bfa;"></i>
        إنشاء المقاعد تلقائياً
    </h2>

    <p class="page-description">
        أنشئ عدداً كبيراً من المقاعد بضغطة واحدة.
    </p>

    <div class="info-box">
        <div>
            المكان:
            <strong>{{ $venue->name_ar }}</strong>
        </div>

        <div>
            القسم:
            <strong>{{ $section->name_ar }}</strong>
        </div>

        <div>
            المقاعد الحالية:
            <strong>{{ $section->seats()->count() }}</strong>
        </div>
    </div>

    <form action="{{ route('admin.venues.sections.seats.bulk-store', [$venue, $section]) }}"
        method="POST"
        id="bulkSeatForm">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>بادئة الصف *</label>

                <input type="text"
                    name="row_prefix"
                    id="row_prefix"
                    class="form-control-custom"
                    value="{{ old('row_prefix', 'A') }}"
                    maxlength="10"
                    required>

                <div class="hint">مثال: A أو VIP أو GOLD</div>

                @error('row_prefix')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>رقم أول صف *</label>

                <input type="number"
                    name="start_row"
                    id="start_row"
                    class="form-control-custom"
                    value="{{ old('start_row', 1) }}"
                    min="1"
                    max="100"
                    required>

                @error('start_row')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>عدد الصفوف *</label>

                <input type="number"
                    name="rows_count"
                    id="rows_count"
                    class="form-control-custom"
                    value="{{ old('rows_count', 10) }}"
                    min="1"
                    max="100"
                    required>

                @error('rows_count')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>عدد المقاعد في كل صف *</label>

                <input type="number"
                    name="seats_per_row"
                    id="seats_per_row"
                    class="form-control-custom"
                    value="{{ old('seats_per_row', 20) }}"
                    min="1"
                    max="200"
                    required>

                @error('seats_per_row')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>رقم أول مقعد في كل صف *</label>

                <input type="number"
                    name="start_seat_number"
                    id="start_seat_number"
                    class="form-control-custom"
                    value="{{ old('start_seat_number', 1) }}"
                    min="1"
                    max="9999"
                    required>

                @error('start_seat_number')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>نوع جميع المقاعد *</label>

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

        </div>

        <div class="preview-box">
            <h4>
                <i class="fas fa-calculator"></i>
                معاينة الإنشاء
            </h4>

            <div class="form-grid">

                <div>
                    <div class="preview-number" id="totalPreview">200</div>
                    <div class="preview-label">إجمالي المقاعد</div>
                </div>

                <div>
                    <div class="preview-number" id="rowPreview">A1 - A10</div>
                    <div class="preview-label">نطاق الصفوف</div>
                </div>

                <div>
                    <div class="preview-number" id="seatPreview">1 - 20</div>
                    <div class="preview-label">أرقام المقاعد بكل صف</div>
                </div>

            </div>

            <div class="hint" style="margin-top:15px;">
                الحد الأقصى للعملية الواحدة هو 5000 مقعد.
                تأكد من النطاق قبل الإنشاء.
            </div>
        </div>

        <label class="form-check-custom">
            <input type="checkbox"
                name="is_active"
                value="1"
                {{ old('is_active', '1') ? 'checked' : '' }}>

            جعل جميع المقاعد نشطة
        </label>

        <div class="form-actions">

            <button type="submit" class="btn-save">
                <i class="fas fa-magic"></i>
                إنشاء المقاعد الآن
            </button>

            <a href="{{ route('admin.venues.sections.seats.index', [$venue, $section]) }}"
                class="btn-back">
                رجوع للمقاعد
            </a>

        </div>

    </form>

</div>

@endsection

@section('scripts')
<script>
    const prefixInput = document.getElementById('row_prefix');
    const startRowInput = document.getElementById('start_row');
    const rowsInput = document.getElementById('rows_count');
    const seatsInput = document.getElementById('seats_per_row');
    const startSeatInput = document.getElementById('start_seat_number');

    function updatePreview() {
        const prefix = (prefixInput.value || 'A').toUpperCase();
        const startRow = Number(startRowInput.value) || 1;
        const rows = Number(rowsInput.value) || 0;
        const seats = Number(seatsInput.value) || 0;
        const startSeat = Number(startSeatInput.value) || 1;

        const total = rows * seats;

        document.getElementById('totalPreview').textContent =
            total.toLocaleString('en-US');

        document.getElementById('rowPreview').textContent =
            rows > 0 ?
            `${prefix}${startRow} - ${prefix}${startRow + rows - 1}` :
            '—';

        document.getElementById('seatPreview').textContent =
            seats > 0 ?
            `${startSeat} - ${startSeat + seats - 1}` :
            '—';

        document.getElementById('totalPreview').style.color =
            total > 5000 ? '#fca5a5' : '#fff';
    }

    [
        prefixInput,
        startRowInput,
        rowsInput,
        seatsInput,
        startSeatInput
    ].forEach(input => {
        input.addEventListener('input', updatePreview);
    });

    document.getElementById('bulkSeatForm').addEventListener('submit', function(event) {
        const rows = Number(rowsInput.value);
        const seats = Number(seatsInput.value);
        const total = rows * seats;

        if (total > 5000) {
            event.preventDefault();
            alert('الحد الأقصى لإنشاء 5000 مقعد في العملية الواحدة.');
            return;
        }

        if (!confirm(`سيتم إنشاء ${total} مقعد. هل أنت متأكد من المتابعة؟`)) {
            event.preventDefault();
        }
    });

    updatePreview();
</script>
@endsection