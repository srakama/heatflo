<!DOCTYPE html>
<html lang="en" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Heatflo Home Solutions — Solar, Heating & Electrical in Zimbabwe')</title>
    <meta name="description" content="@yield('meta_description', 'Zimbabwe\'s trusted supplier of solar panels, inverters, batteries, solar water heaters, and electrical services. Compare specs and request a quote today.')">

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Heatflo Home Solutions')">
    <meta property="og:description" content="@yield('meta_description', 'Solar, heating & electrical solutions in Zimbabwe')">
    <meta property="og:url" content="{{ url()->current() }}">

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>☀️</text></svg>">

    <!-- DNS prefetch and preconnect for faster resource loading -->
    <link rel="dns-prefetch" href="https://fonts.bunny.net">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    </noscript>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            200: '#fde68a',
                            300: '#fcd34d',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                            800: '#92400e',
                            900: '#78350f',
                        },
                    },
                    boxShadow: {
                        'soft': '0 4px 24px -4px rgba(0, 0, 0, 0.08)',
                        'soft-lg': '0 12px 40px -8px rgba(0, 0, 0, 0.12)',
                    },
                },
            },
        };
    </script>

    <link rel="stylesheet" href="{{ asset('css/site.css') }}">

    @stack('styles')
</head>
<body class="min-h-full flex flex-col bg-stone-50 text-stone-900 antialiased font-sans">
    @include('layouts.partials.header')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('layouts.partials.floating-whatsapp')
    @include('layouts.partials.footer')

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('scripts')
</body>
</html>
