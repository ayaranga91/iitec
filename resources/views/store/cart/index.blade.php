@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="section-kicker">Carrito</p>
                <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">Resumen de compra y validacion de stock</h1>
            </div>
            @if ($cart->items->count())
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-secondary">Vaciar carrito</button>
                </form>
            @endif
        </div>

        <div class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="store-surface divide-y divide-slate-100 overflow-hidden">
                @forelse ($cart->items as $item)
                    <div class="grid gap-5 p-6 md:grid-cols-[1fr_auto] md:items-center">
                        <div class="flex gap-4">
                            <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-[1.5rem] bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.16),_transparent_30%),linear-gradient(180deg,_#fff,_#f8fafc)]">
                                @php
                                    $itemImageUrl = \App\Models\Product::resolveMediaUrl($item->image, ['products', 'products/variants'])
                                        ?: $item->product?->main_image_url
                                        ?: $item->product?->images->first()?->url;
                                @endphp
                                @if ($itemImageUrl)
                                    <img src="{{ $itemImageUrl }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover">
                                @else
                                    <svg class="h-10 w-10 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M4 8.5 12 4l8 4.5V17.5L12 22l-8-4.5V8.5Z" stroke="currentColor" stroke-width="1.5"/>
                                        <path d="M12 4v18M4 8.5l8 4.5 8-4.5" stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <p class="text-lg font-black text-slate-950">{{ $item->product_name ?: $item->product?->name }}</p>
                                @if ($item->variant_name)
                                    <p class="mt-1 text-sm text-slate-500">Variante: {{ $item->variant_name }}</p>
                                @endif
                                <p class="mt-1 text-sm text-slate-500">SKU: {{ $item->variant_sku ?: $item->product?->sku }}</p>
                                <p class="mt-2 text-sm text-slate-500">Precio unitario: S/ {{ number_format((float) $item->unit_price, 2) }}</p>
                                <p class="mt-1 text-sm text-slate-500">Stock disponible: {{ $item->productVariant?->stock ?? $item->product?->stock ?? 0 }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col items-start gap-3 md:items-end">
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-3">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" min="1" max="{{ $item->productVariant?->stock ?? $item->product?->stock ?? 1 }}" value="{{ $item->quantity }}" class="store-input w-24">
                                <button type="submit" class="btn-secondary">Actualizar</button>
                            </form>

                            <p class="text-xl font-black text-slate-950">S/ {{ number_format((float) $item->total, 2) }}</p>

                            <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-semibold text-rose-600 hover:text-rose-700">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-slate-600">
                        Tu carrito esta vacio.
                    </div>
                @endforelse
            </div>

            <aside class="space-y-5">
                <div class="store-surface p-6">
                    <h2 class="text-xl font-black text-slate-950">Codigo de cupon</h2>
                    @if ($cart->coupon)
                        <div class="mt-4 rounded-[1.5rem] border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                            <p class="font-semibold">Cupon aplicado: {{ $cart->coupon_code }}</p>
                            <p class="mt-1">Descuento actual: S/ {{ number_format($cart->discount_amount, 2) }}</p>
                            <form action="{{ route('cart.coupon.destroy') }}" method="POST" class="mt-4">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-secondary w-full">Remover cupon</button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('cart.coupon.store') }}" method="POST" class="mt-4 space-y-3">
                            @csrf
                            <input type="text" name="code" value="{{ old('code') }}" placeholder="Ej. IITEC10" class="store-input">
                            <button type="submit" class="btn-primary w-full">Aplicar cupon</button>
                        </form>
                    @endif
                </div>

                <div class="store-surface p-6">
                    <h2 class="text-xl font-black text-slate-950">Totales</h2>
                    <div class="mt-6 space-y-3 text-sm text-slate-600">
                        <div class="flex items-center justify-between">
                            <span>Subtotal</span>
                            <span class="font-semibold text-slate-900">S/ {{ number_format($cart->subtotal, 2) }}</span>
                        </div>
                        @if ($cart->discount_amount > 0)
                            <div class="flex items-center justify-between">
                                <span>Descuento</span>
                                <span class="font-semibold text-emerald-700">- S/ {{ number_format($cart->discount_amount, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between">
                            <span>IGV</span>
                            <span class="font-semibold text-slate-900">S/ {{ number_format($cart->tax, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-100 pt-3 text-base">
                            <span class="font-semibold text-slate-900">Total</span>
                            <span class="text-2xl font-black text-slate-950">S/ {{ number_format($cart->total, 2) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn-primary mt-6 w-full {{ $cart->items->isEmpty() ? 'pointer-events-none opacity-50' : '' }}">Ir al checkout</a>
                </div>

                <x-promo-banner
                    eyebrow="Checkout"
                    title="Tus datos, pago y entrega se validan en el siguiente paso"
                    description="La operacion actual se mantiene y la interfaz ahora presenta el resumen con mas claridad."
                    href="{{ route('checkout.index') }}"
                    cta="Continuar"
                    tone="light"
                    compact="true"
                />
            </aside>
        </div>
    </section>
@endsection
