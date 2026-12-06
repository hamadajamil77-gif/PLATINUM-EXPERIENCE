@extends('admin.layouts.app')

@section('title', 'إدارة المدفوعات')

@section('styles')
<style>
    .payments-page {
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
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: linear-gradient(145deg, #191522, #111019);
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 15px;
        padding: 19px;
        position: relative;
        overflow: hidden;
    }

    .stat-card::after {
        content: "";
        position: absolute;
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: var(--glow);
        filter: blur(35px);
        left: -15px;
        top: -20px;
        opacity: .35;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 17px;
    }

    .stat-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        background: var(--icon-bg);
        color: var(--icon-color);
        font-size: 16px;
    }

    .stat-label {
        color: #aaa;
        font-size: 12px;
    }

    .stat-value {
        font-size: 25px;
        font-weight: 800;
        direction: ltr;
        text-align: right;
    }

    .stat-card.purple {
        --glow: #9b5cff;
        --icon-bg: rgba(155, 92, 255, .15);
        --icon-color: #b78aff;
    }

    .stat-card.green {
        --glow: #20d69a;
        --icon-bg: rgba(32, 214, 154, .13);
        --icon-color: #20d69a;
    }

    .stat-card.orange {
        --glow: #ffad42;
        --icon-bg: rgba(255, 173, 66, .13);
        --icon-color: #ffad42;
    }

    .stat-card.red {
        --glow: #ff5c70;
        --icon-bg: rgba(255, 92, 112, .13);
        --icon-color: #ff7181;
    }

    .stat-card.blue {
        --glow: #52a8ff;
        --icon-bg: rgba(82, 168, 255, .13);
        --icon-color: #52a8ff;
    }

    .filter-card,
    .table-card {
        background: #15121d;
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 16px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .filter-header,
    .table-header {
        padding: 18px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, .07);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-header h4,
    .table-header h4 {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .filter-body {
        padding: 20px;
    }

    .filters-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: end;
    }

    .form-label {
        display: block;
        color: #bbb;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        width: 100%;
        min-height: 43px;
        background: #0e0c14 !important;
        border: 1px solid #302a3d !important;
        color: #fff !important;
        border-radius: 9px;
        padding: 9px 12px;
        outline: none;
        font-size: 13px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #9b5cff !important;
        box-shadow: 0 0 0 3px rgba(155, 92, 255, .12) !important;
    }

    .form-select option {
        background: #15121d;
        color: #fff;
    }

    .btn-filter {
        min-height: 43px;
        border: 0;
        border-radius: 9px;
        padding: 0 20px;
        background: linear-gradient(135deg, #a45cff, #7137c9);
        color: #fff;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 43px;
        padding: 0 15px;
        border: 1px solid #383044;
        border-radius: 9px;
        color: #ccc;
        text-decoration: none;
        font-size: 13px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .payments-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .payments-table th {
        background: #1b1725;
        color: #aaa;
        font-size: 11px;
        font-weight: 700;
        padding: 15px 14px;
        text-align: right;
        white-space: nowrap;
    }

    .payments-table td {
        padding: 15px 14px;
        border-bottom: 1px solid rgba(255, 255, 255, .055);
        font-size: 12px;
        color: #ddd;
        vertical-align: middle;
    }

    .payments-table tbody tr:hover {
        background: rgba(155, 92, 255, .045);
    }

    .payment-number {
        color: #c49aff;
        font-weight: 700;
        direction: ltr;
        display: inline-block;
    }

    .customer-name {
        font-weight: 700;
        color: #fff;
        margin-bottom: 4px;
    }

    .sub-text {
        color: #888;
        font-size: 11px;
    }

    .amount {
        font-weight: 800;
        color: #fff;
        direction: ltr;
        display: inline-block;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status.paid {
        background: rgba(32, 214, 154, .12);
        color: #35dba5;
    }

    .status.pending {
        background: rgba(255, 173, 66, .12);
        color: #ffb653;
    }

    .status.failed {
        background: rgba(255, 92, 112, .12);
        color: #ff7181;
    }

    .status.cancelled {
        background: rgba(160, 160, 160, .12);
        color: #aaa;
    }

    .status.refunded {
        background: rgba(82, 168, 255, .12);
        color: #65b2ff;
    }

    .btn-show {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 33px;
        height: 33px;
        border-radius: 8px;
        color: #c49aff;
        background: rgba(155, 92, 255, .12);
        text-decoration: none;
        transition: .2s;
    }

    .btn-show:hover {
        background: #8c4be5;
        color: #fff;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px;
        color: #888;
    }

    .empty-state i {
        font-size: 42px;
        color: #7045a6;
        margin-bottom: 15px;
    }

    .empty-state h5 {
        color: #fff;
        font-size: 16px;
        margin-bottom: 7px;
    }

    .pagination-wrapper {
        padding: 18px 20px;
    }

    .pagination {
        justify-content: center;
        margin: 0;
    }

    .pagination .page-link {
        background: #1d1827;
        border-color: #332a42;
        color: #ddd;
    }

    .pagination .page-item.active .page-link {
        background: #8b4be0;
        border-color: #8b4be0;
        color: #fff;
    }

    @media(max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media(max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .filters-grid {
            grid-template-columns: 1fr;
        }

        .page-header h2 {
            font-size: 21px;
        }
    }

    @media(max-width: 420px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="payments-page">

    <div class="page-header">
        <div>
            <h2>إدارة المدفوعات</h2>
            <p>متابعة عمليات الدفع وحالات المعاملات المالية داخل المنصة</p>
        </div>
    </div>

    {{-- الإحصائيات --}}
    <div class="stats-grid">

        <div class="stat-card purple">
            <div class="stat-top">
                <span class="stat-label">إجمالي العمليات</span>
                <div class="stat-icon"><i class="fa-solid fa-credit-card"></i></div>
            </div>
            <div class="stat-value">{{ number_format($stats['total']) }}</div>
        </div>

        <div class="stat-card green">
            <div class="stat-top">
                <span class="stat-label">عمليات ناجحة</span>
                <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
            </div>
            <div class="stat-value">{{ number_format($stats['paid']) }}</div>
        </div>

        <div class="stat-card orange">
            <div class="stat-top">
                <span class="stat-label">عمليات معلقة</span>
                <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
            </div>
            <div class="stat-value">{{ number_format($stats['pending']) }}</div>
        </div>

        <div class="stat-card red">
            <div class="stat-top">
                <span class="stat-label">عمليات فاشلة</span>
                <div class="stat-icon"><i class="fa-solid fa-circle-xmark"></i></div>
            </div>
            <div class="stat-value">{{ number_format($stats['failed']) }}</div>
        </div>

        <div class="stat-card blue">
            <div class="stat-top">
                <span class="stat-label">إجمالي المبالغ الناجحة</span>
                <div class="stat-icon"><i class="fa-solid fa-wallet"></i></div>
            </div>
            <div class="stat-value" style="font-size:20px">
                {{ number_format($stats['total_amount'], 2) }}
                <small style="font-size:11px;color:#aaa">AED</small>
            </div>
        </div>

    </div>

    {{-- البحث والفلترة --}}
    <div class="filter-card">

        <div class="filter-header">
            <h4><i class="fa-solid fa-filter" style="color:#b78aff;margin-left:7px"></i> البحث والفلترة</h4>
        </div>

        <div class="filter-body">
            <form method="GET" action="{{ route('admin.payments.index') }}">

                <div class="filters-grid">

                    <div>
                        <label class="form-label">رقم الدفع أو رقم الحجز</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="ابحث عن مرجع الدفع أو رقم الحجز...">
                    </div>

                    <div>
                        <label class="form-label">حالة الدفع</label>
                        <select name="status" class="form-select">
                            <option value="">كل الحالات</option>
                            <option value="pending" @selected(request('status')==='pending' )>معلق</option>
                            <option value="paid" @selected(request('status')==='paid' )>ناجح</option>
                            <option value="failed" @selected(request('status')==='failed' )>فاشل</option>
                            <option value="cancelled" @selected(request('status')==='cancelled' )>ملغي</option>
                            <option value="refunded" @selected(request('status')==='refunded' )>مسترد</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">الفعالية</label>
                        <select name="event_id" class="form-select">
                            <option value="">كل الفعاليات</option>
                            @foreach($events as $event)
                            <option
                                value="{{ $event->id }}"
                                @selected((string) request('event_id')===(string) $event->id)
                                >
                                {{ $event->name_ar }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display:flex;gap:8px">
                        <button type="submit" class="btn-filter">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            بحث
                        </button>

                        <a href="{{ route('admin.payments.index') }}" class="btn-reset">
                            <i class="fa-solid fa-rotate-right"></i>
                        </a>
                    </div>

                </div>

            </form>
        </div>
    </div>

    {{-- جدول المدفوعات --}}
    <div class="table-card">

        <div class="table-header">
            <h4>
                <i class="fa-solid fa-money-bill-transfer" style="color:#b78aff;margin-left:7px"></i>
                سجل المدفوعات
            </h4>

            <span class="sub-text">
                عدد النتائج: {{ $payments->total() }}
            </span>
        </div>

        <div class="table-responsive">

            <table class="payments-table">

                <thead>
                    <tr>
                        <th>رقم العملية</th>
                        <th>العميل</th>
                        <th>رقم الحجز</th>
                        <th>الفعالية</th>
                        <th>المبلغ</th>
                        <th>طريقة الدفع</th>
                        <th>الحالة</th>
                        <th>تاريخ العملية</th>
                        <th>التفاصيل</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($payments as $payment)

                    @php
                    $statusLabels = [
                    'paid' => 'ناجحة',
                    'pending' => 'معلقة',
                    'failed' => 'فاشلة',
                    'cancelled' => 'ملغاة',
                    'refunded' => 'مستردة',
                    ];

                    $statusClass = [
                    'paid' => 'paid',
                    'pending' => 'pending',
                    'failed' => 'failed',
                    'cancelled' => 'cancelled',
                    'refunded' => 'refunded',
                    ];

                    $booking = $payment->booking;
                    @endphp

                    <tr>

                        <td>
                            <span class="payment-number">
                                #{{ $payment->id }}
                            </span>
                            @if($payment->provider_reference)
                            <div class="sub-text">
                                {{ $payment->provider_reference }}
                            </div>
                            @endif
                        </td>

                        <td>
                            <div class="customer-name">
                                {{ $booking?->user?->name ?? 'زائر' }}
                            </div>
                            <div class="sub-text">
                                {{ $booking?->user?->email ?? 'بدون حساب مسجل' }}
                            </div>
                        </td>

                        <td>
                            <span class="payment-number">
                                {{ $booking?->booking_number ?? '—' }}
                            </span>
                        </td>

                        <td>
                            {{ $booking?->event?->name_ar ?? '—' }}
                        </td>

                        <td>
                            <span class="amount">
                                {{ number_format((float) $payment->amount, 2) }}
                                {{ $payment->currency }}
                            </span>
                        </td>

                        <td>
                            {{ $payment->payment_method ?: '—' }}
                        </td>

                        <td>
                            <span class="status {{ $statusClass[$payment->status] ?? 'cancelled' }}">
                                <i class="fa-solid fa-circle" style="font-size:6px"></i>
                                {{ $statusLabels[$payment->status] ?? $payment->status }}
                            </span>
                        </td>

                        <td>
                            <div>
                                {{ $payment->paid_at?->format('Y-m-d') ?? $payment->created_at?->format('Y-m-d') ?? '—' }}
                            </div>
                            <div class="sub-text">
                                {{ $payment->paid_at?->format('h:i A') ?? $payment->created_at?->format('h:i A') ?? '' }}
                            </div>
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.payments.show', $payment) }}"
                                class="btn-show"
                                title="عرض التفاصيل">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="fa-solid fa-wallet"></i>
                                <h5>لا توجد مدفوعات حتى الآن</h5>
                                <p>ستظهر عمليات الدفع هنا عند تسجيلها في النظام.</p>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($payments->hasPages())
        <div class="pagination-wrapper">
            {{ $payments->links() }}
        </div>
        @endif

    </div>

</div>
@endsection