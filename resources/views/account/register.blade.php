@extends('layouts.auth')

@section('title', 'Create account — Heatflo')
@section('meta_description', 'Create your Heatflo business account to request quotes, track projects, and manage solar and electrical orders.')

@section('brand_content')
    <h1 class="text-3xl font-bold tracking-tight text-white xl:text-4xl">Join Heatflo</h1>
    <p class="mt-4 text-base leading-relaxed text-white/80">
        Create a professional account for your home or business. Built for installers, property managers, and homeowners investing in reliable energy infrastructure.
    </p>
    <div class="mt-10 grid grid-cols-2 gap-4">
        @foreach([
            ['12+', 'Product categories'],
            ['24h', 'Quote response'],
            ['100%', 'Zimbabwe support'],
            ['SSL', 'Secured portal'],
        ] as [$stat, $label])
        <div class="rounded-xl bg-white/10 px-4 py-3 backdrop-blur-sm">
            <div class="text-2xl font-bold text-white">{{ $stat }}</div>
            <div class="text-xs text-white/70">{{ $label }}</div>
        </div>
        @endforeach
    </div>
@endsection

@section('header_action')
    <a href="{{ route('account.login') }}"
       class="rounded-lg px-3 py-2 text-sm font-semibold text-stone-600 transition-colors hover:bg-stone-100">
        Sign in
    </a>
@endsection

@section('content')
    <div class="lg:hidden mb-8 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-800 p-6 text-white">
        <h1 class="text-xl font-bold">Create your account</h1>
        <p class="mt-2 text-sm text-white/80">Enterprise portal for quotes and project tracking.</p>
    </div>

    <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Get started</p>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">Create account</h2>
        <p class="mt-2 text-sm text-stone-600">
            Already registered?
            <a href="{{ route('account.login') }}" class="font-semibold text-brand-700 hover:text-brand-800">Sign in</a>
        </p>
    </div>

    @if($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3" role="alert">
            <p class="text-sm font-semibold text-red-900">Please correct the following:</p>
            <ul class="mt-2 list-inside list-disc text-sm text-red-800">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('account.register.submit') }}" class="mt-8 space-y-5" x-data="{ showPassword: false, showConfirm: false }">
        @csrf

        @include('layouts.partials.auth-field', [
            'label' => 'Full name',
            'name' => 'name',
            'required' => true,
            'placeholder' => 'John Moyo',
            'autocomplete' => 'name',
        ])

        @include('layouts.partials.auth-field', [
            'label' => 'Work email',
            'name' => 'email',
            'type' => 'email',
            'required' => true,
            'placeholder' => 'you@company.co.zw',
            'autocomplete' => 'email',
        ])

        <div class="grid gap-5 sm:grid-cols-2">
            @include('layouts.partials.auth-field', [
                'label' => 'Phone',
                'name' => 'phone',
                'type' => 'tel',
                'placeholder' => '+263 78 000 0000',
                'autocomplete' => 'tel',
                'hint' => 'Optional — for quote follow-ups',
            ])

            @include('layouts.partials.auth-field', [
                'label' => 'Company',
                'name' => 'company_name',
                'placeholder' => 'Your business name',
                'autocomplete' => 'organization',
                'hint' => 'Optional',
            ])
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-stone-700">
                Password <span class="text-red-500" aria-hidden="true">*</span>
            </label>
            <div class="relative mt-1.5">
                <input
                    :type="showPassword ? 'text' : 'password'"
                    name="password"
                    id="password"
                    required
                    autocomplete="new-password"
                    placeholder="Min. 8 characters, mixed case & number"
                    class="auth-input block w-full rounded-xl border border-stone-300 bg-white py-3 pl-4 pr-12 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                />
                <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-stone-400 hover:text-stone-600"
                        x-on:click="showPassword = !showPassword" tabindex="-1">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>
            </div>
            <p class="mt-1.5 text-xs text-stone-500">At least 8 characters with uppercase, lowercase, and a number.</p>
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-stone-700">
                Confirm password <span class="text-red-500" aria-hidden="true">*</span>
            </label>
            <div class="relative mt-1.5">
                <input
                    :type="showConfirm ? 'text' : 'password'"
                    name="password_confirmation"
                    id="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Repeat password"
                    class="auth-input block w-full rounded-xl border border-stone-300 bg-white py-3 pl-4 pr-12 text-sm shadow-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20"
                />
                <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-stone-400 hover:text-stone-600"
                        x-on:click="showConfirm = !showConfirm" tabindex="-1">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>
            </div>
        </div>

        <label class="flex items-start gap-3 cursor-pointer rounded-xl border border-stone-200 bg-stone-50/80 p-4">
            <input type="checkbox" name="terms" value="1" required
                   class="mt-0.5 h-4 w-4 rounded border-stone-300 text-brand-600 focus:ring-brand-500/30"
                   @checked(old('terms'))>
            <span class="text-sm text-stone-600 leading-relaxed">
                I agree to Heatflo's
                <a href="{{ route('contact') }}" class="font-medium text-brand-700 hover:underline">terms of service</a>
                and
                <a href="{{ route('contact') }}" class="font-medium text-brand-700 hover:underline">privacy policy</a>,
                and consent to be contacted about my projects.
            </span>
        </label>
        @error('terms')
            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror

        <button type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-brand-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            Create account
        </button>
    </form>
@endsection
