@extends('layouts.app')

@section('title', 'Fireplaces & Heating — Heatflo Home Solutions')
@section('meta_description', 'Premium fireplaces, heating solutions, and flue systems for Zimbabwe homes. Wood-burning, gas, and electric fireplaces with professional installation.')

@section('content')
<section class="hero-mesh border-b border-stone-200/80">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav class="text-sm text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
            <span class="mx-2">/</span>
            <span class="text-stone-900 font-medium">Fireplaces & Heating</span>
        </nav>
        <div class="mt-4 max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-orange-600 px-4 py-1.5 text-xs font-bold uppercase tracking-wide text-white">Premium Heating Solutions</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-stone-900 sm:text-5xl">Fireplaces & Heating Systems</h1>
            <p class="mt-4 text-lg text-stone-600 leading-relaxed">
                Transform your home with our premium fireplace collection. From traditional wood-burning fireplaces to modern gas and electric models, we provide complete heating solutions with professional installation across Zimbabwe.
            </p>
            <div class="mt-6 flex flex-wrap gap-4 text-sm">
                <span class="inline-flex items-center gap-1.5 text-stone-600">
                    <svg class="h-5 w-5 text-orange-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    Multiple Fuel Types
                </span>
                <span class="inline-flex items-center gap-1.5 text-stone-600">
                    <svg class="h-5 w-5 text-orange-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    Expert Installation
                </span>
                <span class="inline-flex items-center gap-1.5 text-stone-600">
                    <svg class="h-5 w-5 text-orange-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    5-Year Warranty
                </span>
            </div>
        </div>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
    <!-- Fireplace Types -->
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-stone-900 mb-4 text-center">Choose Your Perfect Fireplace</h2>
        <p class="text-center text-stone-600 mb-12 max-w-2xl mx-auto">We offer a comprehensive range of fireplaces to suit every home, budget, and heating requirement.</p>
        
        <div class="grid gap-8 md:grid-cols-3">
            @foreach([
                [
                    'icon' => '🪵',
                    'type' => 'Wood-Burning Fireplaces',
                    'desc' => 'Traditional warmth and ambiance with real flames. Perfect for rural areas and those who love the authentic fireplace experience.',
                    'features' => [
                        'Cast iron & steel construction',
                        'High heat efficiency (70-80%)',
                        'Long burn times (6-8 hours)',
                        'Eco-friendly fuel source',
                        'Traditional aesthetic appeal',
                    ],
                    'best_for' => 'Rural homes, large spaces, traditional aesthetics',
                    'price_range' => 'Contact for Pricing',
                ],
                [
                    'icon' => '🔥',
                    'type' => 'Gas Fireplaces',
                    'desc' => 'Convenient, clean-burning fireplaces with instant heat. No wood storage needed—just turn on and enjoy.',
                    'features' => [
                        'Instant heat with remote control',
                        'Clean burning (no ash)',
                        'Thermostat controlled',
                        'Realistic flame effects',
                        'Low maintenance',
                    ],
                    'best_for' => 'Urban homes, convenience seekers, modern interiors',
                    'price_range' => 'Contact for Pricing',
                ],
                [
                    'icon' => '⚡',
                    'type' => 'Electric Fireplaces',
                    'desc' => 'Easy installation, zero emissions, and portable options. Perfect for apartments and supplemental heating.',
                    'features' => [
                        'Plug-and-play installation',
                        'No ventilation required',
                        '100% energy efficient',
                        'Portable options available',
                        'LED flame effects',
                    ],
                    'best_for' => 'Apartments, rentals, supplemental heating',
                    'price_range' => 'Contact for Pricing',
                ],
            ] as $fireplace)
            <div class="group rounded-2xl border border-stone-200 bg-white overflow-hidden shadow-soft hover:shadow-soft-lg transition-all hover:-translate-y-1">
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-8 text-center">
                    <span class="text-6xl block mb-2">{{ $fireplace['icon'] }}</span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-stone-900 mb-3">{{ $fireplace['type'] }}</h3>
                    <p class="text-sm text-stone-600 leading-relaxed mb-4">{{ $fireplace['desc'] }}</p>
                    
                    <ul class="space-y-2 mb-6">
                        @foreach($fireplace['features'] as $feature)
                            <li class="flex items-start gap-2 text-sm text-stone-600">
                                <svg class="h-5 w-5 text-orange-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                    
                    <div class="border-t border-stone-200 pt-4 mb-4">
                        <p class="text-xs text-stone-500 mb-1">Best for:</p>
                        <p class="text-sm font-medium text-stone-900">{{ $fireplace['best_for'] }}</p>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-stone-500 mb-1">Starting from:</p>
                            <p class="text-xl font-bold text-orange-700">{{ $fireplace['price_range'] }}</p>
                        </div>
                        <a href="{{ route('contact') }}?service={{ urlencode(strtolower(str_replace(' ', '-', $fireplace['type']))) }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-stone-900 px-4 py-2 text-sm font-semibold text-white hover:bg-stone-800 transition-colors">
                            Learn More →
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Featured Products -->
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-stone-900 mb-4 text-center">Popular Fireplace Models</h2>
        <p class="text-center text-stone-600 mb-8">Browse our best-selling fireplace installations</p>
        
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                [
                    'name' => 'Classic Cast Iron Wood Stove',
                    'type' => 'Wood-Burning',
                    'image' => 'Charnwood-island-II.jpg',
                    'specs' => ['8kW heat output', '200m² coverage', 'Cast iron body', 'Secondary combustion'],
                    'features' => ['Airwash glass', 'Ash pan', 'Log guard included'],
                    'price' => 'Contact for Pricing',
                ],
                [
                    'name' => 'Modern Gas Insert Fireplace',
                    'type' => 'Gas',
                    'image' => 'Fireplaces-3-Nova-4-Glass.jpg',
                    'specs' => ['6kW heat output', 'Remote control', 'Thermostat', 'Ceramic logs'],
                    'features' => ['Zero clearance', 'Direct vent', 'Battery backup'],
                    'price' => 'Contact for Pricing',
                ],
                [
                    'name' => 'Wall-Mounted Electric Fireplace',
                    'type' => 'Electric',
                    'image' => 'fireplace-with-built-ins-on-each-side-18-683x1024-1.jpg',
                    'specs' => ['2kW heat output', '50m² coverage', 'LED flames', 'Timer function'],
                    'features' => ['Wall mount kit', 'Remote control', 'Overheat protection'],
                    'price' => 'Contact for Pricing',
                ],
                [
                    'name' => 'Freestanding Pellet Stove',
                    'type' => 'Pellet',
                    'image' => 'fireplace-with-built-ins-on-each-side-21-683x1024-1.jpg',
                    'specs' => ['9kW heat output', '250m² coverage', 'Auto-feed system', 'Digital display'],
                    'features' => ['Programmable timer', 'Hopper capacity 15kg', 'Eco-friendly'],
                    'price' => 'Contact for Pricing',
                ],
                [
                    'name' => 'Traditional Open Hearth',
                    'type' => 'Wood-Burning',
                    'image' => 'Charnwood-island-II.jpg',
                    'specs' => ['Open flame design', 'Custom sizing', 'Stone/marble surround', 'Chimney required'],
                    'features' => ['Hand-crafted', 'Traditional aesthetic', 'Heat circulation system'],
                    'price' => 'Contact for Pricing',
                ],
                [
                    'name' => 'Corner Gas Fireplace',
                    'type' => 'Gas',
                    'image' => 'Fireplaces-3-Nova-4-Glass.jpg',
                    'specs' => ['7kW heat output', 'Corner installation', 'See-through option', 'Multi-sided viewing'],
                    'features' => ['Space-saving design', 'Modern aesthetics', 'Heat zone control'],
                    'price' => 'Contact for Pricing',
                ],
            ] as $product)
            <div class="group rounded-2xl border border-stone-200 bg-white overflow-hidden shadow-soft hover:shadow-soft-lg transition-all">
                <div class="aspect-[4/3] bg-gradient-to-br from-orange-50 to-orange-100 flex items-center justify-center overflow-hidden relative">
                    <img src="{{ asset('storage/products/wp-images/' . $product['image']) }}" 
                         alt="{{ $product['name'] }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wide text-orange-600 bg-orange-50 px-2 py-1 rounded">{{ $product['type'] }}</span>
                        <span class="text-lg font-bold text-stone-900">{{ $product['price'] }}</span>
                    </div>
                    <h3 class="text-base font-semibold text-stone-900 mb-3">{{ $product['name'] }}</h3>
                    
                    <div class="mb-3">
                        <p class="text-xs font-medium text-stone-500 mb-2">Specifications:</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product['specs'] as $spec)
                                <span class="text-xs bg-stone-100 px-2 py-1 rounded text-stone-600">{{ $spec }}</span>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <p class="text-xs font-medium text-stone-500 mb-2">Features:</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product['features'] as $feature)
                                <span class="text-xs bg-emerald-50 px-2 py-1 rounded text-emerald-700">{{ $feature }}</span>
                            @endforeach
                        </div>
                    </div>
                    
                    <a href="{{ route('contact') }}?service={{ urlencode('fireplace-' . strtolower(str_replace(' ', '-', $product['type']))) }}&product={{ urlencode($product['name']) }}"
                       class="block w-full text-center rounded-xl bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-stone-800 transition-colors">
                        Get Quote
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Flue Systems Section -->
    <div class="mb-16 rounded-3xl bg-gradient-to-br from-stone-900 to-stone-800 p-8 sm:p-12 lg:p-16">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-white mb-6">Professional Flue & Chimney Systems</h2>
                <p class="text-stone-300 mb-6 leading-relaxed">
                    Proper ventilation is critical for safe fireplace operation. We supply and install complete flue systems designed for optimal performance and safety compliance.
                </p>
                <div class="space-y-4">
                    @foreach([
                        ['title' => 'Double-Wall Insulated Flues', 'desc' => 'High-temperature resistant, reduces condensation and improves draft efficiency.'],
                        ['title' => 'Flexible Flue Liners', 'desc' => 'Perfect for retrofitting existing chimneys with modern fireplace installations.'],
                        ['title' => 'Chimney Cowls & Caps', 'desc' => 'Prevent rain, birds, and debris from entering while improving draft performance.'],
                        ['title' => 'Heat Shields & Guards', 'desc' => 'Essential safety components to protect walls and maintain clearance requirements.'],
                    ] as $item)
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-orange-600 flex items-center justify-center">
                            <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-white">{{ $item['title'] }}</h3>
                            <p class="text-sm text-stone-400 mt-1">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                <h3 class="text-xl font-bold text-white mb-6">Flue Installation Checklist</h3>
                <ul class="space-y-3 text-stone-200">
                    <li class="flex items-start gap-3">
                        <span class="text-orange-400 text-xl">✓</span>
                        <span>Site assessment for optimal flue routing</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-orange-400 text-xl">✓</span>
                        <span>Compliance with SANS 10400 building regulations</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-orange-400 text-xl">✓</span>
                        <span>Proper clearance from combustible materials</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-orange-400 text-xl">✓</span>
                        <span>Weatherproof roof penetration flashing</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-orange-400 text-xl">✓</span>
                        <span>Spark arrestor installation</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-orange-400 text-xl">✓</span>
                        <span>Final safety inspection & certification</span>
                    </li>
                </ul>
                <div class="mt-6 pt-6 border-t border-white/20">
                    <p class="text-sm text-stone-300 mb-3">Need a flue assessment?</p>
                    <a href="{{ route('contact') }}?service=flue-installation"
                       class="inline-flex items-center gap-2 rounded-xl bg-orange-600 px-6 py-3 text-sm font-semibold text-white hover:bg-orange-700 transition-colors">
                        Request Assessment
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Installation Process -->
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-stone-900 mb-4 text-center">Our Installation Process</h2>
        <p class="text-center text-stone-600 mb-12">Professional fireplace installation in 5 simple steps</p>
        
        <div class="grid gap-6 md:grid-cols-5">
            @foreach([
                ['step' => '01', 'title' => 'Consultation', 'desc' => 'Free site visit to assess your space and discuss heating requirements'],
                ['step' => '02', 'title' => 'Selection', 'desc' => 'Choose the perfect fireplace model and flue system for your home'],
                ['step' => '03', 'title' => 'Quotation', 'desc' => 'Detailed quote including installation, materials, and timeline'],
                ['step' => '04', 'title' => 'Installation', 'desc' => 'Professional installation by certified technicians (1-2 days)'],
                ['step' => '05', 'title' => 'Handover', 'desc' => 'Safety briefing, operation guide, and warranty documentation'],
            ] as $process)
            <div class="relative">
                <div class="rounded-2xl border border-stone-200 bg-white p-6 text-center h-full">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-orange-100 text-orange-700 font-bold text-lg mb-4">
                        {{ $process['step'] }}
                    </div>
                    <h3 class="font-bold text-stone-900 mb-2">{{ $process['title'] }}</h3>
                    <p class="text-sm text-stone-600">{{ $process['desc'] }}</p>
                </div>
                @if(!$loop->last)
                    <div class="hidden md:block absolute top-1/2 -right-3 w-6 h-0.5 bg-stone-300"></div>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="mb-16">
        <div class="rounded-3xl bg-gradient-to-br from-orange-600 to-orange-700 p-8 sm:p-12 lg:p-16">
            <h2 class="text-3xl font-bold text-white mb-8 text-center">Why Choose Heatflo for Your Fireplace?</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['icon' => '🏆', 'title' => 'Expert Installation', 'desc' => 'Certified technicians with 10+ years experience'],
                    ['icon' => '🛡️', 'title' => '5-Year Warranty', 'desc' => 'Comprehensive warranty on all installations'],
                    ['icon' => '📋', 'title' => 'Compliance Certified', 'desc' => 'All work meets SANS building regulations'],
                    ['icon' => '🔧', 'title' => 'Full Service', 'desc' => 'Supply, install, and ongoing maintenance'],
                ] as $reason)
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 text-center">
                    <span class="text-4xl block mb-3">{{ $reason['icon'] }}</span>
                    <h3 class="font-bold text-white mb-2">{{ $reason['title'] }}</h3>
                    <p class="text-sm text-orange-100">{{ $reason['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Maintenance & Care -->
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-stone-900 mb-8 text-center">Fireplace Maintenance Services</h2>
        <div class="grid gap-6 md:grid-cols-3">
            @foreach([
                [
                    'title' => 'Annual Chimney Sweeping',
                    'desc' => 'Professional cleaning to remove soot, creosote, and debris. Essential for safety and efficiency.',
                    'price' => 'Contact for Pricing',
                    'frequency' => 'Recommended annually',
                ],
                [
                    'title' => 'Fireplace Servicing',
                    'desc' => 'Complete inspection, cleaning, and tune-up of all components including gaskets, glass, and controls.',
                    'price' => 'Contact for Pricing',
                    'frequency' => 'Before winter season',
                ],
                [
                    'title' => 'Flue Inspection & Repair',
                    'desc' => 'Camera inspection of flue systems, crack detection, and repair of damaged liners or components.',
                    'price' => 'Contact for Pricing',
                    'frequency' => 'Every 2-3 years',
                ],
            ] as $service)
            <div class="rounded-2xl border border-stone-200 bg-white p-8 shadow-soft hover:shadow-soft-lg transition-all">
                <h3 class="text-lg font-bold text-stone-900 mb-3">{{ $service['title'] }}</h3>
                <p class="text-sm text-stone-600 mb-4 leading-relaxed">{{ $service['desc'] }}</p>
                <div class="border-t border-stone-200 pt-4 mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-stone-500">Starting from:</span>
                        <span class="text-2xl font-bold text-orange-700">{{ $service['price'] }}</span>
                    </div>
                    <p class="text-xs text-stone-500">{{ $service['frequency'] }}</p>
                </div>
                <a href="{{ route('contact') }}?service={{ urlencode(strtolower(str_replace(' ', '-', $service['title']))) }}"
                   class="block w-full text-center rounded-xl bg-stone-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-stone-800 transition-colors">
                    Book Service
                </a>
            </div>
            @endforeach
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-stone-900 mb-8 text-center">Frequently Asked Questions</h2>
        <div class="max-w-3xl mx-auto space-y-4" x-data="{ open: null }">
            @foreach([
                ['q' => 'Which type of fireplace is best for my home?', 'a' => 'The best fireplace depends on your space, fuel availability, and heating needs. Wood-burning fireplaces offer traditional ambiance and work well in rural areas. Gas fireplaces provide convenience and instant heat. Electric fireplaces are ideal for apartments and supplemental heating. We offer free consultations to help you choose.'],
                ['q' => 'How long does fireplace installation take?', 'a' => 'Standard installations typically take 1-2 days. This includes fireplace placement, flue installation, and safety testing. Complex installations with custom chimney work may take 3-5 days. We provide a detailed timeline during the quotation phase.'],
                ['q' => 'Do I need planning permission for a fireplace?', 'a' => 'In most cases, indoor fireplace installations don\'t require planning permission if they meet SANS building regulations. However, outdoor fireplaces or significant structural changes may require approval. We handle all compliance documentation for you.'],
                ['q' => 'How often should I clean my chimney?', 'a' => 'We recommend annual chimney sweeping for wood-burning fireplaces, ideally before the winter heating season. Gas and electric fireplaces require less maintenance but should still be inspected annually for safety.'],
                ['q' => 'What safety certifications do you provide?', 'a' => 'All our installations come with a Certificate of Compliance (COC) confirming the work meets SANS 10400 building regulations. We also provide manufacturer warranties and our own 5-year workmanship warranty.'],
                ['q' => 'Can you install a fireplace in an existing home?', 'a' => 'Absolutely! We specialize in retrofitting fireplaces into existing homes. We assess your space, install appropriate flue systems, and ensure everything meets safety standards. Many of our installations are in older homes.'],
            ] as $index => $faq)
            <div class="rounded-xl border border-stone-200 bg-white overflow-hidden">
                <button @click="open === {{ $index }} ? open = null : open = {{ $index }}" 
                        class="w-full flex items-center justify-between p-6 text-left hover:bg-stone-50 transition-colors">
                    <span class="font-semibold text-stone-900 pr-4">{{ $faq['q'] }}</span>
                    <svg class="h-5 w-5 text-stone-500 flex-shrink-0 transition-transform" :class="{'rotate-180': open === {{ $index }}}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open === {{ $index }}" x-cloak x-collapse class="px-6 pb-6">
                    <p class="text-sm text-stone-600 leading-relaxed">{{ $faq['a'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- CTA Section -->
    <div class="rounded-3xl bg-gradient-to-br from-orange-600 to-orange-700 p-8 text-center sm:p-12 lg:p-16">
        <h2 class="text-3xl font-bold text-white mb-4">Ready to Warm Your Home?</h2>
        <p class="mx-auto max-w-2xl text-lg text-orange-100 mb-8">
            Get a free consultation and quote for your perfect fireplace installation. Our experts will help you choose the best solution for your space and budget.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}?service=fireplace-consultation" 
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-8 py-4 text-base font-bold text-orange-700 hover:bg-stone-50 transition-all shadow-lg hover:shadow-xl">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Get Free Quote
            </a>
            <a href="tel:+263786685902" 
               class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-white px-8 py-4 text-base font-bold text-white hover:bg-white/10 transition-all">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                Call: +263 78 668 5902
            </a>
            <a href="https://wa.me/263786685902?text={{ urlencode('Hi Heatflo, I\'m interested in fireplace installation.') }}" 
               target="_blank" rel="noopener"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-8 py-4 text-base font-bold text-white hover:bg-emerald-700 transition-all">
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                WhatsApp Us
            </a>
        </div>
    </div>
</div>
@endsection
