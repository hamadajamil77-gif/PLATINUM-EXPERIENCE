@extends('admin.layouts.app')

@section('title', 'إدارة التذاكر الصادرة')
@section('page-title', 'إدارة التذاكر الصادرة')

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
        font-size: 23px;
        font-weight: 900;
        color: #fff;
    }

    .page-header p {
        color: #9992aa;
        font-size: 12px;
        margin-top: 5px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: linear-gradient(145deg, #191329, #110e1c);
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 17px;
        padding: 21px;
        position: relative;
        overflow: hidden;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        width: 85px;
        height: 85px;
        border-radius: 50%;
        background: rgba(168, 121, 255, .07);
        left: -20px;
        bottom: -35px;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(168, 121, 255, .13);
        color: #c5a4ff;
        font-size: 17px;
    }

    .stat-card h3 {
        font-size: 27px;
        font-weight: 900;
    }

    .stat-card p {
        color: #9992aa;
        font-size: 12px;
    }

    .filter-card,
    .table-card {
        background: #151122;
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 17px;
        margin-bottom: 22px;
    }

    .filter-card {
        padding: 20px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: end;
    }

    .form-group label {
        display: block;
        color: #c9c1d8;
        font-size: 12px;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .form-control {
        width: 100%;
        height: 45px;
        padding: 0 13px;
        background: #0e0b17;
        border: 1px solid rgba(255, 255, 255, .09);
        border-radius: 10px;
        color: #fff;
        outline: none;
        font-size: 12px;
    }

    .form-control:focus {
        border-color: #a879ff;
    }

    .form-control option {
        background: #151122;
    }

    .btn {
        height: 45px;
        padding: 0 19px;
        border: none;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-primary {
        color: #160d25;
        background: linear-gradient(135deg, #c5a4ff, #9560e8);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 20px rgba(168, 121, 255, .2);
    }

    .btn-reset {
        background: #252033;
        color: #c9c1d8;
        border: 1px solid rgba(255, 255, 255, .08);
    }

    .table-heading {
        padding: 20px 22px;
        border-bottom: 1px solid rgba(255, 255, 255, .07);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .table-heading h3 {
        font-size: 15px;
        font-weight: 800;
    }

    .table-heading span {
        color: #9992aa;
        font-size: 11px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    thead {
        background: rgba(255, 255, 255, .025);
    }

    th {
        color: #9992aa;
        font-size: 11px;
        font-weight: 700;
        padding: 15px 17px;
        text-align: right;
        white-space: nowrap;
    }

    td {
        padding: 15px 17px;
        border-top: 1px solid rgba(255, 255, 255, .045);
        font-size: 12px;
        color: #e5dff0;
        vertical-align: middle;
    }

    tbody tr {
        transition: .2s;
    }

    tbody tr:hover {
        background: rgba(168, 121, 255, .035);
    }

    .ticket-number {
        color: #c5a4ff;
        font-weight: 800;
        direction: ltr;
        display: inline-block;
    }

    .customer-name {
        font-weight: 700;
        display: block;
    }

    .sub-text {
        display: block;
        color: #898197;
        font-size: 10px;
        margin-top: 4px;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-valid {
        color: #68dfa5;
        background: rgba(42, 201, 130, .11);
    }

    .status-used {
        color: #83bdff;
        background: rgba(75, 145, 255, .12);
    }

    .status-cancelled {
        color: #ff8585;
        background: rgba(255, 80, 80, .11);
    }

    .status-other {
        color: #d3c5ef;
        background: rgba(168, 121, 255, .12);
    }

    .action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: rgba(168, 121, 255, .1);
        color: #c5a4ff;
        border: 1px solid rgba(168, 121, 255, .13);
        transition: .2s;
    }

    .action-btn:hover {
        background: #a879ff;
        color: #160d25;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px;
        color: #9992aa;
    }

    .empty-state i {
        font-size: 38px;
        color: #7657a8;
        margin-bottom: 15px;
    }

    .empty-state h3 {
        color: #fff;
        font-size: 15px;
        margin-bottom: 7px;
    }

    .pagination-wrapper {
        padding: 18px 22px;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: center;
    }

    .pagination-wrapper nav>div:first-child {
        display: none;
    }

    .pagination-wrapper nav>div:last-child {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .pagination-wrapper a,
    .pagination-wrapper span[aria-current="page"] span,
    .pagination-wrapper span[aria-disabled="true"] span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border-radius: 8px;
        background: #211a30;
        color: #c9c1d8;
        font-size: 11px;
        border: 1px solid rgba(255, 255, 255, .06);
    }

    .pagination-wrapper span[aria-current="page"] span {
        background: #a879ff;
        color: #160d25;
    }

    .alert {
        padding: 14px 17px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 12px;
    }

    .alert-error {
        background: rgba(255, 80, 80, .1);
        color: #ff9292;
        border: 1px solid rgba(255, 80, 80, .2);
    }

    @media(max-width:1000px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .filter-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width:600px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .stat-card {
            padding: 15px;
        }

        .stat-card h3 {
            font-size: 22px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .page-header h2 {
            font-size: 19px;
        }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h2>إدارة التذاكر الصادرة</h2>
        <p>متابعة التذاكر وأرقامها وحالات استخدامها وحجوزاتها</p>
    </div>
</div>

@if(session('error'))
<div class="alert alert-error">
    <i class="fa-solid fa-circle-exclamation"></i>
    {{ session('error') }}
</div>
@endif

{{-- الإحصائيات --}}
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fa-solid fa-ticket"></i></div>
        </div>
        <h3>{{ number_format($stats['total']) }}</h3>
        <p>إجمالي التذاكر</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
        </div>
        <h3>{{ number_format($stats['valid']) }}</h3>
        <p>تذاكر صالحة</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fa-solid fa-qrcode"></i></div>
        </div>
        <h3>{{ number_format($stats['used']) }}</h3>
        <p>تذاكر مستخدمة</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon"><i class="fa-solid fa-ban"></i></div>
        </div>
        <h3>{{ number_format($stats['cancelled']) }}</h3>
        <p>تذاكر ملغاة</p>
    </div>

</div>

{{-- البحث والتصفية --}}
<div class="filter-card">

    <form method="GET" action="{{ route('admin.tickets.index') }}">

        <div class="filter-grid">

            <div class="form-group">
                <label>البحث</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    value="{{ request('search') }}"
                    placeholder="رقم التذكرة أو رقم الحجز...">
            </div>

            <div class="form-group">
                <label>حالة التذكرة</label>
                <select name="status" class="form-control">
                    <option value="">كل الحالات</option>
                    <option value="valid" @selected(request('status')==='valid' )>صالحة</option>
                    <option value="used" @selected(request('status')==='used' )>مستخدمة</option>
                    <option value="cancelled" @selected(request('status')==='cancelled' )>ملغاة</option>
                </select>
            </div>

            <div class="form-group">
                <label>الفعالية</label>
                <select name="event_id" class="form-control">
                    <option value="">كل الفعاليات</option>
                    @foreach($events as $event)
                    <option value="{{ $event->id }}"
                        @selected((string) request('event_id')===(string) $event->id)>
                        {{ $event->name_ar }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    بحث
                </button>

                <a href="{{ route('admin.tickets.index') }}" class="btn btn-reset">
                    <i class="fa-solid fa-rotate"></i>
                    إعادة
                </a>
            </div>

        </div>

    </form>

</div>

{{-- جدول التذاكر --}}
<div class="table-card">

    <div class="table-heading">
        <h3><i class="fa-solid fa-list-ul" style="color:#b68cff;margin-left:7px"></i> سجل التذاكر</h3>
        <span>{{ $tickets->total() }} تذكرة</span>
    </div>

    <div class="table-responsive">

        <table>

            <thead>
                <tr>
                    <th>رقم التذكرة</th>
                    <th>العميل</th>
                    <th>الفعالية</th>
                    <th>نوع التذكرة</th>
                    <th>المقعد</th>
                    <th>الحالة</th>
                    <th>تاريخ الإصدار</th>
                    <th>التفاصيل</th>
                </tr>
            </thead>

            <tbody>

                @forelse($tickets as $ticket)

                @php
                $statusLabels = [
                'valid' => 'صالحة',
                'used' => 'مستخدمة',
                'cancelled' => 'ملغاة',
                'expired' => 'منتهية',
                ];

                $statusClass = match($ticket->status) {
                'valid' => 'status-valid',
                'used' => 'status-used',
                'cancelled' => 'status-cancelled',
                default => 'status-other',
                };

                $item = $ticket->bookingItem;
                $booking = $item?->booking;
                @endphp

                <tr>

                    <td>
                        <span class="ticket-number">
                            {{ $ticket->ticket_number }}
                        </span>
                        <span class="sub-text">
                            #{{ $ticket->id }}
                        </span>
                    </td>

                    <td>
                        <span class="customer-name">
                            {{ $booking?->user?->name ?? 'زائر' }}
                        </span>
                        <span class="sub-text">
                            {{ $booking?->user?->email ?? 'حجز بدون حساب' }}
                        </span>
                    </td>

                    <td>
                        {{ $booking?->event?->name_ar ?? '—' }}
                    </td>

                    <td>
                        {{ $item?->ticket_type_name_ar ?? $item?->ticketType?->name_ar ?? '—' }}
                    </td>

                    <td>
                        {{ $item?->seat_label ?? $item?->seat?->label ?? 'غير محدد' }}
                    </td>

                    <td>
                        <span class="status {{ $statusClass }}">
                            <i class="fa-solid fa-circle" style="font-size:6px"></i>
                            {{ $statusLabels[$ticket->status] ?? $ticket->status }}
                        </span>
                    </td>

                    <td>
                        {{ $ticket->issued_at?->format('Y-m-d H:i') ?? '—' }}
                    </td>

                    <td>
                        <a href="{{ route('admin.tickets.show', $ticket) }}"
                            class="action-btn"
                            title="عرض التفاصيل">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="fa-solid fa-ticket"></i>
                            <h3>لا توجد تذاكر حتى الآن</h3>
                            <p>ستظهر هنا التذاكر الصادرة من الحجوزات.</p>
                        </div>
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-wrapper">
        {{ $tickets->links() }}
    </div>

</div>

@endsection