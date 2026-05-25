@extends('layouts.app')

@section('title', 'Heatflo Home Solutions — Solar, Heating & Electrical in Zimbabwe')
@section('meta_description', 'Zimbabwe\'s trusted supplier of solar panels, inverters, batteries, solar water heaters, and electrical services. Compare specs and request a quote today.')

@section('content')
{{-- Hero --}}
<section class="hero-mesh overflow-hidden border-b border-stone-200/80">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="animate-fade-up">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-4 py-1.5 text-xs font-semibold text-brand-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                    Solar · Heating · Electrical — Zimbabwe
                </span>
                <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-stone-900 sm:text-5xl lg:text-[3.25rem] lg:leading-[1.1]">
                    Power your home with
                    <span class="bg-gradient-to-r from-brand-600 to-amber-500 bg-clip-text text-transparent">trusted energy solutions</span>
                </h1>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-stone-600">
                    Shop quality solar, inverters, batteries, and water heaters. Compare key specs, request a tailored quote, and get professional installation with dependable after-sales support.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('catalog') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-stone-900 px-6 py-3.5 text-sm font-semibold text-white shadow-soft transition-all hover:bg-stone-800 hover:shadow-soft-lg">
                        Browse catalog
                    </a>
                    <a href="{{ route('contact') }}"
                       class="inline-flex items-center justify-center rounded-xl border-2 border-stone-900 bg-transparent px-6 py-3.5 text-sm font-semibold text-stone-900 transition-colors hover:bg-stone-900 hover:text-white">
                        Request a quote
                    </a>
                </div>
                <dl class="mt-10 grid grid-cols-3 gap-4 border-t border-stone-200 pt-8 sm:gap-8">
                    <div>
                        <dt class="text-2xl font-bold text-stone-900">500+</dt>
                        <dd class="mt-0.5 text-xs text-stone-500 sm:text-sm">Products listed</dd>
                    </div>
                    <div>
                        <dt class="text-2xl font-bold text-stone-900">24h</dt>
                        <dd class="mt-0.5 text-xs text-stone-500 sm:text-sm">Quote response</dd>
                    </div>
                    <div>
                        <dt class="text-2xl font-bold text-stone-900">100%</dt>
                        <dd class="mt-0.5 text-xs text-stone-500 sm:text-sm">Install support</dd>
                    </div>
                </dl>
            </div>

            <div class="relative animate-fade-up animate-fade-up-delay-2">
                <div class="absolute -inset-4 rounded-3xl bg-gradient-to-br from-brand-200/40 to-sky-200/30 blur-2xl"></div>
                <div class="relative grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="card-lift overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-soft">
                            <div class="aspect-[4/3] overflow-hidden bg-gradient-to-br from-amber-50 to-yellow-100 flex items-center justify-center">
                                <img src="{{ asset('storage/wp-images/solar_panel.jpeg') }}" alt="Solar panels" class="w-full h-full object-cover">
                            </div>
                            <div class="p-6">
                                <h3 class="font-semibold text-stone-900">Solar panels</h3>
                                <p class="mt-1 text-sm text-stone-600">High-efficiency modules for homes & businesses.</p>
                            </div>
                        </div>
                        <div class="card-lift overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-soft">
                            <div class="aspect-[4/3] overflow-hidden bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center">
                                <img src="{{ asset('storage/wp-images/BYD_battery.jpeg') }}" alt="Batteries" class="w-full h-full object-cover">
                            </div>
                            <div class="p-6">
                                <h3 class="font-semibold text-stone-900">Backup power</h3>
                                <p class="mt-1 text-sm text-stone-600">Inverters & batteries sized for your load.</p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-4 pt-8">
                        <div class="card-lift overflow-hidden rounded-2xl border border-stone-200 bg-gradient-to-br from-stone-900 to-stone-800 shadow-soft-lg">
                            <div class="aspect-[4/3] overflow-hidden bg-black/40 flex items-center justify-center relative">
                                <img src="{{ asset('storage/wp-images/Deye_inverter.jpg') }}" alt="Electrical services" class="w-full h-full object-cover opacity-60">
                            </div>
                            <div class="p-6 text-white relative z-10">
                                <h3 class="font-semibold">Electrical repairs</h3>
                                <p class="mt-1 text-sm text-stone-300">Fault finding, call-outs & safety-first work.</p>
                                <a href="{{ route('electrical-services') }}" class="mt-4 inline-flex text-sm font-semibold text-brand-300 hover:text-brand-200">Learn more →</a>
                            </div>
                        </div>
                        <div class="card-lift overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-soft">
                            <div class="aspect-[4/3] overflow-hidden bg-gradient-to-br from-orange-50 to-red-100 flex items-center justify-center">
                                <img src="{{ asset('storage/wp-images/Settler-C600-Ranch-_1-1.jpg') }}" alt="Solar water heaters" class="w-full h-full object-cover">
                            </div>
                            <div class="p-6">
                                <h3 class="font-semibold text-stone-900">Solar water heaters</h3>
                                <p class="mt-1 text-sm text-stone-600">Pressurised & high-capacity options.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Services strip --}}
