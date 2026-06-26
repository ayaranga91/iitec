@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <div class="card-panel p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.35em] text-orange-600">Pedido confirmado</p>
            <h1 class="mt-3 text-4xl font-black text-slate-950">Gracias por tu compra</h1>
            <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">Tu pedido <span class="font-semibold text-slate-900">{{ $order->number }}</span> fue registrado con estado <span class="font-semibold text-slate-900">{{ $order->status_label }}</span>.</p>
            <div class="mt-4 flex flex-wrap gap-3">
                <x-order-status-badge :status="$order->status" />
                <x-payment-status-badge :status="$order->payment_status" />
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_0.8fr]">
                <div class="rounded-3xl border border-stone-200 p-6">
                    <h2 class="text-xl font-black text-slate-950">Resumen</h2>
                    <div class="mt-5 space-y-4">
                        @foreach ($order->items as $item)
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $item->product_name }}</p>
                                    <p class="mt-1 text-sm text-slate-500">Cantidad: {{ $item->quantity }}</p>
                                </div>
                                <p class="font-semibold text-slate-900">S/ {{ number_format((float) $item->total, 2) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-3xl border border-stone-200 p-6">
                    <h2 class="text-xl font-black text-slate-950">Totales</h2>
                    <div class="mt-5 space-y-3 text-sm text-slate-600">
                        <div class="flex items-center justify-between">
                            <span>Subtotal</span>
                            <span class="font-semibold text-slate-900">S/ {{ number_format((float) $order->subtotal, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>IGV</span>
                            <span class="font-semibold text-slate-900">S/ {{ number_format((float) $order->tax, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Total</span>
                            <span class="font-black text-orange-700">S/ {{ number_format((float) $order->total, 2) }}</span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('home') }}" class="btn-secondary">Volver a la tienda</a>
                        @auth
                            <a href="{{ route('customer.orders.show', $order) }}" class="btn-primary">Ver mi pedido</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
