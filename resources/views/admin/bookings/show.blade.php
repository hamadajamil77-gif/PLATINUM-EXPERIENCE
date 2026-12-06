@extends('admin.layouts.app')

@section('title', 'تفاصيل الحجز')

@section('styles')
<style>
    .booking-details {
        direction: rtl;
        color: #fff;
    }

    .booking-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .booking-header h2 {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .booking-header p {
        color: #999;
        font-size: 13px;
        margin: 0;
    }

    .back-btn {
        color: #c49aff;
        text-decoration: none;
        background: rgba(155, 101, 238, .12);
        border: 1px solid rgba(155, 101, 238, .2);
        padding: 11px 17px;
        border-radius: 10px;
        font-size: 13px;
    }

    .back-btn:hover {
        background: #854bd3;
        color: #fff;
    }

    .booking-banner {
        background: linear-gradient(120deg, #281b3b, #17121f 65%, #21172d);
        border: 1px solid rgba(180, 130, 255, .2);
        border-radius: 17px;
        padding: 24px;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .booking-number-label {
        color: #aaa;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .booking-number {
        color: #d4b2ff;
        font-size: 24px;
        font-weight: 900;
        direction: ltr;
        display: inline-block;
    }

    .booking-status {
        padding: 9px 16px;
        border-radius: 25px;
        font-size: 12px;
        font-weight: 800;
        display: inline-block;
    }

    .status-pending {
        background: rgba(255, 184, 77, .13);
        color: #ffc36b;
    }

    .status-confirmed {
        background: rgba(58, 203, 137, .13);
        color: #55dda0;
    }

    .status-cancelled,
    .status-failed {
        background: rgba(255, 90, 105, .13);
        color: #ff7887;
    }

    .status-expired {
        background: rgba(150, 150, 150, .13);
        color: #bbb;
    }

    .status-default {
        background: rgba(155, 101, 238, .13);
        color: #bd91ff;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    .details-card {
        background: #15131c;
        border: 1px solid #292333;
        border-radius: 15px;
        padding: 22px;
        min-width: 0;
    }

    .card-title {
        font-size: 16px;
        font-weight: 800;
        padding-bottom: 16px;
        margin-bottom: 17px;
        border-bottom: 1px solid #302a3a;
    }

    .card-title i {
        color: #b17aff;
        margin-left: 8px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid rgba(255, 255, 255, .045);
        font-size: 13px;
    }

    .info-row:last-child {
        border-bottom: 0;
    }

    .info-label {
        color: #999;
    }

    .info-value {
        color: #eee;
        font-weight: 700;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .event-highlight {
        color: #d2b0ff;
    }

    .tickets-card,
    .financial-card {
        background: #15131c;
        border: 1px solid #292333;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .tickets-table {
        width: 100%;
        min-width: 650px;
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    .tickets-table th {
        color: #999;
        font-size: 12px;
        padding: 12px;
        border-bottom: 1px solid #302a3a;
        white-space: nowrap;
    }

    .tickets-table td {
        background: #1d1926;
        padding: 15px 12px;
        font-size: 13px;
        color: #ddd;
        vertical-align: middle;
    }

    .tickets-table td:first-child {
        border-radius: 0 9px 9px 0;
    }

    .tickets-table td:last-child {
        border-radius: 9px 0 0 9px;
    }

    .ticket-name {
        color: #d2b0ff;
        font-weight: 800;
    }

    .price {
        color: #d4b2ff;
        font-weight: 800;
        white-space: nowrap;
    }

    .financial-layout {
        max-width: 550px;
        margin-right: auto;
    }

    .financial-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid #302a3a;
        font-size: 13px;
    }

    .financial-row span:first-child {
        color: #aaa;
    }

    .financial-row span:last-child {
        font-weight: 700;
    }

    .financial-total {
        border: 0;
        margin-top: 8px;
        padding: 17px;
        background: rgba(155, 101, 238, .12);
        border-radius: 10px;
        color: #d5b3ff;
        font-size: 17px;
        font-weight: 900;
    }

    .notes-box {
        background: #211d2a;
        border: 1px solid #352c43;
        border-radius: 10px;
        padding: 15px;
        color: #ccc;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .empty-items {
        text-align: center;
        color: #999;
        padding: 30px;
    }

    @media(max-width: 750px) {
        .details-grid {
            grid-template-columns: 1fr;
        }

        .booking-banner {
            padding: 18px;
        }

        .booking-number {
            font-size: 19px;
        }

        .details-card,
        .tickets-card,
        .financial-card {
            padding: 16px;
        }
    }
</style>
@endsection

@section('content')
<div class="booking-details">

    @php
    $statusLabels = [
    'pending' => 'قيد الانتظار',
    'confirmed' => 'مؤكد',
    'cancelled' => 'ملغي',
    'failed' => 'فاشل',
    'expired' => 'منتهي',
    ];

    $statusClasses = [
    'pending' => 'status-pending',
    'confirmed' => 'status-confirmed',
    'cancelled' => 'status-cancelled',
    'failed' => 'status-failed',
    'expired' => 'status-expired',
    ];
    @endphp

    {{-- رأس الصفحة --}}
    <div class="booking-header">
        <div>
            <h2>
                <i class="fa-solid fa-ticket" style="color:#b17aff"></i>
                تفاصيل الحجز
            </h2>
            <p>عرض جميع بيانات الحجز والتذاكر المرتبطة به</p>
        </div>

        <a href="{{ route('admin.bookings.index') }}" class="back-btn">
            <i class="fa-solid fa-arrow-right"></i>
            العودة للحجوزات
        </a>
    </div>

    {{-- بطاقة رقم الحجز --}}
    <div class="booking-banner">
        <div>
            <div class="booking-number-label">رقم الحجز</div>
            <div class="booking-number">{{ $booking->booking_number }}</div>
        </div>

        <div>
            <div style="color:#aaa;font-size:12px;margin-bottom:9px">
                حالة الحجز
            </div>

            <span class="booking-status {{ $statusClasses[$booking->status] ?? 'status-default' }}">
                {{ $statusLabels[$booking->status] ?? $booking->status }}
            </span>
        </div>
    </div>

    {{-- معلومات العميل والفعالية --}}
    <div class="details-grid">

        <div class="details-card">
            <div class="card-title">
                <i class="fa-solid fa-user"></i>
                بيانات العميل
            </div>

            <div class="info-row">
                <span class="info-label">اسم العميل</span>
                <span class="info-value">{{ $booking->user?->name ?? 'زائر' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">البريد الإلكتروني</span>
                <span class="info-value">{{ $booking->user?->email ?? 'غير متوفر' }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">نوع العميل</span>
                <span class="info-value">
                    {{ $booking->user ? 'عميل مسجل' : 'حجز كزائر' }}
                </span>
            </div>
        </div>

        <div class="details-card">
            <div class="card-title">
                <i class="fa-solid fa-calendar-days"></i>
                بيانات الفعالية
            </div>

            <div class="info-row">
                <span class="info-label">اسم الفعالية</span>
                <span class="info-value event-highlight">
                    {{ $booking->event?->name_ar ?? 'غير متوفر' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">رقم الفعالية</span>
                <span class="info-value">{{ $booking->event_id }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">العملة</span>
                <span class="info-value">{{ $booking->currency }}</span>
            </div>
        </div>

        <div class="details-card">
            <div class="card-title">
                <i class="fa-solid fa-clock"></i>
                توقيت الحجز
            </div>

            <div class="info-row">
                <span class="info-label">تاريخ الإنشاء</span>
                <span class="info-value">
                    {{ $booking->created_at?->format('Y/m/d h:i A') ?? '—' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">آخر تحديث</span>
                <span class="info-value">
                    {{ $booking->updated_at?->format('Y/m/d h:i A') ?? '—' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">انتهاء الحجز</span>
                <span class="info-value">
                    {{ $booking->expires_at?->format('Y/m/d h:i A') ?? 'غير محدد' }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">تاريخ التأكيد</span>
                <span class="info-value">
                    {{ $booking->confirmed_at?->format('Y/m/d h:i A') ?? 'لم يتم التأكيد' }}
                </span>
            </div>
        </div>

        <div class="details-card">
            <div class="card-title">
                <i class="fa-solid fa-wallet"></i>
                الملخص المالي
            </div>

            <div class="info-row">
                <span class="info-label">المجموع الفرعي</span>
                <span class="info-value">
                    {{ number_format((float) $booking->subtotal, 2) }} {{ $booking->currency }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">رسوم الخدمة</span>
                <span class="info-value">
                    {{ number_format((float) $booking->service_fee, 2) }} {{ $booking->currency }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">الخصم</span>
                <span class="info-value">
                    {{ number_format((float) $booking->discount_total, 2) }} {{ $booking->currency }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">الإجمالي</span>
                <span class="info-value price">
                    {{ number_format((float) $booking->total, 2) }} {{ $booking->currency }}
                </span>
            </div>
        </div>

    </div>

    {{-- تفاصيل التذاكر --}}
    <div class="tickets-card">
        <div class="card-title">
            <i class="fa-solid fa-ticket"></i>
            التذاكر المرتبطة بالحجز
            <span style="color:#888;font-size:12px;font-weight:400">
                ({{ $booking->items->count() }} تذكرة)
            </span>
        </div>

        <div class="table-responsive">
            <table class="tickets-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>نوع التذكرة</th>
                        <th>المقعد</th>
                        <th>سعر التذكرة</th>
                        <th>رسوم الخدمة</th>
                        <th>الإجمالي</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($booking->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <span class="ticket-name">
                                {{ $item->ticket_type_name_ar
                                        ?? $item->ticketType?->name_ar
                                        ?? 'تذكرة' }}
                            </span>
                        </td>

                        <td>
                            {{ $item->seat_label
                                    ?? $item->seat?->label
                                    ?? 'بدون مقعد محدد' }}
                        </td>

                        <td>
                            {{ number_format((float) $item->unit_price, 2) }}
                            {{ $booking->currency }}
                        </td>

                        <td>
                            {{ number_format((float) $item->service_fee, 2) }}
                            {{ $booking->currency }}
                        </td>

                        <td>
                            <span class="price">
                                {{ number_format((float) $item->line_total, 2) }}
                                {{ $booking->currency }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-items">
                            لا توجد تذاكر مرتبطة بهذا الحجز.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- الملخص المالي --}}
    <div class="financial-card">
        <div class="card-title">
            <i class="fa-solid fa-calculator"></i>
            تفاصيل المبالغ
        </div>

        <div class="financial-layout">

            <div class="financial-row">
                <span>المجموع الفرعي</span>
                <span>
                    {{ number_format((float) $booking->subtotal, 2) }}
                    {{ $booking->currency }}
                </span>
            </div>

            <div class="financial-row">
                <span>رسوم الخدمة</span>
                <span>
                    {{ number_format((float) $booking->service_fee, 2) }}
                    {{ $booking->currency }}
                </span>
            </div>

            <div class="financial-row">
                <span>إجمالي الخصم</span>
                <span>
                    - {{ number_format((float) $booking->discount_total, 2) }}
                    {{ $booking->currency }}
                </span>
            </div>

            <div class="financial-row financial-total">
                <span>الإجمالي النهائي</span>
                <span>
                    {{ number_format((float) $booking->total, 2) }}
                    {{ $booking->currency }}
                </span>
            </div>

        </div>
    </div>

    {{-- ملاحظات الحجز --}}
    @if($booking->notes)
    <div class="details-card">
        <div class="card-title">
            <i class="fa-solid fa-note-sticky"></i>
            ملاحظات الحجز
        </div>

        <div class="notes-box">{{ $booking->notes }}</div>
    </div>
    @endif

</div>
@endsection