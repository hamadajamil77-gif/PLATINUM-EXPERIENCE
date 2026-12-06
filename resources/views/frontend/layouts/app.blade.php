<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title>
        @yield('title', $siteSettings?->site_name ?: 'PLATINUM EXPERIENCE')
    </title>

    @if(!empty($siteSettings?->site_logo))
    <link rel="icon" href="{{ asset('storage/' . $siteSettings->site_logo) }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('front/assets/css/style.css') }}">

    @yield('styles')
</head>

<body>

    @include('frontend.include.header')

    <main>
        @yield('content')
    </main>

    @include('frontend.include.footer')

    <script src="{{ asset('front/assets/js/app.js') }}"></script>

    @yield('scripts')

</body>

</html>