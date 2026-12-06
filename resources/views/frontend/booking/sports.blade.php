@extends('frontend.layouts.app')

@section('title', ($event->title_ar ?? 'حجز مقاعد الملعب') . ' | Platinum Experience')

@section('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
    :root {
        --stadium-bg: #0b0813;
        --stadium-panel: #171020;
        --stadium-panel2: #21162d;
        --stadium-purple: #a855f7;
        --stadium-purple-dark: #6d28d9;
        --stadium-gold: #f4c76b;
        --stadium-text: #fff;
        --stadium-muted: #a69bb4;
        --stadium-border: rgba(255, 255, 255, .09);
    }

    .stadium-page {
        direction: rtl;
        color: var(--stadium-text);
        font-family: 'Cairo', sans-serif;
        padding: 35px 0 60px;
        background:
            radial-gradient(ellipse at 50% 0%, rgba(109, 40, 217, .13), transparent 50%),
            var(--stadium-bg);
        min-height: 100vh;
    }

    .stadium-page * {
        box-sizing: border-box;
    }

    .stadium-container {
        width: min(1500px, 95%);
        margin: auto;
    }

    .stadium-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .stadium-heading h1 {
        font-size: clamp(23px, 3vw, 34px);
        font-weight: 900;
        margin: 0 0 5px;
    }

    .stadium-heading p {
        color: var(--stadium-muted);
        margin: 0;
        font-size: 14px;
    }

    .stadium-event-tag {
        background: rgba(168, 85, 247, .12);
        color: #d8b4fe;
        border: 1px solid rgba(168, 85, 247, .25);
        border-radius: 30px;
        padding: 9px 17px;
        font-size: 12px;
        font-weight: 800;
    }

    .stadium-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 20px;
        align-items: start;
    }

    .stadium-map-card,
    .stadium-sidebar {
        background: linear-gradient(145deg, rgba(33, 22, 45, .97), rgba(19, 13, 27, .98));
        border: 1px solid var(--stadium-border);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(0, 0, 0, .22);
    }

    .map-topbar {
        padding: 17px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid var(--stadium-border);
        flex-wrap: wrap;
    }

    .map-topbar-title {
        font-size: 14px;
        font-weight: 800;
    }

    .map-topbar-title small {
        display: block;
        color: var(--stadium-muted);
        font-size: 11px;
        font-weight: 500;
        margin-top: 3px;
    }

    .map-tools {
        display: flex;
        gap: 7px;
        direction: ltr;
    }

    .map-tools button {
        width: 37px;
        height: 37px;
        border-radius: 10px;
        border: 1px solid var(--stadium-border);
        color: white;
        background: rgba(255, 255, 255, .045);
        cursor: pointer;
        font-size: 17px;
        transition: .2s;
    }

    .map-tools button:hover {
        background: var(--stadium-purple-dark);
        border-color: var(--stadium-purple);
    }

    .map-tools button.reset-map {
        width: auto;
        padding: 0 12px;
        font-family: inherit;
        font-size: 11px;
    }

    .stadium-map-viewport {
        position: relative;
        height: 650px;
        overflow: hidden;
        background:
            radial-gradient(ellipse at center, rgba(109, 40, 217, .10), transparent 65%),
            #100b18;
        cursor: grab;
        touch-action: none;
        user-select: none;
    }

    .stadium-map-viewport.dragging {
        cursor: grabbing;
    }

    #stadiumCanvas {
        width: 100%;
        height: 100%;
        display: block;
    }

    .map-hint {
        position: absolute;
        bottom: 14px;
        left: 14px;
        background: rgba(10, 7, 16, .82);
        border: 1px solid rgba(255, 255, 255, .1);
        color: #cfc3dc;
        border-radius: 9px;
        padding: 7px 11px;
        font-size: 10px;
        pointer-events: none;
    }

    .map-legend {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 15px 20px;
        border-top: 1px solid var(--stadium-border);
        flex-wrap: wrap;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #c7bdcf;
        font-size: 11px;
    }

    .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    .dot-available {
        background: #a855f7;
    }

    .dot-selected {
        background: #22c55e;
    }

    .dot-unavailable {
        background: #5c5664;
    }

    .dot-premium {
        background: #f4c76b;
    }

    .stadium-sidebar {
        padding: 20px;
        position: sticky;
        top: 20px;
    }

    .sidebar-title {
        font-size: 18px;
        font-weight: 900;
        margin-bottom: 5px;
    }

    .sidebar-subtitle {
        color: var(--stadium-muted);
        font-size: 11px;
        margin-bottom: 18px;
    }

    .ticket-category-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .ticket-category {
        border: 1px solid var(--stadium-border);
        background: rgba(255, 255, 255, .025);
        border-radius: 12px;
        padding: 11px 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        transition: .2s;
    }

    .ticket-category.active {
        border-color: var(--zone-color);
        background: color-mix(in srgb, var(--zone-color) 12%, transparent);
    }

    .category-info {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .category-color {
        width: 10px;
        height: 30px;
        border-radius: 5px;
        background: var(--zone-color);
        flex-shrink: 0;
    }

    .category-name {
        font-size: 12px;
        font-weight: 800;
    }

    .category-count {
        font-size: 10px;
        color: var(--stadium-muted);
    }

    .category-price {
        font-size: 12px;
        color: var(--stadium-gold);
        font-weight: 900;
        white-space: nowrap;
    }

    .selected-box {
        margin-top: 20px;
        border-top: 1px solid var(--stadium-border);
        padding-top: 17px;
    }

    .selected-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        font-weight: 800;
        font-size: 13px;
    }

    .selected-count {
        background: rgba(168, 85, 247, .16);
        color: #d8b4fe;
        padding: 4px 9px;
        border-radius: 20px;
        font-size: 11px;
    }

    .selected-seats-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        max-height: 180px;
        overflow-y: auto;
    }

    .selected-empty {
        color: var(--stadium-muted);
        font-size: 11px;
        text-align: center;
        padding: 18px 5px;
        background: rgba(255, 255, 255, .025);
        border-radius: 10px;
    }

    .selected-seat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, .04);
        border-radius: 9px;
        padding: 9px 10px;
        font-size: 11px;
    }

    .remove-seat {
        border: 0;
        background: transparent;
        color: #fb7185;
        cursor: pointer;
        font-size: 15px;
    }

    .total-box {
        margin-top: 17px;
        background: linear-gradient(120deg, rgba(109, 40, 217, .2), rgba(168, 85, 247, .08));
        border: 1px solid rgba(168, 85, 247, .2);
        border-radius: 13px;
        padding: 14px;
    }

    .total-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #c7bdcf;
        font-size: 11px;
    }

    .total-price {
        font-size: 25px;
        color: var(--stadium-gold);
        font-weight: 900;
        margin-top: 5px;
    }

    .currency-label {
        font-size: 11px;
        color: var(--stadium-muted);
    }

    .continue-booking {
        width: 100%;
        border: 0;
        border-radius: 12px;
        margin-top: 15px;
        padding: 14px;
        color: #170e20;
        font-family: inherit;
        font-size: 13px;
        font-weight: 900;
        cursor: pointer;
        background: linear-gradient(110deg, #f4c76b, #e7a93c);
        transition: .2s;
    }

    .continue-booking:hover {
        filter: brightness(1.08);
        transform: translateY(-2px);
    }

    .continue-booking:disabled {
        opacity: .4;
        cursor: not-allowed;
        transform: none;
    }

    .stadium-note {
        color: var(--stadium-muted);
        font-size: 10px;
        line-height: 1.8;
        margin-top: 13px;
        text-align: center;
    }

    .stadium-toast {
        position: absolute;
        top: 15px;
        left: 50%;
        transform: translateX(-50%) translateY(-10px);
        background: rgba(23, 16, 32, .96);
        color: white;
        border: 1px solid rgba(168, 85, 247, .4);
        border-radius: 10px;
        padding: 10px 16px;
        font-size: 11px;
        z-index: 5;
        opacity: 0;
        pointer-events: none;
        transition: .2s;
    }

    .stadium-toast.show {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }

    @media(max-width:1050px) {
        .stadium-layout {
            grid-template-columns: 1fr;
        }

        .stadium-sidebar {
            position: static;
        }

        .ticket-category-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width:650px) {
        .stadium-page {
            padding-top: 20px;
        }

        .stadium-container {
            width: 94%;
        }

        .stadium-map-viewport {
            height: 430px;
        }

        .map-topbar {
            padding: 13px;
        }

        .map-legend {
            gap: 12px;
            padding: 12px;
        }

        .ticket-category-list {
            grid-template-columns: 1fr;
        }

        .stadium-sidebar {
            padding: 16px;
        }
    }
</style>
@endsection

@section('content')
@php
$databaseTickets = $event->ticketTypes
->where('is_active', true)
->sortBy('price')
->map(fn ($ticket) => [
'id' => $ticket->id,
'name_ar' => $ticket->name_ar,
'name_en' => $ticket->name_en,
'code' => $ticket->code,
'price' => (float) $ticket->price,
'currency' => $ticket->currency ?: 'AED',
'quantity' => (int) $ticket->quantity,
])
->values()
->toArray();
@endphp

<div class="stadium-page">
    <div class="stadium-container">

        <div class="stadium-heading">
            <div>
                <h1>{{ $event->title_ar ?? $event->title_en ?? 'حجز مقاعد الملعب' }}</h1>
                <p>اختر مقاعدك المفضلة واستمتع بتجربة رياضية استثنائية</p>
            </div>
            <div class="stadium-event-tag">
                <i class="fa-solid fa-futbol"></i>
                FOOTBALL STADIUM
            </div>
        </div>

        <div class="stadium-layout">

            <div class="stadium-map-card">
                <div class="map-topbar">
                    <div class="map-topbar-title">
                        خريطة الملعب
                        <small>اضغط على المدرج للتكبير ثم اختر مقاعدك</small>
                    </div>

                    <div class="map-tools">
                        <button type="button" id="zoomIn" title="تكبير">+</button>
                        <button type="button" id="zoomOut" title="تصغير">−</button>
                        <button type="button" id="resetMap" class="reset-map">إعادة ضبط</button>
                    </div>
                </div>

                <div class="stadium-map-viewport" id="mapViewport">
                    <canvas id="stadiumCanvas"></canvas>
                    <div class="stadium-toast" id="stadiumToast"></div>
                    <div class="map-hint">اسحب لتحريك الخريطة · استخدم عجلة الماوس للتكبير</div>
                </div>

                <div class="map-legend">
                    <div class="legend-item"><span class="legend-dot dot-available"></span> متاح</div>
                    <div class="legend-item"><span class="legend-dot dot-selected"></span> محدد</div>
                    <div class="legend-item"><span class="legend-dot dot-unavailable"></span> غير متاح</div>
                    <div class="legend-item"><span class="legend-dot dot-premium"></span> مقاعد مميزة</div>
                </div>
            </div>

            <aside class="stadium-sidebar">
                <div class="sidebar-title">اختر تذاكرك</div>
                <div class="sidebar-subtitle">أسعار الفئات حسب التذاكر المسجلة للفعالية</div>

                <div class="ticket-category-list" id="ticketCategoryList"></div>

                <div class="selected-box">
                    <div class="selected-heading">
                        المقاعد المختارة
                        <span class="selected-count" id="selectedCount">0 مقاعد</span>
                    </div>

                    <div class="selected-seats-list" id="selectedSeatsList">
                        <div class="selected-empty">لم تقم باختيار أي مقعد بعد</div>
                    </div>
                </div>

                <div class="total-box">
                    <div class="total-line">
                        <span>الإجمالي</span>
                        <span id="totalSeatCount">0 مقاعد</span>
                    </div>
                    <div class="total-price">
                        <span id="totalPrice">0.00</span>
                        <span class="currency-label" id="currencyLabel">AED</span>
                    </div>
                </div>
                <form id="seatBookingForm"
                    method="POST"
                    action="{{ route('booking.continue', $event->id) }}">

                    @csrf

                    <input type="hidden" name="selected_seats"
                        id="selectedSeatsInput" value="[]"
                        form="seatBookingForm">

                    <input type="hidden" name="selected_tickets"
                        id="selectedTicketsInput" value="[]"
                        form="seatBookingForm">



                    <button type="submit" class="continue-booking" id="continue" disabled>
                        <span data-i18n="continue">متابعة الحجز</span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>

                </form>

                <div class="stadium-note">
                    اختيار المقاعد هنا معاينة تفاعلية. تأكيد الحجز النهائي وتوفر المقاعد يجب التحقق منه على الخادم.
                </div>
            </aside>

        </div>
    </div>
</div>
@endsection

@section('scripts')

<script>
    (() => {
        'use strict';

        const databaseTickets = @json($databaseTickets);

        const canvas = document.getElementById('stadiumCanvas');
        const viewport = document.getElementById('mapViewport');

        if (!canvas || !viewport) {
            console.error('Stadium canvas or viewport not found.');
            return;
        }

        const ctx = canvas.getContext('2d');
        const selectedSeats = new Map();

        const WORLD_W = 2400;
        const WORLD_H = 1700;

        const colors = {
            vvip: '#f4c76b',
            vip: '#c084fc',
            gold: '#eab85d',
            silver: '#94a3b8',
            platinum: '#a78bfa',
            standard: '#8b5cf6'
        };

        const zones = [{
                id: 'vvip',
                nameAr: 'VVIP',
                nameEn: 'VVIP',
                color: colors.vvip,
                polygon: [
                    [760, 130],
                    [1640, 130],
                    [1710, 420],
                    [690, 420]
                ],
                rows: 11,
                seatsPerRow: 44,
                aliases: ['vvip', 'vip premium', 'كبار الشخصيات', 'في في اي بي']
            },
            {
                id: 'vip',
                nameAr: 'VIP',
                nameEn: 'VIP',
                color: colors.vip,
                polygon: [
                    [150, 230],
                    [490, 320],
                    [490, 790],
                    [150, 790]
                ],
                rows: 20,
                seatsPerRow: 17,
                aliases: ['vip', 'في اي بي', 'الشخصيات المهمة']
            },
            {
                id: 'gold',
                nameAr: 'Gold',
                nameEn: 'ذهبي',
                color: colors.gold,
                polygon: [
                    [150, 910],
                    [490, 910],
                    [490, 1380],
                    [150, 1470]
                ],
                rows: 20,
                seatsPerRow: 17,
                aliases: ['gold', 'ذهبي', 'ذهبية']
            },
            {
                id: 'silver',
                nameAr: 'Silver',
                nameEn: 'فضي',
                color: colors.silver,
                polygon: [
                    [690, 1280],
                    [1710, 1280],
                    [1640, 1570],
                    [760, 1570]
                ],
                rows: 11,
                seatsPerRow: 44,
                aliases: ['silver', 'فضي', 'فضية']
            },
            {
                id: 'platinum',
                nameAr: 'Platinum',
                nameEn: 'بلاتينيوم',
                color: colors.platinum,
                polygon: [
                    [1910, 320],
                    [2250, 230],
                    [2250, 790],
                    [1910, 790]
                ],
                rows: 20,
                seatsPerRow: 17,
                aliases: ['platinum', 'بلاتينيوم', 'بلاتيني']
            },
            {
                id: 'standard',
                nameAr: 'Standard',
                nameEn: 'عادي',
                color: colors.standard,
                polygon: [
                    [1910, 910],
                    [2250, 910],
                    [2250, 1470],
                    [1910, 1380]
                ],
                rows: 20,
                seatsPerRow: 17,
                aliases: ['standard', 'عادي', 'عام', 'اقتصادي']
            }
        ];

        let seats = [];
        let scale = 1;
        let offsetX = 0;
        let offsetY = 0;
        let dragging = false;
        let pointerStart = null;
        let moved = false;
        let hoveredSeat = null;
        let focusedZoneId = null;
        let toastTimer = null;
        let canvasWidth = 0;
        let canvasHeight = 0;

        // ==========================================
        // BOOKING FORM FIX
        // ==========================================

        function getBookingForm() {
            return document.getElementById('seatBookingForm');
        }

        function getOrCreateInput(name, id) {
            const form = document.getElementById('seatBookingForm');

            if (!form) {
                console.error('Booking form not found!');
                return null;
            }

            let input = document.querySelector(`[name="${name}"]`);

            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.id = id;
                input.value = '[]';
            }

            input.setAttribute('form', 'seatBookingForm');

            if (!form.contains(input)) {
                form.appendChild(input);
            }

            return input;
        }

        function ensureBookingInputs() {
            const seatsInput = getOrCreateInput(
                'selected_seats',
                'selectedSeatsInput'
            );

            const ticketsInput = getOrCreateInput(
                'selected_tickets',
                'selectedTicketsInput'
            );

            return {
                seatsInput,
                ticketsInput
            };
        }

        function normalize(value) {
            return String(value || '')
                .toLowerCase()
                .replace(/[أإآ]/g, 'ا')
                .replace(/[ًٌٍَُِّْ]/g, '')
                .replace(/[_-]/g, ' ')
                .trim();
        }

        function findTicket(zone) {
            const searchable = databaseTickets.map(ticket => ({
                ticket,
                text: normalize([
                    ticket.name_ar,
                    ticket.name_en,
                    ticket.code
                ].join(' '))
            }));

            for (const alias of zone.aliases) {
                const normalizedAlias = normalize(alias);

                const exact = searchable.find(item =>
                    normalize(item.ticket.name_ar) === normalizedAlias ||
                    normalize(item.ticket.name_en) === normalizedAlias ||
                    normalize(item.ticket.code) === normalizedAlias
                );

                if (exact) return exact.ticket;
            }

            for (const alias of zone.aliases) {
                const normalizedAlias = normalize(alias);

                const found = searchable.find(item =>
                    item.text.includes(normalizedAlias)
                );

                if (found) return found.ticket;
            }

            return null;
        }

        zones.forEach(zone => {
            zone.ticket = findTicket(zone);
        });

        function pointInPolygon(point, polygon) {
            let inside = false;

            for (
                let i = 0, j = polygon.length - 1; i < polygon.length; j = i++
            ) {
                const xi = polygon[i][0];
                const yi = polygon[i][1];
                const xj = polygon[j][0];
                const yj = polygon[j][1];

                const intersect =
                    ((yi > point.y) !== (yj > point.y)) &&
                    (point.x < (xj - xi) * (point.y - yi) / (yj - yi) + xi);

                if (intersect) inside = !inside;
            }

            return inside;
        }

        function buildSeats() {
            seats = [];

            zones.forEach(zone => {
                const xs = zone.polygon.map(p => p[0]);
                const ys = zone.polygon.map(p => p[1]);

                const minX = Math.min(...xs);
                const maxX = Math.max(...xs);
                const minY = Math.min(...ys);
                const maxY = Math.max(...ys);

                for (let row = 0; row < zone.rows; row++) {
                    const y = minY + ((row + .5) / zone.rows) * (maxY - minY);

                    for (let col = 0; col < zone.seatsPerRow; col++) {
                        const x = minX + ((col + .5) / zone.seatsPerRow) * (maxX - minX);

                        if (!pointInPolygon({
                                x,
                                y
                            }, zone.polygon)) continue;

                        const seatNumber = col + 1;
                        const seatId = `${zone.id}-${row + 1}-${seatNumber}`;

                        seats.push({
                            id: seatId,
                            zoneId: zone.id,
                            zoneName: zone.nameAr,
                            row: row + 1,
                            number: seatNumber,
                            x,
                            y,
                            color: zone.color,
                            ticketId: zone.ticket?.id ?? null,
                            price: zone.ticket?.price ?? 0,
                            currency: zone.ticket?.currency ?? 'AED',
                            unavailable: !zone.ticket
                        });
                    }
                }
            });
        }

        function resizeCanvas() {
            const rect = viewport.getBoundingClientRect();
            const dpr = Math.min(window.devicePixelRatio || 1, 2);

            canvasWidth = rect.width;
            canvasHeight = rect.height;

            canvas.width = Math.round(rect.width * dpr);
            canvas.height = Math.round(rect.height * dpr);

            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            resetTransform();
            render();
        }

        function resetTransform() {
            const padding = 20;

            scale = Math.min(
                (canvasWidth - padding * 2) / WORLD_W,
                (canvasHeight - padding * 2) / WORLD_H
            );

            scale = Math.min(scale, .55);

            offsetX = (canvasWidth - WORLD_W * scale) / 2;
            offsetY = (canvasHeight - WORLD_H * scale) / 2;
        }

        function roundedRect(x, y, w, h, radius) {
            ctx.beginPath();
            ctx.roundRect(x, y, w, h, radius);
        }

        function drawStadiumShell() {
            ctx.save();

            roundedRect(80, 65, 2240, 1570, 210);
            ctx.fillStyle = '#191123';
            ctx.fill();

            ctx.strokeStyle = 'rgba(244,199,107,.42)';
            ctx.lineWidth = 8;
            ctx.stroke();

            roundedRect(115, 100, 2170, 1500, 185);
            ctx.strokeStyle = 'rgba(255,255,255,.08)';
            ctx.lineWidth = 3;
            ctx.stroke();

            roundedRect(135, 120, 2130, 1460, 170);
            ctx.fillStyle = '#21172d';
            ctx.fill();

            ctx.strokeStyle = 'rgba(255,255,255,.06)';
            ctx.lineWidth = 2;

            roundedRect(160, 145, 2080, 1410, 150);
            ctx.stroke();

            ctx.restore();
        }

        function drawZone(zone) {
            ctx.save();

            ctx.beginPath();

            zone.polygon.forEach((p, i) => {
                if (i === 0) ctx.moveTo(p[0], p[1]);
                else ctx.lineTo(p[0], p[1]);
            });

            ctx.closePath();

            ctx.fillStyle = zone.color + '17';
            ctx.fill();

            ctx.strokeStyle = zone.color;
            ctx.globalAlpha = .7;
            ctx.lineWidth = 5;
            ctx.stroke();

            ctx.globalAlpha = 1;
            ctx.strokeStyle = 'rgba(255,255,255,.09)';
            ctx.lineWidth = 2;

            const isHorizontal =
                zone.id === 'vvip' || zone.id === 'silver';

            if (isHorizontal) {
                const minY = Math.min(...zone.polygon.map(p => p[1]));
                const maxY = Math.max(...zone.polygon.map(p => p[1]));

                for (let i = 1; i < zone.rows; i++) {
                    const y = minY + i * (maxY - minY) / zone.rows;

                    ctx.beginPath();
                    ctx.moveTo(520, y);
                    ctx.lineTo(1880, y);
                    ctx.stroke();
                }
            } else {
                const minX = Math.min(...zone.polygon.map(p => p[0]));
                const maxX = Math.max(...zone.polygon.map(p => p[0]));

                for (let i = 1; i < zone.seatsPerRow; i += 2) {
                    const x = minX + i * (maxX - minX) / zone.seatsPerRow;

                    ctx.beginPath();
                    ctx.moveTo(x, 260);
                    ctx.lineTo(x, 1450);
                    ctx.stroke();
                }
            }

            ctx.restore();
        }

        function drawSeat(seat) {
            const selected = selectedSeats.has(seat.id);
            const radius = scale > 1.15 ? 5.2 : 3.3;

            ctx.beginPath();
            ctx.arc(seat.x, seat.y, radius, 0, Math.PI * 2);

            if (selected) {
                ctx.fillStyle = '#22c55e';
                ctx.shadowColor = '#22c55e';
                ctx.shadowBlur = 12;
            } else if (seat.unavailable) {
                ctx.fillStyle = '#514a59';
                ctx.shadowBlur = 0;
            } else {
                ctx.fillStyle = seat.color;
                ctx.shadowColor = seat.color;
                ctx.shadowBlur = scale > 1.1 ? 5 : 2;
            }

            ctx.fill();
            ctx.shadowBlur = 0;

            if (scale > 1.9) {
                ctx.strokeStyle = 'rgba(255,255,255,.45)';
                ctx.lineWidth = .8;
                ctx.stroke();

                if (scale > 2.5) {
                    ctx.fillStyle = '#fff';
                    ctx.font = '9px Cairo';
                    ctx.textAlign = 'center';
                    ctx.fillText(seat.number, seat.x, seat.y - 8);
                }
            }
        }

        function drawPitch() {
            const x = 550;
            const y = 510;
            const w = 1300;
            const h = 680;

            ctx.save();

            roundedRect(x - 30, y - 30, w + 60, h + 60, 15);
            ctx.fillStyle = '#142b20';
            ctx.fill();

            ctx.save();

            roundedRect(x, y, w, h, 5);
            ctx.clip();

            const stripeWidth = w / 10;

            for (let i = 0; i < 10; i++) {
                ctx.fillStyle = i % 2 === 0 ? '#286b43' : '#205b39';
                ctx.fillRect(x + i * stripeWidth, y, stripeWidth, h);
            }

            ctx.restore();

            ctx.strokeStyle = 'rgba(255,255,255,.92)';
            ctx.lineWidth = 5;
            ctx.strokeRect(x, y, w, h);

            ctx.beginPath();
            ctx.moveTo(x + w / 2, y);
            ctx.lineTo(x + w / 2, y + h);
            ctx.stroke();

            ctx.beginPath();
            ctx.arc(x + w / 2, y + h / 2, 105, 0, Math.PI * 2);
            ctx.stroke();

            ctx.beginPath();
            ctx.arc(x + w / 2, y + h / 2, 5, 0, Math.PI * 2);
            ctx.fillStyle = '#fff';
            ctx.fill();

            ctx.strokeRect(x, y + h * .25, 180, h * .5);
            ctx.strokeRect(x + w - 180, y + h * .25, 180, h * .5);

            ctx.strokeRect(x, y + h * .37, 65, h * .26);
            ctx.strokeRect(x + w - 65, y + h * .37, 65, h * .26);

            ctx.beginPath();
            ctx.arc(x + 125, y + h / 2, 5, 0, Math.PI * 2);
            ctx.arc(x + w - 125, y + h / 2, 5, 0, Math.PI * 2);
            ctx.fill();

            ctx.beginPath();
            ctx.arc(x + 180, y + h / 2, 95, -Math.PI / 2, Math.PI / 2);
            ctx.stroke();

            ctx.beginPath();
            ctx.arc(x + w - 180, y + h / 2, 95, Math.PI / 2, Math.PI * 1.5);
            ctx.stroke();

            ctx.fillStyle = '#d7d0df';
            ctx.fillRect(x - 28, y + h * .40, 28, h * .20);
            ctx.fillRect(x + w, y + h * .40, 28, h * .20);

            ctx.strokeStyle = 'rgba(255,255,255,.65)';
            ctx.lineWidth = 3;

            ctx.strokeRect(x - 28, y + h * .40, 28, h * .20);
            ctx.strokeRect(x + w, y + h * .40, 28, h * .20);

            [0, 1, 2, 3].forEach(corner => {
                const cx = corner % 2 === 0 ? x : x + w;
                const cy = corner < 2 ? y : y + h;

                const start =
                    corner === 0 ? 0 :
                    corner === 1 ? Math.PI / 2 :
                    corner === 2 ? Math.PI :
                    Math.PI * 1.5;

                ctx.beginPath();
                ctx.arc(cx, cy, 25, start, start + Math.PI / 2);
                ctx.stroke();
            });

            ctx.fillStyle = 'rgba(255,255,255,.10)';
            ctx.font = 'bold 35px Cairo';
            ctx.textAlign = 'center';
            ctx.fillText('PLATINUM EXPERIENCE', x + w / 2, y + h - 22);

            ctx.restore();
        }

        function drawZoneLabels() {
            ctx.save();

            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            zones.forEach(zone => {
                const xs = zone.polygon.map(p => p[0]);
                const ys = zone.polygon.map(p => p[1]);

                const x = (Math.min(...xs) + Math.max(...xs)) / 2;
                const y = (Math.min(...ys) + Math.max(...ys)) / 2;

                ctx.fillStyle = zone.color;
                ctx.font = '900 34px Cairo';
                ctx.shadowColor = '#000';
                ctx.shadowBlur = 8;
                ctx.fillText(zone.nameEn.toUpperCase(), x, y);

                ctx.shadowBlur = 0;
                ctx.font = '17px Cairo';
                ctx.fillStyle = '#fff';

                ctx.fillText(
                    zone.ticket ?
                    `${zone.ticket.price} ${zone.ticket.currency}` :
                    'غير متاح',
                    x,
                    y + 32
                );
            });

            ctx.restore();
        }

        function render() {
            if (!canvasWidth || !canvasHeight) return;

            ctx.clearRect(0, 0, canvasWidth, canvasHeight);

            ctx.save();

            ctx.translate(offsetX, offsetY);
            ctx.scale(scale, scale);

            drawStadiumShell();
            zones.forEach(drawZone);
            drawPitch();
            seats.forEach(drawSeat);
            drawZoneLabels();

            ctx.restore();

            const zoomIn = document.getElementById('zoomIn');
            const zoomOut = document.getElementById('zoomOut');

            if (zoomIn) zoomIn.disabled = scale >= 3.8;
            if (zoomOut) zoomOut.disabled = scale <= .2;
        }

        function screenToWorld(x, y) {
            return {
                x: (x - offsetX) / scale,
                y: (y - offsetY) / scale
            };
        }

        function zoomAt(factor, x, y) {
            const oldScale = scale;
            const newScale = Math.min(3.8, Math.max(.2, scale * factor));

            const worldX = (x - offsetX) / oldScale;
            const worldY = (y - offsetY) / oldScale;

            scale = newScale;
            offsetX = x - worldX * scale;
            offsetY = y - worldY * scale;

            render();
        }

        function findSeat(world) {
            const radius = Math.max(14, 18 / scale);

            let closest = null;
            let best = radius;

            for (const seat of seats) {
                const dx = seat.x - world.x;
                const dy = seat.y - world.y;
                const distance = Math.sqrt(dx * dx + dy * dy);

                if (distance < best) {
                    best = distance;
                    closest = seat;
                }
            }

            return closest;
        }

        function findZone(world) {
            return zones.find(zone => pointInPolygon(world, zone.polygon));
        }

        function showToast(message) {
            const el = document.getElementById('stadiumToast');

            if (!el) {
                console.warn(message);
                return;
            }

            el.textContent = message;
            el.classList.add('show');

            clearTimeout(toastTimer);

            toastTimer = setTimeout(() => {
                el.classList.remove('show');
            }, 2200);
        }

        function toggleSeat(seat) {
            if (!seat) return;

            if (seat.unavailable) {
                showToast(
                    seat.ticketId ?
                    'هذا المقعد غير متاح حالياً' :
                    'لا توجد تذاكر مسجلة لهذه الفئة'
                );
                return;
            }

            if (selectedSeats.has(seat.id)) {
                selectedSeats.delete(seat.id);
            } else {
                if (selectedSeats.size >= 10) {
                    showToast('يمكنك اختيار 10 مقاعد كحد أقصى');
                    return;
                }

                selectedSeats.set(seat.id, seat);
            }

            updateSummary();
            render();
        }

        // ==========================================
        // UPDATE SUMMARY AND BOOKING DATA
        // ==========================================

        function updateSummary() {
            const list = document.getElementById('selectedSeatsList');
            const count = selectedSeats.size;

            const selectedCountEl = document.getElementById('selectedCount');
            const totalSeatCountEl = document.getElementById('totalSeatCount');

            if (selectedCountEl) {
                selectedCountEl.textContent = `${count} مقاعد`;
            }

            if (totalSeatCountEl) {
                totalSeatCountEl.textContent = `${count} مقاعد`;
            }

            let total = 0;
            const currencies = new Set();

            // عرض المقاعد المختارة
            if (list) {
                if (count === 0) {
                    list.innerHTML =
                        '<div class="selected-empty">لم تقم باختيار أي مقعد بعد</div>';
                } else {
                    list.innerHTML = '';

                    selectedSeats.forEach(seat => {
                        total += Number(seat.price) || 0;
                        currencies.add(seat.currency || 'AED');

                        const item = document.createElement('div');
                        item.className = 'selected-seat-item';

                        const info = document.createElement('span');
                        info.textContent =
                            `${seat.zoneName} · صف ${seat.row} · مقعد ${seat.number}`;

                        const price = document.createElement('strong');
                        price.textContent =
                            `${(Number(seat.price) || 0).toFixed(2)} ${seat.currency || 'AED'}`;

                        const remove = document.createElement('button');
                        remove.type = 'button';
                        remove.className = 'remove-seat';
                        remove.textContent = '×';
                        remove.setAttribute('aria-label', 'إزالة المقعد');

                        remove.addEventListener('click', () => {
                            selectedSeats.delete(seat.id);
                            updateSummary();
                            render();
                        });

                        item.append(info, price, remove);
                        list.appendChild(item);
                    });
                }
            }

            // تحديث السعر الإجمالي
            const totalPriceEl = document.getElementById('totalPrice');
            const currencyLabelEl = document.getElementById('currencyLabel');

            if (totalPriceEl) {
                totalPriceEl.textContent = total.toFixed(2);
            }

            if (currencyLabelEl) {
                currencyLabelEl.textContent =
                    currencies.size === 1 ? [...currencies][0] : 'AED';
            }

            // الحصول على الفورم
            const form = document.getElementById('seatBookingForm');

            if (!form) {
                console.error('Booking form not found!');
                return;
            }

            // إنشاء حقل المقاعد إذا لم يكن موجودًا
            let seatsInput = form.querySelector('[name="selected_seats"]');

            if (!seatsInput) {
                seatsInput = document.createElement('input');
                seatsInput.type = 'hidden';
                seatsInput.name = 'selected_seats';
                seatsInput.id = 'selectedSeatsInput';
                form.appendChild(seatsInput);
            }

            // إنشاء حقل التذاكر إذا لم يكن موجودًا
            let ticketsInput = form.querySelector('[name="selected_tickets"]');

            if (!ticketsInput) {
                ticketsInput = document.createElement('input');
                ticketsInput.type = 'hidden';
                ticketsInput.name = 'selected_tickets';
                ticketsInput.id = 'selectedTicketsInput';
                form.appendChild(ticketsInput);
            }

            // تفعيل أو تعطيل زر المتابعة
            const continueButton = form.querySelector(
                '#continue, #continueBooking'
            );

            if (continueButton) {
                continueButton.disabled = count === 0;
            }

            // تجهيز بيانات المقاعد
            const selected = Array.from(selectedSeats.values());

            const seatsData = selected.map(seat => ({
                seat_id: seat.id,
                zone: seat.zoneName,
                row: Number(seat.row),
                number: Number(seat.number),
                ticket_type_id: Number(seat.ticketId)
            }));

            // تجميع عدد التذاكر حسب نوع التذكرة
            const ticketCounts = {};

            selected.forEach(seat => {
                const ticketId = Number(seat.ticketId);

                if (!Number.isInteger(ticketId) || ticketId <= 0) {
                    console.error('Invalid ticket ID:', seat);
                    return;
                }

                ticketCounts[ticketId] =
                    (ticketCounts[ticketId] || 0) + 1;
            });

            const ticketsData = Object.entries(ticketCounts).map(
                ([ticketId, quantity]) => ({
                    ticket_type_id: Number(ticketId),
                    quantity: Number(quantity)
                })
            );

            // وضع البيانات داخل الحقول
            seatsInput.value = JSON.stringify(seatsData);
            ticketsInput.value = JSON.stringify(ticketsData);

            console.log('BOOKING INPUTS UPDATED:', {
                selected_seats: seatsInput.value,
                selected_tickets: ticketsInput.value
            });
        }

        // ==========================================
        // TICKET CATEGORIES
        // ==========================================

        function buildCategoryList() {
            const container = document.getElementById('ticketCategoryList');

            if (!container) return;

            container.innerHTML = '';

            zones.forEach(zone => {
                const element = document.createElement('div');
                element.className = 'ticket-category';
                element.style.setProperty('--zone-color', zone.color);

                const info = document.createElement('div');
                info.className = 'category-info';

                const color = document.createElement('span');
                color.className = 'category-color';

                const text = document.createElement('div');

                const name = document.createElement('div');
                name.className = 'category-name';
                name.textContent = zone.nameEn;

                const count = document.createElement('div');
                count.className = 'category-count';

                const availableCount = seats.filter(seat =>
                    seat.zoneId === zone.id && !seat.unavailable
                ).length;

                count.textContent = zone.ticket ?
                    `${availableCount} مقعد متاح للعرض` :
                    'لا توجد تذاكر مرتبطة';

                text.append(name, count);
                info.append(color, text);

                const price = document.createElement('div');
                price.className = 'category-price';

                price.textContent = zone.ticket ?
                    `${zone.ticket.price} ${zone.ticket.currency}` :
                    '—';

                element.append(info, price);

                element.addEventListener('click', () => {
                    focusZone(zone);
                });

                container.appendChild(element);
            });
        }

        function focusZone(zone) {
            if (!zone) return;

            focusedZoneId = zone.id;

            const xs = zone.polygon.map(p => p[0]);
            const ys = zone.polygon.map(p => p[1]);

            const centerX = (Math.min(...xs) + Math.max(...xs)) / 2;
            const centerY = (Math.min(...ys) + Math.max(...ys)) / 2;

            const zoneWidth = Math.max(...xs) - Math.min(...xs);
            const zoneHeight = Math.max(...ys) - Math.min(...ys);

            const targetScale = Math.min(
                2.1,
                canvasWidth / (zoneWidth * 0.75),
                canvasHeight / (zoneHeight * 0.75)
            );

            scale = Math.max(1.35, targetScale);

            offsetX = canvasWidth / 2 - centerX * scale;
            offsetY = canvasHeight / 2 - centerY * scale;

            render();
        }

        // ==========================================
        // CANVAS EVENTS
        // ==========================================

        canvas.addEventListener('pointerdown', event => {
            const rect = canvas.getBoundingClientRect();

            pointerStart = {
                x: event.clientX - rect.left,
                y: event.clientY - rect.top,
                originalX: offsetX,
                originalY: offsetY
            };

            moved = false;
            dragging = true;

            viewport.classList.add('dragging');

            canvas.setPointerCapture(event.pointerId);
        });

        canvas.addEventListener('pointermove', event => {
            const rect = canvas.getBoundingClientRect();

            const x = event.clientX - rect.left;
            const y = event.clientY - rect.top;

            if (dragging && pointerStart) {
                const dx = x - pointerStart.x;
                const dy = y - pointerStart.y;

                if (Math.abs(dx) + Math.abs(dy) > 5) {
                    moved = true;
                }

                if (moved) {
                    offsetX = pointerStart.originalX + dx;
                    offsetY = pointerStart.originalY + dy;

                    render();
                }
            } else {
                const world = screenToWorld(x, y);
                hoveredSeat = findSeat(world);
            }
        });

        function finishPointer(event) {
            if (!dragging) return;

            const rect = canvas.getBoundingClientRect();

            const x = event.clientX - rect.left;
            const y = event.clientY - rect.top;

            if (!moved) {
                const world = screenToWorld(x, y);
                const seat = findSeat(world);

                if (seat) {
                    if (focusedZoneId !== seat.zoneId) {
                        const zone = zones.find(z => z.id === seat.zoneId);

                        if (zone) {
                            focusZone(zone);
                        }
                    } else {
                        toggleSeat(seat);
                    }
                } else {
                    const zone = findZone(world);

                    if (zone) {
                        focusZone(zone);
                    }
                }
            }

            dragging = false;
            pointerStart = null;

            viewport.classList.remove('dragging');
        }

        canvas.addEventListener('pointerup', finishPointer);

        canvas.addEventListener('pointercancel', () => {
            dragging = false;
            pointerStart = null;
            viewport.classList.remove('dragging');
        });

        canvas.addEventListener('wheel', event => {
            event.preventDefault();

            const rect = canvas.getBoundingClientRect();

            const x = event.clientX - rect.left;
            const y = event.clientY - rect.top;

            zoomAt(event.deltaY < 0 ? 1.12 : .89, x, y);
        }, {
            passive: false
        });

        const zoomInButton = document.getElementById('zoomIn');
        const zoomOutButton = document.getElementById('zoomOut');
        const resetMapButton = document.getElementById('resetMap');

        if (zoomInButton) {
            zoomInButton.addEventListener('click', () => {
                zoomAt(1.25, canvasWidth / 2, canvasHeight / 2);
            });
        }

        if (zoomOutButton) {
            zoomOutButton.addEventListener('click', () => {
                zoomAt(.8, canvasWidth / 2, canvasHeight / 2);
            });
        }

        if (resetMapButton) {
            resetMapButton.addEventListener('click', () => {
                focusedZoneId = null;
                resetTransform();
                render();
            });
        }

        // ==========================================
        // FORM SUBMIT
        // ==========================================

        const bookingForm = getBookingForm();

        if (bookingForm) {
            // إنشاء الحقول فور تحميل الصفحة
            ensureBookingInputs();

            bookingForm.addEventListener('submit', function(event) {
                // تحديث البيانات مباشرة قبل الإرسال
                updateSummary();

                const {
                    seatsInput,
                    ticketsInput
                } = ensureBookingInputs();

                if (!selectedSeats.size) {
                    event.preventDefault();
                    showToast('يرجى اختيار مقعد واحد على الأقل');
                    return;
                }

                if (!seatsInput || !ticketsInput) {
                    event.preventDefault();
                    showToast('تعذر تجهيز بيانات الحجز');
                    return;
                }

                try {
                    const seatsData = JSON.parse(seatsInput.value);
                    const ticketsData = JSON.parse(ticketsInput.value);

                    if (!seatsData.length || !ticketsData.length) {
                        event.preventDefault();
                        showToast('تعذر تجهيز بيانات التذاكر');
                        return;
                    }

                    console.log('FINAL FORM DATA:', [
                        ...new FormData(bookingForm).entries()
                    ]);

                    console.log('SENDING BOOKING:', {
                        seats: seatsData,
                        tickets: ticketsData
                    });

                } catch (error) {
                    event.preventDefault();

                    console.error('Booking JSON error:', error);

                    showToast('حدث خطأ في تجهيز بيانات الحجز');
                }
            });
        } else {
            console.error('seatBookingForm does not exist!');
        }

        // ==========================================
        // LANGUAGE
        // ==========================================

        function applyLanguage() {
            const lang = document.documentElement.lang || 'ar';
            const isEnglish = lang.toLowerCase().startsWith('en');

            const setText = (selector, value) => {
                const element = document.querySelector(selector);
                if (element) element.textContent = value;
            };

            setText(
                '.stadium-heading p',
                isEnglish ?
                'Choose your favorite seats and enjoy an exceptional sports experience' :
                'اختر مقاعدك المفضلة واستمتع بتجربة رياضية استثنائية'
            );

            setText(
                '.sidebar-title',
                isEnglish ? 'Choose your tickets' : 'اختر تذاكرك'
            );

            setText(
                '.map-hint',
                isEnglish ?
                'Drag to move · Use mouse wheel to zoom' :
                'اسحب لتحريك الخريطة · استخدم عجلة الماوس للتكبير'
            );

            setText(
                '.reset-map',
                isEnglish ? 'Reset' : 'إعادة ضبط'
            );

            setText(
                '.sidebar-subtitle',
                isEnglish ?
                'Prices according to registered event tickets' :
                'أسعار الفئات حسب التذاكر المسجلة للفعالية'
            );

            setText(
                '.total-line span:first-child',
                isEnglish ? 'Total' : 'الإجمالي'
            );

            setText(
                '.stadium-note',
                isEnglish ?
                'This is an interactive seat preview. Final availability and booking must be verified by the server.' :
                'اختيار المقاعد هنا معاينة تفاعلية. تأكيد الحجز النهائي وتوفر المقاعد يجب التحقق منه على الخادم.'
            );

            const continueButton = document.querySelector(
                '#seatBookingForm button[type="submit"]'
            );

            if (continueButton) {
                const span = continueButton.querySelector('[data-i18n="continue"]');

                if (span) {
                    span.textContent = isEnglish ?
                        'Continue booking' :
                        'متابعة الحجز';
                }
            }

            const mapTitle = document.querySelector('.map-topbar-title');

            if (mapTitle && mapTitle.firstChild) {
                mapTitle.firstChild.textContent = isEnglish ?
                    'Stadium map ' :
                    'خريطة الملعب ';
            }

            const selectedHeading = document.querySelector('.selected-heading');

            if (selectedHeading && selectedHeading.firstChild) {
                selectedHeading.firstChild.textContent = isEnglish ?
                    'Selected seats ' :
                    'المقاعد المختارة ';
            }

            document.documentElement.dir = isEnglish ? 'ltr' : 'rtl';

            updateSummary();
        }

        const languageObserver = new MutationObserver(applyLanguage);

        languageObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['lang']
        });

        // ==========================================
        // INITIALIZATION
        // ==========================================

        buildSeats();
        buildCategoryList();

        ensureBookingInputs();

        resizeCanvas();
        updateSummary();
        applyLanguage();

        window.addEventListener('resize', resizeCanvas);

    })();
</script>

@endsection