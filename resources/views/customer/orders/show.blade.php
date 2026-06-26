@extends('layouts.customer')

@section('content')
    <div class="space-y-6">
        <div class="card-panel p-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                <div>
                    <p class="section-kicker">Pedido</p>
                    <h1 class="mt-2 text-3xl font-black text-slate-950">{{ $order->number }}</h1>
                    <p class="mt-2 text-sm text-slate-500">{{ optional($order->placed_at)->format('d/m/Y H:i') }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <x-order-status-badge :status="$order->status" />
                    <x-payment-status-badge :status="$order->payment_status" />
                </div>
            </div>
        </div>

        <div class="card-panel p-6">
            <h2 class="text-xl font-black text-slate-950">Seguimiento</h2>
            <div class="mt-6 grid gap-3 md:grid-cols-6">
                @foreach (\App\Models\Order::STATUS_FLOW as $step)
                    <div class="rounded-2xl border px-4 py-4 text-center {{ $order->status !== \App\Models\Order::STATUS_CANCELLED && array_search($step, \App\Models\Order::STATUS_FLOW, true) <= $order->status_step_index ? 'border-orange-200 bg-orange-50 text-orange-700' : 'border-stone-200 text-slate-400' }}">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em]">{{ $step }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_0.8fr]">
            <div class="card-panel overflow-hidden">
                <div class="border-b border-stone-200 p-6">
                    <h2 class="text-xl font-black text-slate-950">Productos</h2>
                </div>
                <div class="divide-y divide-stone-200">
                    @foreach ($order->items as $item)
                        <div class="flex items-start justify-between gap-4 p-6">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $item->product_name }}</p>
                                <p class="mt-1 text-sm text-slate-500">SKU: {{ $item->product_sku }}</p>
                                <p class="mt-1 text-sm text-slate-500">Cantidad: {{ $item->quantity }}</p>
                            </div>
                            <p class="font-semibold text-slate-900">S/ {{ number_format((float) $item->total, 2) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="card-panel p-6">
                    <h2 class="text-xl font-black text-slate-950">Datos del pedido</h2>
                    <dl class="mt-5 space-y-3 text-sm text-slate-600">
                        <div class="flex items-start justify-between gap-3">
                            <dt>Cliente</dt>
                            <dd class="font-semibold text-slate-900">{{ $order->customer_name }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Correo</dt>
                            <dd class="font-semibold text-slate-900">{{ $order->customer_email }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Entrega</dt>
                            <dd class="font-semibold text-slate-900">{{ str_replace('_', ' ', $order->delivery_method) }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Pago</dt>
                            <dd class="font-semibold text-slate-900">{{ str_replace('_', ' ', $order->payment_method) }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Estado de pago</dt>
                            <dd><x-payment-status-badge :status="$order->payment_status" /></dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Direccion</dt>
                            <dd class="max-w-[14rem] text-right font-semibold text-slate-900">{{ $order->shippingAddress?->single_line ?: $order->address_line_1 }}</dd>
                        </div>
                    </dl>
                </div>

                @if ($order->paymentProof?->status === 'rechazado')
                    <div class="card-panel border border-rose-200 bg-rose-50 p-6">
                        <h2 class="text-xl font-black text-rose-800">Comprobante rechazado</h2>
                        <p class="mt-3 text-sm leading-7 text-rose-700">{{ $order->paymentProof->admin_note ?: 'El administrador solicito una nueva carga del comprobante.' }}</p>
                    </div>
                @endif

                @if ($order->acceptsPaymentProof())
                    <div class="card-panel p-6">
                        <h2 class="text-xl font-black text-slate-950">{{ $order->paymentProof ? 'Reemplazar comprobante' : 'Subir comprobante' }}</h2>
                        <form action="{{ route('customer.orders.payment-proof.store', $order) }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                            @csrf
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Monto enviado</label>
                                <input name="amount" type="number" step="0.01" min="0" value="{{ old('amount', $order->paymentProof?->amount ?: $order->total) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Numero de operacion</label>
                                <input name="operation_number" type="text" value="{{ old('operation_number', $order->paymentProof?->operation_number) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Comprobante</label>
                                <input name="proof_image" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-2xl border border-dashed border-stone-300 px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Nota</label>
                                <textarea name="customer_note" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('customer_note', $order->paymentProof?->customer_note) }}</textarea>
                            </div>
                            <button type="submit" class="btn-primary w-full">Enviar comprobante</button>
                        </form>
                    </div>
                @elseif ($order->paymentProof)
                    <div class="card-panel p-6">
                        <h2 class="text-xl font-black text-slate-950">Comprobante enviado</h2>
                        <div class="mt-4 flex items-center gap-3">
                            <x-payment-status-badge :status="$order->paymentProof->status" />
                            <p class="text-sm text-slate-500">Operacion: {{ $order->paymentProof->operation_number ?: 'Sin numero' }}</p>
                        </div>
                    </div>
                @endif

                <div class="card-panel p-6">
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
                </div>
            </div>
        </div>
    </div>
@endsection
