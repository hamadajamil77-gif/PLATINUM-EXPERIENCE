@extends('frontend.layouts.app')

@section('title', ($event->title_ar ?? 'حجز المقاعد') . ' | Platinum Experience')

@section('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
    .seat-booking-page {
        --bg: #0b0813;
        --panel: #171020;
        --panel2: #21162d;
        --purple: #a855f7;
        --purple2: #7c3aed;
        --muted: #aaa2bd;
        --border: rgba(192, 132, 252, .16);
        --white: #fff;

        background:
            radial-gradient(ellipse at 15% 0%, #39134b40, transparent 35%),
            radial-gradient(ellipse at 90% 50%, #42115a20, transparent 35%),
            var(--bg);
        color: var(--white);
        font-family: Cairo, sans-serif;
        min-height: 100vh;
        padding: 30px 0;
    }

    .seat-booking-page.en {
        font-family: Inter, sans-serif;
    }

    .seat-booking-page * {
        box-sizing: border-box;
    }

    .seat-booking-page button {
        font: inherit;
    }

    .seat-booking-page .container {
        max-width: 1650px;
        margin: auto;
        padding: 0 20px;
    }

    .seat-booking-page .heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 24px;
    }

    .seat-booking-page h1 {
        font-size: 27px;
        margin: 0 0 8px;
        font-weight: 900;
        color: #fff;
    }

    .seat-booking-page .meta {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        color: var(--muted);
        font-size: 12px;
    }

    .seat-booking-page .meta i {
        color: #c084fc;
        margin-inline-end: 6px;
    }

    .seat-booking-page .capacity {
        padding: 10px 17px;
        background: linear-gradient(120deg, #a855f722, #7c3aed16);
        border: 1px solid #a855f755;
        border-radius: 30px;
        color: #e9d5ff;
        font-size: 11px;
        white-space: nowrap;
    }

    .seat-booking-page .layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 20px;
        align-items: start;
    }

    .seat-booking-page .map-card,
    .seat-booking-page .booking {
        background: linear-gradient(145deg, #1b1325, #100b17);
        border: 1px solid var(--border);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 18px 60px #0003;
    }

    .seat-booking-page .map-head {
        padding: 17px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border);
    }

    .seat-booking-page .map-head h3 {
        font-size: 15px;
        margin: 0 0 4px;
        color: #fff;
    }

    .seat-booking-page .map-head small {
        font-size: 10px;
        color: var(--muted);
    }

    .seat-booking-page .tools {
        display: flex;
        gap: 7px;
    }

    .seat-booking-page .tools button {
        width: 37px;
        height: 37px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #ffffff08;
        color: #fff;
        cursor: pointer;
        transition: .2s;
    }

    .seat-booking-page .tools button:hover {
        background: #a855f7;
        border-color: #a855f7;
    }

    .seat-booking-page .viewport {
        height: min(65vw, 740px);
        min-height: 450px;
        overflow: hidden;
        position: relative;
        background: #0c0911;
    }

    .seat-booking-page canvas {
        width: 100%;
        height: 100%;
        display: block;
        cursor: grab;
        touch-action: none;
    }

    .seat-booking-page canvas.dragging {
        cursor: grabbing;
    }

    .seat-booking-page .zoom-label {
        position: absolute;
        bottom: 13px;
        inset-inline-start: 13px;
        padding: 7px 12px;
        border-radius: 9px;
        background: #09060ee8;
        border: 1px solid var(--border);
        font-size: 10px;
        color: #ddd;
        pointer-events: none;
    }

    .seat-booking-page .legend {
        display: flex;
        justify-content: center;
        gap: 17px;
        flex-wrap: wrap;
        padding: 16px;
        border-top: 1px solid var(--border);
        font-size: 10px;
        color: #c9c0d5;
    }

    .seat-booking-page .legend span {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .seat-booking-page .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    .seat-booking-page .hint {
        text-align: center;
        color: #81768e;
        font-size: 10px;
        padding: 0 8px 15px;
    }

    .seat-booking-page .booking {
        padding: 19px;
        position: sticky;
        top: 90px;
    }

    .seat-booking-page .booking h3 {
        margin: 0;
        font-size: 18px;
        color: #fff;
    }

    .seat-booking-page .sub {
        font-size: 10px;
        color: var(--muted);
        margin: 4px 0 17px;
    }

    .seat-booking-page .prices {
        display: grid;
        gap: 8px;
    }

    .seat-booking-page .price {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 11px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #ffffff04;
        font-size: 11px;
        transition: .2s;
    }

    .seat-booking-page .price:hover {
        background: #a855f712;
        border-color: #a855f755;
        transform: translateX(-2px);
    }

    .seat-booking-page.en .price:hover {
        transform: translateX(2px);
    }

    .seat-booking-page .price span {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .seat-booking-page .price i {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    .seat-booking-page .price b {
        font-weight: 800;
        white-space: nowrap;
    }

    .seat-booking-page .selection-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid var(--border);
        padding-top: 16px;
        margin-top: 17px;
        font-size: 12px;
    }

    .seat-booking-page .counter {
        background: #a855f722;
        color: #e9d5ff;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .seat-booking-page .seat-list {
        min-height: 70px;
        max-height: 190px;
        overflow: auto;
        margin: 9px 0;
    }

    .seat-booking-page .empty {
        text-align: center;
        color: #81768e;
        font-size: 11px;
        padding: 23px 4px;
    }

    .seat-booking-page .seat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 5px;
        padding: 9px;
        background: #ffffff08;
        border: 1px solid #ffffff08;
        border-radius: 8px;
        margin-bottom: 6px;
        font-size: 10px;
    }

    .seat-booking-page .seat-item b {
        color: #e9d5ff;
        white-space: nowrap;
    }

    .seat-booking-page .total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid var(--border);
        padding-top: 15px;
        color: var(--muted);
        font-size: 12px;
    }

    .seat-booking-page .total strong {
        font-size: 25px;
        color: #fff;
    }

    .seat-booking-page .continue {
        width: 100%;
        margin-top: 15px;
        padding: 13px;
        border: 0;
        border-radius: 11px;
        background: linear-gradient(110deg, #a855f7, #6d28d9);
        color: white;
        font-weight: 800;
        cursor: pointer;
        transition: .25s;
        box-shadow: 0 8px 25px #7c3aed35;
    }

    .seat-booking-page .continue:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px #7c3aed55;
    }

    .seat-booking-page .continue:disabled {
        opacity: .4;
        cursor: not-allowed;
        box-shadow: none;
    }

    .seat-booking-page .note {
        text-align: center;
        font-size: 9px;
        color: #81778f;
        margin: 11px 0 0;
    }

    .seat-booking-page .toast {
        position: fixed;
        bottom: 22px;
        left: 50%;
        transform: translate(-50%, 15px);
        opacity: 0;
        background: #261835;
        border: 1px solid #a855f766;
        padding: 12px 19px;
        border-radius: 11px;
        font-size: 12px;
        transition: .25s;
        z-index: 9999;
        pointer-events: none;
        box-shadow: 0 10px 40px #0008;
        white-space: nowrap;
    }

    .seat-booking-page .toast.show {
        opacity: 1;
        transform: translate(-50%, 0);
    }

    @media(max-width:1000px) {
        .seat-booking-page .layout {
            grid-template-columns: 1fr;
        }

        .seat-booking-page .booking {
            position: static;
        }

        .seat-booking-page .viewport {
            height: 65vw;
            min-height: 420px;
        }
    }

    @media(max-width:600px) {
        .seat-booking-page {
            padding: 19px 0;
        }

        .seat-booking-page .container {
            padding: 0 10px;
        }

        .seat-booking-page .heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .seat-booking-page h1 {
            font-size: 21px;
        }

        .seat-booking-page .meta {
            gap: 10px;
            font-size: 10px;
        }

        .seat-booking-page .capacity {
            align-self: flex-start;
        }

        .seat-booking-page .map-head {
            padding: 13px 12px;
        }

        .seat-booking-page .map-head h3 {
            font-size: 12px;
        }

        .seat-booking-page .map-head small {
            font-size: 9px;
        }

        .seat-booking-page .tools {
            gap: 4px;
        }

        .seat-booking-page .tools button {
            width: 32px;
            height: 32px;
        }

        .seat-booking-page .viewport {
            height: 78vw;
            min-height: 320px;
            max-height: 500px;
        }

        .seat-booking-page .legend {
            gap: 11px;
            padding: 12px;
            font-size: 9px;
        }

        .seat-booking-page .booking {
            padding: 15px;
        }
    }
</style>
@endsection

@section('content')

@php
$databaseTickets = $event->ticketTypes
->where('is_active', true)
->map(function ($ticket) {
return [
'id' => $ticket->id,
'name_ar' => $ticket->name_ar,
'name_en' => $ticket->name_en,
'code' => $ticket->code,
'price' => (float) $ticket->price,
'currency' => $ticket->currency ?: 'AED',
'active' => (bool) $ticket->is_active,
'quantity' => (int) $ticket->quantity,
];
})
->values()
->toArray();
@endphp

<div class="seat-booking-page" id="seatBookingPage">

    <main class="container">

        <div class="heading">
            <div>
                <h1 id="eventTitle"
                    data-ar="{{ $event->title_ar }}"
                    data-en="{{ $event->title_en }}">
                    {{ $event->title_ar }}
                </h1>

                <div class="meta">
                    <span>
                        <i class="fa-regular fa-calendar"></i>
                        <span id="eventDate"
                            data-ar="{{ $event->start_at?->translatedFormat('d F Y') }}"
                            data-en="{{ $event->start_at?->format('d F Y') }}">
                            {{ $event->start_at?->translatedFormat('d F Y') }}
                        </span>
                    </span>

                    <span>
                        <i class="fa-regular fa-clock"></i>
                        <span id="eventTime">
                            {{ $event->start_at?->format('h:i A') }}
                        </span>
                    </span>

                    <span>
                        <i class="fa-solid fa-location-dot"></i>
                        <span id="eventLocation"
                            data-ar="{{ $event->venue?->name_ar ?? $event->city?->name_ar }}"
                            data-en="{{ $event->venue?->name_en ?? $event->city?->name_en }}">
                            {{ $event->venue?->name_ar ?? $event->city?->name_ar }}
                        </span>
                    </span>
                </div>
            </div>

            <div class="capacity">
                <i class="fa-solid fa-chair"></i>
                <span data-i18n="capacity">قم باختيار المقعد المناسب لك</span>
            </div>
        </div>

        <div class="layout">

            <section class="map-card">

                <div class="map-head">
                    <div>
                        <h3 data-i18n="mapTitle">خريطة القاعة والمقاعد</h3>
                        <small data-i18n="mapHint">اضغط على القطاع للتقريب ثم اختر مقاعدك</small>
                    </div>

                    <div class="tools">
                        <button type="button" id="plus" title="Zoom in">
                            <i class="fa-solid fa-plus"></i>
                        </button>

                        <button type="button" id="minus" title="Zoom out">
                            <i class="fa-solid fa-minus"></i>
                        </button>

                        <button type="button" id="reset" title="Reset">
                            <i class="fa-solid fa-expand"></i>
                        </button>
                    </div>
                </div>

                <div class="viewport" id="viewport">
                    <canvas id="stage"></canvas>
                    <div class="zoom-label" id="zoomLabel">نظرة عامة · 1.0×</div>
                </div>

                <div class="legend" id="legend">
                    <span><i class="dot" style="background:#ec65df"></i> VVIP</span>
                    <span><i class="dot" style="background:#a855f7"></i> VIP</span>
                    <span><i class="dot" style="background:#d8a64e"></i> Gold</span>
                    <span><i class="dot" style="background:#9ca9bb"></i> Silver</span>
                    <span><i class="dot" style="background:#c18c42"></i> Platinum</span>
                    <span><i class="dot" style="background:#38bda5"></i> Standard</span>
                    <span>
                        <i class="dot" style="background:#484052"></i>
                        <span data-i18n="booked">محجوز</span>
                    </span>
                    <span>
                        <i class="dot" style="background:#38c98b"></i>
                        <span data-i18n="selected">مختار</span>
                    </span>
                </div>

                <div class="hint">
                    <i class="fa-solid fa-hand-pointer"></i>
                    <span data-i18n="gesture">اسحب لتحريك الخريطة · استخدم عجلة الماوس للتكبير · اضغط على المقاعد للاختيار</span>
                </div>

            </section>

            <aside class="booking">

                <h3 data-i18n="bookingTitle">ملخص الحجز</h3>

                <p class="sub" data-i18n="currency">أسعار التذاكر حسب الفئة</p>

                <div class="prices" id="pricesList"></div>

                <div class="selection-head">
                    <b data-i18n="selectedSeats">المقاعد المختارة</b>
                    <span class="counter" id="count">0</span>
                </div>

                <div class="seat-list" id="seatList">
                    <div class="empty" data-i18n="empty">لم تختر أي مقعد بعد</div>
                </div>

                <div class="total">
                    <span data-i18n="total">الإجمالي</span>

                    <strong>
                        <bdi id="sum">0</bdi>
                        <small id="totalCurrency" style="font-size:10px;color:#aaa2bd">AED</small>
                    </strong>
                </div>
                <form id="seatBookingForm"
                    method="POST"
                    action="{{ route('booking.continue', $event->id) }}">

                    @csrf

                    <input type="hidden"
                        name="selected_seats"
                        id="selectedSeatsInput"
                        value="[]">

                    <input type="hidden"
                        name="selected_tickets"
                        id="selectedTicketsInput"
                        value="[]">



                    <button type="submit" class="continue" id="continue" disabled>
                        <span data-i18n="continue">متابعة الحجز</span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                </form>

                <p class="note">
                    <i class="fa-solid fa-lock"></i>
                    <span data-i18n="demo">معاينة المقاعد - تأكيد الحجز يتم بعد التحقق من التوفر</span>
                </p>

            </aside>

        </div>
    </main>

    <div class="toast" id="toast"></div>

</div>
@endsection

@section('scripts')
<script>
    (() => {
        const root = document.getElementById('seatBookingPage');
        if (!root) return;

        const canvas = root.querySelector('#stage');
        const viewport = root.querySelector('#viewport');

        if (!canvas || !viewport) return;

        const ctx = canvas.getContext('2d');

        const W = 2400;
        const H = 1600;

        const seats = [];
        const zones = [];
        const selected = new Map();

        const databaseTickets = @js($databaseTickets);

        const colors = {
            VVIP: '#ec65df',
            VIP: '#a855f7',
            Gold: '#d8a64e',
            Silver: '#9ca9bb',
            Platinum: '#c18c42',
            Standard: '#38bda5'
        };

        const categoryNames = {
            VVIP: ['vvip'],
            VIP: ['vip'],
            Gold: ['gold', 'ذهبي'],
            Silver: ['silver', 'فضي'],
            Platinum: ['platinum', 'بلاتينيوم'],
            Standard: ['standard', 'عادي']
        };

        const translations = {
            ar: {
                capacity: 'قم باختيار المقعد المناسب لك',
                mapTitle: 'خريطة القاعة والمقاعد',
                mapHint: 'اضغط على القطاع للتقريب ثم اختر مقاعدك',
                booked: 'محجوز',
                selected: 'مختار',
                gesture: 'اسحب لتحريك الخريطة · استخدم عجلة الماوس للتكبير · اضغط على المقاعد للاختيار',
                bookingTitle: 'ملخص الحجز',
                currency: 'أسعار التذاكر حسب الفئة',
                selectedSeats: 'المقاعد المختارة',
                empty: 'لم تختر أي مقعد بعد',
                total: 'الإجمالي',
                continue: 'متابعة الحجز',
                demo: 'معاينة المقاعد - تأكيد الحجز يتم بعد التحقق من التوفر',
                overview: 'نظرة عامة',
                individual: 'المقاعد الفردية',
                seat: 'مقعد',
                row: 'صف',
                seats: 'مقاعد',
                reserved: 'هذا المقعد غير متاح',
                limit: 'الحد الأقصى 10 مقاعد',
                noTickets: 'لا توجد تذاكر متاحة لهذه الفئة',
                categories: {
                    VVIP: 'VVIP',
                    VIP: 'VIP',
                    Gold: 'ذهبي',
                    Silver: 'فضي',
                    Platinum: 'بلاتينيوم',
                    Standard: 'عادي'
                }
            },

            en: {
                capacity: 'Choose your preferred seat',
                mapTitle: 'Venue & Seat Map',
                mapHint: 'Tap a section to zoom in, then select your seats',
                booked: 'Booked',
                selected: 'Selected',
                gesture: 'Drag to move · Use mouse wheel to zoom · Tap seats to select',
                bookingTitle: 'Booking Summary',
                currency: 'Ticket prices by category',
                selectedSeats: 'Selected Seats',
                empty: 'You have not selected any seat yet',
                total: 'Total',
                continue: 'Continue Booking',
                demo: 'Seat preview - availability will be checked during booking',
                overview: 'Overview',
                individual: 'Individual seats',
                seat: 'Seat',
                row: 'Row',
                seats: 'Seats',
                reserved: 'This seat is unavailable',
                limit: 'Maximum 10 seats allowed',
                noTickets: 'No tickets available for this category',
                categories: {
                    VVIP: 'VVIP',
                    VIP: 'VIP',
                    Gold: 'Gold',
                    Silver: 'Silver',
                    Platinum: 'Platinum',
                    Standard: 'Standard'
                }
            }
        };

        let language = document.documentElement.lang === 'en' ? 'en' : 'ar';

        let dpr = 1;
        let scale = 1;
        let panX = 0;
        let panY = 0;
        let drag = null;
        let hover = null;

        const tr = key => translations[language][key];

        function formatPrice(price, currency = 'AED') {
            return Number(price).toLocaleString('en-US') + ' ' + currency;
        }

        function ticketForCategory(category) {
            const names = categoryNames[category] || [];

            return databaseTickets.find(ticket => {
                if (!ticket.active) return false;

                const ar = (ticket.name_ar || '').trim().toLowerCase();
                const en = (ticket.name_en || '').trim().toLowerCase();
                const code = (ticket.code || '').trim().toLowerCase();

                return names.some(name => {
                    const n = name.trim().toLowerCase();

                    return ar === n || en === n || code === n;
                });
            }) || null;
        }

        function inside(x, y, points) {
            let result = false;

            for (let i = 0, j = points.length - 1; i < points.length; j = i++) {
                const a = points[i];
                const b = points[j];

                if (
                    ((a[1] > y) !== (b[1] > y)) &&
                    x < (b[0] - a[0]) * (y - a[1]) / (b[1] - a[1]) + a[0]
                ) {
                    result = !result;
                }
            }

            return result;
        }

        function addZone(id, name, points) {
            const ticket = ticketForCategory(name);

            zones.push({
                id,
                name,
                points,
                color: colors[name],
                price: ticket ? Number(ticket.price) : 0,
                currency: ticket?.currency || 'AED',
                ticketId: ticket?.id || null,
                ticketNameAr: ticket?.name_ar || name,
                ticketNameEn: ticket?.name_en || name,
                available: !!ticket
            });
        }

        // توليد المقاعد لكل القطاعات حتى لو لم يوجد سعر مطابق.
        // لا يمكن اختيار المقاعد إلا إذا كانت مرتبطة بتذكرة متاحة.
        function generateSeats(zone, target) {
            const points = zone.points;

            const minX = Math.min(...points.map(v => v[0]));
            const maxX = Math.max(...points.map(v => v[0]));
            const minY = Math.min(...points.map(v => v[1]));
            const maxY = Math.max(...points.map(v => v[1]));

            const spacing = 12.5;
            const cols = Math.floor((maxX - minX - 40) / spacing);

            let created = 0;
            let row = 0;

            for (
                let y = minY + 25; y < maxY - 20 && created < target; y += spacing
            ) {
                const rowOffset = (row % 2) * spacing / 2;

                const curve = Math.pow(
                    (y - (minY + maxY) / 2) / ((maxY - minY) / 2),
                    2
                ) * 22;

                for (let c = 0; c < cols && created < target; c++) {
                    const x = minX + 20 + c * spacing + rowOffset;
                    const adjustedX = x + curve;

                    if (!inside(adjustedX, y, points)) continue;

                    const no = created + 1;

                    seats.push({
                        x: adjustedX,
                        y,
                        id: zone.id + '-' + no,
                        zone: zone.name,
                        row: row + 1,
                        no,
                        price: zone.price,
                        currency: zone.currency,
                        color: zone.color,
                        ticketId: zone.ticketId,
                        available: zone.available,
                        booked: no % 47 === 0
                    });

                    created++;
                }

                row++;
            }
        }

        function path(points) {
            ctx.beginPath();

            points.forEach((p, i) => {
                if (i) ctx.lineTo(p[0], p[1]);
                else ctx.moveTo(p[0], p[1]);
            });

            ctx.closePath();
        }

        function shape(points, fill, stroke, width = 5) {
            path(points);

            ctx.fillStyle = fill;
            ctx.fill();

            ctx.strokeStyle = stroke;
            ctx.lineWidth = width;
            ctx.stroke();
        }

        function drawArena() {
            ctx.fillStyle = '#100c15';
            ctx.fillRect(0, 0, W, H);

            const outer = [
                [65, 420],
                [240, 320],
                [470, 320],
                [580, 210],
                [1840, 210],
                [2110, 310],
                [2300, 520],
                [2300, 1090],
                [2110, 1300],
                [1840, 1400],
                [580, 1400],
                [470, 1290],
                [240, 1290],
                [65, 1190]
            ];

            shape(outer, '#211c27', '#68616e', 17);

            const glow = ctx.createRadialGradient(220, 800, 5, 220, 800, 500);

            glow.addColorStop(0, '#e82fd055');
            glow.addColorStop(1, '#e82fd000');

            ctx.fillStyle = glow;
            ctx.fillRect(0, 250, 700, 1100);

            shape(
                [
                    [85, 590],
                    [275, 590],
                    [340, 665],
                    [340, 935],
                    [275, 1010],
                    [85, 1010]
                ],
                '#70138a',
                '#df66ed',
                8
            );

            ctx.fillStyle = '#fff';
            ctx.font = 'bold 42px Inter';
            ctx.textAlign = 'center';
            ctx.fillText('STAGE', 215, 815);

            ctx.fillStyle = '#48404b';

            ctx.fillRect(650, 270, 26, 1060);
            ctx.fillRect(1170, 270, 35, 1060);
            ctx.fillRect(1730, 270, 35, 1060);
            ctx.fillRect(550, 780, 1690, 35);

            zones.forEach(z => {
                shape(z.points, '#ffffff05', z.color + '99', 7);
            });

            for (let i = 0; i < 8; i++) {
                const x = 690 + i * 170;

                ctx.fillStyle = '#261832';
                ctx.strokeStyle = '#a855f7';
                ctx.lineWidth = 3;

                ctx.beginPath();
                ctx.roundRect(x, 145, 130, 55, 9);
                ctx.fill();
                ctx.stroke();

                ctx.fillStyle = '#e9d5ff';
                ctx.font = 'bold 16px Inter';
                ctx.fillText('BOX ' + (i + 1), x + 65, 180);
            }

            ctx.font = 'bold 35px Inter';
            ctx.textAlign = 'center';

            zones.forEach(z => {
                const cx = z.points.reduce((a, v) => a + v[0], 0) / z.points.length;
                const cy = z.points.reduce((a, v) => a + v[1], 0) / z.points.length;

                ctx.fillStyle = '#fff';
                ctx.fillText(z.name, cx, cy);
            });
        }

        function build() {
            addZone('VVIP', 'VVIP', [
                [385, 620],
                [590, 500],
                [620, 720],
                [620, 870],
                [590, 1100],
                [385, 990]
            ]);

            addZone('VIP', 'VIP', [
                [700, 270],
                [1130, 270],
                [1130, 750],
                [700, 750]
            ]);

            addZone('Gold', 'Gold', [
                [700, 850],
                [1130, 850],
                [1130, 1320],
                [700, 1320]
            ]);

            addZone('Silver', 'Silver', [
                [1240, 270],
                [1690, 270],
                [1690, 750],
                [1240, 750]
            ]);

            addZone('Standard', 'Standard', [
                [1240, 850],
                [1690, 850],
                [1690, 1320],
                [1240, 1320]
            ]);

            addZone('Platinum', 'Platinum', [
                [1800, 270],
                [2220, 440],
                [2220, 1110],
                [1800, 1320]
            ]);

            zones.forEach(zone => generateSeats(zone, 3000));
        }

        function transform() {
            const cw = canvas.width / dpr;
            const ch = canvas.height / dpr;

            const base = Math.min(cw / W, ch / H);

            return {
                cw,
                ch,
                base,
                s: base * scale,
                x: (cw - W * base * scale) / 2 + panX,
                y: (ch - H * base * scale) / 2 + panY
            };
        }

        function render() {
            const t = transform();

            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            ctx.clearRect(0, 0, t.cw, t.ch);

            ctx.fillStyle = '#100c15';
            ctx.fillRect(0, 0, t.cw, t.ch);

            ctx.save();

            ctx.translate(t.x, t.y);
            ctx.scale(t.s, t.s);

            drawArena();

            const detailed = scale >= 1.7;
            const radius = detailed ? 3.5 : 1.7;

            for (const seat of seats) {
                const chosen = selected.has(seat.id);
                const hot = hover === seat;

                ctx.beginPath();
                ctx.arc(seat.x, seat.y, radius, 0, Math.PI * 2);

                ctx.fillStyle =
                    chosen ? '#38c98b' :
                    seat.booked ? '#49434f' :
                    seat.color;

                ctx.fill();

                if (chosen || hot) {
                    ctx.strokeStyle = '#fff';
                    ctx.lineWidth = 1.8;
                    ctx.stroke();
                }

                if (scale >= 3 && (chosen || hot)) {
                    ctx.fillStyle = '#fff';
                    ctx.font = 'bold 10px Inter';
                    ctx.textAlign = 'center';
                    ctx.fillText(seat.no, seat.x, seat.y - 8);
                }
            }

            ctx.restore();

            root.querySelector('#zoomLabel').textContent =
                (detailed ? tr('individual') : tr('overview')) +
                ' · ' + scale.toFixed(1) + '×';
        }

        function resize() {
            const rect = viewport.getBoundingClientRect();

            dpr = Math.min(window.devicePixelRatio || 1, 2);

            canvas.width = Math.round(rect.width * dpr);
            canvas.height = Math.round(rect.height * dpr);

            render();
        }

        function zoom(factor, point) {
            const t = transform();

            const cx = point ? point.x : t.cw / 2;
            const cy = point ? point.y : t.ch / 2;

            const wx = (cx - t.x) / t.s;
            const wy = (cy - t.y) / t.s;

            scale = Math.max(1, Math.min(5, scale * factor));

            const n = transform();

            panX = cx - (n.cw - W * n.base * scale) / 2 - wx * n.base * scale;
            panY = cy - (n.ch - H * n.base * scale) / 2 - wy * n.base * scale;

            if (scale === 1) {
                panX = 0;
                panY = 0;
            }

            render();
        }

        function local(e) {
            const rect = canvas.getBoundingClientRect();

            return {
                x: e.clientX - rect.left,
                y: e.clientY - rect.top
            };
        }

        function findSeat(point) {
            const t = transform();

            const x = (point.x - t.x) / t.s;
            const y = (point.y - t.y) / t.s;

            let best = null;
            let dist = Infinity;

            for (const seat of seats) {
                const d = (seat.x - x) ** 2 + (seat.y - y) ** 2;

                if (d < dist && d < Math.pow(Math.max(13 / t.s, 5), 2)) {
                    best = seat;
                    dist = d;
                }
            }

            return best;
        }

        function findZone(point) {
            const t = transform();

            const x = (point.x - t.x) / t.s;
            const y = (point.y - t.y) / t.s;

            return zones.find(zone => inside(x, y, zone.points));
        }

        function toast(message) {
            const el = root.querySelector('#toast');

            el.textContent = message;
            el.classList.add('show');

            clearTimeout(window.seatBookingToastTimer);

            window.seatBookingToastTimer = setTimeout(() => {
                el.classList.remove('show');
            }, 2400);
        }

        canvas.addEventListener('pointerdown', e => {
            drag = {
                ...local(e),
                px: panX,
                py: panY,
                moved: false
            };

            canvas.setPointerCapture(e.pointerId);
            canvas.classList.add('dragging');
        });

        canvas.addEventListener('pointermove', e => {
            const point = local(e);

            if (drag) {
                if (Math.abs(point.x - drag.x) + Math.abs(point.y - drag.y) > 4) {
                    drag.moved = true;
                }

                panX = drag.px + point.x - drag.x;
                panY = drag.py + point.y - drag.y;

                render();
            } else {
                hover = scale >= 1.7 ? findSeat(point) : null;
                render();
            }
        });

        canvas.addEventListener('pointerup', e => {
            if (!drag) return;

            const point = local(e);
            const moved = drag.moved;

            drag = null;
            canvas.classList.remove('dragging');

            if (moved) return;

            if (scale < 1.7) {
                if (findZone(point)) {
                    zoom(2.2, point);
                } else {
                    zoom(1.4, point);
                }

                return;
            }

            const seat = findSeat(point);

            if (!seat) return;

            if (seat.booked) {
                toast(tr('reserved'));
                return;
            }

            if (!seat.available || !seat.ticketId) {
                toast(tr('noTickets'));
                return;
            }

            if (selected.has(seat.id)) {
                selected.delete(seat.id);
            } else {
                if (selected.size >= 10) {
                    toast(tr('limit'));
                    return;
                }

                selected.set(seat.id, seat);
            }

            render();
            updateSummary();
        });

        canvas.addEventListener('pointercancel', () => {
            drag = null;
            canvas.classList.remove('dragging');
        });

        canvas.addEventListener('wheel', e => {
            e.preventDefault();
            zoom(e.deltaY < 0 ? 1.13 : .88, local(e));
        }, {
            passive: false
        });

        root.querySelector('#plus').addEventListener('click', () => zoom(1.35));
        root.querySelector('#minus').addEventListener('click', () => zoom(.75));

        root.querySelector('#reset').addEventListener('click', () => {
            scale = 1;
            panX = 0;
            panY = 0;
            render();
        });

        function renderPrices() {
            const el = root.querySelector('#pricesList');

            el.innerHTML = zones.map(zone => {
                const name = zone.available ?
                    (language === 'ar' ? zone.ticketNameAr : zone.ticketNameEn) :
                    tr('noTickets');

                return `
                <div class="price">
                    <span>
                        <i style="background:${zone.color}"></i>
                        ${name}
                    </span>
                    <b>
                        ${zone.available ? formatPrice(zone.price, zone.currency) : '—'}
                    </b>
                </div>
            `;
            }).join('');
        }

        function updateSummary() {
            const arr = [...selected.values()];

            root.querySelector('#count').textContent =
                arr.length + ' ' + tr('seats');

            root.querySelector('#seatList').innerHTML = arr.length ?
                arr.map(seat => {
                    const zone = zones.find(z => z.name === seat.zone);

                    const category = zone ?
                        (language === 'ar' ? zone.ticketNameAr : zone.ticketNameEn) :
                        seat.zone;

                    return `
                <div class="seat-item">
                    <span>
                        ${category}
                        · ${tr('row')} ${seat.row}
                        · ${tr('seat')} ${seat.no}
                    </span>
                    <b>${formatPrice(seat.price, seat.currency)}</b>
                </div>
            `;
                }).join('') :
                `<div class="empty">${tr('empty')}</div>`;

            const total = arr.reduce((sum, seat) => sum + seat.price, 0);

            root.querySelector('#sum').textContent =
                total.toLocaleString('en-US');

            const currencies = [...new Set(arr.map(seat => seat.currency))];

            root.querySelector('#totalCurrency').textContent =
                currencies.length === 1 ? currencies[0] : '';

            root.querySelector('#continue').disabled = !arr.length;

            // بيانات المقاعد
            const seatsData = arr.map(seat => ({
                seat_id: seat.id,
                zone: seat.zone,
                row: Number(seat.row),
                number: Number(seat.no),
                ticket_type_id: Number(seat.ticketId)
            }));

            // تجميع عدد التذاكر حسب نوع التذكرة
            const ticketCounts = {};

            arr.forEach(seat => {
                const ticketId = Number(seat.ticketId);

                if (!ticketId) return;

                ticketCounts[ticketId] = (ticketCounts[ticketId] || 0) + 1;
            });

            const ticketsData = Object.entries(ticketCounts).map(
                ([ticketId, quantity]) => ({
                    ticket_type_id: Number(ticketId),
                    quantity: Number(quantity)
                })
            );

            // تحديث الحقول
            root.querySelector('#selectedSeatsInput').value =
                JSON.stringify(seatsData);

            root.querySelector('#selectedTicketsInput').value =
                JSON.stringify(ticketsData);

            root.querySelector('#numInput').value = arr.length;

            console.log('Booking data updated:', {
                seats: seatsData,
                tickets: ticketsData,
                num: arr.length
            });
        }

        function applyLanguage() {
            const t = translations[language];

            root.classList.toggle('en', language === 'en');

            document.documentElement.lang = language;
            document.documentElement.dir = language === 'ar' ? 'rtl' : 'ltr';

            root.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.dataset.i18n;

                if (t[key] !== undefined) {
                    el.textContent = t[key];
                }
            });

            const title = root.querySelector('#eventTitle');
            const date = root.querySelector('#eventDate');
            const location = root.querySelector('#eventLocation');

            if (title) {
                title.textContent = language === 'ar' ?
                    title.dataset.ar :
                    (title.dataset.en || title.dataset.ar);
            }

            if (date) {
                date.textContent = language === 'ar' ?
                    date.dataset.ar :
                    (date.dataset.en || date.dataset.ar);
            }

            if (location) {
                location.textContent = language === 'ar' ?
                    location.dataset.ar :
                    (location.dataset.en || location.dataset.ar);
            }

            renderPrices();
            updateSummary();
            render();
        }

        // زر اللغة الموجود في Header فقط.
        // لا ننشئ أي زر جديد.
        const languageButton = document.getElementById('languageBtn');

        if (languageButton) {
            languageButton.addEventListener('click', () => {
                language = language === 'ar' ? 'en' : 'ar';
                applyLanguage();
            });
        }

        const form = root.querySelector('#seatBookingForm');

        form.addEventListener('submit', e => {
            updateSummary();

            const seatsData = JSON.parse(
                root.querySelector('#selectedSeatsInput').value
            );

            const ticketsData = JSON.parse(
                root.querySelector('#selectedTicketsInput').value
            );

            if (!seatsData.length || !ticketsData.length) {
                e.preventDefault();
                toast('تعذر تجهيز بيانات التذاكر، تحقق من اختيار المقاعد');
                return;
            }

            console.log('FINAL FORM DATA:', [...new FormData(form).entries()]);
        });

        build();
        applyLanguage();
        resize();

        if (window.ResizeObserver) {
            new ResizeObserver(resize).observe(viewport);
        } else {
            window.addEventListener('resize', resize);
        }

    })();
</script>
@endsection