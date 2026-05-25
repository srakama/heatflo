<footer class="mt-auto border-t border-stone-800 bg-stone-900 text-stone-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12 lg:gap-8">
            <div class="lg:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <img src="{{ asset('Heatflo_logo.png') }}" alt="Heatflo Home Solutions" class="h-10 w-auto">
                    <span class="text-lg font-bold text-white">Heatflo Home Solutions</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-stone-400">
                    Zimbabwe's trusted partner for solar panels, inverters, batteries, solar water heaters, and professional electrical services — supply, installation, and after-sales support.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="https://wa.me/263786685902" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-emerald-500">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp
                    </a>
                    <a href="tel:+263786685902"
                       class="inline-flex items-center gap-2 rounded-xl border border-stone-700 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:border-stone-500 hover:bg-stone-800">
                        +263 78 668 5902
                    </a>
                </div>
            </div>

            <div class="lg:col-span-2 lg:col-start-7">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-stone-500">Products</h4>
                <ul class="mt-4 space-y-3">
                    <li><a href="{{ route('category', 'solar-panels') }}" class="text-sm text-stone-400 transition-colors hover:text-white">Solar Panels</a></li>
                    <li><a href="{{ route('category', 'inverters') }}" class="text-sm text-stone-400 transition-colors hover:text-white">Inverters</a></li>
                    <li><a href="{{ route('category', 'batteries') }}" class="text-sm text-stone-400 transition-colors hover:text-white">Batteries</a></li>
                    <li><a href="{{ route('category', 'solar-water-heaters') }}" class="text-sm text-stone-400 transition-colors hover:text-white">Solar Water Heaters</a></li>
                    <li><a href="{{ route('catalog') }}" class="text-sm font-medium text-brand-400 transition-colors hover:text-brand-300">View full catalog →</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-stone-500">Services</h4>
                <ul class="mt-4 space-y-3">
                    <li><a href="{{ route('electrical-services') }}" class="text-sm text-stone-400 transition-colors hover:text-white">Electrical Repairs</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm text-stone-400 transition-colors hover:text-white">Request a Quote</a></li>
                    <li><a href="{{ route('catalog') }}" class="text-sm text-stone-400 transition-colors hover:text-white">Browse Catalog</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-stone-500">Why Heatflo</h4>
                <ul class="mt-4 space-y-3 text-sm text-stone-400">
                    <li class="flex items-start gap-2">
                        <span class="mt-0.5 text-brand-400">✓</span>
                        <span>Supply + professional installation</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-0.5 text-brand-400">✓</span>
                        <span>Compare specs before you buy</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-0.5 text-brand-400">✓</span>
                        <span>After-sales support across Zimbabwe</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-stone-800 pt-8 sm:flex-row">
            <p class="text-sm text-stone-500">&copy; {{ date('Y') }} Heatflo Home Solutions. All rights reserved.</p>
            <p class="text-xs text-stone-600">Solar · Heating · Electrical — Zimbabwe</p>
        </div>
    </div>
</footer>
