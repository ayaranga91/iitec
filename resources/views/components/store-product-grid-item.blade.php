@props([
    'product',
])

@php
    $isModel = $product instanceof \App\Models\Product;
    $imagePath = $isModel ? ($product->main_image ?: $product->images->first()?->path) : ($product['image'] ?? null);
    $imageUrl = $imagePath
        ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://', '/storage/']) ? $imagePath : \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath))
        : null;
    $name = $isModel ? $product->name : ($product['name'] ?? 'Producto IITEC');
    $currentPrice = $isModel ? $product->current_price : ($product['current_price'] ?? 149.90);
    $originalPrice = $isModel ? $product->original_price : ($product['original_price'] ?? null);
    $discountAmount = $originalPrice && $originalPrice > $currentPrice ? $originalPrice - $currentPrice : null;
    $productUrl = $isModel ? route('products.show', $product) : route('catalog.index');
@endphp

<article class="iitec-product-card group">
    @if ($discountAmount)
        <div class="iitec-badge-sale absolute left-4 top-4 z-10">
            -S/ {{ number_format($discountAmount, 2) }}
        </div>
    @endif

    <a href="{{ $productUrl }}" class="flex h-36 items-center justify-center bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.10),_transparent_35%),linear-gradient(180deg,_#fff,_#f8fafc)] p-4">
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $name }}" class="max-h-28 w-auto object-contain transition duration-300 group-hover:scale-105">
        @else
            <svg class="h-20 w-20 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7.5 12 4l8 3.5v9L12 20l-8-3.5v-9Z" stroke="currentColor" stroke-width="1.5"/>
                <path d="M12 4v16M4 7.5l8 3.5 8-3.5" stroke="currentColor" stroke-width="1.5"/>
            </svg>
        @endif
    </a>

    <div class="mt-4 flex items-end gap-2">
        <span class="iitec-price">S/ {{ number_format($currentPrice, 2) }}</span>
        @if ($originalPrice)
            <span class="iitec-old-price pb-0.5">S/ {{ number_format($originalPrice, 2) }}</span>
        @endif
    </div>

    <h3 class="mt-2 line-clamp-2 text-sm font-medium leading-6 text-slate-700 sm:text-base">
        <a href="{{ $productUrl }}" class="transition hover:text-sky-600">{{ $name }}</a>
    </h3>

    <div class="mt-auto pt-4">
        @if ($isModel)
            <form action="{{ route('cart.store', $product) }}" method="POST">
                @csrf
                <button type="submit" class="iitec-btn-outline w-full {{ $product->stock <= 0 ? 'pointer-events-none opacity-50' : '' }}">
                    Agregar al carrito
                </button>
            </form>
        @else
            <a href="{{ route('catalog.index') }}" class="iitec-btn-outline w-full">
                Agregar al carrito
            </a>
        @endif

        <a href="{{ $productUrl }}" class="mt-3 inline-flex items-center gap-2 text-sm text-slate-500 transition hover:text-sky-600">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M2.5 10s2.727-5 7.5-5 7.5 5 7.5 5-2.727 5-7.5 5-7.5-5-7.5-5Z" stroke="currentColor" stroke-width="1.5"/>
                <circle cx="10" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/>
            </svg>
            <span>Vista rápida</span>
        </a>
    </div>
</article>
