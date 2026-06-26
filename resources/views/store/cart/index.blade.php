@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-orange-600">Carrito</p>
                <h1 class="mt-3 text-4xl font-black text-slate-950">Resumen de compra</h1>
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
            <div class="card-panel divide-y divide-stone-200 overflow-hidden">
                @forelse ($cart->items as $item)
                    <div class="grid gap-4 p-6 md:grid-cols-[1fr_auto] md:items-center">
                        <div>
                            <p class="text-lg font-bold text-slate-900">{{ $item->product?->name }}</p>
                            <p class="mt-1 text-sm text-slate-500">SKU: {{ $item->product?->sku }}</p>
                            <p class="mt-2 text-sm text-slate-500">Precio unitario: S/ {{ number_format((float) $item->unit_price, 2) }}</p>
                            <p class="mt-1 text-sm text-slate-500">Stock disponible: {{ $item->product?->stock ?? 0 }}</p>
                        </div>

                        <div class="flex flex-col items-start gap-3 md:items-end">
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-3">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" min="1" max="{{ $item->product?->stock ?? 1 }}" value="{{ $item->quantity }}" class="w-24 rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                <button type="submit" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-stone-50">Actualizar</button>
                            </form>

                            <p class="text-lg font-black text-orange-700">
                                S/ {{ number_format((float) $item->total, 2) }}
                            </p>

                            <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-semibold text-rose-600 hover:text-rose-700">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-slate-600">
                        Tu carrito esta vacio.
                    </div>
                @endforelse
            </div>

            <aside class="card-panel p-6">
                <h2 class="text-xl font-black text-slate-950">Totales</h2>
                <div class="mt-6 space-y-3 text-sm text-slate-600">
                    <div class="flex items-center justify-between">
                        <span>Subtotal</span>
                        <span class="font-semibold text-slate-900">S/ {{ number_format($cart->subtotal, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>IGV</span>
                        <span class="font-semibold text-slate-900">S/ {{ number_format($cart->tax, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-stone-200 pt-3 text-base">
                        <span class="font-semibold text-slate-900">Total</span>
                        <span class="font-black text-orange-700">S/ {{ number_format($cart->total, 2) }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn-primary mt-6 w-full {{ $cart->items->isEmpty() ? 'pointer-events-none opacity-50' : '' }}">Ir al checkout</a>
            </aside>
        </div>
    </section>
@endsection
