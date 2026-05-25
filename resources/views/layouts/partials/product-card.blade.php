@php
    $icon = match($product->category?->slug ?? '') {
        'solar-panels' => '☀️',
        'inverters' => '⚡',
        'batteries' => '🔋',
        'solar-water-heaters' => '️',
        default => '',
    };
    
    // Get lowest price from variants
    $minPrice = $product->variants->where('price_cents', '>', 0)->min('price_cents');
    $currency = $product->variants->first()?->currency ?? 'USD';
    
    // Get image URL - handle both Model and stdClass
    $imageUrl = null;
    if (method_exists($product, 'getAttribute') && $product->image_url) {
        $imageUrl = \App\Support\ProductImage::url($product->image_url);
    } elseif (is_object($product) && isset($product->image_public_url)) {
        $imageUrl = $product->image_public_url;
    } elseif (is_object($product) && isset($product->image_url)) {
        $imageUrl = \App\Support\ProductImage::url($product->image_url);
    }
@endphp
<a href="{{ route('product', $product->slug) }}" class="group block">
    <article class="card-lift overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-soft h-full flex flex-col">
        <!-- Product Image -->
        <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-stone-100 to-brand-50">
            @if($imageUrl)
                <img src="{{ $imageUrl }}" 
                     alt="{{ $product->name }}"
                     class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                     loading="lazy"
                     decoding="async"
                     width="800"
                     height="600"
                     fetchpriority="low">
            @else
                <div class="flex h-full w-full items-center justify-center text-5xl opacity-80">{{ $icon }}</div>
            @endif
            
            <!-- Badges -->
            <div class="absolute top-3 left-3 flex flex-col gap-2">
                @if($product->is_featured ?? false)
                    <span class="rounded-full bg-brand-500 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-white shadow-sm">Featured</span>
                @endif
                @if($minPrice)
                    <span class="rounded-full bg-emerald-500 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-white shadow-sm">
                        From {{ $currency }} {{ number_format($minPrice / 100, 0) }}
                    </span>
                @endif
            </div>
            
            <!-- Quick Action Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-4">
                <span class="inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-stone-900 shadow-lg">
                    View Details
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </span>
            </div>
        </div>
        
        <!-- Product Info -->
        <div class="flex flex-col flex-1 p-5">
            <div class="mb-2">
                <p class="text-xs font-medium uppercase tracking-wide text-stone-500">
                    {{ $product->category->name ?? 'Product' }}
                    @if($product->brand) · {{ $product->brand->name }} @endif
                </p>
            </div>
            
            <h3 class="text-base font-semibold text-stone-900 group-hover:text-brand-700 transition-colors line-clamp-2 mb-2">
                {{ $product->name }}
            </h3>
            
            @if($product->short_description)
                <p class="text-sm text-stone-600 line-clamp-2 mb-3 flex-1">{{ $product->short_description }}</p>
            @endif
            
            <!-- Variant Count & Action -->
            <div class="mt-auto pt-3 border-t border-stone-100 flex items-center justify-between">
                @if($product->variants->count() > 0)
                    <span class="text-xs text-stone-500">
                        {{ $product->variants->count() }} {{ Str::plural('variant', $product->variants->count()) }}
                    </span>
                @endif
                <span class="text-sm font-semibold text-brand-700 group-hover:text-brand-800 transition-colors">
                    View →
                </span>
            </div>
        </div>
    </article>
</a>
