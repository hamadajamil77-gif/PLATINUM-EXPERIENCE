@extends('admin.layouts.app')

@section('title', 'تفاصيل عملية الدفع')

@section('styles')
<style>
    .payment-details {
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
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #999;
        font-size: 13px;
        margin: 0;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 9px;
        background: #211a2c;
        border: 1px solid #3b2d4c;
        color: #d5b9ff;
        text-decoration: none;
        font-size: 12px;
    }

    .back-btn:hover {
        background: #39234f;
        color: #fff;
    }

    .payment-hero {
        background: linear-gradient(120deg, #21162f, #15111e 65%);
        border: 1px solid rgba(177, 126, 255, .2);
        border-radius: 18px;
        padding: 28px;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
    }

    .payment-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        background: rgba(147, 75, 255, .12);
        filter: blur(65px);
        border-radius: 50%;
        left: -70px;
        top: -100px;
        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .hero-label {
        color: #aaa;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .payment-id {
        color: #d4b4ff;
        font-size: 24px;
        font-weight: 800;
        direction: ltr;
        display: inline-block;
    }

    .hero-amount {
        font-size: 32px;
        font-weight: 900;
        direction: ltr;
        text-align: right;
        margin-top: 10px;
    }

    .hero-amount small {
        color: #aaa;
        font-size: 13px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 800;
    }

    .status-paid {
        background: rgba(32, 214, 154, .13);
        color: #35dba5;
    }

    .status-pending {
        background: rgba(255, 173, 66, .13);
        color: #ffb653;
    }

    .status-failed {
        background: rgba(255, 92, 112, .13);
        color: #ff7181;
    }

    .status-cancelled {
        background: rgba(160, 160, 160, .13);
        color: #bbb;
    }

    .status-refunded {
        background: rgba(82, 168, 255, .13);
        color: #65b2ff;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 22px;
    }

    .details-card {
        background: #15121d;
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 16px;
        overflow: hidden;
    }

    .card-header {
        padding: 17px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, .07);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-header i {
        color: #b78aff;
        font-size: 16px;
    }

    .card-header h4 {
        font-size: 14px;
        font-weight: 800;
        margin: 0;
        color: #fff;
    }

    .card-body {
        padding: 20px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255, 255, 255, .055);
    }

    .info-row:first-child {
        padding-top: 0;
    }

    .info-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .info-label {
        color: #999;
        font-size: 12px;
        flex-shrink: 0;
    }

    .info-value {
        color: #eee;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .info-value.ltr {
        direction: ltr;
    }

    .booking-box {
        background: #0f0c15;
        border: 1px solid #30253d;
        border-radius: 12px;
        padding: 15px;
    }

    .booking-number {
        color: #c49aff;
        font-weight: 800;
        font-size: 15px;
        direction: ltr;
        display: inline-block;
    }

    .event-name {
        font-size: 15px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 7px;
    }

    .event-meta {
        color: #999;
        font-size: 12px;
        line-height: 2;
    }

    .financial-card {
        background: #15121d;
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 22px;
    }

    .financial-row {
        display: flex;
        justify-content: space-between;
        padding: 15px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, .055);
        font-size: 13px;
    }

    .financial-row span:first-child {
        color: #aaa;
    }

    .financial-row span:last-child {
        color: #fff;
        font-weight: 700;
        direction: ltr;
    }

    .financial-total {
        background: rgba(155, 92, 255, .08);
        padding: 19px 20px;
    }

    .financial-total span:first-child {
        color: #d6c1f5;
        font-weight: 800;
    }

    .financial-total span:last-child {
        color: #c49aff;
        font-size: 20px;
        font-weight: 900;
    }

    .failure-box {
        border: 1px solid rgba(255, 92, 112, .2);
        background: rgba(255, 92, 112, .06);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 22px;
    }

    .failure-box h5 {
        color: #ff7181;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .failure-box p {
        color: #ccc;
        font-size: 12px;
        margin: 7px 0;
        overflow-wrap: anywhere;
    }

    .security-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        background: rgba(82, 168, 255, .06);
        border: 1px solid rgba(82, 168, 255, .15);
        border-radius: 12px;
        padding: 16px;
        color: #aaa;
        font-size: 12px;
        line-height: 1.9;
    }

    .security-note i {
        color: #65b2ff;
        font-size: 18px;
        margin-top: 3px;
    }

    @media(max-width: 768px) {
        .details-grid {
            grid-template-columns: 1fr;
        }

        .payment-hero {
            padding: 20px;
        }

        .hero-amount {
            font-size: 26px;
        }

        .payment-id {
            font-size: 20px;
        }

        .info-row {
            flex-wrap: wrap;
        }
    }
