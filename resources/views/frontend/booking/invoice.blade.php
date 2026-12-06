<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#090711">

    <title>فاتورة #{{ $booking->booking_number }} | PLATINUM EXPERIENCE</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --bg: #090711;
            --panel: #151020;
            --panel2: #1c1428;
            --purple: #a855f7;
            --purple-light: #c084fc;
            --border: rgba(192, 132, 252, .16);
            --muted: #9d91ad;
            --white: #fff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background:
                radial-gradient(ellipse at 50% 0%, rgba(124, 58, 237, .13), transparent 55%),
                var(--bg);
            color: var(--white);
            font-family: 'Cairo', sans-serif;
            min-height: 100vh;
            padding: 45px 18px;
        }

        .page {
            max-width: 1000px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #9333ea, #581c87);
            font-size: 21px;
            box-shadow: 0 8px 25px #7c3aed44;
        }

        .brand-name {
            font-family: Inter, sans-serif;
            font-size: 17px;
            font-weight: 900;
            letter-spacing: .5px;
        }

        .brand-sub {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .top-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            border: 1px solid var(--border);
            background: #171020;
            color: white;
            border-radius: 10px;
            padding: 11px 17px;
            font-family: inherit;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            transition: .2s;
        }

        .action-btn:hover {
            border-color: var(--purple);
            background: #241633;
        }

        .action-btn.primary {
            background: linear-gradient(135deg, #9333ea, #6d28d9);
            border: 0;
        }

        .invoice {
            background: #110d19;
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 90px #0008;
        }

        .invoice-hero {
            position: relative;
            padding: 42px;
            background:
                radial-gradient(circle at 85% 10%, #9333ea33, transparent 35%),
                linear-gradient(125deg, #21142f, #100b19 70%);
            border-bottom: 1px solid var(--border);
            overflow: hidden;
        }

        .invoice-hero::after {
            content: "PE";
            position: absolute;
            left: 35px;
            bottom: -65px;
            font-family: Inter, sans-serif;
            font-size: 190px;
            font-weight: 900;
            color: #ffffff08;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            gap: 20px;
            align-items: flex-start;
        }

        .eyebrow {
            color: var(--purple-light);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            font-family: Inter, sans-serif;
        }

        .hero-title {
            font-size: 30px;
            font-weight: 900;
            margin-top: 10px;
        }

        .hero-description {
            color: #b8a9c8;
            font-size: 13px;
            margin-top: 5px;
        }

        .invoice-meta {
            text-align: left;
        }

        .invoice-meta span {
            display: block;
            color: var(--muted);
            font-size: 11px;
        }

        .invoice-meta strong {
            display: block;
            color: var(--purple-light);
            font-family: Inter, sans-serif;
            font-size: 19px;
            margin-top: 5px;
            direction: ltr;
        }

        .hero-bottom {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            gap: 15px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #a855f744;
            background: #a855f719;
            color: #d8b4fe;
            border-radius: 30px;
            padding: 8px 15px;
            font-size: 12px;
            font-weight: 800;
        }

        .invoice-date {
            color: #a99ab9;
            font-size: 12px;
        }

        .invoice-body {
            padding: 38px 42px;
        }

        .section {
            margin-bottom: 34px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 18px;
        }

        .section-icon {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: #a855f71c;
            color: var(--purple-light);
        }

        .section-heading h3 {
            font-size: 15px;
            font-weight: 800;
        }

        .section-heading p {
            font-size: 11px;
            color: var(--muted);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .info-card {
            padding: 17px;
            background: linear-gradient(135deg, #1b1426, #151020);
            border: 1px solid var(--border);
            border-radius: 12px;
            min-width: 0;
        }

        .info-card span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 7px;
        }

        .info-card strong {
            display: block;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .ltr {
            direction: ltr;
            text-align: right;
            font-family: Inter, sans-serif;
        }

        .event-card {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 19px;
            background: linear-gradient(120deg, #281638, #171020);
            border: 1px solid #a855f733;
            border-radius: 14px;
        }

        .event-icon {
            width: 55px;
            height: 55px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: #a855f722;
            color: var(--purple-light);
            font-size: 22px;
        }

        .event-info h4 {
            font-size: 16px;
            font-weight: 900;
        }

        .event-info p {
            font-size: 12px;
            color: #b3a4c2;
            margin-top: 5px;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 580px;
        }

        thead {
            background: #21162e;
        }

        th {
            padding: 15px;
            text-align: right;
            color: #d8b4fe;
            font-size: 11px;
            font-weight: 800;
        }

        td {
            padding: 16px 15px;
            border-top: 1px solid var(--border);
            color: #e7dfee;
            font-size: 12px;
        }

        .ticket-name {
            font-weight: 800;
        }

        .ticket-price {
            font-family: Inter, sans-serif;
            direction: ltr;
            text-align: right;
        }

        .totals-wrap {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .totals {
            width: 100%;
            max-width: 370px;
            padding: 21px;
            border: 1px solid var(--border);
            background: #171020;
            border-radius: 14px;
        }

        .total-line {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 13px;
            color: #b7a9c5;
            font-size: 12px;
        }

        .total-line strong {
            color: white;
            font-family: Inter, sans-serif;
            font-size: 12px;
        }

        .grand-total {
            border-top: 1px solid var(--border);
            padding-top: 17px;
            margin-top: 18px;
            margin-bottom: 0;
            align-items: center;
        }

        .grand-total span {
            color: white;
            font-size: 14px;
            font-weight: 800;
        }

        .grand-total strong {
            color: var(--purple-light);
            font-size: 22px;
            font-weight: 900;
        }

        .invoice-footer {
            padding: 26px 42px;
            background: #0d0a14;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .footer-brand {
            color: var(--purple-light);
            font-family: Inter, sans-serif;
            font-size: 12px;
            font-weight: 900;
        }

        .footer-note {
            color: var(--muted);
            font-size: 10px;
            margin-top: 5px;
        }

        .footer-mark {
            color: #6f607e;
            font-size: 11px;
        }

        @media(max-width:650px) {
            body {
                padding: 20px 10px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .top-actions {
                width: 100%;
            }

            .action-btn {
                flex: 1;
                text-align: center;
            }

            .invoice-hero {
                padding: 25px 20px;
            }

            .hero-content {
                flex-direction: column;
            }

            .invoice-meta {
                text-align: right;
            }

            .hero-title {
                font-size: 24px;
            }

            .hero-bottom {
                align-items: flex-start;
                flex-direction: column;
            }

            .invoice-body {
                padding: 25px 18px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .invoice-footer {
                padding: 22px 18px;
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }

            body {
                background: white !important;
                color: #171020 !important;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .page {
                max-width: 100%;
            }

            .topbar {
                display: none !important;
            }

            .invoice {
                box-shadow: none;
                border: 1px solid #ddd;
            }

            .invoice,
            .info-card,
            .totals,
            .event-card {
                break-inside: avoid;
            }

            .invoice-footer {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <div class="page">

        <div class="topbar">

            <div class="brand">
                <div class="brand-icon">
                    <i class="fa-solid fa-ticket"></i>
                </div>

                <div>
                    <div class="brand-name">PLATINUM EXPERIENCE</div>
                    <div class="brand-sub">Premium Events & Experiences</div>
                </div>
            </div>

            <div class="top-actions">
                <button class="action-btn primary" onclick="window.print()">
                    <i class="fa-solid fa-download"></i>
                    تحميل / طباعة الفاتورة
                </button>

                <button class="action-btn" onclick="window.history.back()">
                    <i class="fa-solid fa-arrow-right"></i>
                    رجوع
                </button>
            </div>

        </div>

        <main class="invoice">

            <header class="invoice-hero">

                <div class="hero-content">

                    <div>
                        <div class="eyebrow">PLATINUM EXPERIENCE</div>
                        <h1 class="hero-title">فاتورة الحجز</h1>
                        <p class="hero-description">
                            تفاصيل الحجز والتذاكر الخاصة بك
                        </p>
                    </div>

                    <div class="invoice-meta">
                        <span>رقم الفاتورة</span>
                        <strong>#{{ $booking->booking_number }}</strong>
                    </div>

                </div>

                <div class="hero-bottom">

                    <div class="status">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ $booking->status }}
                    </div>

                    <div class="invoice-date">
                        <i class="fa-regular fa-calendar"></i>
                        تاريخ الإصدار:
                        {{ $booking->created_at->format('Y-m-d') }}
                    </div>

                </div>

            </header>

            <div class="invoice-body">

                <section class="section">

                    <div class="section-heading">
                        <div class="section-icon">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div>
                            <h3>معلومات العميل</h3>
                            <p>بيانات صاحب الحجز</p>
                        </div>
                    </div>

                    <div class="info-grid">

                        <div class="info-card">
                            <span>اسم العميل</span>
                            <strong>{{ $booking->customer_name }}</strong>
                        </div>

                        <div class="info-card">
                            <span>البريد الإلكتروني</span>
                            <strong class="ltr">{{ $booking->customer_email }}</strong>
                        </div>

                        <div class="info-card">
                            <span>رقم الهاتف</span>
                            <strong class="ltr">{{ $booking->customer_phone }}</strong>
                        </div>

                        <div class="info-card">
                            <span>رقم الحجز</span>
                            <strong class="ltr">{{ $booking->booking_number }}</strong>
                        </div>

                    </div>

                </section>

                <section class="section">

                    <div class="section-heading">
                        <div class="section-icon">
                            <i class="fa-solid fa-calendar-star"></i>
                        </div>

                        <div>
                            <h3>معلومات الفعالية</h3>
                            <p>الفعالية المرتبطة بهذا الحجز</p>
                        </div>
                    </div>

                    <div class="event-card">

                        <div class="event-icon">
                            <i class="fa-solid fa-ticket"></i>
                        </div>

                        <div class="event-info">
                            <h4>
                                {{ $booking->event->title_ar ?? $booking->event->title_en ?? 'فعالية' }}
                            </h4>

                            <p>
                                <i class="fa-solid fa-location-dot"></i>
                                {{ $booking->event->venue->name_ar ?? $booking->event->city->name_ar ?? 'الموقع غير محدد' }}
                            </p>

                            @if($booking->event && $booking->event->start_at)
                            <p>
                                <i class="fa-regular fa-clock"></i>
                                {{ $booking->event->start_at->format('Y-m-d H:i') }}
                            </p>
                            @endif
                        </div>

                    </div>

                </section>

                <section class="section">

                    <div class="section-heading">
                        <div class="section-icon">
                            <i class="fa-solid fa-ticket-simple"></i>
                        </div>

                        <div>
                            <h3>تفاصيل التذاكر</h3>
                            <p>قائمة التذاكر المسجلة في الحجز</p>
                        </div>
                    </div>

                    <div class="table-wrap">

                        <table>
                            <thead>
                                <tr>
                                    <th>نوع التذكرة</th>
                                    <th>المقعد</th>
                                    <th>السعر</th>
                                    <th>رسوم الخدمة</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($booking->items as $item)

                                <tr>
                                    <td class="ticket-name">
                                        {{ $item->ticket_type_name_ar ?: $item->ticket_type_name_en ?: 'تذكرة' }}
                                    </td>

                                    <td>
                                        {{ $item->seat_label ?: '—' }}
                                    </td>

                                    <td class="ticket-price">
                                        {{ number_format((float)$item->unit_price, 2) }}
                                    </td>

                                    <td class="ticket-price">
                                        {{ number_format((float)$item->service_fee, 2) }}
                                    </td>

                                    <td class="ticket-price">
                                        {{ number_format((float)$item->line_total, 2) }}
                                    </td>
                                </tr>

                                @empty

                                <tr>
                                    <td colspan="5">لا توجد تذاكر مسجلة.</td>
                                </tr>

                                @endforelse

                            </tbody>
                        </table>

                    </div>

                </section>

                <section class="section">

                    <div class="section-heading">
                        <div class="section-icon">
                            <i class="fa-solid fa-receipt"></i>
                        </div>

                        <div>
                            <h3>ملخص الفاتورة</h3>
                            <p>تفاصيل المبالغ النهائية</p>
                        </div>
                    </div>

                    <div class="totals-wrap">

                        <div class="totals">

                            <div class="total-line">
                                <span>المجموع الفرعي</span>
                                <strong>
                                    {{ number_format((float)$booking->subtotal, 2) }}
                                    {{ $booking->currency }}
                                </strong>
                            </div>

                            <div class="total-line">
                                <span>رسوم الخدمة</span>
                                <strong>
                                    {{ number_format((float)$booking->service_fee, 2) }}
                                    {{ $booking->currency }}
                                </strong>
                            </div>

                            <div class="total-line">
                                <span>الخصم</span>
                                <strong>
                                    - {{ number_format((float)$booking->discount_total, 2) }}
                                    {{ $booking->currency }}
                                </strong>
                            </div>

                            <div class="total-line grand-total">
                                <span>الإجمالي النهائي</span>
                                <strong>
                                    {{ number_format((float)$booking->total, 2) }}
                                    {{ $booking->currency }}
                                </strong>
                            </div>

                        </div>

                    </div>

                </section>

            </div>

            <footer class="invoice-footer">

                <div>
                    <div class="footer-brand">PLATINUM EXPERIENCE</div>
                    <div class="footer-note">
                        شكراً لاختياركم منصتنا. نتمنى لكم تجربة رائعة.
                    </div>
                </div>

                <div class="footer-mark">
                    PREMIUM EVENTS & EXPERIENCES
                </div>

            </footer>

        </main>

    </div>

</body>

</html>