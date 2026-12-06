@extends('frontend.layouts.app')

@section('title', 'مراجعة الحجز | PLATINUM EXPERIENCE')

@section('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>
    :root {
        --review-bg: #090812;
        --review-panel: #13111e;
        --review-panel2: #1a1727;
        --review-purple: #a855f7;
        --review-purple2: #7828d8;
        --review-text: #fff;
        --review-muted: #9691a8;
        --review-border: rgba(255, 255, 255, .09);
        --review-green: #35d6a0;
        --review-gold: #f4c76b;
    }

    .review-page {
        direction: rtl;
        background:
            radial-gradient(ellipse at 15% 0%, rgba(125, 45, 190, .12), transparent 35%),
            var(--review-bg);
        color: var(--review-text);
        font-family: 'Cairo', sans-serif;
        min-height: 100vh;
        padding: 35px 0 55px;
    }

    .review-page * {
        box-sizing: border-box;
    }

    .review-container {
        width: min(1160px, 92%);
        margin: auto;
    }

    .review-breadcrumb {
        display: flex;
        gap: 10px;
        color: var(--review-muted);
        font-size: 12px;
        margin-bottom: 27px;
        flex-wrap: wrap;
    }

    .review-breadcrumb a:hover {
        color: #fff;
    }

    .review-breadcrumb .active {
        color: #fff;
    }

    .review-heading {
        margin-bottom: 25px;
    }

    .review-heading h1 {
        font-size: clamp(24px, 3vw, 32px);
        font-weight: 900;
        margin: 0;
    }

    .review-heading p {
        color: var(--review-muted);
        font-size: 13px;
        margin-top: 6px;
    }

    .review-steps {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 30px;
        overflow-x: auto;
        padding-bottom: 7px;
    }

    .review-step {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        color: var(--review-muted);
        font-size: 12px;
    }

    .review-step b {
        width: 31px;
        height: 31px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #211d2e;
        border: 1px solid var(--review-border);
    }

    .review-step.done b {
        background: var(--review-purple2);
        color: #fff;
    }

    .review-step.current {
        color: #fff;
    }

    .review-step.current b {
        border-color: var(--review-purple);
        color: #d8b4fe;
        background: rgba(168, 85, 247, .12);
    }

    .review-step-line {
        height: 1px;
        min-width: 25px;
        flex: 1;
        background: var(--review-border);
    }

    .review-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 22px;
        align-items: start;
    }

    .review-card {
        background: linear-gradient(145deg, rgba(25, 22, 39, .98), rgba(17, 15, 28, .98));
        border: 1px solid var(--review-border);
        border-radius: 18px;
        padding: 23px;
        margin-bottom: 18px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, .13);
    }

    .review-card-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
    }

    .review-card-title h2 {
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .review-card-title h2 i {
        color: var(--review-purple);
        margin-left: 9px;
    }

    .review-subtitle {
        font-size: 11px;
        color: var(--review-muted);
        margin-top: 5px;
    }

    .review-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(168, 85, 247, .13);
        color: #c78bff;
        border-radius: 7px;
        padding: 5px 10px;
        font-size: 10px;
        font-weight: 800;
    }

    .review-event {
        display: flex;
        gap: 16px;
        align-items: center;
    }

    .review-event-image {
        width: 120px;
        height: 120px;
        flex-shrink: 0;
        object-fit: cover;
        border-radius: 13px;
        background: #292337;
    }

    .review-event-placeholder {
        width: 120px;
        height: 120px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: linear-gradient(145deg, #342047, #171020);
        color: #c78bff;
        font-size: 32px;
    }

    .review-event h3 {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 10px;
    }

    .review-event p {
        color: var(--review-muted);
        font-size: 12px;
        margin: 6px 0;
    }

    .review-event p i {
        width: 19px;
        color: var(--review-purple);
    }

    .review-ticket {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid var(--review-border);
    }

    .review-ticket:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .review-ticket-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .review-seat-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 11px;
        background: rgba(168, 85, 247, .13);
        color: #c78bff;
        display: grid;
        place-items: center;
    }

    .review-ticket-info strong {
        font-size: 13px;
        display: block;
    }

    .review-ticket-info small {
        display: block;
        font-size: 11px;
        color: var(--review-muted);
        margin-top: 3px;
    }

    .review-ticket-price {
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    .review-empty {
        padding: 24px;
        text-align: center;
        color: var(--review-muted);
        font-size: 12px;
        border: 1px dashed var(--review-border);
        border-radius: 12px;
    }

    .review-empty i {
        display: block;
        font-size: 27px;
        color: var(--review-purple);
        margin-bottom: 10px;
    }

    .review-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 17px;
    }

    .review-field.full {
        grid-column: 1/-1;
    }

    .review-field label {
        display: block;
        font-size: 12px;
        color: #d2cde0;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .review-field input,
    .review-field select {
        width: 100%;
        height: 49px;
        padding: 0 13px;
        border-radius: 10px;
        border: 1px solid var(--review-border);
        background: #0e0c17;
        color: #fff;
        outline: none;
        font-family: inherit;
        transition: .2s;
    }

    .review-field input:focus,
    .review-field select:focus {
        border-color: var(--review-purple);
        box-shadow: 0 0 0 3px rgba(168, 85, 247, .1);
    }

    .review-field input::placeholder {
        color: #777184;
    }

    .review-field select option {
        background: #171423;
        color: white;
    }

    .review-input-icon {
        position: relative;
    }

    .review-input-icon input {
        padding-left: 42px;
    }

    .review-input-icon i {
        position: absolute;
        left: 14px;
        top: 17px;
        color: #817995;
        font-size: 14px;
    }

    .review-identity {
        margin-top: 20px;
        padding: 17px;
        border: 1px solid rgba(168, 85, 247, .2);
        background: rgba(168, 85, 247, .055);
        border-radius: 13px;
    }

    .review-identity-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 15px;
    }

    .review-identity-icon {
        width: 39px;
        height: 39px;
        border-radius: 10px;
        background: rgba(168, 85, 247, .16);
        color: #c78bff;
        display: grid;
        place-items: center;
    }

    .review-identity-heading strong {
        font-size: 13px;
    }

    .review-identity-heading p {
        font-size: 10px;
        color: var(--review-muted);
        margin-top: 3px;
    }

    .review-identity-grid {
        display: grid;
        grid-template-columns: 170px 1fr;
        gap: 13px;
    }

    .review-field small {
        display: block;
        color: var(--review-muted);
        font-size: 10px;
        margin-top: 7px;
        line-height: 1.7;
    }

    .review-notice {
        background: rgba(53, 214, 160, .07);
        border: 1px solid rgba(53, 214, 160, .16);
        color: #9ce9ce;
        padding: 13px;
        border-radius: 10px;
        font-size: 11px;
        line-height: 1.8;
        margin: 18px 0;
    }

    .review-terms {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: var(--review-muted);
        font-size: 11px;
        line-height: 1.8;
        margin: 18px 0;
        cursor: pointer;
    }

    .review-terms input {
        accent-color: var(--review-purple);
        margin-top: 5px;
    }

    .review-privacy {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: #a9a2ba;
        font-size: 10px;
        line-height: 1.8;
        margin-top: 13px;
    }

    .review-privacy i {
        color: var(--review-green);
        margin-top: 3px;
    }

    .review-summary {
        position: sticky;
        top: 95px;
    }

    .review-summary-card {
        padding: 23px;
    }

    .review-summary-title {
        font-size: 17px;
        font-weight: 900;
        margin-bottom: 20px;
    }

    .review-summary-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 12px;
        color: var(--review-muted);
        margin: 15px 0;
    }

    .review-summary-row strong {
        color: #fff;
    }

    .review-summary-row.total {
        border-top: 1px solid var(--review-border);
        padding-top: 18px;
        margin-top: 20px;
        color: #fff;
        font-size: 15px;
        font-weight: 800;
    }

    .review-summary-row.total strong {
        color: #c78bff;
        font-size: 23px;
    }

    .review-currency {
        font-size: 11px;
        color: var(--review-muted);
    }

    .review-notice-small {
        background: rgba(53, 214, 160, .07);
        border: 1px solid rgba(53, 214, 160, .16);
        color: #9ce9ce;
        padding: 13px;
        border-radius: 10px;
        font-size: 11px;
        line-height: 1.8;
        margin: 18px 0;
    }

    .review-back {
        display: block;
        text-align: center;
        margin-top: 17px;
        color: var(--review-muted);
        font-size: 12px;
    }

    .review-back:hover {
        color: #fff;
    }

    .review-payment-icons {
        display: flex;
        justify-content: center;
        gap: 13px;
        margin-top: 18px;
        color: #aaa;
        font-size: 23px;
    }

    .review-fixed {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        z-index: 100;
        padding: 13px 4%;
        padding-bottom: calc(13px + env(safe-area-inset-bottom));
        background: rgba(13, 11, 23, .96);
        border-top: 1px solid rgba(168, 85, 247, .22);
        backdrop-filter: blur(20px);
        box-shadow: 0 -10px 35px rgba(0, 0, 0, .4);
    }

    .review-fixed-inner {
        max-width: 1160px;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .review-fixed-total small {
        display: block;
        color: #9691a8;
        font-size: 11px;
    }

    .review-fixed-total strong {
        display: block;
        color: #fff;
        font-size: 22px;
        font-weight: 900;
    }

    .review-fixed-total strong span {
        color: #c78bff;
        font-size: 12px;
    }

    .review-submit {
        width: 300px;
        max-width: 55%;
        height: 53px;
        border: 0;
        border-radius: 11px;
        background: linear-gradient(110deg, #a855f7, #7225ce);
        color: white;
        font-family: inherit;
        font-size: 14px;
        font-weight: 900;
        cursor: pointer;
        transition: .25s;
        box-shadow: 0 7px 22px rgba(132, 54, 210, .2);
    }

    .review-submit:hover {
        transform: translateY(-2px);
        filter: brightness(1.12);
    }

    .review-submit:disabled {
        opacity: .5;
        cursor: not-allowed;
        transform: none;
    }

    .review-submit i {
        margin-right: 8px;
    }

    .review-toast {
        position: fixed;
        bottom: 110px;
        left: 50%;
        transform: translate(-50%, 20px);
        background: #211d2e;
        border: 1px solid var(--review-border);
        padding: 13px 20px;
        border-radius: 10px;
        font-size: 12px;
        opacity: 0;
        pointer-events: none;
        transition: .3s;
        z-index: 150;
        width: max-content;
        max-width: 90%;
        text-align: center;
    }

    .review-toast.show {
        opacity: 1;
        transform: translate(-50%, 0);
    }

    @media(max-width:850px) {
        .review-layout {
            grid-template-columns: 1fr;
        }

        .review-summary {
            position: static;
        }
    }

    @media(max-width:520px) {
        .review-page {
            padding-top: 25px;
        }

        .review-heading h1 {
            font-size: 24px;
        }

        .review-card {
            padding: 16px;
        }

        .review-event-image,
        .review-event-placeholder {
            width: 90px;
            height: 100px;
        }

        .review-event h3 {
            font-size: 14px;
        }

        .review-form-grid {
            grid-template-columns: 1fr;
        }

        .review-field.full {
            grid-column: auto;
        }

        .review-identity-grid {
            grid-template-columns: 1fr;
        }

        .review-fixed-inner {
            gap: 12px;
        }

        .review-fixed-total strong {
            font-size: 18px;
        }

        .review-submit {
            width: auto;
            max-width: none;
            flex: 1;
            height: 49px;
            font-size: 12px;
        }
    }
</style>
@endsection

@section('content')

@php
$rawSeats = session('booking.selected_seats', []);
$rawTickets = session('booking.selected_tickets', []);

if (is_string($rawSeats)) {
$rawSeats = json_decode($rawSeats, true) ?: [];
}

if (is_string($rawTickets)) {
$rawTickets = json_decode($rawTickets, true) ?: [];
}

$rawSeats = collect($rawSeats);
$ticketTypes = $event->ticketTypes ?? collect();
$ticketMap = $ticketTypes->keyBy('id');

$selectedSeats = $rawSeats->map(function ($seat) use ($ticketMap) {
$ticketId = data_get($seat, 'ticket_type_id');
$ticket = $ticketMap->get($ticketId);

return [
'seat_id' => data_get($seat, 'seat_id'),
'zone' => data_get($seat, 'zone', data_get($seat, 'category', '')),
'row' => data_get($seat, 'row', ''),
'number' => data_get($seat, 'number', ''),
'ticket_type_id' => $ticketId,
'ticket_name' => $ticket?->name_ar ?? $ticket?->name_en ?? 'تذكرة',
'price' => (float) ($ticket?->price ?? 0),
'currency' => $ticket?->currency ?? 'AED',
];
});

$subtotal = $selectedSeats->sum('price');

$serviceFee = (float) session('booking.service_fee', 0);
$tax = (float) session('booking.tax', 0);
$total = $subtotal + $serviceFee + $tax;

$currency = $selectedSeats->first()['currency'] ?? 'AED';

$eventImage = $event->cover_image ?? $event->thumbnail ?? null;

$eventDate = $event->start_at ?? null;
$eventTime = $event->start_at
? $event->start_at->format('h:i A')
: null;

$eventTitle = $event->title_ar ?? $event->title_en ?? 'الفعالية';

$eventVenue = data_get($event, 'venue.name_ar')
?? data_get($event, 'venue.name')
?? 'سيتم تحديد الموقع';

$eventCity = data_get($event, 'city.name_ar')
?? data_get($event, 'city.name')
?? '';
@endphp

<div class="review-page">
    <div class="review-container">

        <div class="review-breadcrumb">
            <a href="{{ url('/') }}">الرئيسية</a>
            <span>/</span>
            <a href="{{ route('events.show', $event->id) }}">الفعالية</a>
            <span>/</span>
            <a href="{{ route('booking.show', $event->id) }}">اختيار المقاعد</a>
            <span>/</span>
            <span class="active">مراجعة الحجز</span>
        </div>

        <div class="review-heading">
            <h1>مراجعة الحجز</h1>
            <p>أكمل بياناتك وتأكد من تفاصيل التذاكر قبل الانتقال إلى الخطوة التالية.</p>
        </div>

        <div class="review-steps">
            <div class="review-step done">
                <b><i class="fa-solid fa-check"></i></b>
                اختيار الفعالية
            </div>

            <div class="review-step-line"></div>

            <div class="review-step done">
                <b><i class="fa-solid fa-check"></i></b>
                اختيار المقاعد
            </div>

            <div class="review-step-line"></div>

            <div class="review-step current">
                <b>3</b>
                مراجعة الحجز
            </div>

            <div class="review-step-line"></div>

            <div class="review-step">
                <b>4</b>
                الدفع
            </div>
        </div>

        <div class="review-layout">

            <section>

                {{-- تفاصيل الفعالية --}}
                <div class="review-card">
                    <div class="review-card-title">
                        <div>
                            <h2><i class="fa-solid fa-calendar-star"></i> تفاصيل الفعالية</h2>
                            <p class="review-subtitle">معلومات الفعالية التي اخترتها</p>
                        </div>
                        <span class="review-tag">
                            <i class="fa-solid fa-circle-check"></i>
                            فعالية مختارة
                        </span>
                    </div>

                    <div class="review-event">
                        @if($eventImage)
                        <img
                            class="review-event-image"
                            src="{{ preg_match('/^https?:\/\//', $eventImage) ? $eventImage : asset('storage/' . $eventImage) }}"
                            alt="{{ $eventTitle }}">
                        @else
                        <div class="review-event-placeholder">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        @endif

                        <div>
                            <h3>{{ $eventTitle }}</h3>

                            @if($eventDate)
                            <p>
                                <i class="fa-regular fa-calendar"></i>
                                {{ $eventDate->format('d/m/Y') }}
                            </p>
                            @endif

                            @if($eventTime)
                            <p>
                                <i class="fa-regular fa-clock"></i>
                                {{ $eventTime }}
                            </p>
                            @endif

                            <p>
                                <i class="fa-solid fa-location-dot"></i>
                                {{ $eventVenue }}{{ $eventCity ? '، ' . $eventCity : '' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- التذاكر والمقاعد --}}
                <div class="review-card">
                    <div class="review-card-title">
                        <div>
                            <h2><i class="fa-solid fa-ticket"></i> التذاكر والمقاعد</h2>
                            <p class="review-subtitle">راجع الفئات والمقاعد المحددة</p>
                        </div>

                        <span class="review-tag">
                            {{ $selectedSeats->count() }} تذكرة
                        </span>
                    </div>

                    @forelse($selectedSeats as $seat)
                    <div class="review-ticket">
                        <div class="review-ticket-info">
                            <div class="review-seat-icon">
                                <i class="fa-solid fa-couch"></i>
                            </div>

                            <div>
                                <strong>{{ $seat['ticket_name'] }}</strong>
                                <small>
                                    {{ $seat['zone'] }}
                                    @if($seat['row'] !== '')
                                    · الصف {{ $seat['row'] }}
                                    @endif
                                    @if($seat['number'] !== '')
                                    · المقعد {{ $seat['number'] }}
                                    @endif
                                </small>
                            </div>
                        </div>

                        <div class="review-ticket-price">
                            {{ number_format($seat['price'], 2) }} {{ $seat['currency'] }}
                        </div>
                    </div>
                    @empty
                    <div class="review-empty">
                        <i class="fa-solid fa-chair"></i>
                        لم يتم العثور على مقاعد مختارة.
                        <br>
                        ارجع إلى صفحة اختيار المقاعد وحدد مقاعدك أولاً.
                        <a class="review-back" href="{{ route('booking.show', $event->id) }}">
                            العودة لاختيار المقاعد
                        </a>
                    </div>
                    @endforelse
                </div>

                {{-- بيانات العميل --}}
                <div class="review-card">
                    <div class="review-card-title">
                        <div>
                            <h2><i class="fa-solid fa-user-pen"></i> بيانات صاحب الحجز</h2>
                            <p class="review-subtitle">أدخل بيانات التواصل الخاصة بصاحب الحجز</p>
                        </div>
                    </div>

                    <form
                        id="bookingForm"
                        method="POST"
                        action="{{ route('booking.confirm', $event->id) }}">
                        @csrf

                        <div class="review-form-grid">

                            <div class="review-field">
                                <label>الاسم الأول *</label>
                                <input
                                    type="text"
                                    name="first_name"
                                    value="{{ old('first_name') }}"
                                    placeholder="الاسم الأول"
                                    autocomplete="given-name"
                                    minlength="2"
                                    maxlength="75"
                                    required>
                                @error('first_name')
                                <small style="color:#fb7185">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="review-field">
                                <label>اسم العائلة *</label>
                                <input
                                    type="text"
                                    name="last_name"
                                    value="{{ old('last_name') }}"
                                    placeholder="اسم العائلة"
                                    autocomplete="family-name"
                                    minlength="2"
                                    maxlength="75"
                                    required>
                                @error('last_name')
                                <small style="color:#fb7185">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="review-field">
                                <label>البريد الإلكتروني *</label>
                                <div class="review-input-icon">
                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder="example@email.com"
                                        autocomplete="email"
                                        maxlength="150"
                                        required>
                                    <i class="fa-regular fa-envelope"></i>
                                </div>
                                @error('email')
                                <small style="color:#fb7185">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="review-field">
                                <label>رقم الهاتف *</label>
                                <div class="review-input-icon">
                                    <input
                                        type="tel"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        placeholder="+971 50 000 0000"
                                        autocomplete="tel"
                                        minlength="7"
                                        maxlength="30"
                                        pattern="[0-9+() -]{7,30}"
                                        title="أدخل رقم هاتف صحيحاً"
                                        required>
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                @error('phone')
                                <small style="color:#fb7185">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <div class="review-identity">

                            <div class="review-identity-heading">
                                <div class="review-identity-icon">
                                    <i class="fa-solid fa-id-card"></i>
                                </div>

                                <div>
                                    <strong>معلومات الهوية الشخصية</strong>
                                    <p>أدخل بيانات وثيقة الهوية الخاصة بصاحب الحجز</p>
                                </div>
                            </div>

                            <div class="review-identity-grid">

                                <div class="review-field">
                                    <label>نوع الوثيقة *</label>

                                    <select name="identity_type" id="identityType" required>
                                        <option value="">اختر نوع الوثيقة</option>

                                        <option value="national_id"
                                            @selected(old('identity_type')==='national_id' )>
                                            هوية وطنية
                                        </option>

                                        <option value="passport"
                                            @selected(old('identity_type')==='passport' )>
                                            جواز سفر
                                        </option>
                                    </select>

                                    @error('identity_type')
                                    <small style="color:#fb7185">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="review-field">
                                    <label id="identityNumberLabel">رقم الهوية / الوثيقة *</label>

                                    <input
                                        type="text"
                                        name="identity_number"
                                        id="identityNumber"
                                        value="{{ old('identity_number') }}"
                                        placeholder="أدخل رقم الهوية أو الوثيقة"
                                        autocomplete="off"
                                        minlength="4"
                                        maxlength="30"
                                        required>

                                    <small id="identityHint">
                                        يرجى إدخال الرقم كما هو مكتوب في الوثيقة.
                                    </small>

                                    @error('identity_number')
                                    <small style="color:#fb7185">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                            <div class="review-notice">
                                <i class="fa-solid fa-circle-check"></i>
                                يرجى مراجعة جميع المعلومات قبل تأكيد الحجز.
                            </div>

                            <label class="review-terms">
                                <input
                                    type="checkbox"
                                    name="agree"
                                    value="1"
                                    id="agree"
                                    required>
                                <span>
                                    أوافق على شروط وأحكام الحجز وسياسة التذاكر.
                                </span>
                            </label>

                            @error('agree')
                            <small style="color:#fb7185">{{ $message }}</small>
                            @enderror

                            <div class="review-privacy">
                                <i class="fa-solid fa-lock"></i>
                                <span>
                                    تُستخدم البيانات المقدمة لأغراض الحجز والتحقق من هوية صاحب التذكرة عند الحاجة.
                                </span>
                            </div>

                        </div>
                    </form>
                </div>

            </section>

            {{-- ملخص الطلب --}}
            <aside class="review-summary">
                <div class="review-card review-summary-card">

                    <div class="review-summary-title">ملخص الطلب</div>

                    <div class="review-summary-row">
                        <span>عدد التذاكر</span>
                        <strong>{{ $selectedSeats->count() }}</strong>
                    </div>

                    <div class="review-summary-row">
                        <span>إجمالي التذاكر</span>
                        <strong>{{ number_format($subtotal, 2) }} {{ $currency }}</strong>
                    </div>

                    <div class="review-summary-row">
                        <span>رسوم الخدمة</span>
                        <strong>{{ number_format($serviceFee, 2) }} {{ $currency }}</strong>
                    </div>

                    <div class="review-summary-row">
                        <span>الضريبة</span>
                        <strong>{{ number_format($tax, 2) }} {{ $currency }}</strong>
                    </div>

                    <div class="review-summary-row total">
                        <span>الإجمالي النهائي</span>
                        <strong>
                            {{ number_format($total, 2) }}
                            <span class="review-currency">{{ $currency }}</span>
                        </strong>
                    </div>

                    <div class="review-notice-small">
                        <i class="fa-solid fa-shield-halved"></i>
                        راجع بياناتك ومقاعدك قبل متابعة عملية الحجز.
                    </div>

                    <a href="{{ route('booking.show', $event->id) }}" class="review-back">
                        <i class="fa-solid fa-arrow-right"></i>
                        العودة لتعديل المقاعد
                    </a>

                    <div class="review-payment-icons">
                        <i class="fa-brands fa-cc-visa"></i>
                        <i class="fa-brands fa-cc-mastercard"></i>
                        <i class="fa-brands fa-apple-pay"></i>
                    </div>

                </div>
            </aside>

        </div>
    </div>
</div>

{{-- الشريط السفلي --}}
<div class="review-fixed">
    <div class="review-fixed-inner">

        <div class="review-fixed-total">
            <small>إجمالي الحجز</small>
            <strong>
                {{ number_format($total, 2) }}
                <span>{{ $currency }}</span>
            </strong>
        </div>

        <button
            type="submit"
            form="bookingForm"
            class="review-submit"
            id="submitBooking"
            @disabled($selectedSeats->isEmpty())
            >
            تأكيد البيانات والمتابعة
            <i class="fa-solid fa-arrow-left"></i>
        </button>

    </div>
</div>

<div class="review-toast" id="reviewToast"></div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const form = document.getElementById('bookingForm');
        const submitButton = document.getElementById('submitBooking');

        const identityType = document.getElementById('identityType');
        const identityNumber = document.getElementById('identityNumber');
        const identityLabel = document.getElementById('identityNumberLabel');
        const identityHint = document.getElementById('identityHint');

        const agree = document.getElementById('agree');
        const toast = document.getElementById('reviewToast');

        if (!form || !submitButton) {
            return;
        }

        let toastTimer;

        function showToast(message) {
            if (!toast) return;

            toast.textContent = message;
            toast.classList.add('show');

            clearTimeout(toastTimer);

            toastTimer = setTimeout(function() {
                toast.classList.remove('show');
            }, 3500);
        }

        function updateIdentity() {

            if (identityType.value === 'passport') {

                identityLabel.textContent = 'رقم جواز السفر *';
                identityNumber.placeholder = 'أدخل رقم جواز السفر';
                identityNumber.maxLength = 30;
                identityNumber.minLength = 4;
                identityHint.textContent =
                    'أدخل رقم جواز السفر كما يظهر في الوثيقة.';

            } else if (identityType.value === 'national_id') {

                identityLabel.textContent = 'رقم الهوية الوطنية *';
                identityNumber.placeholder = 'أدخل رقم الهوية الوطنية';
                identityNumber.maxLength = 20;
                identityNumber.minLength = 4;
                identityHint.textContent =
                    'أدخل رقم الهوية الوطنية كما يظهر في الوثيقة.';

            } else {

                identityLabel.textContent = 'رقم الهوية / الوثيقة *';
                identityNumber.placeholder = 'أدخل رقم الهوية أو الوثيقة';
                identityHint.textContent =
                    'يرجى إدخال الرقم كما هو مكتوب في الوثيقة.';
            }
        }

        identityType.addEventListener('change', updateIdentity);

        form.querySelectorAll('input').forEach(function(input) {

            input.addEventListener('input', function() {
                input.setCustomValidity('');
            });

        });

        form.addEventListener('submit', function(event) {

            event.preventDefault();

            if (submitButton.disabled) {
                return;
            }

            // إزالة المسافات الزائدة من النصوص
            const firstName = form.querySelector('[name="first_name"]');
            const lastName = form.querySelector('[name="last_name"]');
            const email = form.querySelector('[name="email"]');
            const phone = form.querySelector('[name="phone"]');

            firstName.value = firstName.value.trim();
            lastName.value = lastName.value.trim();
            email.value = email.value.trim();
            phone.value = phone.value.trim();

            identityNumber.value = identityNumber.value.trim();

            // التحقق من الاسم الأول
            if (firstName.value.length < 2) {
                showToast('يرجى إدخال الاسم الأول بشكل صحيح');
                firstName.focus();
                return;
            }

            // التحقق من اسم العائلة
            if (lastName.value.length < 2) {
                showToast('يرجى إدخال اسم العائلة بشكل صحيح');
                lastName.focus();
                return;
            }

            // التحقق من البريد الإلكتروني
            if (!email.checkValidity()) {
                showToast('يرجى إدخال بريد إلكتروني صحيح');
                email.focus();
                return;
            }

            // التحقق من الهاتف
            if (!phone.checkValidity()) {
                showToast('يرجى إدخال رقم هاتف صحيح');
                phone.focus();
                return;
            }

            // التحقق من نوع الهوية
            if (!identityType.value) {
                showToast('يرجى تحديد نوع وثيقة الهوية');
                identityType.focus();
                return;
            }

            // التحقق من رقم الهوية
            if (identityNumber.value.length < 4) {
                showToast('يرجى إدخال رقم الهوية أو الوثيقة بشكل صحيح');
                identityNumber.focus();
                return;
            }

            // التحقق من الموافقة
            if (!agree.checked) {
                showToast('يجب الموافقة على شروط وأحكام الحجز');
                agree.focus();
                return;
            }

            // التحقق النهائي من جميع الحقول
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // منع الإرسال المتكرر
            submitButton.disabled = true;
            submitButton.innerHTML =
                'جارٍ تأكيد البيانات... <i class="fa-solid fa-spinner fa-spin"></i>';

            // إرسال النموذج إلى Laravel
            form.submit();
        });

    });
</script>
@endsection