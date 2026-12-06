@extends('admin.layouts.app')

@section('title', 'إدارة المقاعد')

@section('styles')
<style>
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
        font-size: 23px;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #aaa;
        font-size: 13px;
        margin: 0;
    }

    .header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: #fff;
        padding: 11px 17px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: .2s;
    }

    .btn-primary-custom:hover {
        color: #fff;
        transform: translateY(-2px);
    }

    .btn-bulk {
        background: linear-gradient(135deg, #0e7490, #0891b2);
    }

    .info-card,
    .table-card {
        background: #171326;
        border: 1px solid #302447;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 20px;
    }

    .info-card {
        color: #bbb;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .info-card strong {
        color: #fff;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .custom-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        color: #ddd;
    }

    .custom-table th {
        color: #a78bfa;
        background: #211a2d;
        padding: 14px 12px;
        text-align: right;
        font-size: 13px;
        white-space: nowrap;
    }

    .custom-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #302447;
        font-size: 13px;
    }

    .seat-code {
        color: #fff;
        font-weight: 800;
        background: #292139;
        padding: 7px 11px;
        border-radius: 7px;
        display: inline-block;
    }

    .type-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .type-standard {
        background: #292139;
        color: #ddd;
    }

    .type-vip {
        background: #713f12;
        color: #fcd34d;
    }

    .type-vvip {
        background: #581c87;
        color: #e9d5ff;
    }

    .type-accessible {
        background: #164e63;
        color: #a5f3fc;
    }

    .status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
    }

    .status.active {
        background: #14532d;
        color: #86efac;
    }

    .status.inactive {
        background: #7f1d1d;
        color: #fecaca;
    }

    .action-btn {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 12px;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        margin: 2px;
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
        padding: 45px 15px;
        color: #999;
    }

    .empty-state i {
        font-size: 38px;
        color: #8b5cf6;
        margin-bottom: 12px;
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

    @media(max-width: 600px) {
        .header-actions {
            width: 100%;
        }

        .header-actions a {
            flex: 1;
            justify-content: center;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')

<div class="page-header">

    <div>
        <h2>إدارة المقاعد</h2>
        <p>إدارة وترتيب المقاعد داخل أقسام المسرح.</p>
    </div>

    <div class="header-actions">

        <a href="{{ route('admin.venues.sections.seats.bulk-create', [$venue, $section]) }}"
            class="btn-primary-custom btn-bulk">
            <i class="fas fa-magic"></i>
            إنشاء المقاعد تلقائياً
        </a>

        <a href="{{ route('admin.venues.sections.seats.create', [$venue, $section]) }}"
            class="btn-primary-custom">
            <i class="fas fa-plus"></i>
            إضافة مقعد
        </a>

    </div>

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

<div class="info-card">

    <div>
        المكان:
        <strong>{{ $venue->name_ar }}</strong>
    </div>

    <div>
        القسم:
        <strong>{{ $section->name_ar }}</strong>
    </div>

    <div>
        عدد المقاعد:
        <strong>{{ $section->seats()->count() }}</strong>
    </div>

</div>

<div class="table-card">

    <div class="table-wrap">

        @if($seats->count())

        <table class="custom-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>الصف</th>
                    <th>رقم المقعد</th>
                    <th>رمز المقعد</th>
                    <th>النوع</th>
                    <th>الموقع X</th>
                    <th>الموقع Y</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody>

                @foreach($seats as $seat)

                <tr>

                    <td>{{ $seat->id }}</td>

                    <td>{{ $seat->row_label }}</td>

                    <td>
                        <span class="seat-code">
                            {{ $seat->seat_number }}
                        </span>
                    </td>

                    <td>{{ $seat->seat_code ?? '—' }}</td>

                    <td>
                        @php
                        $types = [
                        'standard' => ['عادي', 'type-standard'],
                        'vip' => ['VIP', 'type-vip'],
                        'vvip' => ['VVIP', 'type-vvip'],
                        'accessible' => ['مهيأ لذوي الإعاقة', 'type-accessible'],
                        ];

                        $type = $types[$seat->seat_type] ?? ['غير محدد', 'type-standard'];
                        @endphp

                        <span class="type-badge {{ $type[1] }}">
                            {{ $type[0] }}
                        </span>
                    </td>

                    <td>{{ $seat->position_x ?? '—' }}</td>

                    <td>{{ $seat->position_y ?? '—' }}</td>

                    <td>
                        @if($seat->is_active)
                        <span class="status active">نشط</span>
                        @else
                        <span class="status inactive">غير نشط</span>
                        @endif
                    </td>

                    <td>

                        <a href="{{ route('admin.venues.sections.seats.edit', [$venue, $section, $seat]) }}"
                            class="action-btn edit-btn">
                            <i class="fas fa-edit"></i>
                            تعديل
                        </a>

                        <form action="{{ route('admin.venues.sections.seats.destroy', [$venue, $section, $seat]) }}"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('هل تريد حذف هذا المقعد؟')">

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
            {{ $seats->links() }}
        </div>

        @else

        <div class="empty-state">
            <i class="fas fa-chair"></i>
            <h3 style="color:#fff;">لا توجد مقاعد حتى الآن</h3>
            <p>ابدأ بإضافة المقاعد لهذا القسم.</p>
        </div>

        @endif

    </div>

</div>

@endsection