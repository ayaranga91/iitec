<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Pedido {{ $order->number }}</h1>
                <p class="mt-2 text-sm text-slate-500">Detalle comercial, cliente, productos y seguimiento operativo.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-order-status-badge :status="$order->status" />
                <x-payment-status-badge :status="$order->payment_status" />
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="grid gap-6 lg:grid-cols-[1fr_0.85fr]">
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
                            <div class="text-right">
                                <p class="font-semibold text-slate-900">S/ {{ number_format((float) $item->unit_price, 2) }}</p>
                                <p class="mt-1 text-sm text-slate-500">Total: S/ {{ number_format((float) $item->total, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="card-panel p-6">
                    <h2 class="text-xl font-black text-slate-950">Cliente</h2>
                    <dl class="mt-5 space-y-3 text-sm text-slate-600">
                        <div class="flex items-start justify-between gap-3">
                            <dt>Nombre</dt>
                            <dd class="font-semibold text-slate-900">{{ $order->customer_name }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Correo</dt>
                            <dd class="font-semibold text-slate-900">{{ $order->customer_email }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Documento</dt>
                            <dd class="font-semibold text-slate-900">{{ trim(($order->document_type ? $order->document_type.' ' : '').$order->document_number) ?: 'No registrado' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Telefono</dt>
                            <dd class="font-semibold text-slate-900">{{ $order->phone ?: 'No registrado' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Entrega</dt>
                            <dd class="font-semibold text-slate-900">{{ str_replace('_', ' ', $order->delivery_method) }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Estado de pago</dt>
                            <dd><x-payment-status-badge :status="$order->payment_status" /></dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Direccion</dt>
                            <dd class="max-w-[15rem] text-right font-semibold text-slate-900">{{ $order->shippingAddress?->single_line ?: $order->address_line_1 ?: 'Recojo en tienda' }}</dd>
                        </div>
                    </dl>
                </div>

                @if ($order->paymentProof)
                    <div class="card-panel p-6">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h2 class="text-xl font-black text-slate-950">Pago manual</h2>
                                <p class="mt-2 text-sm text-slate-500">Comprobante y revision administrativa.</p>
                            </div>
                            <a href="{{ route('admin.payments.show', $order->paymentProof) }}" class="btn-secondary">Ver comprobante</a>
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

                <div class="card-panel p-6">
                    <h2 class="text-xl font-black text-slate-950">Estado del pedido</h2>
                    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-primary w-full">Actualizar estado</button>
                    </form>

                    @if ($order->canBeCancelled())
                        <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" class="mt-4">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-rose-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-rose-700">
                                Cancelar pedido
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
