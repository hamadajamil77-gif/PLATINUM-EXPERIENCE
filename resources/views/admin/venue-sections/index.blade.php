@extends('admin.layouts.app')

@section('title', 'أقسام المسرح')

@section('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .page-header h2 {
        color: #fff;
        font-size: 23px;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #aaa;
        margin: 0;
        font-size: 13px;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: #fff;
        border: 0;
        border-radius: 10px;
        padding: 11px 18px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-primary-custom:hover {
        color: #fff;
        opacity: .9;
    }

    .venue-info {
        background: #171326;
        border: 1px solid #302447;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 22px;
        color: #ddd;
    }

    .venue-info strong {
        color: #fff;
    }

    .table-card {
        background: #171326;
        border: 1px solid #302447;
        border-radius: 15px;
        padding: 20px;
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        color: #ddd;
        min-width: 650px;
    }

    .custom-table th {
        color: #a78bfa;
        font-size: 13px;
        font-weight: 600;
        padding: 15px 12px;
        border-bottom: 1px solid #302447;
        text-align: right;
    }

    .custom-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #292139;
        font-size: 13px;
        vertical-align: middle;
    }

    .section-color {
        display: inline-block;
        width: 13px;
        height: 13px;
        border-radius: 4px;
        margin-left: 7px;
        vertical-align: middle;
        border: 1px solid #ffffff44;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
    }

    .status.active {
        background: #14532d;
        color: #86efac;
    }

    .status.inactive {
        background: #4c1d1d;
        color: #fca5a5;
    }

    .action-btn {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
        border: 0;
        cursor: pointer;
    }

    .edit-btn {
        background: #312e81;
        color: #c4b5fd;
    }

    .delete-btn {
        background: #7f1d1d;
        color: #fecaca;
    }

    .empty-state {
        text-align: center;
        padding: 55px 15px;
        color: #999;
    }

    .empty-state i {
        font-size: 40px;
        color: #8b5cf6;
        margin-bottom: 15px;
    }

    .alert-custom {
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
    }

    .alert-success-custom {
        background: #14532d;
        color: #bbf7d0;
    }

    .alert-error-custom {
        background: #7f1d1d;
        color: #fecaca;
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h2>أقسام المسرح</h2>
        <p>إدارة مناطق وفئات المقاعد داخل المكان</p>
    </div>

    <a href="{{ route('admin.venues.sections.create', $venue) }}"
        class="btn-primary-custom">
        <i class="fas fa-plus"></i>
        إضافة قسم جديد
    </a>
</div>

@if(session('success'))
<div class="alert-custom alert-success-custom">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert-custom alert-error-custom">
    {{ session('error') }}
</div>
@endif

<div class="venue-info">
    <i class="fas fa-landmark" style="color:#a78bfa"></i>
    المكان:
    <strong>{{ $venue->name_ar }}</strong>
    <span style="color:#777; margin:0 8px;">|</span>
    المدينة:
    <strong>{{ $venue->city->name_ar ?? 'غير محددة' }}</strong>
</div>

<div class="table-card">

    @if($sections->count())

    <table class="custom-table">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم القسم</th>
                <th>الرمز</th>
                <th>السعة</th>
                <th>عدد المقاعد</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($sections as $section)
            <tr>
                <td>{{ $section->id }}</td>

                <td>
                    @if($section->color)
                    <span class="section-color"
                        style="background:{{ $section->color }}"></span>
                    @endif

                    <strong>{{ $section->name_ar }}</strong>
                    <div style="color:#888;font-size:11px;margin-top:4px;">
                        {{ $section->name_en }}
                    </div>
                </td>

                <td>{{ $section->code ?? '—' }}</td>

                <td>{{ number_format($section->capacity) }}</td>

                <td>{{ number_format($section->seats_count) }}</td>

                <td>
                    @if($section->is_active)
                    <span class="status active">نشط</span>
                    @else
                    <span class="status inactive">غير نشط</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('admin.venues.sections.edit', [$venue, $section]) }}"
                        class="action-btn edit-btn">
                        <i class="fas fa-edit"></i>
                        تعديل
                    </a>

                    <form action="{{ route('admin.venues.sections.destroy', [$venue, $section]) }}"
                        method="POST"
                        style="display:inline;"
                        onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="action-btn delete-btn">
                            <i class="fas fa-trash"></i>
                            حذف
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $sections->links() }}
    </div>

    @else

    <div class="empty-state">
        <i class="fas fa-layer-group"></i>
        <h3 style="color:#fff;font-size:18px;">لا توجد أقسام حتى الآن</h3>
        <p>ابدأ بإضافة أقسام المسرح مثل VVIP وVIP وGold وSilver.</p>
    </div>

    @endif

</div>

@endsection