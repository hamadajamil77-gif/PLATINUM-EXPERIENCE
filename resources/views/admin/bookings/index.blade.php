@extends('admin.layouts.app')

@section('title', 'إدارة الحجوزات')

@section('styles')
<style>
    .bookings-page {
        direction: rtl;
        color: #fff;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h2 {
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #999;
        margin: 0;
        font-size: 13px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: linear-gradient(145deg, #191523, #111018);
        border: 1px solid rgba(170, 120, 255, .13);
        border-radius: 15px;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        width: 85px;
        height: 85px;
        background: rgba(151, 91, 255, .09);
        border-radius: 50%;
        left: -20px;
        bottom: -35px;
    }

    .stat-label {
        color: #aaa;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .stat-value {
        font-size: 27px;
        font-weight: 800;
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: rgba(160, 100, 255, .15);
        color: #bd91ff;
        margin-bottom: 15px;
        font-size: 17px;
    }

    .filter-card,
    .table-card {
        background: #15131c;
        border: 1px solid #292333;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 22px;
    }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: end;
    }

    .form-label {
        color: #bbb;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        background: #0e0c14 !important;
        border: 1px solid #352c43 !important;
        color: #fff !important;
        border-radius: 9px;
        min-height: 43px;
        font-size: 13px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #9b65ee !important;
        box-shadow: 0 0 0 3px rgba(155, 101, 238, .12) !important;
    }

    .form-control::placeholder {
        color: #777;
    }

    .btn-filter {
        background: linear-gradient(135deg, #9658ed, #7136c6);
        color: #fff;
        border: 0;
        border-radius: 9px;
        min-height: 43px;
        padding: 0 20px;
        font-weight: 700;
        font-size: 13px;
    }

    .btn-reset {
        background: #292432;
        color: #ddd;
        border-radius: 9px;
        padding: 11px 15px;
        text-decoration: none;
        font-size: 13px;
        display: inline-block;
        margin-right: 6px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .bookings-table {
        width: 100%;
        min-width: 850px;
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    .bookings-table th {
        color: #999;
        font-size: 12px;
        font-weight: 600;
        padding: 12px;
        border-bottom: 1px solid #302a3a;
        white-space: nowrap;
    }

    .bookings-table td {
        padding: 15px 12px;
        background: #1c1925;
        font-size: 13px;
        vertical-align: middle;
    }

    .bookings-table td:first-child {
        border-radius: 0 9px 9px 0;
    }

    .bookings-table td:last-child {
        border-radius: 9px 0 0 9px;
    }

    .booking-number {
        color: #c59aff;
        font-weight: 800;
        direction: ltr;
        display: inline-block;
    }

    .customer-name {
        font-weight: 700;
        color: #fff;
    }

    .sub-text {
        display: block;
        color: #888;
        font-size: 11px;
        margin-top: 5px;
    }

    .event-name {
        max-width: 190px;
        color: #ddd;
    }

    .amount {
        font-weight: 800;
        color: #d5b3ff;
        white-space: nowrap;
    }

    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: rgba(255, 184, 77, .12);
        color: #ffbf65;
    }

    .status-confirmed {
        background: rgba(58, 203, 137, .12);
        color: #55dda0;
    }

    .status-cancelled,
    .status-failed {
        background: rgba(255, 90, 105, .12);
        color: #ff7887;
    }

    .status-expired {
        background: rgba(150, 150, 150, .12);
        color: #bbb;
    }

    .status-default {
        background: rgba(155, 101, 238, .12);
        color: #bd91ff;
    }

    .btn-details {
        background: rgba(155, 101, 238, .14);
        color: #c49aff;
        border: 1px solid rgba(155, 101, 238, .2);
        border-radius: 8px;
        padding: 8px 12px;
        text-decoration: none;
        font-size: 12px;
        white-space: nowrap;
    }

    .btn-details:hover {
        background: #8e52e2;
        color: #fff;
    }

    .empty-state {
        text-align: center;
        padding: 55px 15px !important;
        color: #999;
    }

    .empty-state i {
        font-size: 38px;
        color: #8250c5;
        margin-bottom: 15px;
    }

    .empty-state h4 {
        color: #ddd;
        font-size: 17px;
    }

    .pagination {
        justify-content: center;
        margin-top: 20px;
    }

    .pagination .page-link {
        background: #211d2b;
        border-color: #393044;
        color: #c9a8f5;
    }

    .pagination .active .page-link {
        background: #854bd3;
        border-color: #854bd3;
        color: #fff;
    }

    .alert {
        border-radius: 10px;
        font-size: 13px;
    }

    @media (max-width: 1000px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .filter-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 600px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .stat-card {
            padding: 14px;
        }

        .stat-value {
            font-size: 22px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .filter-card,
        .table-card {
            padding: 14px;
        }
    }
</style>
@endsection

@section('content')
<div class="bookings-page">

    <div class="page-header">
        <div>
            <h2><i class="fa-solid fa-ticket" style="color:#b17aff"></i> إدارة الحجوزات</h2>
            <p>متابعة جميع حجوزات وتذاكر الفعاليات من لوحة التحكم</p>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    {{-- الإحصائيات --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-ticket"></i></div>
            <div class="stat-label">إجمالي الحجوزات</div>
            <div class="stat-value">{{ number_format($stats['total']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
            <div class="stat-label">حجوزات قيد الانتظار</div>
            <div class="stat-value">{{ number_format($stats['pending']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div class="stat-label">حجوزات مؤكدة</div>
            <div class="stat-value">{{ number_format($stats['confirmed']) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-circle-xmark"></i></div>
            <div class="stat-label">حجوزات ملغاة</div>
            <div class="stat-value">{{ number_format($stats['cancelled']) }}</div>
        </div>

    </div>

    {{-- البحث والتصفية --}}
    <div class="filter-card">
        <div class="section-title">
            <i class="fa-solid fa-filter" style="color:#b17aff"></i>
            البحث والتصفية
        </div>

        <form action="{{ route('admin.bookings.index') }}" method="GET">
            <div class="filter-grid">

                <div>
                    <label class="form-label">بحث عن حجز أو عميل</label>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="رقم الحجز، اسم العميل، البريد..."
                        value="{{ request('search') }}">
                </div>

                <div>
                    <label class="form-label">حالة الحجز</label>
                    <select name="status" class="form-select">
                        <option value="">جميع الحالات</option>
                        <option value="pending" @selected(request('status')=='pending' )>قيد الانتظار</option>
                        <option value="confirmed" @selected(request('status')=='confirmed' )>مؤكد</option>
                        <option value="cancelled" @selected(request('status')=='cancelled' )>ملغي</option>
                        <option value="failed" @selected(request('status')=='failed' )>فاشل</option>
                        <option value="expired" @selected(request('status')=='expired' )>منتهي</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">الفعالية</label>
                    <select name="event_id" class="form-select">
                        <option value="">جميع الفعاليات</option>
                        @foreach($events as $event)
                        <option
                            value="{{ $event->id }}"
                            @selected(request('event_id')==$event->id)
                            >
                            {{ $event->name_ar }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn-filter">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        بحث
                    </button>

                    <a href="{{ route('admin.bookings.index') }}" class="btn-reset">
                        <i class="fa-solid fa-rotate"></i>
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- جدول الحجوزات --}}
    <div class="table-card">

        <div class="section-title">
            <i class="fa-solid fa-list" style="color:#b17aff"></i>
            قائمة الحجوزات
            <span style="color:#888;font-size:12px;font-weight:400">
                ({{ $bookings->total() }} حجز)
            </span>
        </div>

        <div class="table-responsive">
            <table class="bookings-table">
                <thead>
                    <tr>
                        <th>رقم الحجز</th>
                        <th>العميل</th>
                        <th>الفعالية</th>
                        <th>عدد التذاكر</th>
                        <th>الإجمالي</th>
                        <th>الحالة</th>
                        <th>تاريخ الحجز</th>
                        <th>التفاصيل</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bookings as $booking)
                    @php
                    $statusLabels = [
                    'pending' => 'قيد الانتظار',
                    'confirmed' => 'مؤكد',
                    'cancelled' => 'ملغي',
                    'failed' => 'فاشل',
                    'expired' => 'منتهي',
                    ];

                    $statusClass = [
                    'pending' => 'status-pending',
                    'confirmed' => 'status-confirmed',
                    'cancelled' => 'status-cancelled',
                    'failed' => 'status-failed',
                    'expired' => 'status-expired',
                    ];
                    @endphp

                    <tr>
                        <td>
                            <span class="booking-number">
                                {{ $booking->booking_number }}
                            </span>
                        </td>

                        <td>
                            <span class="customer-name">
                                {{ $booking->user?->name ?? 'زائر' }}
                            </span>

                            @if($booking->user?->email)
                            <span class="sub-text">
                                {{ $booking->user->email }}
                            </span>
                            @endif
                        </td>

                        <td>
                            <span class="event-name">
                                {{ $booking->event?->name_ar ?? 'فعالية محذوفة' }}
                            </span>
                        </td>

                        <td>{{ $booking->items_count }}</td>

                        <td>
                            <span class="amount">
                                {{ number_format((float) $booking->total, 2) }}
                                {{ $booking->currency }}
                            </span>
                        </td>

                        <td>
                            <span class="status {{ $statusClass[$booking->status] ?? 'status-default' }}">
                                {{ $statusLabels[$booking->status] ?? $booking->status }}
                            </span>
                        </td>

                        <td>
                            {{ $booking->created_at?->format('Y/m/d') }}
                            <span class="sub-text">
                                {{ $booking->created_at?->format('h:i A') }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.bookings.show', $booking) }}"
                                class="btn-details">
                                <i class="fa-solid fa-eye"></i>
                                التفاصيل
                            </a>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            <i class="fa-solid fa-ticket"></i>
                            <h4>لا توجد حجوزات حتى الآن</h4>
                            <p>ستظهر الحجوزات هنا بمجرد تسجيلها في النظام.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $bookings->links() }}

    </div>

</div>
@endsection