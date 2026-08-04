@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="store-surface p-8 lg:p-10">
            <p class="section-kicker">Pedido confirmado</p>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">Gracias por tu compra</h1>
            <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">
                Tu pedido <span class="font-semibold text-slate-900">{{ $order->number }}</span> fue registrado con estado <span class="font-semibold text-slate-900">{{ $order->status_label }}</span>.
            </p>
            <div class="mt-5 flex flex-wrap gap-3">
                <x-order-status-badge :status="$order->status" />
                <x-payment-status-badge :status="$order->payment_status" />
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_0.8fr]">
                <div class="rounded-[1.75rem] border border-slate-200 p-6">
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

                <div class="rounded-[1.75rem] border border-slate-200 p-6">
                    <h2 class="text-xl font-black text-slate-950">Totales</h2>
                    <div class="mt-5 space-y-3 text-sm text-slate-600">
                        <div class="flex items-center justify-between">
                            <span>Subtotal</span>
                            <span class="font-semibold text-slate-900">S/ {{ number_format((float) $order->subtotal, 2) }}</span>
                        </div>
                        @if ((float) $order->discount_total > 0)
                            <div class="flex items-center justify-between">
                                <span>Descuento{{ $order->coupon_code ? ' ('.$order->coupon_code.')' : '' }}</span>
                                <span class="font-semibold text-emerald-700">- S/ {{ number_format((float) $order->discount_total, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between">
                            <span>IGV</span>
                            <span class="font-semibold text-slate-900">S/ {{ number_format((float) $order->tax, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Envio</span>
                            <span class="font-semibold text-slate-900">S/ {{ number_format((float) $order->shipping, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Total</span>
                            <span class="text-2xl font-black text-slate-950">S/ {{ number_format((float) $order->total, 2) }}</span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('home') }}" class="btn-secondary">Volver a la tienda</a>
                        @auth
                            <a href="{{ route('customer.orders.show', $order) }}" class="btn-primary">Ver mi pedido</a>
                        @endauth
                    </div>
                    <div class="mt-6 rounded-[1.5rem] border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                        <p class="font-semibold text-slate-900">{{ $order->shipping_method_name ?: str_replace('_', ' ', $order->delivery_method) }}</p>
                        <p class="mt-1">{{ $order->shipping_zone_name ?: ($order->delivery_method === 'recojo_tienda' ? 'Recojo sin costo' : 'Zona general') }}</p>
                        @if ($order->delivery_estimate)
                            <p class="mt-1">Estimado: {{ $order->delivery_estimate }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
