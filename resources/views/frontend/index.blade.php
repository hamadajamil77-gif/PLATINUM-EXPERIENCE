<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title>{{ $siteSettings?->site_name ?: 'PLATINUM EXPERIENCE' }} | اكتشف أروع الفعاليات</title>
    @if(!empty($siteSettings?->site_logo))
    <link rel="icon" href="{{ asset('storage/' . $siteSettings->site_logo) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('front/assets/css/style.css') }}">

    <style>
        .artists-section {
            margin-top: 65px;
        }

        .artists-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
            gap: 22px;
        }

        .artist-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .06);
            transition: .3s;
            border: 1px solid #eee;
        }

        .artist-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
        }

        .artist-image {
            height: 220px;
            position: relative;
            overflow: hidden;
            background: #f3f3f3;
        }

        .artist-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .4s;
        }

        .artist-card:hover .artist-image img {
            transform: scale(1.06);
        }

        .artist-featured {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #d5ad61;
            color: #fff;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .artist-info {
            padding: 16px 12px 19px;
        }

        .artist-info h3 {
            font-size: 17px;
            margin: 0 0 6px;
            font-weight: 800;
        }

        .artist-info p {
            color: #888;
            font-size: 13px;
            margin: 0;
        }

        .artist-socials {
            display: flex;
            justify-content: center;
            gap: 13px;
            margin-top: 12px;
        }

        .artist-socials a {
            color: #777;
            transition: .2s;
        }

        .artist-socials a:hover {
            color: #c49a4a;
        }

        .dynamic-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 35px 15px;
            color: #888;
        }

        .event-card[hidden] {
            display: none !important;
        }

        .city-card {
            cursor: pointer;
        }

        .category {
            cursor: pointer;
        }

        .hero-logo-fallback {
            font-size: 23px;
            font-weight: 900;
            color: #222;
        }


        /* Artists */
        .artists-section {
            overflow: hidden;
        }

        .artists-grid {
            display: flex;
            gap: 18px;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 10px 3px 18px;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            direction: rtl;
            touch-action: pan-x;
        }

        .artists-grid::-webkit-scrollbar {
            display: none;
        }

        .artist-card {
            flex: 0 0 130px;
            min-width: 0;
            text-align: center;
            scroll-snap-align: start;
            background: transparent;
            border: 0;
            padding: 0;
        }

        .artist-image {
            width: 105px;
            height: 105px;
            margin: 0 auto 10px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid #a78bfa;
            padding: 3px;
            background: #171522;
        }

        .artist-image img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            border-radius: 50%;
        }

        .artist-info h3 {
            font-size: 13px;
            font-weight: 700;
            margin: 0 0 4px;
        }

        .artist-info p {
            font-size: 11px;
            color: #aaa;
            margin: 0;
        }

        @media (max-width: 576px) {
            .artists-grid {
                gap: 8px;
            }

            .artist-card {
                flex: 0 0 calc((100% - 16px) / 3);
            }

            .artist-image {
                width: 82px;
                height: 82px;
            }

            .artist-info h3 {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    <!-- TOP BAR -->
    <div class="topbar">
        <div class="container topbar-content">
            <div class="top-links">
                <span><i class="fa-solid fa-headset"></i> دعم العملاء</span>
                @if(!empty($siteSettings?->site_phone))
                <span><i class="fa-solid fa-phone"></i> {{ $siteSettings->site_phone }}</span>
                @endif
            </div>
            <div class="top-links">
                <span><i class="fa-solid fa-globe"></i> العربية</span>
                <span>USD $ <i class="fa-solid fa-chevron-down"></i></span>
            </div>
        </div>
    </div>

    <!-- HEADER -->
    <header class="header" id="header">
        <div class="container navbar">

            <button class="mobile-toggle" id="menuToggle" aria-label="فتح القائمة">
                <i class="fa-solid fa-bars"></i>
            </button>

            <a href="{{ route('home') }}" class="logo">
                @if(!empty($siteSettings?->site_logo))
                <img src="{{ asset('storage/' . $siteSettings->site_logo) }}"
                    alt="{{ $siteSettings->site_name ?? 'PLATINUM EXPERIENCE' }}">
                @else
                <span class="hero-logo-fallback">PLATINUM EXPERIENCE</span>
                @endif
            </a>

            <nav class="nav-menu">
                <a href="{{ route('home') }}" class="active">الرئيسية</a>
                <a href="#events">الفعاليات</a>
                <a href="#artists">الفنانون</a>
                <a href="#cities">المدن</a>
                <a href="#categories">التصنيفات</a>
                <a href="#business">عن المنصة</a>
                <a href="#footer">مساعدة</a>
            </nav>

            <button class="language-toggle" id="languageToggle" type="button">EN</button>

            <div class="nav-actions">
                <button class="icon-btn" id="headerSearch" aria-label="البحث">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>

                <button class="icon-btn" id="favoritesLink" aria-label="المفضلة">
                    <i class="fa-regular fa-heart"></i>
                    <span class="badge-count" id="favCount">0</span>
                </button>

                <button class="icon-btn" aria-label="حسابي">
                    <i class="fa-regular fa-user"></i>
                </button>

                <button class="primary-btn login-btn" onclick="showToast('سيتم تفعيل تسجيل الدخول لاحقاً')">
                    تسجيل الدخول
                </button>
            </div>
        </div>
    </header>

    <!-- MOBILE MENU -->
    <div class="menu-overlay" id="menuOverlay"></div>

    <aside class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-head">
            <a href="{{ route('home') }}" class="logo">
                @if(!empty($siteSettings?->site_logo))
                <img src="{{ asset('storage/' . $siteSettings->site_logo) }}"
                    alt="{{ $siteSettings->site_name ?? 'PLATINUM EXPERIENCE' }}">
                @else
                <span class="hero-logo-fallback">PLATINUM EXPERIENCE</span>
                @endif
            </a>
            <button class="icon-btn" id="closeMenu">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <nav>
            <a href="{{ route('home') }}">الرئيسية</a>
            <a href="#events">الفعاليات</a>
            <a href="#artists">الفنانون</a>
            <a href="#cities">المدن</a>
            <a href="#categories">التصنيفات</a>
            <a href="#business">عن المنصة</a>
            <a href="#footer">مساعدة</a>
        </nav>
    </aside>

    <!-- HERO -->
    <section class="hero" id="hero">

        <div class="hero-slides">
            <div class="hero-slide active"
                style="background-image:url('https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=1800')"></div>

            <div class="hero-slide"
                style="background-image:url('https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=1800')"></div>

            <div class="hero-slide"
                style="background-image:url('https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=1800')"></div>
        </div>

        <div class="container hero-content">

            <div class="hero-text">
                <div class="eyebrow">اكتشف عالم الترفيه</div>
                <h1>احجز تذاكرتك الآن<br>لأروع <span>الفعاليات حول العالم</span></h1>
                <p>موسيقى، رياضة، مسرح، معارض، وتجارب استثنائية بانتظارك</p>
            </div>

            <div class="search-overlay" id="searchOverlay"></div>

            <div class="search-panel" id="searchPanel">

                <div class="search-panel-header">
                    <div>
                        <span class="search-label">DISCOVER EXPERIENCES</span>
                        <h3>ابحث عن تجربتك القادمة</h3>
                    </div>

                    <button class="search-close" id="closeSearch">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="advanced-search">

                    <div class="advanced-search-field">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" id="eventSearch" placeholder="ما الفعالية التي تبحث عنها؟">
                    </div>

                    <div class="advanced-search-field">
                        <i class="fa-solid fa-location-dot"></i>
                        <select id="cityFilter">
                            <option value="">جميع المدن</option>
                            @foreach($cities as $city)
                            <option value="{{ $city->name_ar }}"
                                data-ar="{{ $city->name_ar }}"
                                data-en="{{ $city->name_en ?: $city->name_ar }}">
                                {{ $city->name_ar }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="advanced-search-field">
                        <i class="fa-regular fa-calendar"></i>
                        <input type="date" id="dateFilter">
                    </div>

                    <button class="advanced-search-button" id="searchButton">
                        بحث عن الفعاليات
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>

                </div>

                <div class="search-suggestions">
                    <span>اكتشف:</span>
                    @foreach($genres->take(4) as $genre)
                    <button type="button"
                        data-search="{{ $genre->name_ar }}"
                        data-search-en="{{ $genre->name_en ?: $genre->name_ar }}">
                        <span data-ar="{{ $genre->name_ar }}"
                            data-en="{{ $genre->name_en ?: $genre->name_ar }}">{{ $genre->name_ar }}</span>
                    </button>
                    @endforeach
                </div>

            </div>

            <div class="slider-controls" id="sliderDots">
                <button class="slider-dot active" data-slide="0"></button>
                <button class="slider-dot" data-slide="1"></button>
                <button class="slider-dot" data-slide="2"></button>
            </div>

        </div>
    </section>

    <!-- CATEGORIES -->
    <div class="container" id="categories">
        <div class="categories">

            <div class="category selected" data-category="all">
                <i class="fa-regular fa-star"></i>
                <span data-ar="الكل" data-en="All">الكل</span>
            </div>

            @foreach($genres as $genre)
            <div class="category" data-category="{{ $genre->slug }}">
                @if($genre->icon)
                <i class="{{ $genre->icon }}"></i>
                @else
                <i class="fa-solid fa-ticket"></i>
                @endif
                <span data-ar="{{ $genre->name_ar }}"
                    data-en="{{ $genre->name_en ?: $genre->name_ar }}">{{ $genre->name_ar }}</span>
            </div>
            @endforeach

        </div>
    </div>

    <!-- EVENTS -->
    <div id="events">

        <!-- FEATURED EVENTS -->
        <section class="section container" id="featured-events">
            <div class="section-heading">
                <h2 class="section-title">فعاليات مميزة</h2>
                <a href="#featured-events" class="view-all">
                    <span>عرض الكل</span>
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>

            <div class="events-grid" id="featuredEventsGrid">
                @forelse($featuredEvents as $event)
                @php
                $lowestTicket = $event->ticketTypes->first();
                $eventImage = $event->thumbnail ?: $event->cover_image;
                $eventGenre = $event->genres->first();
                @endphp

                <article class="event-card"
                    data-id="{{ $event->slug }}"
                    data-name="{{ $event->title_ar }}"
                    data-name-ar="{{ $event->title_ar }}"
                    data-name-en="{{ $event->title_en ?: $event->title_ar }}"
                    data-category="{{ $eventGenre?->slug ?? 'all' }}"
                    data-city="{{ $event->city->name_ar }}"
                    data-date="{{ $event->start_at->format('Y-m-d') }}">

                    <div class="event-image">
                        @if($eventImage)
                        <img src="{{ asset('storage/' . $eventImage) }}"
                            alt="{{ $event->title_ar }}" loading="lazy">
                        @else
                        <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=700"
                            alt="{{ $event->title_ar }}" loading="lazy">
                        @endif

                        <div class="event-date">
                            <strong>{{ $event->start_at->format('d') }}</strong>
                            <span>{{ $event->start_at->translatedFormat('M') }}</span>
                        </div>

                        <button class="favorite-btn" aria-label="إضافة للمفضلة" type="button">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                    </div>

                    <div class="event-info">
                        <h3 class="event-title"
                            data-ar="{{ $event->title_ar }}"
                            data-en="{{ $event->title_en ?: $event->title_ar }}">
                            {{ $event->title_ar }}
                        </h3>

                        <div class="event-meta">
                            <span>
                                <i class="fa-solid fa-location-dot"></i>
                                <span>
                                    <span data-ar="{{ $event->city->name_ar }}"
                                        data-en="{{ $event->city->name_en ?: $event->city->name_ar }}">{{ $event->city->name_ar }}</span>
                                    @if($event->city->country_ar)
                                    - <span data-ar="{{ $event->city->country_ar }}"
                                        data-en="{{ $event->city->country_en ?: $event->city->country_ar }}">{{ $event->city->country_ar }}</span>
                                    @endif
                                </span>
                            </span>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                <span>{{ $event->start_at->format('h:i A') }}</span>
                            </span>
                        </div>

                        <div class="event-bottom">
                            <span class="event-price">
                                @if($lowestTicket)
                                من {{ number_format((float) $lowestTicket->price, 2) }}
                                {{ $lowestTicket->currency }}
                                @else
                                التذاكر قريباً
                                @endif
                            </span>

                            <a href="{{ route('events.show', $event->id) }}" class="book-btn">
                                <span>احجز الآن</span>
                                <i class="fa-solid fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </article>
                @empty
                <div class="dynamic-empty">
                    <i class="fa-regular fa-calendar-xmark"></i>
                    <h3>لا توجد فعاليات مميزة حالياً</h3>
                    <p>سيتم عرض الفعاليات المميزة هنا قريباً.</p>
                </div>
                @endforelse
            </div>
        </section>

        <!-- REGULAR UPCOMING EVENTS -->
        <section class="section container" id="regular-events">
            <div class="section-heading">
                <h2 class="section-title">الفعاليات القادمة</h2>
                <a href="#regular-events" class="view-all">
                    <span>عرض الكل</span>
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>

            <div class="events-grid" id="regularEventsGrid">
                @forelse($regularEvents as $event)
                @php
                $lowestTicket = $event->ticketTypes->first();
                $eventImage = $event->thumbnail ?: $event->cover_image;
                $eventGenre = $event->genres->first();
                @endphp

                <article class="event-card"
                    data-id="{{ $event->slug }}"
                    data-name="{{ $event->title_ar }}"
                    data-name-ar="{{ $event->title_ar }}"
                    data-name-en="{{ $event->title_en ?: $event->title_ar }}"
                    data-category="{{ $eventGenre?->slug ?? 'all' }}"
                    data-city="{{ $event->city->name_ar }}"
                    data-date="{{ $event->start_at->format('Y-m-d') }}">

                    <div class="event-image">
                        @if($eventImage)
                        <img src="{{ asset('storage/' . $eventImage) }}"
                            alt="{{ $event->title_ar }}" loading="lazy">
                        @else
                        <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=700"
                            alt="{{ $event->title_ar }}" loading="lazy">
                        @endif

                        <div class="event-date">
                            <strong>{{ $event->start_at->format('d') }}</strong>
                            <span>{{ $event->start_at->translatedFormat('M') }}</span>
                        </div>

                        <button class="favorite-btn" aria-label="إضافة للمفضلة" type="button">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                    </div>

                    <div class="event-info">
                        <h3 class="event-title"
                            data-ar="{{ $event->title_ar }}"
                            data-en="{{ $event->title_en ?: $event->title_ar }}">
                            {{ $event->title_ar }}
                        </h3>

                        <div class="event-meta">
                            <span>
                                <i class="fa-solid fa-location-dot"></i>
                                <span>
                                    <span data-ar="{{ $event->city->name_ar }}"
                                        data-en="{{ $event->city->name_en ?: $event->city->name_ar }}">{{ $event->city->name_ar }}</span>
                                    @if($event->city->country_ar)
                                    - <span data-ar="{{ $event->city->country_ar }}"
                                        data-en="{{ $event->city->country_en ?: $event->city->country_ar }}">{{ $event->city->country_ar }}</span>
                                    @endif
                                </span>
                            </span>

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                <span>{{ $event->start_at->format('h:i A') }}</span>
                            </span>
                        </div>

                        <div class="event-bottom">
                            <span class="event-price">
                                @if($lowestTicket)
                                من {{ number_format((float) $lowestTicket->price, 2) }}
                                {{ $lowestTicket->currency }}
                                @else
                                التذاكر قريباً
                                @endif
                            </span>

                            <a href="{{ route('events.show', $event->id) }}" class="book-btn">
                                <span>احجز الآن</span>
                                <i class="fa-solid fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </article>
                @empty
                <div class="dynamic-empty">
                    <i class="fa-regular fa-calendar-xmark"></i>
                    <h3>لا توجد فعاليات قادمة حالياً</h3>
                    <p>ترقبوا قريباً أجمل الفعاليات والتجارب.</p>
                </div>
                @endforelse
            </div>
        </section>

        <p id="noResults" style="display:none;text-align:center;padding:35px;color:#777">
            لا توجد فعاليات مطابقة لبحثك حالياً.
        </p>

    </div>

    <!-- ARTISTS -->
    <section class="section container artists-section" id="artists">

        <div class="section-heading">
            <h2 class="section-title">اكتشف أبرز الفنانين</h2>
            <a href="#artists" class="view-all">
                <span>جميع الفنانين</span>
                <i class="fa-solid fa-arrow-left"></i>
            </a>
        </div>

        <div class="artists-grid">
            @forelse($artists as $artist)
            <article class="artist-card">
                <div class="artist-image">
                    <img
                        src="{{ $artist->image
                            ? asset('storage/' . $artist->image)
                            : ($artist->cover_image
                                ? asset('storage/' . $artist->cover_image)
                                : 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=300') }}"
                        alt="{{ $artist->name_ar }}"
                        loading="lazy">
                </div>

                <div class="artist-info">
                    <h3 data-ar="{{ $artist->name_ar }}"
                        data-en="{{ $artist->name_en ?: $artist->name_ar }}">{{ $artist->name_ar }}</h3>

                    @if($artist->country_ar)
                    <p data-ar="{{ $artist->country_ar }}"
                        data-en="{{ $artist->country_en ?: $artist->country_ar }}">{{ $artist->country_ar }}</p>
                    @endif
                </div>
            </article>
            @empty
            <div class="dynamic-empty">
                لا يوجد فنانون حالياً
            </div>
            @endforelse
        </div>

    </section>


    <!-- APP BANNER -->
    <section class="container" id="business">
        <div class="app-banner">
            <div class="app-banner-content">
                <h2>اكتشف عالم الفعاليات مع PLATINUM EXPERIENCE</h2>
                <p>تجربة حجز أسهل وأسرع أينما كنت</p>

                <div class="store-buttons">
                    <a href="#" class="store-btn">
                        <i class="fa-brands fa-apple"></i>
                        <span>Download on the<br><strong>App Store</strong></span>
                    </a>

                    <a href="#" class="store-btn">
                        <i class="fa-brands fa-google-play"></i>
                        <span>GET IT ON<br><strong>Google Play</strong></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CITIES -->
    <section class="section container" id="cities">

        <div class="section-heading">
            <h2 class="section-title">اكتشف الفعاليات حسب المدينة</h2>
            <a href="#cities" class="view-all">
                عرض الكل <i class="fa-solid fa-arrow-left"></i>
            </a>
        </div>

        <div class="cities-grid">

            @forelse($cities as $city)

            <a href="{{ route('cities.index', ['city' => $city->slug]) }}"
                class="city-card"
                style="text-decoration: none; color: inherit;">

                @if($city->image)
                <img src="{{ asset('storage/' . $city->image) }}"
                    alt="{{ $city->name_ar }}"
                    loading="lazy">
                @else
                <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=700"
                    alt="{{ $city->name_ar }}"
                    loading="lazy">
                @endif

                <div class="city-info">
                    <strong data-ar="{{ $city->name_ar }}"
                        data-en="{{ $city->name_en ?: $city->name_ar }}">
                        {{ $city->name_ar }}
                    </strong>

                    <small>
                        <span data-ar="{{ $city->country_ar }}"
                            data-en="{{ $city->country_en ?: $city->country_ar }}">
                            {{ $city->country_ar }}
                        </span>

                        @if($city->events_count > 0)
                        ·
                        <span data-ar="{{ $city->events_count }} فعالية"
                            data-en="{{ $city->events_count }} events">
                            {{ $city->events_count }} فعالية
                        </span>
                        @endif
                    </small>
                </div>

            </a>

            @empty

            <div class="dynamic-empty">
                لا توجد مدن مضافة حالياً.
            </div>

            @endforelse

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer" id="footer">
        <div class="container">

            <div class="footer-grid">

                <div>
                    <a href="{{ route('home') }}" class="logo">
                        @if(!empty($siteSettings?->site_logo))
                        <img src="{{ asset('storage/' . $siteSettings->site_logo) }}"
                            alt="{{ $siteSettings->site_name ?? 'PLATINUM EXPERIENCE' }}">
                        @else
                        <span class="hero-logo-fallback">PLATINUM EXPERIENCE</span>
                        @endif
                    </a>

                    <p class="footer-description">
                        وجهتك لاكتشاف أفضل الفعاليات والتجارب الترفيهية.
                        احجز تذكرتك واستمتع بلحظات لا تنسى.
                    </p>

                    <div class="socials">
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-youtube"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div>
                    <h4>روابط سريعة</h4>
                    <div class="footer-links">
                        <a href="{{ route('home') }}">الرئيسية</a>
                        <a href="#events">الفعاليات</a>
                        <a href="#artists">الفنانون</a>
                        <a href="#cities">المدن</a>
                        <a href="#categories">التصنيفات</a>
                    </div>
                </div>

                <div>
                    <h4>خدمة العملاء</h4>
                    <div class="footer-links">
                        <a href="#footer">تواصل معنا</a>
                        <a href="#footer">الأسئلة الشائعة</a>
                        <a href="#footer">شروط الاستخدام</a>
                        <a href="#footer">سياسة الخصوصية</a>
                    </div>
                </div>

                <div>
                    <h4>اشترك في نشرتنا البريدية</h4>
                    <p class="footer-description">
                        كن أول من يعرف عن الفعاليات والعروض الجديدة.
                    </p>

                    <form class="newsletter" id="newsletterForm">
                        <input type="email" placeholder="أدخل بريدك الإلكتروني" required>
                        <button type="submit">اشترك</button>
                    </form>
                </div>

            </div>

            <div class="copyright">
                جميع الحقوق محفوظة © PLATINUM EXPERIENCE {{ date('Y') }}
            </div>

        </div>
    </footer>

    <div class="toast" id="toast"></div>

    <button class="back-top" id="backTop" aria-label="العودة للأعلى">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <script src="{{ asset('front/assets/js/app.js') }}"></script>

    <script>
        // التصنيف المختار للفعاليات
        let selectedEventCategory = 'all';

        // فلترة الفعاليات حسب المدينة
        function filterCity(city) {
            const cityFilter = document.getElementById('cityFilter');

            if (cityFilter) {
                cityFilter.value = city;
            }

            applyEventFilters();

            document.getElementById('events')?.scrollIntoView({
                behavior: 'smooth'
            });
        }

        // البحث والفلترة على قسمي الفعاليات معاً
        function applyEventFilters() {
            const search = (document.getElementById('eventSearch')?.value || '').trim().toLowerCase();
            const city = document.getElementById('cityFilter')?.value || '';
            const date = document.getElementById('dateFilter')?.value || '';

            const cards = document.querySelectorAll('#featuredEventsGrid .event-card, #regularEventsGrid .event-card');
            let visible = 0;

            cards.forEach(card => {
                const name = (card.dataset.name || '').toLowerCase();
                const nameEn = (card.dataset.nameEn || '').toLowerCase();
                const cardCity = card.dataset.city || '';
                const cardDate = card.dataset.date || '';
                const cardCategory = card.dataset.category || 'all';

                const matchesSearch = !search || name.includes(search) || nameEn.includes(search);
                const matchesCity = !city || cardCity === city;
                const matchesDate = !date || cardDate === date;
                const matchesCategory = selectedEventCategory === 'all' || cardCategory === selectedEventCategory;

                const show = matchesSearch && matchesCity && matchesDate && matchesCategory;

                card.hidden = !show;

                if (show) {
                    visible++;
                }
            });

            const noResults = document.getElementById('noResults');
            if (noResults) {
                noResults.style.display = visible === 0 ? 'block' : 'none';
            }
        }

        // إتاحة الفلترة لملف app.js بعد تغيير اللغة.
        window.applyEventFilters = applyEventFilters;

        document.getElementById('searchButton')?.addEventListener('click', applyEventFilters);
        document.getElementById('eventSearch')?.addEventListener('input', applyEventFilters);
        document.getElementById('cityFilter')?.addEventListener('change', applyEventFilters);
        document.getElementById('dateFilter')?.addEventListener('change', applyEventFilters);

        // اختيار التصنيف مع الحفاظ على فلاتر البحث والمدينة والتاريخ
        document.querySelectorAll('.category[data-category]').forEach(category => {
            category.addEventListener('click', function() {
                document.querySelectorAll('.category').forEach(item => {
                    item.classList.remove('selected');
                });

                this.classList.add('selected');
                selectedEventCategory = this.dataset.category || 'all';

                applyEventFilters();
            });
        });

        // اقتراحات البحث
        document.querySelectorAll('[data-search]').forEach(button => {
            button.addEventListener('click', function() {
                const input = document.getElementById('eventSearch');

                if (input) {
                    const language = document.documentElement.lang === 'en' ? 'en' : 'ar';
                    input.value = language === 'en' ?
                        (this.dataset.searchEn || this.dataset.search) :
                        this.dataset.search;
                    applyEventFilters();
                }
            });
        });
    </script>

</body>

</html>