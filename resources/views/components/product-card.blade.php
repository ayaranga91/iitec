@props([
    'product',
    'showCategory' => true,
    'showBrand' => true,
])

@php
    $imageUrl = $product->primary_display_image_url ?: $product->images->first()?->url;
    $hasVariants = isset($product->variants_count) ? (int) $product->variants_count > 0 : $product->has_variants;
    $discount = $product->original_price && $product->original_price > 0
        ? (int) round((1 - ($product->current_price / $product->original_price)) * 100)
        : null;
    $isWishlisted = in_array($product->id, $wishlistSummary['ids'] ?? [], true);
    $compareIds = array_map('intval', $compareSummary['ids'] ?? []);
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl">
    <div class="relative overflow-hidden border-b border-slate-100 bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.18),_transparent_40%),linear-gradient(180deg,_#fff,_#f8fafc)]">
        <div class="absolute left-4 top-4 z-10 flex flex-wrap gap-2">
            @if ($discount)
                <span class="rounded-full bg-rose-600 px-3 py-1 text-[11px] font-black uppercase tracking-[0.22em] text-white">-{{ $discount }}%</span>
            @endif
            <span @class([
                'rounded-full px-3 py-1 text-[11px] font-black uppercase tracking-[0.22em]',
                'bg-emerald-100 text-emerald-700' => $product->stock_status === 'ok',
                'bg-amber-100 text-amber-700' => $product->stock_status === 'low',
                'bg-slate-200 text-slate-700' => $product->stock_status === 'out',
            ])>
                {{ $product->stock_status === 'ok' ? 'Disponible' : ($product->stock_status === 'low' ? 'Stock bajo' : 'Sin stock') }}
            </span>
        </div>

        <div class="absolute right-4 top-4 z-10">
            @if ($isWishlisted)
                <form action="{{ route('wishlist.destroy', $product) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/95 text-rose-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-white" aria-label="Quitar {{ $product->name }} de favoritos">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 20.25s-7-4.35-7-10.05A4.2 4.2 0 0 1 9.2 6c1.3 0 2.23.53 2.8 1.35A3.55 3.55 0 0 1 14.8 6 4.2 4.2 0 0 1 19 10.2c0 5.7-7 10.05-7 10.05Z"/>
                        </svg>
                    </button>
                </form>
            @else
                <form action="{{ route('wishlist.store', $product) }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/95 text-slate-700 shadow-sm ring-1 ring-slate-200 transition hover:bg-white hover:text-rose-600" aria-label="Agregar {{ $product->name }} a favoritos">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 20.25s-7-4.35-7-10.05A4.2 4.2 0 0 1 9.2 6c1.3 0 2.23.53 2.8 1.35A3.55 3.55 0 0 1 14.8 6 4.2 4.2 0 0 1 19 10.2c0 5.7-7 10.05-7 10.05Z" stroke="currentColor" stroke-width="1.6"/>
                        </svg>
                    </button>
                </form>
            @endif
        </div>

        <a href="{{ route('products.show', $product) }}" class="flex aspect-[4/3] items-center justify-center p-8">
            @if ($imageUrl)
                <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="max-h-52 w-auto object-contain transition duration-300 group-hover:scale-105">
            @else
                <div class="flex h-full w-full items-center justify-center rounded-[1.5rem] border border-dashed border-slate-200 bg-white/70">
                    <svg class="h-16 w-16 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 8.5 12 4l8 4.5V17.5L12 22l-8-4.5V8.5Z" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M12 4v18M4 8.5l8 4.5 8-4.5" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </div>
            @endif
        </a>
    </div>

    <div class="flex flex-1 flex-col p-6">
        @if ($showCategory || $showBrand)
            <div class="flex flex-wrap gap-2 text-[11px] font-black uppercase tracking-[0.22em] text-slate-500">
                @if ($showCategory && $product->category)
                    <span>{{ $product->category->name }}</span>
                @endif
                @if ($showBrand && $product->brand)
                    <span>{{ $product->brand->name }}</span>
                @endif
            </div>
        @endif

        <h3 class="mt-3 text-lg font-black leading-7 text-slate-950">
            <a href="{{ route('products.show', $product) }}" class="transition hover:text-orange-600">{{ $product->name }}</a>
        </h3>
        <p class="mt-3 text-sm leading-7 text-slate-600">
            {{ $product->short_description ?: 'Producto listo para ficha comercial, SEO y conversion.' }}
        </p>

        <div class="mt-5 flex items-end gap-3">
            <span class="text-2xl font-black text-slate-950">S/ {{ number_format($product->current_price, 2) }}</span>
            @if ($product->original_price)
                <span class="pb-1 text-sm text-slate-400 line-through">S/ {{ number_format($product->original_price, 2) }}</span>
            @endif
        </div>

        <div class="mt-6 flex items-center gap-3">
            @if ($hasVariants)
                <a href="{{ route('products.show', $product) }}" class="btn-primary w-full">
                    Ver opciones
                </a>
            @else
                <form action="{{ route('cart.store', $product) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="btn-primary w-full {{ $product->stock <= 0 ? 'pointer-events-none opacity-50' : '' }}">Agregar</button>
                </form>
            @endif
            <a href="{{ route('products.show', $product) }}" class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-slate-200 text-slate-700 transition hover:border-orange-200 hover:text-orange-600" aria-label="Ver detalle de {{ $product->name }}">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M2.5 10s2.727-5 7.5-5 7.5 5 7.5 5-2.727 5-7.5 5-7.5-5-7.5-5Z" stroke="currentColor" stroke-width="1.5"/>
                    <circle cx="10" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/>
                </svg>
            </a>
        </div>

        <div class="mt-3">
            @if (in_array((int) $product->id, $compareIds, true))
                <form action="{{ route('compare.destroy', $product) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-secondary w-full">Quitar de comparar</button>
                </form>
            @else
                <form action="{{ route('compare.store', $product) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-secondary w-full">Comparar</button>
                </form>
            @endif
        </div>
    </div>
</article>
