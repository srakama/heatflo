@extends('layouts.app')

@section('title', 'My Account — Heatflo Home Solutions')
@section('meta_description', 'Manage your Heatflo account, quotes, and project preferences.')

@section('content')
<section class="hero-mesh border-b border-stone-200/80">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-5">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-brand-600 text-xl font-bold text-white shadow-soft">
                    {{ $user->initials() }}
                </div>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Account</p>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">
                        Welcome, {{ strtok($user->name, ' ') }}
                    </h1>
                    <p class="mt-1 text-sm text-stone-600">{{ $user->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('account.logout') }}">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-stone-300 bg-white px-5 py-2.5 text-sm font-semibold text-stone-700 shadow-sm transition-all hover:bg-stone-50">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Sign out
                </button>
            </form>
        </div>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
    @if(session('success'))
        <div class="mb-8 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-3">
        {{-- Profile --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-soft">
                <h2 class="text-sm font-semibold uppercase tracking-wider text-stone-500">Profile</h2>
                <dl class="mt-5 space-y-4">
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Full name</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-stone-900">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Email</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-stone-900">{{ $user->email }}</dd>
                    </div>
                    @if($user->phone)
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Phone</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-stone-900">{{ $user->phone }}</dd>
                    </div>
                    @endif
                    @if($user->company_name)
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Company</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-stone-900">{{ $user->company_name }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Member since</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-stone-900">{{ $user->created_at->format('d M Y') }}</dd>
                    </div>
                </dl>
            </div>

            @if($user->isStaff())
            <div class="rounded-2xl border border-brand-200 bg-brand-50 p-5">
                <p class="text-sm font-semibold text-brand-900">Staff access</p>
                <p class="mt-1 text-xs text-brand-800/80">You have permission to use the admin panel.</p>
                <a href="{{ url('/admin') }}"
                   class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:text-brand-800">
                    Open admin portal
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>
            @endif
        </div>

        {{-- Quick actions --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <a href="{{ route('contact') }}"
                   class="group rounded-2xl border border-stone-200 bg-white p-6 shadow-soft transition-all hover:border-brand-300 hover:shadow-soft-lg">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-stone-900 group-hover:text-brand-700">Request a quote</h3>
                    <p class="mt-1 text-sm text-stone-600">Submit a new project enquiry with your account details pre-filled.</p>
                </a>

                <a href="{{ route('catalog') }}"
                   class="group rounded-2xl border border-stone-200 bg-white p-6 shadow-soft transition-all hover:border-brand-300 hover:shadow-soft-lg">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-stone-900 group-hover:text-brand-700">Browse catalog</h3>
                    <p class="mt-1 text-sm text-stone-600">Explore solar, heating, and electrical products.</p>
                </a>

                <a href="https://wa.me/263786685902?text={{ urlencode('Hi Heatflo, my account email is ' . $user->email) }}"
                   target="_blank" rel="noopener"
                   class="group rounded-2xl border border-stone-200 bg-white p-6 shadow-soft transition-all hover:border-emerald-300 hover:shadow-soft-lg">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-stone-900 group-hover:text-emerald-700">WhatsApp support</h3>
                    <p class="mt-1 text-sm text-stone-600">Chat with our team — reference your account email.</p>
                </a>

                <a href="{{ route('electrical-services') }}"
                   class="group rounded-2xl border border-stone-200 bg-white p-6 shadow-soft transition-all hover:border-brand-300 hover:shadow-soft-lg">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-stone-100 text-stone-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-stone-900 group-hover:text-brand-700">Electrical services</h3>
                    <p class="mt-1 text-sm text-stone-600">Book installations, repairs, and maintenance.</p>
                </a>
            </div>

            <div class="rounded-2xl border border-stone-200 bg-stone-50 p-6">
                <div class="flex items-start gap-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-stone-900">Quote history coming soon</h3>
                        <p class="mt-1 text-sm text-stone-600 leading-relaxed">
                            Your submitted enquiries will appear here in a future update. For now, contact us with your account email and we'll locate your requests instantly.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
