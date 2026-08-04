<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Pedido {{ $order->number }}</h1>
                <p class="mt-2 text-sm text-slate-500">Detalle comercial, cliente, productos y seguimiento operativo.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-stone-50">Vista imprimible</a>
                <a href="{{ route('admin.orders.pdf', $order) }}" class="inline-flex items-center rounded-xl bg-slate-950 px-3 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Descargar PDF</a>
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
                                @if ($item->variant_name)
                                    <p class="mt-1 text-sm text-slate-500">Variante: {{ $item->variant_name }}</p>
                                @endif
                                <p class="mt-1 text-sm text-slate-500">SKU: {{ $item->product_sku }}</p>
                                @if ($item->variant_sku)
                                    <p class="mt-1 text-sm text-slate-500">SKU variante: {{ $item->variant_sku }}</p>
                                @endif
                                <p class="mt-1 text-sm text-slate-500">Cantidad: {{ $item->quantity }}</p>
                                @if ($item->product)
                                    <div class="mt-3 rounded-2xl border border-stone-200 bg-stone-50 px-4 py-3 text-xs leading-6 text-slate-600">
                                        <p><span class="font-semibold text-slate-800">Proveedor:</span> {{ $item->product->supplier_name ?: 'No registrado' }}</p>
                                        <p><span class="font-semibold text-slate-800">Teléfono:</span> {{ $item->product->supplier_phone ?: 'No registrado' }}</p>
                                        <p><span class="font-semibold text-slate-800">WhatsApp:</span> {{ $item->product->supplier_whatsapp ?: 'No registrado' }}</p>
                                        <p><span class="font-semibold text-slate-800">URL proveedor:</span> {{ $item->product->supplier_product_url ?: 'No registrada' }}</p>
                                        <p><span class="font-semibold text-slate-800">Nota interna:</span> {{ $item->product->supplier_note ?: 'Sin nota' }}</p>
                                    </div>
                                @endif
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
                            <dt>Comprobante</dt>
                            <dd class="font-semibold text-slate-900">{{ $order->receipt_label ?: 'No definido' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Doc. fiscal</dt>
                            <dd class="font-semibold text-slate-900">{{ trim(($order->tipo_documento ? $order->tipo_documento.' ' : '').$order->numero_documento) ?: 'No registrado' }}</dd>
                        </div>
                        @if ($order->tipo_comprobante === 'factura')
                            <div class="flex items-start justify-between gap-3">
                                <dt>Razon social</dt>
                                <dd class="max-w-[15rem] text-right font-semibold text-slate-900">{{ $order->razon_social ?: 'No registrada' }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt>Nombre comercial</dt>
                                <dd class="max-w-[15rem] text-right font-semibold text-slate-900">{{ $order->nombre_comercial ?: 'No registrado' }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt>Direccion fiscal</dt>
                                <dd class="max-w-[15rem] text-right font-semibold text-slate-900">{{ $order->direccion_fiscal ?: 'No registrada' }}</dd>
                            </div>
                        @endif
                        <div class="flex items-start justify-between gap-3">
                            <dt>Telefono</dt>
                            <dd class="font-semibold text-slate-900">{{ $order->phone ?: 'No registrado' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Entrega</dt>
                            <dd class="max-w-[15rem] text-right font-semibold text-slate-900">
                                {{ $order->shipping_method_name ?: str_replace('_', ' ', $order->delivery_method) }}
                                @if ($order->shipping_zone_name)
                                    <span class="mt-1 block text-xs font-medium text-slate-500">{{ $order->shipping_zone_name }}</span>
                                @endif
                                @if ($order->delivery_estimate)
                                    <span class="mt-1 block text-xs font-medium text-slate-500">{{ $order->delivery_estimate }}</span>
                                @endif
                            </dd>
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
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Nota del cambio</label>
                            <textarea name="note" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="Motivo o contexto del cambio de estado...">{{ old('note') }}</textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full">Actualizar estado</button>
                    </form>

                    @if ($order->canBeCancelled())
                        <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" class="mt-4 space-y-4">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Nota de cancelacion</label>
                                <textarea name="note" rows="3" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="Explica por que se cancela el pedido..."></textarea>
                            </div>
                            <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-rose-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-rose-700">
                                Cancelar pedido
                            </button>
                        </form>
                    @endif
                </div>

                <div class="card-panel p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-black text-slate-950">Historial del pedido</h2>
                            <p class="mt-2 text-sm text-slate-500">Linea de tiempo operativa con responsable y notas.</p>
                        </div>
                    </div>

                    <div class="mt-6 space-y-5">
                        @foreach ($order->statusHistories as $history)
                            <div class="relative pl-8">
                                @unless ($loop->last)
                                    <span class="absolute left-[0.6rem] top-6 h-[calc(100%+1.25rem)] w-px bg-stone-200"></span>
                                @endunless
                                <span class="absolute left-0 top-1 inline-flex h-5 w-5 items-center justify-center rounded-full border border-orange-200 bg-orange-50 text-[10px] font-black text-orange-600">{{ $loop->iteration }}</span>
                                <div class="rounded-2xl border border-stone-200 bg-stone-50/80 p-4">
                                    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                @if ($history->previous_status)
                                                    <span class="text-sm text-slate-500">{{ $history->previous_status_label }}</span>
                                                    <span class="text-slate-300">→</span>
                                                @endif
                                                <x-order-status-badge :status="$history->new_status" />
                                            </div>
                                            <p class="mt-2 text-sm font-semibold text-slate-900">
                                                {{ $history->changedByUser?->name ?: 'Sistema / Cliente' }}
                                            </p>
                                            @if ($history->note)
                                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $history->note }}</p>
                                            @endif
                                        </div>
                                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">
                                            {{ $history->created_at->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
