<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'لوحة التحكم') | PLATINUM EXPERIENCE</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --bg: #090711;
            --sidebar: #100d1b;
            --card: #151122;
            --border: rgba(255, 255, 255, .07);
            --purple: #a879ff;
            --purple-light: #c5a4ff;
            --text: #f8f5ff;
            --muted: #9992aa;
            --sidebar-width: 265px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        select {
            font-family: inherit;
        }

        .sidebar {
            position: fixed;
            right: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar);
            border-left: 1px solid var(--border);
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            transition: .3s;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 28px;
            border-bottom: 1px solid var(--border);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: linear-gradient(135deg, #c5a4ff, #7541c7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #160d25;
            font-size: 20px;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 900;
            letter-spacing: .5px;
        }

        .brand-name span {
            display: block;
            color: var(--purple-light);
            font-size: 10px;
            letter-spacing: 2px;
        }

        .nav-label {
            color: #716a80;
            font-size: 11px;
            font-weight: 700;
            padding: 25px 13px 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 11px;
            color: #aaa3b8;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
            transition: .2s;
        }

        .nav-link i {
            width: 19px;
            text-align: center;
            font-size: 15px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(168, 121, 255, .08), rgba(168, 121, 255, .19));
        }

        .nav-link.active {
            border-right: 3px solid var(--purple);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 8px;
        }

        .avatar {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            background: linear-gradient(135deg, #8e5be8, #44217b);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .profile-info strong {
            display: block;
            font-size: 12px;
        }

        .profile-info small {
            color: var(--muted);
            font-size: 10px;
        }

        .main {
            margin-right: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            height: 78px;
            padding: 0 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(16, 13, 27, .8);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 500;
            backdrop-filter: blur(15px);
        }

        .topbar-right,
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .page-heading {
            font-size: 17px;
            font-weight: 800;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 11px;
        }

        .icon-button {
            width: 39px;
            height: 39px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: var(--card);
            color: #c9c1d8;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .icon-button:hover {
            color: var(--purple-light);
            border-color: var(--purple);
        }

        .content {
            padding: 32px 35px;
        }

        .mobile-toggle {
            display: none;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .65);
            z-index: 900;
        }

        @media(max-width:900px) {
            .sidebar {
                transform: translateX(100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main {
                margin-right: 0;
            }

            .mobile-toggle {
                display: flex;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 22px 16px;
            }
        }

        @yield('styles');
    </style>
</head>

<body>

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-gem"></i>
            </div>
            <div class="brand-name">
                PLATINUM EXPERIENCE
                <span>ADMINISTRATION</span>
            </div>
        </div>

        {{-- الرئيسية --}}
        <div class="nav-label">الرئيسية</div>

        <a href="{{ route('admin.dashboard') }}"
            class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie"></i>
            لوحة التحكم
        </a>

        {{-- إدارة المحتوى --}}
        <div class="nav-label">إدارة المحتوى</div>

        <a href="{{ route('admin.events.index') }}"
            class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-days"></i>
            الفعاليات
        </a>

        <a href="{{ route('admin.cities.index') }}"
            class="nav-link {{ request()->routeIs('admin.cities.*') ? 'active' : '' }}">
            <i class="fa-solid fa-city"></i>
            المدن
        </a>

        <a href="{{ route('admin.venues.index') }}"
            class="nav-link {{ request()->routeIs('admin.venues.*') ? 'active' : '' }}">
            <i class="fa-solid fa-building"></i>
            المسارح والقاعات
        </a>

        <a href="{{ route('admin.artists.index') }}"
            class="nav-link {{ request()->routeIs('admin.artists.*') ? 'active' : '' }}">
            <i class="fa-solid fa-microphone"></i>
            الفنانون
        </a>

        <a href="{{ route('admin.genres.index') }}"
            class="nav-link {{ request()->routeIs('admin.genres.*') ? 'active' : '' }}">
            <i class="fa-solid fa-music"></i>
            الأنواع الموسيقية
        </a>

        {{-- إدارة الحجوزات --}}
        <div class="nav-label">إدارة الحجوزات</div>

        <a href="{{ route('admin.ticket-types.index') }}"
            class="nav-link {{ request()->routeIs('admin.ticket-types.*') ? 'active' : '' }}">
            <i class="fa-solid fa-ticket"></i>
            أنواع التذاكر
        </a>

        <a href="{{ route('admin.bookings.index') }}"
            class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-check"></i>
            الحجوزات
        </a>

        {{-- إدارة العمليات --}}
        <div class="nav-label">إدارة العمليات</div>

        <a href="{{ route('admin.tickets.index') }}"
            class="nav-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
            <i class="fa-solid fa-ticket"></i>
            التذاكر الصادرة
        </a>

        <a href="{{ route('admin.payments.index') }}"
            class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            <i class="fa-solid fa-credit-card"></i>
            المدفوعات
        </a>

        <div class="nav-link" style="opacity:.55;cursor:not-allowed">
            <i class="fa-solid fa-qrcode"></i>
            فحص التذاكر
            <small style="margin-right:auto;font-size:10px">قريباً</small>
        </div>

        {{-- النظام --}}
        <div class="nav-label">النظام</div>
        <a href="{{ route('admin.users.index') }}"
            class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i>
            المستخدمين
        </a>

        <a href="{{ route('admin.roles.index') }}"
            class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
            <i class="fa-solid fa-shield-halved"></i>
            الأدوار والصلاحيات
        </a>

        <a href="{{ route('admin.settings.index') }}"
            class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="fa-solid fa-gear"></i>
            إعدادات الموقع
        </a>

        {{-- حساب المدير --}}
        <div class="sidebar-bottom">

            <div class="admin-profile">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                    <small>مدير النظام</small>
                </div>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="nav-link"
                    style="width:100%;border:0;background:transparent;cursor:pointer;text-align:right;">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    تسجيل الخروج
                </button>
            </form>

        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <main class="main">

        <header class="topbar">

            <div class="topbar-right">

                <button class="icon-button mobile-toggle" onclick="toggleSidebar()">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <div class="page-heading">@yield('page-title', 'لوحة التحكم')</div>
                    <div class="page-subtitle">
                        مرحباً بك في نظام إدارة PLATINUM EXPERIENCE
                    </div>
                </div>

            </div>

            <div class="topbar-left">

                <button class="icon-button" title="الإشعارات">
                    <i class="fa-regular fa-bell"></i>
                </button>

                <button class="icon-button" title="الملف الشخصي">
                    <i class="fa-regular fa-user"></i>
                </button>

            </div>

        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>

    @yield('scripts')

</body>

</html>