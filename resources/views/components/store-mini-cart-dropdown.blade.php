@props([
    'cart',
])

@php
    $items = $cart?->items ?? collect();
@endphp

<div
    x-cloak
    x-show="open"
    x-transition.origin.top.right.duration.180ms
    class="absolute right-0 top-full z-[90] mt-4 w-[min(360px,calc(100vw-1.5rem))] rounded-[1.6rem] border border-slate-200 bg-white shadow-[0_24px_50px_-24px_rgba(15,23,42,0.35)]"
    role="dialog"
    aria-label="Vista previa del carrito"
>
    <div class="absolute -top-2 right-10 h-4 w-4 rotate-45 border-l border-t border-slate-200 bg-white"></div>

    <div class="relative p-5">
        @if ($items->isEmpty())
            <div class="flex flex-col items-center justify-center px-4 py-8 text-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M6 7h13l-1.3 8.2a1.75 1.75 0 0 1-1.73 1.47H9.06a1.75 1.75 0 0 1-1.73-1.45L5.6 4.75H3.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                        <circle cx="10" cy="19" r="1.25" fill="currentColor"/>
                        <circle cx="16.5" cy="19" r="1.25" fill="currentColor"/>
                    </svg>
                </div>
                <p class="mt-4 text-sm font-semibold text-slate-900">Tu carrito está vacío</p>
                <p class="mt-1 text-sm text-slate-500">Agrega productos para ver el resumen rápido aquí.</p>
                <a href="{{ route('catalog.index') }}" class="iitec-btn-primary mt-5 w-full">
                    Explorar productos
                </a>
            </div>
        @else
            <div class="max-h-[24rem] overflow-y-auto pr-1">
                @foreach ($items as $item)
                    @php
                        $product = $item->product;
                        $imageUrl = \App\Models\Product::resolveMediaUrl($item->image, ['products', 'products/variants'])
                            ?: $product?->main_image_url
                            ?: $product?->images?->first()?->url;
                    @endphp

                    <div class="flex gap-3 py-4 first:pt-0 last:pb-0 {{ $loop->last ? '' : 'border-b border-slate-100' }}">
                        <a href="{{ $product ? route('products.show', $product) : route('cart.index') }}" class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.12),_transparent_30%),linear-gradient(180deg,_#fff,_#f8fafc)]">
                            @if ($imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $product?->name ?? 'Producto del carrito' }}" class="h-full w-full object-cover">
                            @else
                                <svg class="h-7 w-7 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4 8.5 12 4l8 4.5V17.5L12 22l-8-4.5V8.5Z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M12 4v18M4 8.5l8 4.5 8-4.5" stroke="currentColor" stroke-width="1.5"/>
                                </svg>
                            @endif
                        </a>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <a href="{{ $product ? route('products.show', $product) : route('cart.index') }}" class="line-clamp-2 text-sm font-semibold leading-5 text-slate-900 transition hover:text-sky-600">
                                        {{ $item->product_name ?: ($product?->name ?? 'Producto no disponible') }}
                                    </a>
                                    @if (! empty($item->variant_name))
                                        <p class="mt-1 text-xs text-slate-400">Variante: {{ $item->variant_name }}</p>
                                    @endif
                                    @if (! empty($item->variant_sku ?: $product?->sku))
                                        <p class="mt-1 text-xs text-slate-400">SKU: {{ $item->variant_sku ?: $product?->sku }}</p>
                                    @endif
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $item->quantity }} x S/ {{ number_format((float) $item->unit_price, 2) }}
                                    </p>
                                </div>

                                <form action="{{ route('cart.destroy', $item) }}" method="POST" class="shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-rose-500" aria-label="Eliminar {{ $product?->name ?? 'producto' }}">
                                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                            <path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 border-t border-slate-100 pt-4">
                <div class="flex items-center justify-between text-sm">
                    <span class="font-medium text-slate-500">Total</span>
                    <span class="text-lg font-black text-slate-950">S/ {{ number_format((float) $cart->total, 2) }}</span>
                </div>

                <div class="mt-4 grid gap-3">
                    <a href="{{ route('cart.index') }}" class="iitec-btn-outline w-full">
                        Ver carrito
                    </a>
                    <a href="{{ route('checkout.index') }}" class="iitec-btn-primary w-full">
                        Finalizar compra
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
