@extends('layouts.app')

@section('title', 'Electrical Services — Heatflo Home Solutions')
@section('meta_description', 'Professional electrical repairs, installations, fault finding, and emergency call-outs across Zimbabwe. Licensed electricians with 10+ years experience.')

@section('content')
<section class="hero-mesh border-b border-stone-200/80">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav class="text-sm text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
            <span class="mx-2">/</span>
            <span class="text-stone-900 font-medium">Electrical Services</span>
        </nav>
        <div class="mt-4 max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-brand-600 px-4 py-1.5 text-xs font-bold uppercase tracking-wide text-white">Licensed & Insured</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-stone-900 sm:text-5xl">Professional Electrical Services</h1>
            <p class="mt-4 text-lg text-stone-600 leading-relaxed">
                From emergency repairs to complete electrical installations, our licensed electricians deliver safe, reliable solutions for homes and businesses across Zimbabwe. With over 10 years of experience, we ensure every job meets the highest safety standards.
            </p>
            <div class="mt-6 flex flex-wrap gap-4 text-sm">
                <span class="inline-flex items-center gap-1.5 text-stone-600">
                    <svg class="h-5 w-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    24/7 Emergency Service
                </span>
                <span class="inline-flex items-center gap-1.5 text-stone-600">
                    <svg class="h-5 w-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    Free Quotations
                </span>
                <span class="inline-flex items-center gap-1.5 text-stone-600">
                    <svg class="h-5 w-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    Workmanship Guarantee
                </span>
            </div>
        </div>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
    <!-- Services Grid -->
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-stone-900 mb-8">Our Electrical Services</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                [
                    'icon' => '🔍',
                    'image' => 'Deye_inverter.jpg',
                    'title' => 'Fault Finding & Diagnostics',
                    'desc' => 'Advanced diagnostic equipment to trace intermittent trips, earth faults, short circuits, and overload issues. We identify the root cause quickly to prevent recurring problems.',
                    'features' => ['Circuit testing', 'Earth fault detection', 'Insulation resistance testing', 'Thermal imaging'],
                ],
                [
                    'icon' => '🔧',
                    'image' => 'Synapse_inverter.jpg',
                    'title' => 'Repairs & Replacements',
                    'desc' => 'Complete repair services for all electrical components including switchgear, distribution boards, sockets, lighting circuits, and wiring systems.',
                    'features' => ['DB board upgrades', 'Socket replacements', 'Lighting repairs', 'Cable replacements'],
                ],
                [
                    'icon' => '🚨',
                    'image' => 'hubble_inverter.jpg',
                    'title' => 'Emergency Call-Outs',
                    'desc' => '24/7 emergency electrical service for urgent issues like power outages, electrical fires, sparking outlets, and safety hazards. Fast response times across Zimbabwe.',
                    'features' => ['24/7 availability', 'Rapid response', 'Safety assessments', 'Temporary power solutions'],
                ],
                [
                    'icon' => '✅',
                    'image' => 'freedom_won_inverter.jpg',
                    'title' => 'Safety Inspections & Certificates',
                    'desc' => 'Comprehensive electrical safety inspections for properties, businesses, and rental units. We issue Certificates of Compliance (COC) required for property sales and insurance.',
                    'features' => ['COC certificates', 'Pre-purchase inspections', 'Insurance compliance', 'Safety audits'],
                ],
                [
                    'icon' => '🏠',
                    'image' => 'volta_inverter.jpg',
                    'title' => 'Full House Rewiring',
                    'desc' => 'Complete electrical rewiring for older homes, renovations, and new builds. We upgrade outdated systems to modern safety standards with quality materials.',
                    'features' => ['Old wiring replacement', 'New installations', 'DB board installation', 'Smart home wiring'],
                ],
                [
                    'icon' => '💡',
                    'image' => 'inverter.jpg',
                    'title' => 'Lighting Design & Installation',
                    'desc' => 'Professional lighting solutions including LED upgrades, security lighting, landscape lighting, and energy-efficient systems for homes and commercial spaces.',
                    'features' => ['LED conversions', 'Security lighting', 'Dimmer installations', 'Energy audits'],
                ],
            ] as $service)
            <div class="group overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-soft hover:shadow-soft-lg transition-all hover:-translate-y-1">
                <div class="aspect-[4/3] overflow-hidden bg-gradient-to-br from-stone-100 to-stone-200">
                    <img src="{{ asset('storage/wp-images/' . $service['image']) }}" alt="{{ $service['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-8">
                <span class="text-4xl block mb-4">{{ $service['icon'] }}</span>
                <h3 class="text-xl font-bold text-stone-900 mb-3 group-hover:text-brand-700 transition-colors">{{ $service['title'] }}</h3>
                <p class="text-sm text-stone-600 leading-relaxed mb-4">{{ $service['desc'] }}</p>
                <ul class="space-y-2">
                    @foreach($service['features'] as $feature)
                        <li class="flex items-start gap-2 text-sm text-stone-600">
                            <svg class="h-5 w-5 text-brand-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="mb-16 rounded-3xl bg-gradient-to-br from-stone-900 to-stone-800 p-8 sm:p-12 lg:p-16">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-white mb-6">Why Choose Heatflo Electrical?</h2>
                <div class="space-y-4">
                    @foreach([
                        ['title' => 'Licensed Electricians', 'desc' => 'All our technicians are fully licensed, certified, and undergo continuous training.'],
                        ['title' => 'Safety First Approach', 'desc' => 'We follow strict safety protocols and comply with all Zimbabwe electrical regulations.'],
                        ['title' => 'Quality Materials', 'desc' => 'Only premium-grade cables, breakers, and components from trusted manufacturers.'],
                        ['title' => 'Transparent Pricing', 'desc' => 'No hidden costs. Detailed quotations provided before work begins.'],
                        ['title' => 'Warranty on Work', 'desc' => 'All our electrical work comes with a 12-month workmanship warranty.'],
                    ] as $item)
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-brand-600 flex items-center justify-center">
                            <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-white">{{ $item['title'] }}</h3>
                            <p class="text-sm text-stone-300 mt-1">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                <h3 class="text-2xl font-bold text-white mb-4">Common Electrical Issues We Fix</h3>
                <ul class="space-y-3 text-stone-200">
                    <li class="flex items-start gap-3">
                        <span class="text-brand-400 text-xl">•</span>
                        <span>Frequent circuit breaker trips and power outages</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-brand-400 text-xl">•</span>
                        <span>Sparkling or buzzing outlets and switches</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-brand-400 text-xl">•</span>
                        <span>Flickering lights and voltage fluctuations</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-brand-400 text-xl">•</span>
                        <span>Burning smell from electrical panels</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-brand-400 text-xl">•</span>
                        <span>Old aluminum wiring replacement</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-brand-400 text-xl">•</span>
                        <span>Ground fault and earth leakage issues</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-brand-400 text-xl">•</span>
                        <span>Electrical shock hazards and safety concerns</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Pricing Section -->
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-stone-900 mb-4 text-center">Service Pricing</h2>
        <p class="text-center text-stone-600 mb-8 max-w-2xl mx-auto">Transparent pricing with no hidden fees. All prices include labor and standard materials.</p>
        
        <div class="grid gap-6 md:grid-cols-3">
            @foreach([
                [
                    'name' => 'Standard Call-Out',
                    'price' => 'Contact for Pricing',
                    'features' => ['Diagnostic assessment', 'Minor repairs included', 'Within Harare', 'Same-day service'],
                    'popular' => false,
                ],
                [
                    'name' => 'Full Installation',
                    'price' => 'Custom Quote',
                    'features' => ['Complete rewiring', 'DB board installation', 'Quality materials', '12-month warranty', 'COC certificate'],
                    'popular' => true,
                ],
                [
                    'name' => 'Emergency Service',
                    'price' => 'Contact for Pricing',
                    'features' => ['24/7 availability', 'Priority response', 'Safety assessment', 'Temporary fixes', 'After-hours support'],
                    'popular' => false,
                ],
            ] as $plan)
            <div class="rounded-2xl border-2 {{ $plan['popular'] ? 'border-brand-600 bg-brand-50' : 'border-stone-200 bg-white' }} p-8 relative">
                @if($plan['popular'])
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-brand-600 text-white text-xs font-bold px-4 py-1 rounded-full">Most Popular</span>
                @endif
                <h3 class="text-xl font-bold text-stone-900 mb-2">{{ $plan['name'] }}</h3>
                <p class="text-3xl font-bold text-brand-700 mb-6">{{ $plan['price'] }}</p>
                <ul class="space-y-3 mb-8">
                    @foreach($plan['features'] as $feature)
                        <li class="flex items-center gap-2 text-sm text-stone-600">
                            <svg class="h-5 w-5 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('contact') }}?service={{ urlencode(strtolower(str_replace(' ', '-', $plan['name']))) }}"
                   class="block w-full text-center rounded-xl {{ $plan['popular'] ? 'bg-brand-600 text-white hover:bg-brand-700' : 'bg-stone-900 text-white hover:bg-stone-800' }} px-6 py-3 text-sm font-semibold transition-colors">
                    Get Started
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
                ['q' => 'How quickly can you respond to emergency calls?', 'a' => 'We offer 24/7 emergency electrical services with typical response times of 1-2 hours within Harare and surrounding areas. For critical safety issues, we prioritize immediate dispatch.'],
                ['q' => 'Do you provide warranties on your work?', 'a' => 'Yes! All our electrical installations and repairs come with a 12-month workmanship warranty. We also honor manufacturer warranties on all parts and components we install.'],
                ['q' => 'Are your electricians licensed and certified?', 'a' => 'Absolutely. All our technicians are fully licensed electricians registered with the Zimbabwe Regulatory Authority. They undergo regular training to stay current with safety standards and new technologies.'],
                ['q' => 'Do you issue Certificates of Compliance (COC)?', 'a' => 'Yes, we issue official Certificates of Compliance (COC) after completing electrical installations and safety inspections. These certificates are required for property sales, insurance, and rental agreements.'],
                ['q' => 'What areas do you service?', 'a' => 'We provide electrical services across Zimbabwe, with primary coverage in Harare, Bulawayo, and surrounding areas. Contact us for service availability in your location.'],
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
    <div class="rounded-3xl bg-gradient-to-br from-brand-600 to-brand-700 p-8 text-center sm:p-12 lg:p-16">
        <h2 class="text-3xl font-bold text-white mb-4">Need an Electrician Today?</h2>
        <p class="mx-auto max-w-2xl text-lg text-brand-100 mb-8">
            Whether it's an emergency repair or a planned installation, our team is ready to help. Get a free quote or call us now for immediate assistance.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}?service=electrical-repair" 
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-8 py-4 text-base font-bold text-brand-700 hover:bg-stone-50 transition-all shadow-lg hover:shadow-xl">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Request Service
            </a>
            <a href="tel:+263786685902" 
               class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-white px-8 py-4 text-base font-bold text-white hover:bg-white/10 transition-all">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                Call: +263 78 668 5902
            </a>
            <a href="https://wa.me/263786685902?text={{ urlencode('Hi Heatflo, I need electrical help.') }}" 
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
