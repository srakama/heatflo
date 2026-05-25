@extends('layouts.app')

@section('title', 'Product Catalog — Heatflo Home Solutions')
@section('meta_description', 'Browse Heatflo\'s catalog of solar panels, inverters, batteries, water heaters, and more. Compare specs and request a quote.')

@section('content')
<section class="hero-mesh border-b border-stone-200/80">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <nav class="text-sm text-stone-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
            <span class="mx-2">/</span>
            <span class="text-stone-900 font-medium">Catalog</span>
        </nav>
        <h1 class="mt-4 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">Product catalog</h1>
        <p class="mt-3 max-w-2xl text-lg text-stone-600">Browse our range of solar, heating, and electrical products. Compare specs and request a tailored quote.</p>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
    @php
        $categoryIcons = [
            'solar-panels' => ['☀️', 'from-amber-100 to-yellow-200'],
            'inverters' => ['⚡', 'from-sky-100 to-blue-200'],
            'batteries' => ['🔋', 'from-emerald-100 to-green-200'],
            'solar-water-heaters' => ['🌡️', 'from-orange-100 to-red-200'],
        ];
    @endphp

    <section>
        <h2 class="text-xl font-bold text-stone-900">Shop by category</h2>
        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($categories as $category)
                @php
                    [$icon, $gradient] = $categoryIcons[$category->slug] ?? ['📦', 'from-stone-100 to-stone-200'];
                @endphp
                <a href="{{ route('category', $category->slug) }}" class="card-lift group block rounded-2xl border border-stone-200 bg-white p-6 shadow-soft">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br {{ $gradient }} text-2xl">{{ $icon }}</div>
                    <h3 class="mt-4 text-lg font-semibold text-stone-900 group-hover:text-brand-700">{{ $category->name }}</h3>
                    <p class="mt-1 text-sm text-stone-500">{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</p>
                    <span class="mt-3 inline-block text-sm font-semibold text-brand-700">Browse →</span>
                </a>
            @empty
                <p class="col-span-full text-stone-500">No categories available yet.</p>
            @endforelse
        </div>
    </section>

    @if($products->isNotEmpty())
    <section class="mt-16 border-t border-stone-200 pt-16">
        <h2 class="text-xl font-bold text-stone-900">Featured products</h2>
        <p class="mt-1 text-stone-600">Popular picks from our catalog.</p>
        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($products as $product)
                @include('layouts.partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