<section class="bg-stone-900 py-4">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-8 gap-y-2 px-4 text-center text-sm text-stone-400 sm:px-6 lg:px-8">
        <span class="flex items-center gap-2"><span class="text-brand-400">✓</span> Supply & installation</span>
        <span class="hidden text-stone-700 sm:inline">|</span>
        <span class="flex items-center gap-2"><span class="text-brand-400">✓</span> Spec comparison tools</span>
        <span class="hidden text-stone-700 sm:inline">|</span>
        <span class="flex items-center gap-2"><span class="text-brand-400">✓</span> After-sales support</span>
        <span class="hidden text-stone-700 sm:inline">|</span>
        <span class="flex items-center gap-2"><span class="text-brand-400">✓</span> Electrical call-outs</span>
    </div>
</section>

{{-- Electrical highlight --}}
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
    <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-soft-lg">
        <div class="grid lg:grid-cols-2">
            <div class="bg-gradient-to-br from-stone-900 to-stone-800 p-8 text-white sm:p-10 lg:p-12">
                <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-brand-300">Electrical services</span>
                <h2 class="mt-4 text-2xl font-bold sm:text-3xl">Power issues? We fix it.</h2>
                <p class="mt-3 text-stone-300 leading-relaxed">
                    From tripping breakers and wiring faults to urgent call-outs — professional diagnosis, repairs, and safety-first workmanship across Zimbabwe.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('electrical-services') }}" class="rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-stone-900 hover:bg-stone-100">View services</a>
                    <a href="{{ route('contact') }}" class="rounded-xl border border-white/30 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/10">Request call-back</a>
                </div>
            </div>
            <div class="grid sm:grid-cols-2">
                @foreach([
                    ['Fault finding', 'Tracing intermittent trips, shorts and overloads.'],
                    ['Repairs & replacements', 'Switchgear, sockets, wiring, breakers and fittings.'],
                    ['Emergency call-outs', 'Urgent electrical issues when you need help fast.'],
                    ['Safety inspections', 'Comprehensive electrical safety checks.'],
                ] as [$title, $desc])
                <div class="border-b border-stone-100 p-6 last:border-b-0 sm:border-b-0 sm:border-r sm:last:border-r-0 even:sm:border-r-0 even:sm:border-b">
                    <h3 class="font-semibold text-stone-900">{{ $title }}</h3>
                    <p class="mt-1 text-sm text-stone-600">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- How it works --}}
<section class="border-t border-stone-200 bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-bold tracking-tight text-stone-900">How it works</h2>
            <p class="mx-auto mt-3 max-w-2xl text-stone-600">A simple flow designed for speed and clarity — from browsing to installation.</p>
        </div>
        <div class="mt-12 grid gap-8 md:grid-cols-3">
            @foreach([
                ['1', 'Browse & compare', 'Use categories and structured specs to shortlist the right products for your needs.'],
                ['2', 'Request a quote', 'Share your location, load requirements, and budget — we respond within 24 hours.'],
                ['3', 'Supply & install', 'Delivery, professional installation, and ongoing after-sales support.'],
            ] as [$step, $title, $desc])
            <div class="relative rounded-2xl border border-stone-200 bg-stone-50 p-8 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-brand-500 text-lg font-bold text-white">{{ $step }}</span>
                <h3 class="mt-5 text-lg font-semibold text-stone-900">{{ $title }}</h3>
                <p class="mt-2 text-sm text-stone-600 leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Popular solutions --}}
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
    <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h2 class="text-3xl font-bold tracking-tight text-stone-900">Popular solutions</h2>
            <p class="mt-2 text-stone-600">Quick entry points for common customer goals.</p>
        </div>
        <a href="{{ route('catalog') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">View all categories →</a>
    </div>
    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        @foreach([
            ['Home backup power', 'Inverter + battery sizing guidance.', 'inverters', '⚡'],
            ['Solar system build', 'Panels and key system components.', 'solar-panels', '☀️'],
            ['Hot water upgrades', 'Pressurised and high-capacity heaters.', 'solar-water-heaters', '🌡️'],
        ] as [$title, $desc, $slug, $emoji])
        <a href="{{ route('category', $slug) }}" class="card-lift group flex items-start gap-4 rounded-2xl border border-stone-200 bg-white p-6 shadow-soft">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-2xl">{{ $emoji }}</span>
            <div>
                <h3 class="font-semibold text-stone-900 group-hover:text-brand-700">{{ $title }}</h3>
                <p class="mt-1 text-sm text-stone-600">{{ $desc }}</p>
                <span class="mt-3 inline-block text-sm font-semibold text-brand-700">Explore →</span>
            </div>
        </a>
        @endforeach
    </div>
</section>

{{-- CTA --}}
<section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8 lg:pb-24">
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-500 via-brand-600 to-amber-600 px-8 py-12 text-center shadow-soft-lg sm:px-12 sm:py-16">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.08\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
        <div class="relative">
            <h2 class="text-2xl font-bold text-white sm:text-3xl">Need help choosing the right system?</h2>
            <p class="mx-auto mt-3 max-w-xl text-brand-100">Tell us your budget, location, and what you want to power or heat — we'll recommend the best fit.</p>
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3.5 text-sm font-semibold text-brand-800 shadow-sm hover:bg-brand-50">
                    Get a free quote
                </a>
                <a href="https://wa.me/263786685902?text=Hi%20Heatflo,%20I%20need%20help%20choosing%20a%20system." target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center rounded-xl border-2 border-white/40 px-6 py-3.5 text-sm font-semibold text-white hover:bg-white/10">
                    Chat on WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
