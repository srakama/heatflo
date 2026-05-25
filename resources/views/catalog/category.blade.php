@extends('layouts.app')

@section('title', $category->name . ' — Heatflo Home Solutions')
@section('meta_description', 'Browse ' . $category->name . ' at Heatflo Home Solutions. Compare products and request a quote.')

@section('content')
@php
    $icon = match($category->slug ?? '') {
        'solar-panels' => '☀️',
        'inverters' => '⚡',
        'batteries' => '🔋',
        'solar-water-heaters' => '️',
        default => '📦',
    };
@endphp

<section class="hero-mesh border-b border-stone-200/80">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav class="text-sm text-stone-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('catalog') }}" class="hover:text-brand-700">Catalog</a>
            <span class="mx-2">/</span>
            <span class="text-stone-900 font-medium">{{ $category->name }}</span>
        </nav>
        <div class="mt-6 flex items-center gap-4">
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-100 to-brand-200 text-3xl">
                {{ $icon }}
            </div>
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">{{ $category->name }}</h1>
                <p class="mt-1 text-lg text-stone-600">
                    {{ $products->count() }} {{ Str::plural('product', $products->count()) }} available
                </p>
            </div>
        </div>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
    @if($products->isNotEmpty())
        <!-- Toolbar -->
        <div class="mb-8 flex items-center justify-between">
            <p class="text-sm text-stone-600">
                Showing <span class="font-semibold text-stone-900">{{ $products->count() }}</span> products
            </p>
            @if($category->slug !== 'accessories')
                <a href="{{ route('category', 'accessories') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">
                    View Accessories →
                </a>
            @endif
        </div>
        
        <!-- Product Grid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($products as $product)
                @include('layouts.partials.product-card', ['product' => $product])
            @endforeach
        </div>
    @else
        <div class="rounded-2xl border-2 border-dashed border-stone-300 bg-stone-50 p-16 text-center">
            <div class="text-6xl mb-4"></div>
            <p class="text-xl font-semibold text-stone-900">No products in this category yet</p>
            <p class="mt-2 text-stone-600">Check back soon or contact us for availability.</p>
            <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white hover:bg-brand-700 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Request a quote
            </a>
        </div>
    @endif

    <!-- Related Accessories Section -->
    @if($category->slug !== 'accessories' && $accessories->isNotEmpty())
    <div class="mt-16 border-t border-stone-200 pt-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-xl font-bold text-stone-900">Related Accessories</h2>
                <p class="text-sm text-stone-600 mt-1">Complete your setup with compatible accessories</p>
            </div>
            <a href="{{ route('category', 'accessories') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">
                View all accessories →
            </a>
        </div>
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($accessories as $accessory)
                @include('layouts.partials.product-card', ['product' => $accessory])
            @endforeach
        </div>
    </div>
    @endif

    <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-stone-200 pt-8">
        <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:text-brand-800 transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to catalog
        </a>
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-stone-800 transition-colors">
            Need help choosing?
            <span>Get a quote →</span>
        </a>
    </div>
</div>
@endsection
