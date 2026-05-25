<header class="sticky top-0 z-50 border-b border-stone-200/80 header-glass" x-data="{ mobileOpen: false }" @keydown.escape.window="mobileOpen = false">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between lg:h-[4.25rem]">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
                <img src="{{ asset('Heatflo_logo.png') }}" alt="Heatflo Home Solutions" class="h-20 w-auto">
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Main navigation" x-data="{ openDropdown: null }">
                <!-- Products Dropdown -->
                <div class="relative" @mouseenter="openDropdown = 'products'" @mouseleave="openDropdown = null">
                    <button class="rounded-lg px-3.5 py-2 text-sm font-medium text-stone-600 transition-colors hover:bg-stone-100 hover:text-stone-900 flex items-center gap-1.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        Products
                        <svg class="h-4 w-4 transition-transform" :class="{'rotate-180': openDropdown === 'products'}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openDropdown === 'products'" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute top-full left-0 mt-2 w-56 rounded-xl border border-stone-200 bg-white shadow-soft-lg py-2 z-50">
                        <a href="{{ route('catalog') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                            <span class="text-lg">📦</span>
                            <div>
                                <div class="font-medium">All Products</div>
                                <div class="text-xs text-stone-500">Browse full catalog</div>
                            </div>
                        </a>
                        <div class="my-2 border-t border-stone-100"></div>
                        <a href="{{ route('category', 'solar-panels') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                            <span class="text-lg">☀️</span>
                            <div>
                                <div class="font-medium">Solar Panels</div>
                                <div class="text-xs text-stone-500">Photovoltaic modules</div>
                            </div>
                        </a>
                        <a href="{{ route('category', 'inverters') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                            <span class="text-lg">⚡</span>
                            <div>
                                <div class="font-medium">Inverters & Batteries</div>
                                <div class="text-xs text-stone-500">Power solutions</div>
                            </div>
                        </a>
                        <a href="{{ route('category', 'solar-water-heaters') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                            <span class="text-lg">🌡️</span>
                            <div>
                                <div class="font-medium">Water Heaters</div>
                                <div class="text-xs text-stone-500">Solar heating systems</div>
                            </div>
                        </a>
                        <a href="{{ route('category', 'fireplaces') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                            <span class="text-lg">🔥</span>
                            <div>
                                <div class="font-medium">Fireplaces</div>
                                <div class="text-xs text-stone-500">Wood & gas fireplaces</div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Services Dropdown -->
                <div class="relative" @mouseenter="openDropdown = 'services'" @mouseleave="openDropdown = null">
                    <button class="rounded-lg px-3.5 py-2 text-sm font-medium text-stone-600 transition-colors hover:bg-stone-100 hover:text-stone-900 flex items-center gap-1.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Services
                        <svg class="h-4 w-4 transition-transform" :class="{'rotate-180': openDropdown === 'services'}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openDropdown === 'services'" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute top-full left-0 mt-2 w-56 rounded-xl border border-stone-200 bg-white shadow-soft-lg py-2 z-50">
                        <a href="{{ route('electrical-services') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                            <span class="text-lg">🔌</span>
                            <div>
                                <div class="font-medium">Electrical Services</div>
                                <div class="text-xs text-stone-500">Installation & repairs</div>
                            </div>
                        </a>
                        <a href="{{ route('fireplaces') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                            <span class="text-lg">🔥</span>
                            <div>
                                <div class="font-medium">Fireplace Installation</div>
                                <div class="text-xs text-stone-500">Complete setup</div>
                            </div>
                        </a>
                        <a href="{{ route('contact') }}?service=maintenance" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                            <span class="text-lg">🛠️</span>
                            <div>
                                <div class="font-medium">Maintenance</div>
                                <div class="text-xs text-stone-500">System servicing</div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Company Dropdown -->
                <div class="relative" @mouseenter="openDropdown = 'company'" @mouseleave="openDropdown = null">
                    <button class="rounded-lg px-3.5 py-2 text-sm font-medium text-stone-600 transition-colors hover:bg-stone-100 hover:text-stone-900 flex items-center gap-1.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Company
                        <svg class="h-4 w-4 transition-transform" :class="{'rotate-180': openDropdown === 'company'}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openDropdown === 'company'" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute top-full left-0 mt-2 w-56 rounded-xl border border-stone-200 bg-white shadow-soft-lg py-2 z-50">
                        <a href="{{ route('contact') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                            <span class="text-lg">📧</span>
                            <div>
                                <div class="font-medium">Contact Us</div>
                                <div class="text-xs text-stone-500">Get in touch</div>
                            </div>
                        </a>
                        <a href="https://wa.me/263786685902" target="_blank" rel="noopener" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                            <span class="text-lg">💬</span>
                            <div>
                                <div class="font-medium">WhatsApp Support</div>
                                <div class="text-xs text-stone-500">Chat with us</div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- Account --}}
                <div class="relative" @mouseenter="openDropdown = 'account'" @mouseleave="openDropdown = null">
                    <button type="button"
                            class="rounded-lg px-3.5 py-2 text-sm font-medium text-stone-600 transition-colors hover:bg-stone-100 hover:text-stone-900 flex items-center gap-1.5"
                            :class="openDropdown === 'account' ? 'bg-stone-100 text-stone-900' : ''"
                            aria-haspopup="true"
                            :aria-expanded="openDropdown === 'account'">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Account
                        <svg class="h-4 w-4 transition-transform" :class="{'rotate-180': openDropdown === 'account'}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openDropdown === 'account'"
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute top-full right-0 mt-2 w-60 rounded-xl border border-stone-200 bg-white shadow-soft-lg py-2 z-50">
                        @auth
                            <div class="border-b border-stone-100 px-4 py-3">
                                <p class="text-xs font-medium uppercase tracking-wide text-stone-500">Signed in as</p>
                                <p class="mt-0.5 truncate text-sm font-semibold text-stone-900">{{ auth()->user()->name }}</p>
                            </div>
                            <a href="{{ route('account.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                                <span class="text-lg">👤</span>
                                <div>
                                    <div class="font-medium">My account</div>
                                    <div class="text-xs text-stone-500">Dashboard & profile</div>
                                </div>
                            </a>
                            <form method="POST" action="{{ route('account.logout') }}" class="border-t border-stone-100 mt-1 pt-1">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50 text-left">
                                    <span class="text-lg">↩</span>
                                    <span class="font-medium">Sign out</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('account.login') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                                <span class="text-lg">🔐</span>
                                <div>
                                    <div class="font-medium">Sign in</div>
                                    <div class="text-xs text-stone-500">Access your account</div>
                                </div>
                            </a>
                            <a href="{{ route('account.register') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                                <span class="text-lg">✨</span>
                                <div>
                                    <div class="font-medium">Create account</div>
                                    <div class="text-xs text-stone-500">Free business portal</div>
                                </div>
                            </a>
                        @endauth
                    </div>
                </div>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                @guest
                <a href="{{ route('account.login') }}"
                   class="hidden items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-stone-600 transition-colors hover:bg-stone-100 hover:text-stone-900 md:inline-flex lg:hidden">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Account
                </a>
                @else
                <a href="{{ route('account.dashboard') }}"
                   class="hidden items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-stone-600 transition-colors hover:bg-stone-100 hover:text-stone-900 md:inline-flex lg:hidden">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-800">{{ auth()->user()->initials() }}</span>
                    Account
                </a>
                @endguest
                <a href="https://wa.me/263786685902" target="_blank" rel="noopener"
                   class="hidden items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-emerald-700 transition-colors hover:bg-emerald-50 sm:inline-flex">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    WhatsApp
                </a>
                <a href="{{ route('contact') }}"
                   class="hidden sm:inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-brand-700 hover:shadow-md">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Get a quote
                </a>
                <button type="button"
                        class="inline-flex items-center justify-center rounded-lg p-2 text-stone-600 hover:bg-stone-100 md:hidden"
                        @click="mobileOpen = !mobileOpen"
                        :aria-expanded="mobileOpen"
                        aria-label="Toggle menu">
                    <svg x-show="!mobileOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="mobileOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="border-t border-stone-200 bg-white md:hidden">
        <nav class="mx-auto max-w-7xl space-y-1 px-4 py-4" aria-label="Mobile navigation">
            @auth
            <a href="{{ route('account.dashboard') }}"
               @click="mobileOpen = false"
               class="flex items-center gap-3 rounded-xl bg-brand-50 px-4 py-3 text-sm font-semibold text-brand-800">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">{{ auth()->user()->initials() }}</span>
                My account — {{ auth()->user()->name }}
            </a>
            @else
            <a href="{{ route('account.login') }}"
               @click="mobileOpen = false"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Sign in
            </a>
            <a href="{{ route('account.register') }}"
               @click="mobileOpen = false"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-brand-700 hover:bg-brand-50">
                Create account
            </a>
            @endauth
            @foreach([
                ['📦 Catalog', route('catalog')],
                ['☀️ Solar Panels', route('category', 'solar-panels')],
                ['⚡ Inverters & Batteries', route('category', 'inverters')],
                ['🔌 Electrical Services', route('electrical-services')],
                ['📧 Contact', route('contact')],
            ] as [$label, $href])
            <a href="{{ $href }}"
               @click="mobileOpen = false"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-700 hover:bg-stone-50">
                <span class="text-lg">{{ explode(' ', $label)[0] }}</span>
                <span>{{ implode(' ', array_slice(explode(' ', $label), 1)) }}</span>
            </a>
            @endforeach
            @auth
            <form method="POST" action="{{ route('account.logout') }}" class="mt-2">
                @csrf
                <button type="submit"
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-50 text-left">
                    Sign out
                </button>
            </form>
            @endauth
            <a href="https://wa.me/263786685902" target="_blank" rel="noopener"
               class="mt-2 flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                Chat on WhatsApp
            </a>
        </nav>
    </div>
</header>

<style>[x-cloak] { display: none !important; }</style>