</style>
@endsection

@section('content')
@php
$statusLabels = [
'paid' => 'ناجحة',
'pending' => 'معلقة',
'failed' => 'فاشلة',
'cancelled' => 'ملغاة',
'refunded' => 'مستردة',
];

$statusClasses = [
'paid' => 'status-paid',
'pending' => 'status-pending',
'failed' => 'status-failed',
'cancelled' => 'status-cancelled',
'refunded' => 'status-refunded',
];

$booking = $payment->booking;
$event = $booking?->event;
$customer = $booking?->user;
@endphp

<div class="payment-details">

    <div class="page-header">
        <div>
            <h2>تفاصيل عملية الدفع</h2>
            <p>عرض معلومات المعاملة المالية والحجز المرتبط بها</p>
        </div>

        <a href="{{ route('admin.payments.index') }}" class="back-btn">
            <i class="fa-solid fa-arrow-right"></i>
            العودة للمدفوعات
        </a>
    </div>

    {{-- ملخص العملية --}}
    <div class="payment-hero">
        <div class="hero-content">

            <div>
                <div class="hero-label">رقم عملية الدفع</div>

                <div class="payment-id">
                    #{{ $payment->id }}
                </div>

                <div class="hero-amount">
                    {{ number_format((float) $payment->amount, 2) }}
                    <small>{{ $payment->currency }}</small>
                </div>
            </div>

            <div>
                <span class="status-badge {{ $statusClasses[$payment->status] ?? 'status-cancelled' }}">
                    <i class="fa-solid fa-circle" style="font-size:7px"></i>
                    {{ $statusLabels[$payment->status] ?? $payment->status }}
                </span>

                <div class="hero-label" style="margin-top:13px">
                    تاريخ إنشاء العملية
                </div>

                <div style="color:#fff;font-size:13px;font-weight:700">
                    {{ $payment->created_at?->format('Y-m-d H:i') ?? '—' }}
                </div>
            </div>

        </div>
    </div>

    <div class="details-grid">

        {{-- معلومات الدفع --}}
        <div class="details-card">

            <div class="card-header">
                <i class="fa-solid fa-credit-card"></i>
                <h4>معلومات عملية الدفع</h4>
            </div>

            <div class="card-body">

                <div class="info-row">
                    <span class="info-label">رقم العملية الداخلي</span>
                    <span class="info-value ltr">#{{ $payment->id }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">مزود الدفع</span>
                    <span class="info-value">{{ $payment->provider ?: '—' }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">مرجع مزود الدفع</span>
                    <span class="info-value ltr">{{ $payment->provider_reference ?: '—' }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">طريقة الدفع</span>
                    <span class="info-value">{{ $payment->payment_method ?: '—' }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">حالة العملية</span>
                    <span class="info-value">
                        {{ $statusLabels[$payment->status] ?? $payment->status }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">تاريخ الدفع</span>
                    <span class="info-value ltr">
                        {{ $payment->paid_at?->format('Y-m-d H:i:s') ?? '—' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">آخر تحديث</span>
                    <span class="info-value ltr">
                        {{ $payment->updated_at?->format('Y-m-d H:i:s') ?? '—' }}
                    </span>
                </div>

            </div>
        </div>

        {{-- معلومات العميل --}}
        <div class="details-card">

            <div class="card-header">
                <i class="fa-solid fa-user"></i>
                <h4>معلومات العميل</h4>
            </div>

            <div class="card-body">

                <div class="info-row">
                    <span class="info-label">اسم العميل</span>
                    <span class="info-value">{{ $customer?->name ?? 'زائر' }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">البريد الإلكتروني</span>
                    <span class="info-value">{{ $customer?->email ?? '—' }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">رقم المستخدم</span>
                    <span class="info-value ltr">{{ $customer?->id ?? 'زائر' }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">نوع الحجز</span>
                    <span class="info-value">
                        {{ $booking?->user_id ? 'عميل مسجل' : 'حجز زائر' }}
                    </span>
                </div>

            </div>
        </div>

        {{-- معلومات الحجز --}}
        <div class="details-card">

            <div class="card-header">
                <i class="fa-solid fa-ticket"></i>
                <h4>معلومات الحجز</h4>
            </div>

            <div class="card-body">

                @if($booking)

                <div class="booking-box">

                    <div class="info-label" style="margin-bottom:8px">
                        رقم الحجز
                    </div>

                    <div class="booking-number">
                        {{ $booking->booking_number }}
                    </div>

                    <div class="event-meta" style="margin-top:12px">
                        حالة الحجز:
                        <strong style="color:#fff">
                            {{ $booking->status }}
                        </strong>
                    </div>

                </div>

                <div class="info-row" style="margin-top:15px">
                    <span class="info-label">رقم الحجز الداخلي</span>
                    <span class="info-value ltr">{{ $booking->id }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">تاريخ الحجز</span>
                    <span class="info-value ltr">
                        {{ $booking->created_at?->format('Y-m-d H:i') ?? '—' }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">العملة</span>
                    <span class="info-value">{{ $booking->currency }}</span>
                </div>

                @else

                <p style="color:#ff7181;font-size:13px;margin:0">
                    لا يوجد حجز مرتبط بعملية الدفع.
                </p>

                @endif

            </div>
        </div>

        {{-- معلومات الفعالية --}}
        <div class="details-card">

            <div class="card-header">
                <i class="fa-solid fa-calendar-days"></i>
                <h4>معلومات الفعالية</h4>
            </div>

            <div class="card-body">

                @if($event)

                <div class="event-name">
                    {{ $event->name_ar }}
                </div>

                <div class="event-meta">
                    <div>
                        <i class="fa-solid fa-hashtag"></i>
                        رقم الفعالية: {{ $event->id }}
                    </div>

                    @if($event->start_at)
                    <div>
                        <i class="fa-solid fa-calendar"></i>
                        {{ $event->start_at->format('Y-m-d H:i') }}
                    </div>
                    @endif
                </div>

                @else

                <p style="color:#999;font-size:13px;margin:0">
                    لا توجد فعالية مرتبطة بالحجز.
                </p>

                @endif

            </div>
        </div>

    </div>

    {{-- الملخص المالي --}}
    @if($booking)
    <div class="financial-card">

        <div class="card-header">
            <i class="fa-solid fa-calculator"></i>
            <h4>الملخص المالي للحجز</h4>
        </div>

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
            <span>الخصم</span>
            <span>
                {{ number_format((float) $booking->discount_total, 2) }}
                {{ $booking->currency }}
            </span>
        </div>

        <div class="financial-row financial-total">
            <span>إجمالي الحجز</span>
            <span>
                {{ number_format((float) $booking->total, 2) }}
                {{ $booking->currency }}
            </span>
        </div>

    </div>
    @endif

    {{-- تفاصيل الفشل --}}
    @if($payment->status === 'failed' || $payment->failure_code || $payment->failure_message)

    <div class="failure-box">
        <h5>
            <i class="fa-solid fa-triangle-exclamation"></i>
            معلومات تعثر عملية الدفع
        </h5>

        <p>
            رمز الخطأ:
            {{ $payment->failure_code ?: 'غير محدد' }}
        </p>

        <p>
            رسالة الخطأ:
            {{ $payment->failure_message ?: 'لا توجد رسالة إضافية' }}
        </p>
    </div>

    @endif

    {{-- ملاحظة أمنية --}}
    <div class="security-note">
        <i class="fa-solid fa-shield-halved"></i>

        <div>
            <strong style="color:#fff">معلومات أمنية</strong>
            <br>
            هذه الصفحة مخصصة لمراجعة بيانات المعاملة فقط.
            لا يتم عرض بيانات البطاقات البنكية أو رموز التحقق أو مفاتيح الدفع السرية.
            كما لا يتم تعديل حالة الدفع من هذه الصفحة.
        </div>
    </div>

</div>
@endsection