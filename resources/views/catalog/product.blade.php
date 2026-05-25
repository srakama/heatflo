@extends('layouts.app')

@section('title', $product->name . ' — Heatflo Home Solutions')
@section('meta_description', Str::limit($product->short_description ?? $product->description ?? 'View product details and request a quote from Heatflo Home Solutions.', 160))

@section('content')
@php
    $icon = match($product->category?->slug ?? '') {
        'solar-panels' => '☀️',
        'inverters' => '⚡',
        'batteries' => '🔋',
        'solar-water-heaters' => '🌡️',
        default => '📦',
    };
@endphp

<section class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <nav class="text-sm text-stone-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('catalog') }}" class="hover:text-brand-700">Catalog</a>
            @if($product->category)
                <span class="mx-2">/</span>
                <a href="{{ route('category', $product->category->slug) }}" class="hover:text-brand-700">{{ $product->category->name }}</a>
            @endif
            <span class="mx-2">/</span>
            <span class="text-stone-900 font-medium">{{ $product->name }}</span>
        </nav>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
    <div class="grid gap-10 lg:grid-cols-2 lg:gap-16">
        <!-- Product Image Gallery -->
        @php
            $galleryImages = collect();
            if ($product->image_public_url) {
                $galleryImages->push($product->image_public_url);
            }
            foreach ($product->variants as $variant) {
                if ($variant->image_public_url) {
                    $galleryImages->push($variant->image_public_url);
                }
            }
        @endphp
        <div class="space-y-4" x-data="{ activeImage: 0, images: @js($galleryImages->values()->all()) }">
            <!-- Main Image -->
            <div class="overflow-hidden rounded-2xl border border-stone-200 bg-gradient-to-br from-stone-50 to-brand-50 aspect-square">
                <template x-if="images.length > 0">
                    <img :src="images[activeImage]" 
                         alt="{{ $product->name }}" 
                         class="h-full w-full object-cover transition-all duration-300" 
                         x-transition
                         loading="eager"
                         decoding="async"
                         width="800"
                         height="800"
                         fetchpriority="high">
                </template>
                <template x-if="images.length === 0">
                    <div class="flex h-full min-h-[400px] items-center justify-center text-9xl opacity-70">{{ $icon }}</div>
                </template>
            </div>
            
            <!-- Thumbnail Gallery -->
            <div x-show="images.length > 1" class="grid grid-cols-4 gap-3">
                <template x-for="(img, idx) in images" :key="idx">
                    <button @click="activeImage = idx" 
                            class="aspect-square overflow-hidden rounded-xl border-2 transition-all"
                            :class="activeImage === idx ? 'border-brand-600 ring-2 ring-brand-200' : 'border-stone-200 hover:border-stone-300'">
                        <img :src="img" 
                             class="h-full w-full object-cover"
                             loading="lazy"
                             decoding="async"
                             width="200"
                             height="200">
                    </button>
                </template>
            </div>
        </div>

        <!-- Product Info -->
        <div class="flex flex-col">
            <!-- Product Header -->
            <div class="mb-6">
                <p class="text-sm font-medium uppercase tracking-wide text-stone-500">
                    {{ $product->category->name ?? 'Product' }}
                    @if($product->brand) · {{ $product->brand->name }} @endif
                </p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-stone-900 sm:text-4xl">{{ $product->name }}</h1>
                
                @if($product->short_description)
                    <p class="mt-4 text-lg text-stone-600 leading-relaxed">{{ $product->short_description }}</p>
                @endif
            </div>

            <!-- Variant Selector -->
            @if($product->variants->isNotEmpty())
                <div class="mb-6 rounded-2xl border border-stone-200 bg-stone-50 p-6" x-data="{ selectedVariant: {{ $product->variants->first()->id }} }">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-stone-500 mb-4">Select Variant</h2>
                    <div class="space-y-3">
                        @foreach($product->variants as $variant)
                            <label class="flex items-center justify-between rounded-xl border-2 bg-white px-4 py-4 cursor-pointer transition-all hover:border-brand-300"
                                   :class="selectedVariant == {{ $variant->id }} ? 'border-brand-600 bg-brand-50' : 'border-stone-200'">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="variant" value="{{ $variant->id }}" 
                                           x-model="selectedVariant" class="h-4 w-4 text-brand-600">
                                    <div>
                                        <div class="font-medium text-stone-900">{{ $variant->title ?? $variant->sku ?? 'Variant #' . $variant->id }}</div>
                                        @if($variant->attributes->isNotEmpty())
                                            <div class="text-xs text-stone-500 mt-1">
                                                @foreach($variant->attributes->take(2) as $attr)
                                                    <span class="inline-block bg-stone-100 px-2 py-0.5 rounded mr-1">{{ $attr->key }}: {{ $attr->value }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right">
                                    @if($variant->price_cents)
                                        <span class="text-lg font-bold text-brand-700">{{ $variant->currency ?? 'USD' }} {{ number_format($variant->price_cents / 100, 2) }}</span>
                                    @else
                                        <span class="font-semibold text-stone-600">Contact for price</span>
                                    @endif
                                    @if($variant->stock_qty !== null)
                                        <div class="text-xs mt-1 {{ $variant->stock_qty > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                            {{ $variant->stock_qty > 0 ? '✓ In Stock (' . $variant->stock_qty . ')' : '✗ Out of Stock' }}
                                        </div>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Product Description -->
            @if($product->description)
                <div class="mb-6 rounded-2xl border border-stone-200 bg-white p-6">
                    <h3 class="text-lg font-semibold text-stone-900 mb-3">Product Description</h3>
                    <div class="prose prose-stone max-w-none text-stone-600 text-sm leading-relaxed">
                        {!! $product->description !!}
                    </div>
                </div>
            @endif

            <!-- Specifications Section -->
            @if($product->variants->first()?->attributes->isNotEmpty())
                <div class="mb-6 rounded-2xl border border-stone-200 bg-white overflow-hidden">
                    <div class="border-b border-stone-200 bg-stone-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-stone-900">Specifications</h3>
                    </div>
                    <div class="divide-y divide-stone-100">
                        @foreach($product->variants->first()->attributes as $attr)
                            <div class="flex items-center justify-between px-6 py-3">
                                <span class="text-sm font-medium text-stone-600">{{ ucwords(str_replace('_', ' ', $attr->key)) }}</span>
                                <span class="text-sm font-semibold text-stone-900">{{ $attr->value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Compatibility Section -->
            @if($product->compatibilities->isNotEmpty())
                <div class="mb-6 rounded-2xl border border-stone-200 bg-white p-6">
                    <h3 class="text-lg font-semibold text-stone-900 mb-3">Compatible With</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->compatibilities as $compat)
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-1.5 text-sm font-medium text-emerald-700">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                {{ $compat->compatible_product_name ?? 'Compatible Product' }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Call to Action Buttons -->
            <div class="mt-auto space-y-3">
                <a href="{{ route('contact') }}?service={{ urlencode($product->category->slug ?? 'consultation') }}&product={{ urlencode($product->name) }}"
                   class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-4 text-base font-semibold text-white hover:bg-brand-700 transition-all shadow-lg hover:shadow-xl">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Request a Quote
                </a>
                <div class="grid grid-cols-2 gap-3">
                    <a href="https://wa.me/263786685902?text={{ urlencode('Hi Heatflo, I\'m interested in: ' . $product->name) }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-emerald-600 px-4 py-3 text-sm font-semibold text-emerald-700 hover:bg-emerald-50 transition-all">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        WhatsApp
                    </a>
                    <a href="tel:+263786685902"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-stone-300 px-4 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-50 transition-all">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        Call Now
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Back Button & Navigation -->
    <div class="mt-12 border-t border-stone-200 pt-8 flex items-center justify-between">
        <a href="{{ $product->category ? route('category', $product->category->slug) : route('catalog') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:text-brand-800 transition-colors">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to {{ $product->category->name ?? 'catalog' }}
        </a>
        <a href="{{ route('catalog') }}" 
           class="inline-flex items-center gap-2 text-sm font-semibold text-stone-600 hover:text-stone-900 transition-colors">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            View all products
        </a>
    </div>
</div>
@endsection
