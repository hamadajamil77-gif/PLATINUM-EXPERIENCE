@extends('admin.layouts.app')

@section('title', 'إدارة أنواع التذاكر')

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
        margin: 0;
    }

    .page-header p {
        color: #aaa;
        margin: 7px 0 0;
        font-size: 13px;
    }

    .btn-add {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        color: #fff;
        padding: 11px 20px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-add:hover {
        color: #fff;
        opacity: .9;
    }

    .table-card {
        background: #171421;
        border: 1px solid #30283f;
        border-radius: 13px;
        padding: 20px;
        overflow-x: auto;
    }

    .table {
        color: #fff;
        min-width: 1000px;
        vertical-align: middle;
        margin: 0;
    }

    .table thead th {
        background: #211a30;
        color: #c4a5ff;
        border-color: #382d4b;
        padding: 14px 12px;
        font-size: 13px;
        white-space: nowrap;
    }

    .table tbody td {
        background: #171421;
        border-color: #30283f;
        padding: 13px 12px;
        font-size: 13px;
    }

    .table tbody tr:hover td {
        background: #201a2d;
    }

    .ticket-name {
        font-weight: 700;
        color: #fff;
        margin-bottom: 4px;
    }

    .ticket-code {
        color: #999;
        font-size: 11px;
    }

    .event-name {
        color: #d6c5ff;
        font-weight: 600;
    }

    .price {
        color: #c4a5ff;
        font-weight: 700;
        white-space: nowrap;
    }

    .status {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status.active {
        background: rgba(34, 197, 94, .13);
        color: #4ade80;
    }

    .status.inactive {
        background: rgba(239, 68, 68, .13);
        color: #f87171;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        margin: 2px;
    }

    .edit-btn {
        background: rgba(139, 92, 246, .15);
        color: #c4a5ff;
    }

    .delete-btn {
        background: rgba(239, 68, 68, .13);
        color: #f87171;
    }

    .pagination {
        margin-top: 20px;
    }

    .pagination .page-link {
        background: #211a30;
        border-color: #382d4b;
        color: #c4a5ff;
    }

    .pagination .active .page-link {
        background: #7c3aed;
        border-color: #7c3aed;
        color: #fff;
    }

    .empty-state {
        text-align: center;
        padding: 55px 15px;
        color: #aaa;
    }

    .empty-state i {
        font-size: 45px;
        color: #7652a8;
        margin-bottom: 15px;
    }

    .alert-success {
        background: rgba(34, 197, 94, .12);
        border: 1px solid rgba(34, 197, 94, .3);
        color: #4ade80;
    }

    .pagination p {
        color: #aaa;
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h2>إدارة أنواع التذاكر</h2>
        <p>إضافة وإدارة فئات وأسعار التذاكر الخاصة بالفعاليات</p>
    </div>

    <a href="{{ route('admin.ticket-types.create') }}" class="btn-add">
        <i class="fa-solid fa-plus"></i>
        إضافة نوع تذكرة
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fa-solid fa-circle-check"></i>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="table-card">

    @if($ticketTypes->count())

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>نوع التذكرة</th>
                <th>الفعالية</th>
                <th>السعر</th>
                <th>الكمية</th>
                <th>حد الطلب</th>
                <th>فترة البيع</th>
                <th>الحالة</th>
                <th>الترتيب</th>
                <th>الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($ticketTypes as $ticketType)
            <tr>
                <td>{{ $ticketType->id }}</td>

                <td>
                    <div class="ticket-name">
                        {{ $ticketType->name_ar }}
                    </div>

                    <div class="ticket-code">
                        {{ $ticketType->name_en }}
                        @if($ticketType->code)
                        | {{ $ticketType->code }}
                        @endif
                    </div>
                </td>

                <td>
                    <span class="event-name">
                        {{ $ticketType->event->name_ar ?? 'فعالية محذوفة' }}
                    </span>
                </td>

                <td>
                    <span class="price">
                        {{ number_format($ticketType->price, 2) }}
                        {{ $ticketType->currency }}
                    </span>
                </td>

                <td>{{ number_format($ticketType->quantity) }}</td>

                <td>{{ $ticketType->per_order_limit }}</td>

                <td>
                    <small>
                        @if($ticketType->sales_start_at)
                        من: {{ $ticketType->sales_start_at->format('Y-m-d H:i') }}
                        @else
                        بداية مفتوحة
                        @endif

                        <br>

                        @if($ticketType->sales_end_at)
                        إلى: {{ $ticketType->sales_end_at->format('Y-m-d H:i') }}
                        @else
                        نهاية مفتوحة
                        @endif
                    </small>
                </td>

                <td>
                    @if($ticketType->is_active)
                    <span class="status active">نشط</span>
                    @else
                    <span class="status inactive">غير نشط</span>
                    @endif
                </td>

                <td>{{ $ticketType->sort_order }}</td>

                <td>
                    <a href="{{ route('admin.ticket-types.edit', $ticketType) }}"
                        class="action-btn edit-btn"
                        title="تعديل">
                        <i class="fa-solid fa-pen"></i>
                    </a>

                    <form action="{{ route('admin.ticket-types.destroy', $ticketType) }}"
                        method="POST"
                        style="display:inline-block"
                        onsubmit="return confirm('هل أنت متأكد من حذف نوع التذكرة؟')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="action-btn delete-btn"
                            title="حذف">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $ticketTypes->links() }}
    </div>

    @else

    <div class="empty-state">
        <i class="fa-solid fa-ticket"></i>
        <h4>لا توجد أنواع تذاكر حتى الآن</h4>
        <p>ابدأ بإضافة أول نوع تذكرة لإحدى الفعاليات.</p>
    </div>

    @endif

</div>

@endsection