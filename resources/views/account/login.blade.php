@extends('layouts.auth')

@section('title', 'Sign in — Heatflo Account')
@section('meta_description', 'Sign in to your Heatflo account to track quotes, saved products, and project details.')

@section('brand_content')
    <h1 class="text-3xl font-bold tracking-tight text-white xl:text-4xl">Welcome back</h1>
    <p class="mt-4 text-base leading-relaxed text-white/80">
        Access your quotes, order history, and personalised recommendations for solar, heating, and electrical solutions across Zimbabwe.
    </p>
    <ul class="mt-8 space-y-4">
        @foreach([
            ['Secure account', 'Enterprise-grade encryption and session protection'],
            ['Quote tracking', 'View and follow up on every request you submit'],
            ['Expert support', 'Direct line to our sales and technical team'],
        ] as [$title, $desc])
        <li class="flex gap-3">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/15 text-sm text-brand-200">✓</span>
            <span>
                <span class="block text-sm font-semibold text-white">{{ $title }}</span>
                <span class="text-sm text-white/65">{{ $desc }}</span>
            </span>
        </li>
        @endforeach
    </ul>
@endsection

@section('header_action')
    <a href="{{ route('account.register') }}"
       class="rounded-lg px-3 py-2 text-sm font-semibold text-brand-700 transition-colors hover:bg-brand-50">
        Create account
    </a>
@endsection

@section('content')
    <div class="lg:hidden mb-8 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-800 p-6 text-white">
        <h1 class="text-xl font-bold">Sign in to Heatflo</h1>
        <p class="mt-2 text-sm text-white/80">Track quotes and manage your energy projects.</p>
    </div>

    <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Account</p>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Sign in</h2>
        <p class="mt-2 text-sm text-stone-600">
            New to Heatflo?
            <a href="{{ route('account.register') }}" class="font-semibold text-brand-700 hover:text-brand-800">Create an account</a>
        </p>
    </div>

    @if(session('success'))
        <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any() && ! $errors->has('email'))
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3" role="alert">
            <ul class="list-inside list-disc text-sm text-red-800">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('account.login.submit') }}" class="mt-8 space-y-5">
        @csrf
        @if(!empty($redirect))
            <input type="hidden" name="redirect" value="{{ $redirect }}">
        @endif

        @include('layouts.partials.auth-field', [
            'label' => 'Email address',
            'name' => 'email',
            'type' => 'email',
            'required' => true,
            'placeholder' => 'you@company.co.zw',
            'autocomplete' => 'email',
        ])

        <div x-data="{ show: false }">
            <label for="password" class="block text-sm font-semibold text-stone-700">
                Password <span class="text-red-500" aria-hidden="true">*</span>
            </label>
            <div class="relative mt-1.5">
                <input
                    :type="show ? 'text' : 'password'"
                    name="password"
                    id="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="auth-input block w-full rounded-xl border border-stone-300 bg-white py-3 pl-4 pr-12 text-sm text-stone-900 shadow-sm transition-colors placeholder:text-stone-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                />
                <button type="button"
                        class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-1 text-stone-400 hover:text-stone-600"
                        x-on:click="show = !show"
                        :aria-label="show ? 'Hide password' : 'Show password'">
                    <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <svg x-show="show" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between gap-4">
            <label class="flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" name="remember" value="1"
                       class="h-4 w-4 rounded border-stone-300 text-brand-600 focus:ring-brand-500/30"
                       @checked(old('remember'))>
                <span class="text-sm text-stone-600">Remember me</span>
            </label>
        </div>

        <button type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-brand-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            Sign in
        </button>
    </form>

    <p class="mt-8 text-center text-xs text-stone-500">
        Protected by SSL. Staff?
        <a href="{{ url('/admin') }}" class="font-medium text-stone-600 underline-offset-2 hover:text-brand-700 hover:underline">Admin portal</a>
    </p>
@endsection
