@extends('admin.layouts.app')

@section('title', 'تفاصيل التذكرة')
@section('page-title', 'تفاصيل التذكرة')

@section('styles')
<style>
    .ticket-page {
        max-width: 1100px;
        margin: auto;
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
        font-size: 23px;
        font-weight: 900;
    }

    .page-header p {
        color: #9992aa;
        font-size: 12px;
        margin-top: 5px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 10px;
        background: #211a30;
        color: #d8c9f3;
        border: 1px solid rgba(255, 255, 255, .08);
        font-size: 12px;
        font-weight: 700;
    }

    .ticket-hero {
        background: linear-gradient(120deg, #211634, #120e20 70%);
        border: 1px solid rgba(168, 121, 255, .2);
        border-radius: 20px;
        padding: 27px;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
    }

    .ticket-hero::after {
        content: '';
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(168, 121, 255, .07);
        left: -80px;
        top: -100px;
    }

    .hero-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .hero-label {
        color: #aaa0bb;
        font-size: 11px;
        margin-bottom: 8px;
    }

    .ticket-number {
        font-size: 25px;
        font-weight: 900;
        color: #d3b7ff;
        direction: ltr;
        display: inline-block;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
    }

    .status-valid {
        background: rgba(42, 201, 130, .12);
        color: #68dfa5;
    }

    .status-used {
        background: rgba(75, 145, 255, .13);
        color: #83bdff;
    }

    .status-cancelled {
        background: rgba(255, 80, 80, .12);
        color: #ff8585;
    }

    .status-other {
        background: rgba(168, 121, 255, .13);
        color: #d3b7ff;
    }

    .hero-divider {
        border: 0;
        border-top: 1px dashed rgba(255, 255, 255, .16);
        margin: 24px 0;
    }

    .hero-bottom {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        position: relative;
        z-index: 1;
    }

    .hero-info span {
        display: block;
        color: #968ba8;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .hero-info strong {
        font-size: 13px;
        color: #fff;
    }

    .details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 22px;
    }

    .info-card {
        background: #151122;
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 17px;
        overflow: hidden;
    }

    .card-heading {
        padding: 18px 21px;
        border-bottom: 1px solid rgba(255, 255, 255, .07);
        font-size: 14px;
        font-weight: 800;
    }

    .card-heading i {
        color: #b68cff;
        margin-left: 8px;
    }

    .info-list {
        padding: 7px 21px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid rgba(255, 255, 255, .045);
        font-size: 12px;
    }

    .info-row:last-child {
        border-bottom: 0;
    }

    .info-row span {
        color: #9992aa;
    }

    .info-row strong {
        color: #f4efff;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .qr-card {
        background: #151122;
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 17px;
        padding: 23px;
        text-align: center;
        margin-bottom: 22px;
    }

    .qr-card h3 {
        font-size: 15px;
        margin-bottom: 8px;
    }

    .qr-card p {
        color: #9992aa;
        font-size: 11px;
        line-height: 1.8;
    }

    .qr-notice {
        max-width: 520px;
        margin: 18px auto 0;
        padding: 13px;
        border-radius: 10px;
        background: rgba(168, 121, 255, .08);
        color: #cbb1f5;
        font-size: 11px;
        line-height: 1.8;
    }

    .security-note {
        background: rgba(255, 190, 70, .07);
        border: 1px solid rgba(255, 190, 70, .15);
        color: #e9c98a;
        border-radius: 12px;
        padding: 14px 17px;
        font-size: 11px;
        line-height: 1.9;
    }

    @media(max-width:700px) {
        .details-grid {
            grid-template-columns: 1fr;
        }

        .hero-bottom {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .ticket-number {
            font-size: 19px;
        }

        .ticket-hero {
            padding: 20px;
        }

        .info-row {
            font-size: 11px;
        }
    }
</style>
@endsection

@section('content')

@php
$item = $ticket->bookingItem;
$booking = $item?->booking;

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
@endphp

<div class="ticket-page">

    <div class="page-header">
        <div>
            <h2>تفاصيل التذكرة</h2>
            <p>عرض بيانات التذكرة والحجز والفعالية المرتبطة بها</p>
        </div>

        <a href="{{ route('admin.tickets.index') }}" class="btn-back">
            <i class="fa-solid fa-arrow-right"></i>
            العودة للتذاكر
        </a>
    </div>

    {{-- بطاقة التذكرة الرئيسية --}}
    <div class="ticket-hero">

        <div class="hero-top">
            <div>
                <div class="hero-label">رقم التذكرة</div>
                <div class="ticket-number">{{ $ticket->ticket_number }}</div>
            </div>

            <span class="status {{ $statusClass }}">
                <i class="fa-solid fa-circle" style="font-size:6px"></i>
                {{ $statusLabels[$ticket->status] ?? $ticket->status }}
            </span>
        </div>

        <hr class="hero-divider">

        <div class="hero-bottom">

            <div class="hero-info">
                <span>رقم الحجز</span>
                <strong>{{ $booking?->booking_number ?? '—' }}</strong>
            </div>

            <div class="hero-info">
                <span>تاريخ إصدار التذكرة</span>
                <strong>{{ $ticket->issued_at?->format('Y-m-d H:i') ?? 'لم تصدر بعد' }}</strong>
            </div>

            <div class="hero-info">
                <span>تاريخ تسجيل الدخول</span>
                <strong>{{ $ticket->checked_in_at?->format('Y-m-d H:i') ?? 'لم يتم تسجيل الدخول' }}</strong>
            </div>

        </div>

    </div>

    <div class="details-grid">

        {{-- بيانات العميل --}}
        <div class="info-card">
            <div class="card-heading">
                <i class="fa-solid fa-user"></i>
                بيانات العميل
            </div>

            <div class="info-list">

                <div class="info-row">
                    <span>اسم العميل</span>
                    <strong>{{ $booking?->user?->name ?? 'زائر' }}</strong>
                </div>

                <div class="info-row">
                    <span>البريد الإلكتروني</span>
                    <strong>{{ $booking?->user?->email ?? '—' }}</strong>
                </div>

                <div class="info-row">
                    <span>رقم الحجز</span>
                    <strong>{{ $booking?->booking_number ?? '—' }}</strong>
                </div>

                <div class="info-row">
                    <span>حالة الحجز</span>
                    <strong>{{ $booking?->status ?? '—' }}</strong>
                </div>

            </div>
        </div>

        {{-- بيانات الفعالية --}}
        <div class="info-card">
            <div class="card-heading">
                <i class="fa-solid fa-calendar-days"></i>
                بيانات الفعالية
            </div>

            <div class="info-list">

                <div class="info-row">
                    <span>اسم الفعالية</span>
                    <strong>{{ $booking?->event?->name_ar ?? '—' }}</strong>
                </div>

                <div class="info-row">
                    <span>نوع التذكرة</span>
                    <strong>
                        {{ $item?->ticket_type_name_ar ?? $item?->ticketType?->name_ar ?? '—' }}
                    </strong>
                </div>

                <div class="info-row">
                    <span>المقعد</span>
                    <strong>
                        {{ $item?->seat_label ?? $item?->seat?->label ?? 'غير محدد' }}
                    </strong>
                </div>

                <div class="info-row">
                    <span>سعر التذكرة</span>
                    <strong>
                        {{ $item ? number_format((float) $item->unit_price, 2) . ' AED' : '—' }}
                    </strong>
                </div>

            </div>
        </div>

    </div>

    {{-- بيانات النظام --}}
    <div class="info-card" style="margin-bottom:22px">
        <div class="card-heading">
            <i class="fa-solid fa-database"></i>
            بيانات النظام
        </div>

        <div class="info-list">

            <div class="info-row">
                <span>معرّف التذكرة</span>
                <strong>#{{ $ticket->id }}</strong>
            </div>

            <div class="info-row">
                <span>معرّف عنصر الحجز</span>
                <strong>{{ $ticket->booking_item_id }}</strong>
            </div>

            <div class="info-row">
                <span>تاريخ إنشاء السجل</span>
                <strong>{{ $ticket->created_at?->format('Y-m-d H:i:s') ?? '—' }}</strong>
            </div>

            <div class="info-row">
                <span>آخر تحديث</span>
                <strong>{{ $ticket->updated_at?->format('Y-m-d H:i:s') ?? '—' }}</strong>
            </div>

        </div>
    </div>

    {{-- رمز QR --}}
    <div class="qr-card">
        <h3><i class="fa-solid fa-qrcode" style="color:#b68cff;margin-left:7px"></i> رمز التذكرة</h3>

        <p>
            رمز التحقق محفوظ داخل النظام، ويُستخدم لاحقاً بواسطة نظام فحص التذاكر.
        </p>

        <div class="qr-notice">
            <i class="fa-solid fa-shield-halved"></i>
            لن يتم عرض رمز QR أو الرمز السري في لوحة الإدارة؛ حفاظاً على أمان التذكرة ومنع نسخها أو استخدامها دون تصريح.
        </div>
    </div>

    <div class="security-note">
        <i class="fa-solid fa-circle-info"></i>
        هذه الصفحة مخصصة لعرض تفاصيل التذكرة فقط. لا يتم تغيير حالة التذكرة أو تسجيل الدخول من هنا.
    </div>

</div>

@endsection