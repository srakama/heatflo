@extends('layouts.app')

@section('title', 'Contact Us — Heatflo Home Solutions')
@section('meta_description', 'Get in touch with Heatflo Home Solutions. Request a quote, ask about our products, or schedule electrical repairs.')

@section('content')
<section class="hero-mesh border-b border-stone-200/80">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="max-w-2xl">
            <h1 class="text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">Get in touch</h1>
            <p class="mt-3 text-lg text-stone-600">
                Tell us about your project, request a quote, or ask us anything. We typically respond within 24 hours.
            </p>
        </div>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
    <div class="grid gap-10 lg:grid-cols-5 lg:gap-16">
        {{-- Contact sidebar --}}
        <aside class="lg:col-span-2 space-y-4">
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-soft">
                <h2 class="text-sm font-semibold uppercase tracking-wider text-stone-500">Contact details</h2>
                <ul class="mt-5 space-y-4">
                    <li>
                        <a href="tel:+263786685902" class="group flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                            <span>
                                <span class="block text-sm font-semibold text-stone-900 group-hover:text-brand-700">Phone</span>
                                <span class="text-sm text-stone-600">+263 78 668 5902</span>
                                <span class="block text-xs text-stone-500">Mon–Fri, 8am–5pm</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/263786685902?text=Hi%20Heatflo,%20I%20need%20help." target="_blank" rel="noopener" class="group flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </span>
                            <span>
                                <span class="block text-sm font-semibold text-stone-900 group-hover:text-emerald-700">WhatsApp</span>
                                <span class="text-sm text-stone-600">Fastest response</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="rounded-2xl bg-stone-900 p-6 text-white">
                <p class="text-sm font-semibold text-brand-300">Pro tip</p>
                <p class="mt-2 text-sm text-stone-300 leading-relaxed">
                    Include your location, daily power needs (kWh or appliances), and budget range for a faster, more accurate quote.
                </p>
            </div>
        </aside>

        {{-- Form --}}
        <div class="lg:col-span-3">
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-soft sm:p-8">
                @if(session('success'))
                    <div id="success-message" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4" role="alert">
                        <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                    </div>
                    @push('scripts')
                    <script>
                        setTimeout(function() {
                            var el = document.getElementById('success-message');
                            if (el) { el.style.opacity = '0'; el.style.transition = 'opacity 0.5s'; setTimeout(function() { el.remove(); }, 500); }
                        }, 4000);
                    </script>
                    @endpush
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4" role="alert">
                        <ul class="list-inside list-disc text-sm text-red-800">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-medium text-stone-900">Full name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="mt-1.5 block w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm shadow-sm transition-colors focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                                placeholder="Your name">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-stone-900">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                class="mt-1.5 block w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm shadow-sm transition-colors focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                                placeholder="you@example.com">
                        </div>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-stone-900">Phone</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                class="mt-1.5 block w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm shadow-sm transition-colors focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                                placeholder="+263 7X XXX XXXX">
                        </div>
                        <div>
                            <label for="location" class="block text-sm font-medium text-stone-900">Location</label>
                            <input type="text" name="location" id="location" value="{{ old('location') }}"
                                class="mt-1.5 block w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm shadow-sm transition-colors focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                                placeholder="City / area in Zimbabwe">
                        </div>
                    </div>
                    <div>
                        <label for="service" class="block text-sm font-medium text-stone-900">Service interested in</label>
                        <select name="service" id="service"
                            class="mt-1.5 block w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm shadow-sm transition-colors focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                            <option value="">Select a service...</option>
                            <option value="solar-panels" @selected(old('service') === 'solar-panels')>Solar Panels</option>
                            <option value="inverters" @selected(old('service') === 'inverters')>Inverters & Batteries</option>
                            <option value="water-heaters" @selected(old('service') === 'water-heaters')>Solar Water Heaters</option>
                            <option value="electrical" @selected(old('service') === 'electrical')>Electrical Repairs</option>
                            <option value="consultation" @selected(old('service') === 'consultation')>General Consultation</option>
                        </select>
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-stone-900">Message <span class="text-red-500">*</span></label>
                        <textarea name="message" id="message" rows="5" required
                            class="mt-1.5 block w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm shadow-sm transition-colors focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                            placeholder="Tell us about your project, budget, or questions...">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit"
                        class="w-full rounded-xl bg-stone-900 px-4 py-3.5 text-sm font-semibold text-white shadow-soft transition-all hover:bg-stone-800 hover:shadow-soft-lg focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2">
                        Send message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
