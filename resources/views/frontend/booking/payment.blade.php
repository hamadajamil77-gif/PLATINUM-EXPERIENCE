@extends('frontend.layouts.app')

@section('title', 'إتمام الدفع | PLATINUM EXPERIENCE')

@section('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    :root {
        --bg: #090711;
        --surface: #13101e;
        --surface2: #1b1729;
        --purple: #a855f7;
        --purple2: #7c3aed;
        --text: #fff;
        --muted: #9992a9;
        --border: rgba(255, 255, 255, .09);
        --green: #35d49a;
    }

    .payment-page,
    .payment-page * {
        box-sizing: border-box;
    }

    .payment-page {
        font-family: 'Cairo', sans-serif;
        background:
            radial-gradient(circle at 80% 0%, rgba(124, 58, 237, .13), transparent 35%),
            var(--bg);
        color: var(--text);
        min-height: 100vh;
        padding-bottom: 115px;
    }

    .payment-page button,
    .payment-page input {
        font-family: inherit;
    }

    .payment-page a {
        text-decoration: none;
        color: inherit;
    }

    .payment-page .container {
        width: min(1150px, 92%);
        margin: auto;
    }

    /* HEADER */

    .payment-page .payment-header {
        height: 78px;
        border-bottom: 1px solid var(--border);
        background: rgba(9, 7, 17, .85);
        backdrop-filter: blur(18px);
        position: sticky;
        top: 0;
        z-index: 50;
    }

    .payment-page .header-inner {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .payment-page .logo {
        font-size: 23px;
        font-weight: 900;
        letter-spacing: 1px;
    }

    .payment-page .logo span {
        color: var(--purple);
    }

    .payment-page .header-right {
        display: flex;
        align-items: center;
        gap: 22px;
    }

    .payment-page .secure {
        color: var(--green);
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .payment-page .lang-btn {
        background: var(--surface2);
        border: 1px solid var(--border);
        color: white;
        padding: 8px 13px;
        border-radius: 9px;
        cursor: pointer;
    }

    /* PAGE */

    .payment-page .page-heading {
        padding: 35px 0 25px;
    }

    .payment-page .breadcrumb {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 20px;
    }

    .payment-page .breadcrumb span {
        color: var(--purple);
    }

    .payment-page .page-heading h1 {
        font-size: 30px;
        font-weight: 900;
        color: white;
    }

    .payment-page .page-heading p {
        color: var(--muted);
        font-size: 13px;
        margin-top: 5px;
    }

    /* STEPS */

    .payment-page .steps {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 35px;
    }

    .payment-page .step {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--muted);
        font-size: 12px;
    }

    .payment-page .step-number {
        width: 27px;
        height: 27px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: var(--surface2);
        border: 1px solid var(--border);
        font-size: 11px;
    }

    .payment-page .step.done {
        color: var(--green);
    }

    .payment-page .step.done .step-number {
        background: rgba(53, 212, 154, .12);
        border-color: var(--green);
    }

    .payment-page .step.active {
        color: white;
    }

    .payment-page .step.active .step-number {
        background: var(--purple2);
        border-color: var(--purple);
        box-shadow: 0 0 18px rgba(168, 85, 247, .3);
    }

    .payment-page .step-line {
        width: 45px;
        height: 1px;
        background: var(--border);
    }

    /* LAYOUT */

    .payment-page .payment-layout {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 25px;
        align-items: start;
    }

    .payment-page .panel {
        background: linear-gradient(145deg, #171323, #110e1a);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .payment-page .panel-title {
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 6px;
        color: white;
    }

    .payment-page .panel-subtitle {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 23px;
    }

    /* TIMER */

    .payment-page .timer-box {
        background: rgba(168, 85, 247, .08);
        border: 1px solid rgba(168, 85, 247, .2);
        border-radius: 13px;
        padding: 14px 17px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .payment-page .timer-info {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .payment-page .timer-info i {
        color: var(--purple);
        font-size: 19px;
    }

    .payment-page .timer-info strong {
        display: block;
        font-size: 12px;
    }

    .payment-page .timer-info small {
        display: block;
        color: var(--muted);
        font-size: 10px;
    }

    .payment-page .timer {
        font-size: 19px;
        font-weight: 900;
        color: #d7a5ff;
        direction: ltr;
    }

    /* PAYMENT METHODS */

    .payment-page .method-list {
        display: grid;
        gap: 12px;
    }

    .payment-page .method {
        border: 1px solid var(--border);
        background: rgba(255, 255, 255, .025);
        border-radius: 13px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 13px;
        cursor: pointer;
        transition: .25s;
    }

    .payment-page .method:hover {
        border-color: rgba(168, 85, 247, .5);
        background: rgba(168, 85, 247, .05);
    }

    .payment-page .method.selected {
        border-color: var(--purple);
        background: rgba(168, 85, 247, .09);
        box-shadow: 0 0 0 1px rgba(168, 85, 247, .15);
    }

    .payment-page .method-radio {
        width: 19px;
        height: 19px;
        border: 1px solid #777;
        border-radius: 50%;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .payment-page .method.selected .method-radio {
        border-color: var(--purple);
    }

    .payment-page .method.selected .method-radio::after {
        content: "";
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--purple);
    }

    .payment-page .method-icon {
        width: 43px;
        height: 36px;
        background: white;
        border-radius: 7px;
        display: grid;
        place-items: center;
        color: #171323;
        font-size: 20px;
    }

    .payment-page .method-details {
        flex: 1;
    }

    .payment-page .method-details strong {
        display: block;
        font-size: 13px;
    }

    .payment-page .method-details small {
        color: var(--muted);
        font-size: 10px;
    }

    .payment-page .method-brands {
        display: flex;
        gap: 5px;
        align-items: center;
        direction: ltr;
    }

    .payment-page .brand {
        background: white;
        border-radius: 4px;
        padding: 4px 6px;
        font-size: 10px;
        font-weight: 900;
        color: #222;
    }

    .payment-page .visa {
        color: #17449b;
    }

    .payment-page .master {
        color: #eb4b34;
    }

    /* CARD FORM */

    .payment-page .card-fields {
        margin-top: 24px;
        display: grid;
        gap: 17px;
        animation: fadeUp .35s ease;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .payment-page .field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .payment-page .field label {
        font-size: 12px;
        font-weight: 700;
        color: #ded7e9;
    }

    .payment-page .field input {
        width: 100%;
        height: 49px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, .12);
        background: #0e0b17;
        color: white;
        padding: 0 14px;
        outline: none;
        font-size: 13px;
        transition: .25s;
    }

    .payment-page .field input:focus {
        border-color: var(--purple);
        box-shadow: 0 0 0 3px rgba(168, 85, 247, .1);
    }

    .payment-page .field input::placeholder {
        color: #777083;
    }

    .payment-page .field-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 13px;
    }

    .payment-page .field input.ltr {
        direction: ltr;
        text-align: left;
    }

    .payment-page .card-fields[hidden] {
        display: none;
    }

    /* CARD PREVIEW */

    .payment-page .card-preview {
        margin-top: 22px;
        height: 185px;
        border-radius: 17px;
        padding: 22px;
        background:
            radial-gradient(circle at 90% 10%, rgba(255, 255, 255, .17), transparent 35%),
            linear-gradient(130deg, #6327a6, #24133f 65%, #100c1e);
        position: relative;
        overflow: hidden;
        transition: .3s;
    }

    .payment-page .card-preview[hidden] {
        display: none;
    }

    .payment-page .card-preview::before {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255, 255, 255, .1);
        border-radius: 50%;
        left: -80px;
        top: 65px;
    }

    .payment-page .card-preview-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .payment-page .card-preview-top span {
        font-weight: 900;
        font-size: 12px;
        letter-spacing: 2px;
    }

    .payment-page .card-chip {
        width: 36px;
        height: 27px;
        background: linear-gradient(135deg, #e5d6a2, #a98c48);
        border-radius: 6px;
    }

    .payment-page .card-number {
        font-size: 19px;
        letter-spacing: 3px;
        margin-top: 30px;
        direction: ltr;
        text-align: right;
        position: relative;
        z-index: 1;
    }

    .payment-page .card-bottom {
        display: flex;
        justify-content: space-between;
        margin-top: 17px;
        font-size: 10px;
        color: rgba(255, 255, 255, .75);
        position: relative;
        z-index: 1;
    }

    .payment-page .card-bottom strong {
        display: block;
        color: white;
        font-size: 12px;
    }

    /* DEMO NOTICE */

    .payment-page .demo-notice {
        display: flex;
        gap: 10px;
        padding: 14px;
        border-radius: 11px;
        background: rgba(255, 190, 70, .07);
        border: 1px solid rgba(255, 190, 70, .2);
        color: #e9c27c;
        font-size: 11px;
        line-height: 1.9;
        margin-top: 18px;
    }

    .payment-page .demo-notice i {
        margin-top: 4px;
    }

    /* ORDER */

    .payment-page .event-image {
        width: 100%;
        height: 145px;
        border-radius: 12px;
        overflow: hidden;
        background:
            linear-gradient(0deg, rgba(0, 0, 0, .65), transparent),
            url('https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=900') center/cover;
        display: flex;
        align-items: end;
        padding: 15px;
        margin-bottom: 18px;
        background-position: center;
        background-size: cover;
    }

    .payment-page .event-image span {
        font-size: 15px;
        font-weight: 800;
    }

    .payment-page .event-info {
        display: grid;
        gap: 13px;
        padding-bottom: 19px;
        border-bottom: 1px solid var(--border);
    }

    .payment-page .info-line {
        display: flex;
        gap: 10px;
        align-items: center;
        color: #ddd6e8;
        font-size: 11px;
    }

    .payment-page .info-line i {
        color: var(--purple);
        width: 16px;
        text-align: center;
    }

    .payment-page .order-title {
        margin-top: 20px;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 13px;
    }

    .payment-page .ticket-line {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 11px;
        margin-bottom: 12px;
        color: #c8c1d1;
    }

    .payment-page .ticket-line strong {
        color: white;
        white-space: nowrap;
    }

    .payment-page .total-divider {
        border-top: 1px dashed rgba(255, 255, 255, .15);
        margin: 18px 0;
    }

    .payment-page .total-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .payment-page .total-line span {
        color: var(--muted);
        font-size: 12px;
    }

    .payment-page .total-line strong {
        font-size: 23px;
        font-weight: 900;
        color: #d7a5ff;
        white-space: nowrap;
    }

    .payment-page .currency {
        font-size: 11px;
        color: var(--muted);
    }

    .payment-page .secure-note {
        margin-top: 20px;
        padding: 12px;
        background: rgba(53, 212, 154, .06);
        border: 1px solid rgba(53, 212, 154, .14);
        border-radius: 10px;
        color: var(--green);
        font-size: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* BOTTOM CHECKOUT */

    .payment-page .fixed-checkout {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        z-index: 100;
        background: rgba(13, 10, 22, .94);
        border-top: 1px solid rgba(168, 85, 247, .25);
        backdrop-filter: blur(20px);
        padding: 13px 0 calc(13px + env(safe-area-inset-bottom));
    }

    .payment-page .fixed-inner {
        width: min(1150px, 92%);
        margin: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .payment-page .fixed-total small {
        color: var(--muted);
        font-size: 10px;
        display: block;
    }

    .payment-page .fixed-total strong {
        font-size: 22px;
        font-weight: 900;
    }

    .payment-page .pay-button {
        border: 0;
        border-radius: 11px;
        background: linear-gradient(110deg, #a855f7, #7029d8);
        color: white;
        padding: 14px 35px;
        font-size: 13px;
        font-weight: 900;
        cursor: pointer;
        min-width: 260px;
        box-shadow: 0 7px 25px rgba(124, 58, 237, .28);
        transition: .25s;
    }

    .payment-page .pay-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(124, 58, 237, .4);
    }

    .payment-page .pay-button:disabled {
        opacity: .6;
        cursor: not-allowed;
        transform: none;
    }

    .payment-page .pay-button i {
        margin-left: 8px;
    }

    /* TOAST */

    .payment-page .toast {
        position: fixed;
        bottom: 105px;
        left: 50%;
        transform: translate(-50%, 20px);
        background: #211b30;
        border: 1px solid rgba(168, 85, 247, .4);
        color: white;
        padding: 13px 22px;
        border-radius: 10px;
        font-size: 12px;
        opacity: 0;
        visibility: hidden;
        transition: .3s;
        z-index: 200;
        text-align: center;
        width: max-content;
        max-width: 90%;
    }

    .payment-page .toast.show {
        opacity: 1;
        visibility: visible;
        transform: translate(-50%, 0);
    }

    /* ENGLISH */

    .payment-page.en {
        direction: ltr;
    }

    .payment-page.en .method-brands,
    .payment-page.en .card-number {
        direction: ltr;
    }

    .payment-page.en .pay-button i {
        margin-left: 0;
        margin-right: 8px;
    }

    .payment-page.en .breadcrumb {
        direction: ltr;
    }

    /* RESPONSIVE */

    @media(max-width:850px) {
        .payment-page .payment-layout {
            grid-template-columns: 1fr;
        }

        .payment-page .order-panel {
            order: 2;
        }
    }

    @media(max-width:520px) {
        .payment-page .payment-header {
            height: 65px;
        }

        .payment-page .logo {
            font-size: 17px;
        }

        .payment-page .secure {
            font-size: 10px;
        }

        .payment-page .header-right {
            gap: 10px;
        }

        .payment-page .page-heading {
            padding-top: 25px;
        }

        .payment-page .page-heading h1 {
            font-size: 24px;
        }

        .payment-page .steps {
            gap: 6px;
            justify-content: space-between;
        }

        .payment-page .step {
            gap: 5px;
            font-size: 9px;
        }

        .payment-page .step-line {
            width: 12px;
        }

        .payment-page .step-number {
            width: 23px;
            height: 23px;
        }

        .payment-page .panel {
            padding: 17px;
            border-radius: 14px;
        }

        .payment-page .method {
            padding: 13px 10px;
            gap: 9px;
        }

        .payment-page .method-icon {
            width: 36px;
            height: 32px;
        }

        .payment-page .method-details strong {
            font-size: 11px;
        }

        .payment-page .method-details small {
            font-size: 9px;
        }

        .payment-page .brand {
            font-size: 8px;
            padding: 3px;
        }

        .payment-page .fixed-inner {
            gap: 10px;
        }

        .payment-page .fixed-total strong {
            font-size: 17px;
        }

        .payment-page .pay-button {
            min-width: 0;
            flex: 1;
            padding: 13px 10px;
            font-size: 11px;
        }

        .payment-page .toast {
            bottom: 90px;
        }

        .payment-page .card-number {
            font-size: 16px;
            letter-spacing: 2px;
        }
    }

    .field-error {
        display: block;
        color: #ff5b70;
        font-size: 12px;
        margin-top: 6px;
        min-height: 16px;
    }

    .field input.input-error {
        border-color: #ff5b70 !important;
        box-shadow: 0 0 0 2px rgba(255, 91, 112, 0.12);
    }

    .field input.input-valid {
        border-color: #22c55e !important;
    }
</style>
@endsection


@section('content')

@php
$currency = $booking->currency ?? $payment->currency ?? 'AED';

$remainingSeconds = $booking->expires_at
? max(0, now()->diffInSeconds($booking->expires_at, false))
: 0;

$eventImage = $event->cover_image ?: $event->thumbnail;

$eventImageUrl = $eventImage
? asset('storage/' . $eventImage)
: null;

$eventTitleAr = $event->title_ar ?? $event->title_en ?? 'الفعالية';
$eventTitleEn = $event->title_en ?? $event->title_ar ?? 'Event';

$venueName = $event->venue?->name_ar
?? $event->venue?->name_en
?? $event->city?->name_ar
?? $event->city?->name_en
?? '—';

$subtotal = (float) $booking->subtotal;
$serviceFee = (float) $booking->service_fee;
$total = (float) $booking->total;
@endphp

<div class="payment-page" id="paymentPage">

    <header class="payment-header">
        <div class="container header-inner">

            <a href="{{ route('home') }}" class="logo">
                PLATINUM<span> EXPERIENCE</span>
            </a>

            <div class="header-right">

                <div class="secure">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span data-ar="دفع آمن" data-en="Secure Checkout">
                        دفع آمن
                    </span>
                </div>

                <button type="button" class="lang-btn" onclick="toggleLanguage()">
                    <i class="fa-solid fa-globe"></i>
                    <span id="langText">EN</span>
                </button>

            </div>
        </div>
    </header>

    <main class="container">

        <section class="page-heading">

            <div class="breadcrumb">
                <span data-ar="الرئيسية" data-en="Home">الرئيسية</span>
                /
                <span data-ar="مراجعة الحجز" data-en="Booking Review">مراجعة الحجز</span>
                /
                <span data-ar="الدفع" data-en="Payment">الدفع</span>
            </div>

            <h1 data-ar="إتمام عملية الدفع"
                data-en="Complete Your Payment">
                إتمام عملية الدفع
            </h1>

            <p data-ar="أنت على بُعد خطوة واحدة من تأكيد تجربتك القادمة."
                data-en="You're just one step away from confirming your experience.">
                أنت على بُعد خطوة واحدة من تأكيد تجربتك القادمة.
            </p>

        </section>

        <div class="steps">

            <div class="step done">
                <div class="step-number">
                    <i class="fa-solid fa-check"></i>
                </div>
                <span data-ar="اختيار المقاعد" data-en="Seats">اختيار المقاعد</span>
            </div>

            <div class="step-line"></div>

            <div class="step done">
                <div class="step-number">
                    <i class="fa-solid fa-check"></i>
                </div>
                <span data-ar="بيانات الحجز" data-en="Details">بيانات الحجز</span>
            </div>

            <div class="step-line"></div>

            <div class="step active">
                <div class="step-number">3</div>
                <span data-ar="الدفع" data-en="Payment">الدفع</span>
            </div>

            <div class="step-line"></div>

            <div class="step">
                <div class="step-number">4</div>
                <span data-ar="التأكيد" data-en="Confirmation">التأكيد</span>
            </div>

        </div>

        <div class="payment-layout">

            <div>

                <!-- TIMER -->

                <div class="timer-box">

                    <div class="timer-info">
                        <i class="fa-regular fa-clock"></i>

                        <div>
                            <strong data-ar="الوقت المتبقي للحجز"
                                data-en="Time remaining">
                                الوقت المتبقي للحجز
                            </strong>

                            <small data-ar="يرجى إتمام الدفع قبل انتهاء المهلة"
                                data-en="Please complete payment before expiration">
                                يرجى إتمام الدفع قبل انتهاء المهلة
                            </small>
                        </div>
                    </div>

                    <div class="timer"
                        id="timer"
                        data-remaining="{{ $remainingSeconds }}">
                        00:00
                    </div>

                </div>

                <!-- PAYMENT PANEL -->
                <form method="POST" action="{{ route('payment.verify', $booking->id) }}">
                    @csrf
                    <section class="panel">

                        <h2 class="panel-title"
                            data-ar="اختر طريقة الدفع"
                            data-en="Choose Payment Method">
                            اختر طريقة الدفع
                        </h2>

                        <p class="panel-subtitle"
                            data-ar="حدد الطريقة المناسبة لإتمام طلبك."
                            data-en="Select your preferred payment method.">
                            حدد الطريقة المناسبة لإتمام طلبك.
                        </p>

                        <div class="method-list">

                            <div class="method selected"
                                data-method="card"
                                onclick="selectMethod(this)">

                                <div class="method-radio"></div>

                                <div class="method-icon">
                                    <i class="fa-regular fa-credit-card"></i>
                                </div>

                                <div class="method-details">
                                    <strong data-ar="بطاقة بنكية"
                                        data-en="Credit / Debit Card">
                                        بطاقة بنكية
                                    </strong>

                                    <small data-ar="Visa و Mastercard"
                                        data-en="Visa and Mastercard">
                                        Visa و Mastercard
                                    </small>
                                </div>

                                <div class="method-brands">
                                    <span class="brand visa">VISA</span>
                                    <span class="brand master">MC</span>
                                </div>

                            </div>

                            <div class="method"
                                data-method="apple"
                                onclick="selectMethod(this)">

                                <div class="method-radio"></div>

                                <div class="method-icon">
                                    <i class="fa-brands fa-apple"></i>
                                </div>

                                <div class="method-details">
                                    <strong>Apple Pay</strong>

                                    <small data-ar="الدفع باستخدام Apple Pay"
                                        data-en="Pay with Apple Pay">
                                        الدفع باستخدام Apple Pay
                                    </small>
                                </div>

                            </div>

                            <div class="method"
                                data-method="google"
                                onclick="selectMethod(this)">

                                <div class="method-radio"></div>

                                <div class="method-icon">
                                    <i class="fa-brands fa-google"></i>
                                </div>

                                <div class="method-details">
                                    <strong>Google Pay</strong>

                                    <small data-ar="الدفع باستخدام Google Pay"
                                        data-en="Pay with Google Pay">
                                        الدفع باستخدام Google Pay
                                    </small>
                                </div>

                            </div>

                        </div>

                        <!-- CARD PREVIEW -->

                        <div class="card-preview" id="cardPreview">

                            <div class="card-preview-top">
                                <span>PLATINUM EXPERIENCE</span>
                                <div class="card-chip"></div>
                            </div>

                            <div class="card-number" id="previewNumber">
                                •••• &nbsp; •••• &nbsp; •••• &nbsp; ••••
                            </div>

                            <div class="card-bottom">

                                <div>
                                    <span data-ar="اسم حامل البطاقة"
                                        data-en="CARD HOLDER">
                                        اسم حامل البطاقة
                                    </span>

                                    <strong id="previewHolder">YOUR NAME</strong>
                                </div>

                                <div>
                                    <span data-ar="تاريخ الانتهاء"
                                        data-en="EXPIRES">
                                        تاريخ الانتهاء
                                    </span>

                                    <strong id="previewExpiry">MM / YY</strong>
                                </div>

                            </div>

                        </div>

                        <div class="card-fields" id="cardFields">

                            <div class="field">
                                <label data-ar="رقم البطاقة" data-en="Card Number">
                                    رقم البطاقة
                                </label>

                                <input
                                    type="text"
                                    id="cardNumber"
                                    name="cardNumber"
                                    class="ltr"
                                    placeholder="0000 0000 0000 0000"
                                    maxlength="19"
                                    inputmode="numeric"
                                    autocomplete="cc-number"
                                    spellcheck="false">

                                <small class="field-error" id="cardNumberError"></small>
                            </div>

                            <div class="field">
                                <label data-ar="اسم حامل البطاقة" data-en="Cardholder Name">
                                    اسم حامل البطاقة
                                </label>

                                <input
                                    type="text"
                                    id="cardHolder"
                                    name="cardHolder"
                                    placeholder="YOUR NAME"
                                    maxlength="40"
                                    autocomplete="cc-name">

                                <small class="field-error" id="cardHolderError"></small>
                            </div>

                            <div class="field-row">

                                <div class="field">
                                    <label data-ar="تاريخ الانتهاء" data-en="Expiry Date">
                                        تاريخ الانتهاء
                                    </label>

                                    <input
                                        type="text"
                                        id="cardExpiry"
                                        name="cardExpiry"
                                        class="ltr"
                                        placeholder="MM/YY"
                                        maxlength="5"
                                        inputmode="numeric"
                                        autocomplete="cc-exp">

                                    <small class="field-error" id="cardExpiryError"></small>
                                </div>

                                <div class="field">
                                    <label data-ar="رمز الأمان" data-en="Security Code">
                                        رمز الأمان
                                    </label>

                                    <input
                                        type="password"
                                        id="cardCvv"
                                        name="cardCvv"
                                        class="ltr"
                                        placeholder="•••"
                                        maxlength="3"
                                        inputmode="numeric"
                                        autocomplete="cc-csc">

                                    <small class="field-error" id="cardCvvError"></small>
                                </div>

                            </div>
                        </div>

                        <div class="demo-notice">
                            <i class="fa-solid fa-circle-info"></i>

                            <span
                                data-ar="يرجى إدخال بيانات البطاقة البنكية الصحيحة لإتمام عملية الدفع وتأكيد الحجز. تأكد من صحة جميع البيانات قبل المتابعة."
                                data-en="Please enter valid bank card details to complete your payment and confirm your booking. Make sure all information is correct before proceeding.">
                                يرجى إدخال بيانات البطاقة البنكية الصحيحة لإتمام عملية الدفع وتأكيد الحجز. تأكد من صحة جميع البيانات قبل المتابعة.
                            </span>
                        </div>

                        <!-- FIXED PAYMENT BAR -->

                        <div class="fixed-checkout">

                            <div class="fixed-inner">

                                <div class="fixed-total">
                                    <small data-ar="المبلغ المطلوب"
                                        data-en="Amount Due">
                                        المبلغ المطلوب
                                    </small>

                                    <strong>
                                        {{ number_format($total, 2) }}
                                        {{ $currency }}
                                    </strong>
                                </div>

                                <button type="submit"
                                    class="pay-button"
                                    id="payButton">

                                    <i class="fa-solid fa-lock"></i>

                                    <span data-ar="تأكيد ومتابعة الدفع"
                                        data-en="Confirm & Continue">
                                        تأكيد ومتابعة الدفع
                                    </span>

                                </button>

                            </div>

                        </div>

                    </section>
                </form>

            </div>

            <!-- ORDER SUMMARY -->

            <aside class="panel order-panel">

                <h2 class="panel-title"
                    data-ar="ملخص الحجز"
                    data-en="Booking Summary">
                    ملخص الحجز
                </h2>

                <p class="panel-subtitle"
                    data-ar="راجع تفاصيل طلبك قبل المتابعة."
                    data-en="Review your booking details.">
                    راجع تفاصيل طلبك قبل المتابعة.
                </p>

                <div class="event-image"
                    @if($eventImageUrl)
                    style="background-image:
                        linear-gradient(0deg,rgba(0,0,0,.65),transparent),
                        url('{{ $eventImageUrl }}');"
                    @endif>

                    <span
                        data-ar="{{ $eventTitleAr }}"
                        data-en="{{ $eventTitleEn }}">
                        {{ $eventTitleAr }}
                    </span>

                </div>

                <div class="event-info">

                    <div class="info-line">
                        <i class="fa-regular fa-calendar"></i>
                        <span>
                            {{ $event->start_at?->translatedFormat('d F Y') ?? '—' }}
                        </span>
                    </div>

                    <div class="info-line">
                        <i class="fa-regular fa-clock"></i>
                        <span>
                            {{ $event->start_at?->format('h:i A') ?? '—' }}
                        </span>
                    </div>

                    <div class="info-line">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>{{ $venueName }}</span>
                    </div>

                    <div class="info-line">
                        <i class="fa-solid fa-receipt"></i>
                        <span>
                            {{ $booking->booking_number }}
                        </span>
                    </div>

                </div>

                <h3 class="order-title"
                    data-ar="تفاصيل التذاكر"
                    data-en="Ticket Details">
                    تفاصيل التذاكر
                </h3>

                @forelse($booking->items as $item)

                <div class="ticket-line">

                    <span>
                        {{ $item->ticket_type_name_ar
                                ?? $item->ticket_type_name_en
                                ?? 'Ticket' }}

                        @if($item->seat_label)
                        - {{ $item->seat_label }}
                        @endif
                    </span>

                    <strong>
                        {{ number_format((float) $item->line_total, 2) }}
                        {{ $currency }}
                    </strong>

                </div>

                @empty

                <div class="ticket-line">
                    <span>لا توجد تذاكر في هذا الحجز</span>
                </div>

                @endforelse

                <div class="ticket-line">
                    <span data-ar="المجموع الفرعي"
                        data-en="Subtotal">
                        المجموع الفرعي
                    </span>

                    <strong>
                        {{ number_format($subtotal, 2) }}
                        {{ $currency }}
                    </strong>
                </div>

                <div class="ticket-line">
                    <span data-ar="رسوم الخدمة"
                        data-en="Service Fee">
                        رسوم الخدمة
                    </span>

                    <strong>
                        {{ number_format($serviceFee, 2) }}
                        {{ $currency }}
                    </strong>
                </div>

                <div class="ticket-line">
                    <span data-ar="الخصم"
                        data-en="Discount">
                        الخصم
                    </span>

                    <strong>
                        {{ number_format((float) $booking->discount_total, 2) }}
                        {{ $currency }}
                    </strong>
                </div>

                <div class="total-divider"></div>

                <div class="total-line">
                    <span data-ar="الإجمالي النهائي"
                        data-en="Total Amount">
                        الإجمالي النهائي
                    </span>

                    <strong>
                        {{ number_format($total, 2) }}
                        <span class="currency">{{ $currency }}</span>
                    </strong>
                </div>



            </aside>

        </div>

    </main>



    <div class="toast" id="toast"></div>

</div>

@endsection


@section('scripts')

<script>
    (function() {
        'use strict';

        const paymentPage = document.getElementById('paymentPage');

        if (!paymentPage) {
            return;
        }

        /* LANGUAGE */

        let currentLanguage = 'ar';

        window.toggleLanguage = function() {

            currentLanguage = currentLanguage === 'ar' ? 'en' : 'ar';

            paymentPage.classList.toggle('en', currentLanguage === 'en');

            document.documentElement.lang = currentLanguage;
            document.documentElement.dir =
                currentLanguage === 'ar' ? 'rtl' : 'ltr';

            paymentPage.querySelectorAll('[data-ar]').forEach(element => {
                element.textContent = element.dataset[currentLanguage];
            });

            const langText = document.getElementById('langText');

            if (langText) {
                langText.textContent =
                    currentLanguage === 'ar' ? 'EN' : 'AR';
            }
        };


        /* PAYMENT METHOD */

        let selectedMethod = 'card';

        window.selectMethod = function(element) {

            paymentPage.querySelectorAll('.method').forEach(method => {
                method.classList.remove('selected');
            });

            element.classList.add('selected');

            selectedMethod = element.dataset.method;

            const isCard = selectedMethod === 'card';

            document.getElementById('cardFields').hidden = !isCard;
            document.getElementById('cardPreview').hidden = !isCard;
        };


        /* CARD PREVIEW - DEMO ONLY */

        const cardNumber = document.getElementById('cardNumber');
        const cardHolder = document.getElementById('cardHolder');
        const cardExpiry = document.getElementById('cardExpiry');
        const cardCvv = document.getElementById('cardCvv');

        if (cardNumber) {
            cardNumber.addEventListener('input', function() {

                let value = this.value
                    .replace(/\D/g, '')
                    .slice(0, 16);

                this.value = value
                    .replace(/(.{4})/g, '$1 ')
                    .trim();

                document.getElementById('previewNumber').textContent =
                    this.value || '•••• •••• •••• ••••';
            });
        }

        if (cardHolder) {
            cardHolder.addEventListener('input', function() {

                document.getElementById('previewHolder').textContent =
                    this.value.trim().toUpperCase() || 'YOUR NAME';
            });
        }

        if (cardExpiry) {
            cardExpiry.addEventListener('input', function() {

                let value = this.value
                    .replace(/\D/g, '')
                    .slice(0, 4);

                if (value.length > 2) {
                    value = value.slice(0, 2) + '/' + value.slice(2);
                }

                this.value = value;

                document.getElementById('previewExpiry').textContent =
                    value || 'MM / YY';
            });
        }

        if (cardCvv) {
            cardCvv.addEventListener('input', function() {
                this.value = this.value
                    .replace(/\D/g, '')
                    .slice(0, 4);
            });
        }


        /* TOAST */

        window.showToast = function(message) {

            const toast = document.getElementById('toast');

            toast.textContent = message;
            toast.classList.add('show');

            clearTimeout(window.paymentToastTimer);

            window.paymentToastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        };


        /* BOOKING TIMER */

        let remainingTime = Number(
            document.getElementById('timer')?.dataset.remaining || 0
        );

        const timerElement = document.getElementById('timer');
        const payButton = document.getElementById('payButton');

        function updateTimer() {

            const minutes = Math.floor(remainingTime / 60);
            const seconds = remainingTime % 60;

            timerElement.textContent =
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');

            if (remainingTime <= 0) {

                clearInterval(timerInterval);

                payButton.disabled = true;

                showToast(
                    currentLanguage === 'ar' ?
                    'انتهت مهلة الحجز.' :
                    'Your booking has expired.'
                );

                return;
            }

            remainingTime--;
        }

        updateTimer();

        const timerInterval = setInterval(updateTimer, 1000);


        /* DEMO PAYMENT */

        window.processPayment = function() {

            if (remainingTime <= 0) {

                showToast(
                    currentLanguage === 'ar' ?
                    'انتهت مهلة الحجز.' :
                    'Your booking has expired.'
                );

                return;
            }

            const methodNames = {
                card: currentLanguage === 'ar' ?
                    'البطاقة البنكية' : 'Bank Card',

                apple: 'Apple Pay',
                google: 'Google Pay'
            };

        };

    })();

    document.addEventListener('DOMContentLoaded', function() {

        const cardNumber = document.getElementById('cardNumber');
        const cardHolder = document.getElementById('cardHolder');
        const cardExpiry = document.getElementById('cardExpiry');
        const cardCvv = document.getElementById('cardCvv');

        if (!cardNumber || !cardHolder || !cardExpiry || !cardCvv) {
            return;
        }

        function setFieldStatus(input, errorId, message) {
            const errorElement = document.getElementById(errorId);

            input.classList.remove('input-error', 'input-valid');

            if (message) {
                input.classList.add('input-error');
                errorElement.textContent = message;
                return false;
            }

            input.classList.add('input-valid');
            errorElement.textContent = '';

            return true;
        }

        // Luhn algorithm
        function validateLuhn(number) {
            let sum = 0;
            let alternate = false;

            for (let i = number.length - 1; i >= 0; i--) {
                let digit = parseInt(number[i], 10);

                if (alternate) {
                    digit *= 2;

                    if (digit > 9) {
                        digit -= 9;
                    }
                }

                sum += digit;
                alternate = !alternate;
            }

            return sum % 10 === 0;
        }

        // Card number validation
        function validateCardNumber() {
            const number = cardNumber.value.replace(/\s/g, '');

            if (!/^[45]\d{15}$/.test(number)) {
                return setFieldStatus(
                    cardNumber,
                    'cardNumberError',
                    'رقم البطاقة يجب أن يتكون من 16 رقمًا ويبدأ بـ 4 أو 5.'
                );
            }

            if (!validateLuhn(number)) {
                return setFieldStatus(
                    cardNumber,
                    'cardNumberError',
                    'رقم البطاقة غير صحيح، يرجى التحقق منه.'
                );
            }

            return setFieldStatus(cardNumber, 'cardNumberError', '');
        }

        // Cardholder validation
        function validateCardHolder() {
            const name = cardHolder.value.trim();

            if (name.length < 3) {
                return setFieldStatus(
                    cardHolder,
                    'cardHolderError',
                    'يرجى إدخال اسم حامل البطاقة بشكل صحيح.'
                );
            }

            if (!/^[\p{L}\p{M} .'-]+$/u.test(name)) {
                return setFieldStatus(
                    cardHolder,
                    'cardHolderError',
                    'الاسم يحتوي على أحرف غير مسموح بها.'
                );
            }

            return setFieldStatus(cardHolder, 'cardHolderError', '');
        }

        // Expiry date validation
        function validateExpiry() {
            const value = cardExpiry.value.trim();

            if (!/^(0[1-9]|1[0-2])\/\d{2}$/.test(value)) {
                return setFieldStatus(
                    cardExpiry,
                    'cardExpiryError',
                    'أدخل تاريخ الانتهاء بصيغة MM/YY.'
                );
            }

            const parts = value.split('/');
            const month = parseInt(parts[0], 10);
            const year = 2000 + parseInt(parts[1], 10);

            const now = new Date();
            const currentMonth = now.getMonth() + 1;
            const currentYear = now.getFullYear();

            if (
                year < currentYear ||
                (year === currentYear && month < currentMonth)
            ) {
                return setFieldStatus(
                    cardExpiry,
                    'cardExpiryError',
                    'البطاقة منتهية الصلاحية.'
                );
            }

            return setFieldStatus(cardExpiry, 'cardExpiryError', '');
        }

        // CVV validation
        function validateCvv() {
            const cvv = cardCvv.value.trim();

            if (!/^\d{3}$/.test(cvv)) {
                return setFieldStatus(
                    cardCvv,
                    'cardCvvError',
                    'رمز الأمان يجب أن يتكون من 3 أرقام.'
                );
            }

            return setFieldStatus(cardCvv, 'cardCvvError', '');
        }

        // Format card number
        cardNumber.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '').slice(0, 16);

            this.value = value.replace(/(\d{4})(?=\d)/g, '$1 ');

            validateCardNumber();
        });

        // Allow letters and spaces in cardholder name
        cardHolder.addEventListener('input', function() {
            validateCardHolder();
        });

        // Format expiry date
        cardExpiry.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '').slice(0, 4);

            if (value.length > 2) {
                value = value.slice(0, 2) + '/' + value.slice(2);
            }

            this.value = value;

            validateExpiry();
        });

        // CVV: exactly 3 numeric digits
        cardCvv.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 3);

            validateCvv();
        });

        // Validate all fields before continuing
        window.validatePaymentCard = function() {

            const results = [
                validateCardNumber(),
                validateCardHolder(),
                validateExpiry(),
                validateCvv()
            ];

            const isValid = results.every(Boolean);

            if (!isValid) {
                const firstError = document.querySelector('.input-error');

                if (firstError) {
                    firstError.focus();
                    firstError.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }

            return isValid;
        };

    });
</script>

@endsection