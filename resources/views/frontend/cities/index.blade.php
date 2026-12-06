@extends('frontend.layouts.app')

@section('title', 'استكشف الفعاليات حسب المدينة | Platinum Experience')

@section('styles')
<style>
    :root {
        --city-bg: #0b0813;
        --city-panel: #171020;
        --city-panel2: #21152f;
        --city-purple: #a855f7;
        --city-purple2: #6d28d9;
        --city-text: #fff;
        --city-muted: #aaa0b8;
    }

    .cities-page {
        min-height: 100vh;
        background: var(--city-bg);
        color: var(--city-text);
        padding-bottom: 60px;
        font-family: inherit;
    }

    .cities-container {
        width: min(1160px, 94%);
        margin: auto;
    }

    /* Hero */

    .cities-hero {
        position: relative;
        padding: 42px 0 32px;
        overflow: hidden;
        background:
            radial-gradient(ellipse at 85% 20%, rgba(168, 85, 247, .20), transparent 45%),
            radial-gradient(ellipse at 10% 90%, rgba(109, 40, 217, .15), transparent 40%);
    }

    .cities-hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
    }

    .hero-top {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 15px;
    }

    .language-switch {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border: 1px solid rgba(168, 85, 247, .35);
        background: rgba(168, 85, 247, .10);
        color: #e9d5ff;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .3s;
    }

    .language-switch:hover {
        background: var(--city-purple);
        color: white;
    }

    .cities-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 13px;
        border: 1px solid rgba(168, 85, 247, .35);
        background: rgba(168, 85, 247, .1);
        color: #d8b4fe;
        border-radius: 50px;
        font-size: 11px;
        margin-bottom: 14px;
    }

    .cities-hero h1 {
        font-size: clamp(25px, 3.5vw, 38px);
        font-weight: 900;
        margin: 0 0 10px;
    }

    .cities-hero h1 span {
        color: #c084fc;
    }

    .cities-hero p {
        color: var(--city-muted);
        font-size: 14px;
        line-height: 1.8;
        max-width: 570px;
        margin: auto;
    }

    /* Filters */

    .city-filter {
        background: var(--city-panel);
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 15px;
        padding: 17px;
        margin-top: 25px;
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr auto;
        gap: 12px;
        align-items: end;
        text-align: start;
    }

    .filter-field label {
        display: block;
        color: #cfc4dc;
        font-size: 12px;
        margin-bottom: 7px;
        font-weight: 700;
    }

    .filter-field select {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        background: var(--city-panel2);
        border: 1px solid rgba(255, 255, 255, .09);
        border-radius: 9px;
        color: white;
        outline: none;
        font-family: inherit;
        font-size: 13px;
    }

    .filter-field select:focus {
        border-color: var(--city-purple);
    }

    .filter-field select option {
        background: #21152f;
        color: white;
    }

    .filter-button {
        height: 42px;
        border: 0;
        border-radius: 9px;
        padding: 0 19px;
        background: linear-gradient(135deg, var(--city-purple), var(--city-purple2));
        color: white;
        font-weight: 800;
        font-size: 12px;
        cursor: pointer;
        transition: .3s;
        white-space: nowrap;
    }

    .filter-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(168, 85, 247, .25);
    }

    /* Sections */

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin: 38px 0 18px;
    }

    .section-heading h2 {
        font-size: 21px;
        font-weight: 900;
        margin: 0 0 5px;
    }

    .section-heading p {
        color: var(--city-muted);
        font-size: 12px;
        margin: 0;
    }

    /* Cities */

    .cities-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
    }

    .city-card {
        position: relative;
        height: 185px;
        overflow: hidden;
        border-radius: 13px;
        background: var(--city-panel2);
        border: 1px solid rgba(255, 255, 255, .07);
        text-decoration: none;
        color: white;
        transition: .3s;
    }

    .city-card:hover {
        transform: translateY(-5px);
        border-color: rgba(168, 85, 247, .6);
    }

    .city-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: .5s;
    }

    .city-card:hover img {
        transform: scale(1.07);
    }

    .city-card::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(8, 5, 15, .96), transparent 75%);
    }

    .city-card-content {
        position: absolute;
        z-index: 2;
        bottom: 13px;
        right: 14px;
        left: 14px;
    }

    .city-card-content h3 {
        font-size: 17px;
        font-weight: 900;
        margin: 0 0 4px;
    }

    .city-card-content span {
        color: #d0c5dc;
        font-size: 11px;
    }

    .city-card.active {
        border: 2px solid var(--city-purple);
        box-shadow: 0 0 20px rgba(168, 85, 247, .2);
    }

    /* Events */

    .events-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
    }

    .event-card {
        background: var(--city-panel);
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 13px;
        overflow: hidden;
        transition: .3s;
        min-width: 0;
    }

    .event-card:hover {
        transform: translateY(-4px);
        border-color: rgba(168, 85, 247, .5);
    }

    .event-image {
        position: relative;
        height: 175px;
        overflow: hidden;
        background: var(--city-panel2);
    }

    .event-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: .5s;
    }

    .event-card:hover .event-image img {
        transform: scale(1.06);
    }

    .event-date {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(15, 9, 24, .88);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 8px;
        padding: 7px 10px;
        font-size: 11px;
        color: white;
    }

    .event-info {
        padding: 14px;
    }

    .event-info h3 {
        font-size: 15px;
        font-weight: 900;
        margin: 0 0 9px;
        line-height: 1.6;
    }

    .event-location {
        color: var(--city-muted);
        font-size: 11px;
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 13px;
    }

    .event-bottom {
        border-top: 1px solid rgba(255, 255, 255, .08);
        padding-top: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .event-price small {
        display: block;
        color: var(--city-muted);
        font-size: 10px;
        margin-bottom: 5px;
    }

    .event-price strong {
        color: #d8b4fe;
        font-size: 16px;
        font-weight: 900;
    }

    .event-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 12px;
        border-radius: 8px;
        background: rgba(168, 85, 247, .14);
        border: 1px solid rgba(168, 85, 247, .25);
        color: #e9d5ff;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        transition: .3s;
        white-space: nowrap;
    }

    .event-link:hover {
        background: var(--city-purple);
        color: white;
    }

    /* Empty */

    .empty-events {
        grid-column: 1/-1;
        text-align: center;
        background: var(--city-panel);
        border: 1px dashed rgba(255, 255, 255, .15);
        border-radius: 14px;
        padding: 40px 15px;
        color: var(--city-muted);
    }

    .empty-events i {
        font-size: 30px;
        color: #a855f7;
        margin-bottom: 15px;
    }

    .empty-events h3 {
        color: white;
        font-size: 17px;
    }

    /* Pagination */

    .pagination {
        margin-top: 25px;
        display: flex;
        justify-content: center;
    }

    .pagination nav div:first-child {
        display: none;
    }

    .pagination nav span,
    .pagination nav a {
        background: var(--city-panel2) !important;
        color: white !important;
        border-color: rgba(255, 255, 255, .1) !important;
    }

    /* English direction */

    .cities-page[dir="ltr"] .city-card-content {
        right: 14px;
        left: 14px;
        text-align: left;
    }

    .cities-page[dir="ltr"] .event-date {
        right: auto;
        left: 10px;
    }

    .cities-page[dir="ltr"] .event-location {
        direction: ltr;
    }

    .cities-page[dir="ltr"] .city-filter {
        text-align: left;
    }

    .cities-page[dir="ltr"] .section-heading {
        text-align: left;
    }

    /* Responsive */

    @media(max-width: 950px) {
        .cities-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .events-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .city-filter {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .cities-container {
            width: 92%;
        }

        .cities-hero {
            padding: 30px 0 25px;
        }

        .cities-hero h1 {
            font-size: 27px;
        }

        .cities-hero p {
            font-size: 12px;
        }

        .city-filter {
            grid-template-columns: 1fr;
            padding: 13px;
            gap: 10px;
        }

        .cities-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .city-card {
            height: 145px;
        }

        .city-card-content h3 {
            font-size: 14px;
        }

        .events-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .event-image {
            height: 190px;
        }

        .section-heading {
            margin: 30px 0 15px;
        }

        .section-heading h2 {
            font-size: 19px;
        }

        .hero-top {
            margin-bottom: 12px;
        }
    }

    .city-filter {
        max-width: 900px;
        margin: 22px auto 0;
        padding: 12px;
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr auto;
        gap: 10px;
        align-items: end;
        background: var(--city-panel);
        border: 1px solid rgba(255, 255, 255, .07);
        border-radius: 13px;
    }

    .filter-field {
        min-width: 0;
    }

    .filter-field label {
        font-size: 11px;
        margin-bottom: 5px;
    }

    .filter-field select {
        height: 36px;
        padding: 0 8px;
        font-size: 11px;
        border-radius: 7px;
    }

    .filter-button {
        height: 36px;
        padding: 0 13px;
        font-size: 11px;
        border-radius: 7px;
        white-space: nowrap;
    }

    @media(max-width: 600px) {
        .city-filter {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-button {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="cities-page" id="citiesPage" dir="rtl">

    <section class="cities-hero">
        <div class="cities-container">

            <div class="cities-hero-content">


                <h1>
                    <span data-ar="اكتشف الفعاليات"
                        data-en="Discover Events">اكتشف الفعاليات</span>
                    <span data-ar="حول العالم"
                        data-en="Around the World">حول العالم</span>
                </h1>

                <p data-ar="من الحفلات الموسيقية إلى العروض والتجارب الاستثنائية، اكتشف أجمل الفعاليات في مدينتك واحجز تجربتك القادمة."
                    data-en="From concerts to shows and extraordinary experiences, discover the best events in your city and book your next experience.">
                    من الحفلات الموسيقية إلى العروض والتجارب الاستثنائية،
                    اكتشف أجمل الفعاليات في مدينتك واحجز تجربتك القادمة.
                </p>

            </div>

            <form action="{{ route('cities.index') }}" method="GET" class="city-filter">

                <div class="filter-field">
                    <label data-ar="اختر المدينة" data-en="Choose City">اختر المدينة</label>

                    <select name="city">
                        <option value=""
                            data-ar="جميع المدن"
                            data-en="All Cities">
                            جميع المدن
                        </option>

                        @foreach($cities as $city)
                        <option value="{{ $city->slug }}"
                            {{ request('city') == $city->slug ? 'selected' : '' }}
                            data-ar="{{ $city->name_ar }}"
                            data-en="{{ $city->name_en ?: $city->name_ar }}">
                            {{ $city->name_ar }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label data-ar="الدولة" data-en="Country">الدولة</label>

                    <select id="countryFilter">
                        <option value=""
                            data-ar="جميع الدول"
                            data-en="All Countries">
                            جميع الدول
                        </option>

                        @foreach($cities->whereNotNull('country_en')->unique('country_en') as $city)
                        <option value="{{ $city->country_en }}"
                            data-ar="{{ $city->country_ar }}"
                            data-en="{{ $city->country_en }}">
                            {{ $city->country_ar }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label data-ar="العملة" data-en="Currency">العملة</label>

                    <select id="currencyFilter">
                        <option value="AED">AED - UAE Dirham</option>
                        <option value="SAR">SAR - Saudi Riyal</option>
                        <option value="JOD">JOD - Jordanian Dinar</option>
                        <option value="EGP">EGP - Egyptian Pound</option>
                        <option value="KWD">KWD - Kuwaiti Dinar</option>
                        <option value="BHD">BHD - Bahraini Dinar</option>
                        <option value="QAR">QAR - Qatari Riyal</option>
                        <option value="OMR">OMR - Omani Rial</option>
                        <option value="USD">USD - US Dollar</option>
                    </select>
                </div>

                <button type="submit" class="filter-button">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span data-ar="استكشف الآن" data-en="Explore Now">استكشف الآن</span>
                </button>

            </form>
        </div>
    </section>

    <div class="cities-container">

        {{-- Cities section --}}
        <section>
            <div class="section-heading">
                <div>
                    <h2 data-ar="استكشف حسب المدينة"
                        data-en="Explore by City">
                        استكشف حسب المدينة
                    </h2>

                    <p data-ar="اختر وجهتك واكتشف الفعاليات المتاحة فيها"
                        data-en="Choose your destination and discover available events">
                        اختر وجهتك واكتشف الفعاليات المتاحة فيها
                    </p>
                </div>
            </div>

            <div class="cities-grid">

                @forelse($cities as $city)

                <a href="{{ route('cities.index', ['city' => $city->slug]) }}"
                    class="city-card {{ $selectedCity && $selectedCity->id == $city->id ? 'active' : '' }}">

                    @if($city->image)
                    <img src="{{ asset('storage/' . $city->image) }}"
                        alt="{{ $city->name_ar }}">
                    @else
                    <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800"
                        alt="{{ $city->name_ar }}">
                    @endif

                    <div class="city-card-content">

                        <h3 data-ar="{{ $city->name_ar }}"
                            data-en="{{ $city->name_en ?: $city->name_ar }}">
                            {{ $city->name_ar }}
                        </h3>

                        <span>
                            <i class="fa-solid fa-location-dot"></i>

                            <span data-ar="{{ $city->country_ar }}"
                                data-en="{{ $city->country_en ?: $city->country_ar }}">
                                {{ $city->country_ar }}
                            </span>
                        </span>

                    </div>
                </a>

                @empty

                <div class="empty-events">
                    <i class="fa-solid fa-city"></i>
                    <h3 data-ar="لا توجد مدن متاحة حالياً"
                        data-en="No cities available right now">
                        لا توجد مدن متاحة حالياً
                    </h3>
                </div>

                @endforelse

            </div>
        </section>

        {{-- Events section --}}
        <section>

            <div class="section-heading">
                <div>

                    @if($selectedCity)

                    <h2
                        data-ar="فعاليات {{ $selectedCity->name_ar }}"
                        data-en="Events in {{ $selectedCity->name_en ?: $selectedCity->name_ar }}">
                        فعاليات {{ $selectedCity->name_ar }}
                    </h2>

                    @else

                    <h2 data-ar="أبرز الفعاليات القادمة"
                        data-en="Upcoming Featured Events">
                        أبرز الفعاليات القادمة
                    </h2>

                    @endif

                    <p data-ar="اكتشف التجارب القادمة واحجز مكانك"
                        data-en="Discover upcoming experiences and book your place">
                        اكتشف التجارب القادمة واحجز مكانك
                    </p>

                </div>
            </div>

            <div class="events-grid">

                @forelse($events as $event)

                @php
                $firstTicket = $event->ticketTypes->first();

                $price = $firstTicket
                ? (float) $firstTicket->price
                : null;

                $image = $event->cover_image
                ?: $event->thumbnail
                ?: $event->images->first()?->image;

                $eventTitleAr = $event->title_ar;
                $eventTitleEn = $event->title_en ?: $event->title_ar;

                $cityNameAr = $event->city?->name_ar;
                $cityNameEn = $event->city?->name_en ?: $cityNameAr;

                $venueNameAr = $event->venue?->name_ar;
                $venueNameEn = $event->venue?->name_en ?: $venueNameAr;
                @endphp

                <article class="event-card">

                    <div class="event-image">

                        @if($image)
                        <img src="{{ asset('storage/' . $image) }}"
                            alt="{{ $eventTitleAr }}">
                        @else
                        <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=900"
                            alt="{{ $eventTitleAr }}">
                        @endif

                        <div class="event-date"
                            data-date="{{ $event->start_at?->format('Y-m-d') }}">
                            <i class="fa-regular fa-calendar"></i>
                            {{ $event->start_at?->format('d/m/Y') }}
                        </div>

                    </div>

                    <div class="event-info">

                        <h3 data-ar="{{ $eventTitleAr }}"
                            data-en="{{ $eventTitleEn }}">
                            {{ $eventTitleAr }}
                        </h3>

                        <div class="event-location">

                            <i class="fa-solid fa-location-dot"></i>

                            <span data-ar="{{ $cityNameAr }}"
                                data-en="{{ $cityNameEn }}">
                                {{ $cityNameAr }}
                            </span>

                            @if($venueNameAr)
                            <span>-</span>

                            <span data-ar="{{ $venueNameAr }}"
                                data-en="{{ $venueNameEn }}">
                                {{ $venueNameAr }}
                            </span>
                            @endif

                        </div>

                        <div class="event-bottom">

                            <div class="event-price">

                                <small data-ar="تبدأ الأسعار من"
                                    data-en="Prices start from">
                                    تبدأ الأسعار من
                                </small>

                                <strong>

                                    @if($price !== null)

                                    <span class="event-price-value"
                                        data-aed="{{ $price }}">
                                        {{ number_format($price, 2) }}
                                    </span>

                                    <span class="currency-label">AED</span>

                                    @else

                                    <span data-ar="قريباً"
                                        data-en="Coming Soon">
                                        قريباً
                                    </span>

                                    @endif

                                </strong>

                            </div>

                            <a href="{{ route('events.show', $event) }}"
                                class="event-link">

                                <span data-ar="التفاصيل"
                                    data-en="Details">
                                    التفاصيل
                                </span>

                                <i class="fa-solid fa-arrow-left"></i>

                            </a>

                        </div>
                    </div>
                </article>

                @empty

                <div class="empty-events">

                    <i class="fa-regular fa-calendar-xmark"></i>

                    <h3 data-ar="لا توجد فعاليات حالياً"
                        data-en="No Events Available">
                        لا توجد فعاليات حالياً
                    </h3>

                    <p data-ar="لا توجد فعاليات منشورة لهذه المدينة في الوقت الحالي."
                        data-en="There are currently no published events for this city.">
                        لا توجد فعاليات منشورة لهذه المدينة في الوقت الحالي.
                    </p>

                </div>

                @endforelse

            </div>

            <div class="pagination">
                {{ $events->links() }}
            </div>

        </section>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const page = document.getElementById('citiesPage');
        const languageSwitch = document.getElementById('languageSwitch');
        const languageButtonText = document.getElementById('languageButtonText');

        const currencyFilter = document.getElementById('currencyFilter');
        const countryFilter = document.getElementById('countryFilter');

        if (!page) return;

        /* =================================
           Language System
        ================================= */

        let currentLanguage = localStorage.getItem('platinum_language') || 'ar';

        function changeLanguage(language) {

            currentLanguage = language;

            localStorage.setItem('platinum_language', language);

            const isArabic = language === 'ar';

            page.setAttribute('dir', isArabic ? 'rtl' : 'ltr');
            page.setAttribute('lang', language);

            document.documentElement.setAttribute('lang', language);
            document.documentElement.setAttribute('dir', isArabic ? 'rtl' : 'ltr');

            document.querySelectorAll('[data-ar][data-en]').forEach(function(element) {

                const translatedText = element.dataset[language];

                if (translatedText !== undefined && translatedText !== null) {
                    element.textContent = translatedText;
                }

            });

            // Translate select options without changing their values
            document.querySelectorAll('option[data-ar][data-en]').forEach(function(option) {

                option.textContent = option.dataset[language];

            });

            // Update language button
            languageButtonText.textContent = isArabic ? 'English' : 'العربية';

            // Update document title
            document.title = isArabic ?
                'استكشف الفعاليات حسب المدينة | Platinum Experience' :
                'Explore Events by City | Platinum Experience';

            // Update dates
            updateDates(language);

            // Update price formatting
            updatePrices(currencyFilter.value);
        }

        languageSwitch.addEventListener('click', function() {

            changeLanguage(currentLanguage === 'ar' ? 'en' : 'ar');

        });

        /* =================================
           Currency System
        ================================= */

        const currencyByCountry = {
            'United Arab Emirates': 'AED',
            'Saudi Arabia': 'SAR',
            'Jordan': 'JOD',
            'Egypt': 'EGP',
            'Kuwait': 'KWD',
            'Bahrain': 'BHD',
            'Qatar': 'QAR',
            'Oman': 'OMR'
        };

        /*
           أسعار تحويل تجريبية فقط.
           حدّثها بأسعار صرف فعلية قبل استخدامها في الأسعار الحقيقية.
        */
        const rates = {
            AED: 1,
            SAR: 1.02,
            JOD: 0.193,
            EGP: 13.2,
            KWD: 0.084,
            BHD: 0.102,
            QAR: 0.99,
            OMR: 0.104,
            USD: 0.272
        };

        const localeByCurrency = {
            AED: 'en-AE',
            SAR: 'ar-SA',
            JOD: 'ar-JO',
            EGP: 'ar-EG',
            KWD: 'ar-KW',
            BHD: 'ar-BH',
            QAR: 'ar-QA',
            OMR: 'ar-OM',
            USD: 'en-US'
        };

        function updatePrices(currency) {

            const rate = rates[currency] || 1;

            const locale = currentLanguage === 'ar' ?
                'ar' :
                'en';

            document.querySelectorAll('.event-price-value').forEach(function(element) {

                const aed = Number(element.dataset.aed);

                if (!Number.isFinite(aed)) return;

                const converted = aed * rate;

                element.textContent = new Intl.NumberFormat(locale, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(converted);

            });

            document.querySelectorAll('.currency-label').forEach(function(element) {

                element.textContent = currency;

            });

            currencyFilter.value = currency;

        }

        currencyFilter.addEventListener('change', function() {

            updatePrices(this.value);

        });

        countryFilter.addEventListener('change', function() {

            const currency = currencyByCountry[this.value];

            if (currency) {
                updatePrices(currency);
            }

        });

        /* =================================
           Date Formatting
        ================================= */

        function updateDates(language) {

            document.querySelectorAll('.event-date[data-date]').forEach(function(element) {

                const dateValue = element.dataset.date;

                if (!dateValue) return;

                const date = new Date(dateValue + 'T12:00:00');

                if (isNaN(date.getTime())) return;

                const formattedDate = new Intl.DateTimeFormat(
                    language === 'ar' ? 'ar' : 'en', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric'
                    }
                ).format(date);

                element.innerHTML =
                    '<i class="fa-regular fa-calendar"></i> ' + formattedDate;

            });

        }

        /* =================================
           Initial Setup
        ================================= */

        changeLanguage(currentLanguage);

    });
</script>
@endsection