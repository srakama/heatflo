<!DOCTYPE html>
<html lang="en" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Account — Heatflo Home Solutions')</title>
    <meta name="description" content="@yield('meta_description', 'Sign in or create your Heatflo account to manage quotes, orders, and project details.')">
    <meta name="robots" content="noindex, nofollow">

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">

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
                            50: '#fffbeb', 100: '#fef3c7', 200: '#fde68a', 300: '#fcd34d',
                            400: '#fbbf24', 500: '#f59e0b', 600: '#d97706', 700: '#b45309',
                            800: '#92400e', 900: '#78350f',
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
<body class="min-h-full bg-stone-50 text-stone-900 antialiased font-sans">
    <div class="auth-split min-h-screen lg:grid lg:grid-cols-2">
        {{-- Brand panel --}}
        <aside class="auth-brand-panel relative hidden overflow-hidden lg:flex lg:flex-col">
            <div class="absolute inset-0 auth-brand-gradient"></div>
            <div class="absolute inset-0 opacity-30" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.08\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

            <div class="relative flex flex-1 flex-col justify-between p-10 xl:p-14">
                <div>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <img src="{{ asset('heatflo-logo.png') }}" alt="Heatflo" class="h-11 w-auto brightness-0 invert">
                    </a>
                </div>

                <div class="max-w-md">
                    @yield('brand_content')
                </div>

                <p class="text-xs text-white/50">
                    &copy; {{ date('Y') }} Heatflo Home Solutions. Secure customer portal.
                </p>
            </div>
        </aside>

        {{-- Form panel --}}
        <div class="flex min-h-screen flex-col">
            <header class="flex items-center justify-between border-b border-stone-200/80 bg-white/80 px-4 py-4 backdrop-blur-md sm:px-8 lg:border-0 lg:bg-transparent">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 lg:hidden">
                    <img src="{{ asset('heatflo-logo.png') }}" alt="Heatflo" class="h-9 w-auto">
                </a>
                <a href="{{ route('home') }}" class="hidden text-sm font-medium text-stone-600 transition-colors hover:text-brand-700 lg:inline-flex lg:items-center lg:gap-1.5">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to store
                </a>
                @yield('header_action')
            </header>

            <main class="flex flex-1 flex-col justify-center px-4 py-10 sm:px-8 lg:px-14 xl:px-20">
                <div class="mx-auto w-full max-w-md">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('scripts')
</body>
</html>
