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
                    <a href="{{ route('customer.orders.print', $order) }}" target="_blank" class="inline-flex items-center rounded-full border border-stone-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-stone-50">Vista imprimible</a>
                    <a href="{{ route('customer.orders.pdf', $order) }}" class="inline-flex items-center rounded-full bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Descargar PDF</a>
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

        <div class="card-panel p-6">
            <h2 class="text-xl font-black text-slate-950">Linea de tiempo</h2>
            <div class="mt-6 space-y-5">
                @foreach ($order->statusHistories as $history)
                    <div class="relative pl-8">
                        @unless ($loop->last)
                            <span class="absolute left-[0.6rem] top-6 h-[calc(100%+1.25rem)] w-px bg-stone-200"></span>
                        @endunless
                        <span class="absolute left-0 top-1 inline-flex h-5 w-5 items-center justify-center rounded-full border border-orange-200 bg-orange-50 text-[10px] font-black text-orange-600">{{ $loop->iteration }}</span>
                        <div class="rounded-2xl border border-stone-200 bg-white p-4">
                            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($history->previous_status)
                                        <span class="text-sm text-slate-500">{{ $history->previous_status_label }}</span>
                                        <span class="text-slate-300">→</span>
                                    @endif
                                    <x-order-status-badge :status="$history->new_status" />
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
                                @if ($item->variant_name)
                                    <p class="mt-1 text-sm text-slate-500">Variante: {{ $item->variant_name }}</p>
                                @endif
                                <p class="mt-1 text-sm text-slate-500">SKU: {{ $item->product_sku }}</p>
                                @if ($item->variant_sku)
                                    <p class="mt-1 text-sm text-slate-500">SKU variante: {{ $item->variant_sku }}</p>
                                @endif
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
                            <dd class="max-w-[14rem] text-right font-semibold text-slate-900">
                                {{ $order->shipping_method_name ?: str_replace('_', ' ', $order->delivery_method) }}
                                @if ($order->shipping_zone_name)
                                    <span class="mt-1 block text-xs font-medium text-slate-500">{{ $order->shipping_zone_name }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Pago</dt>
                            <dd class="font-semibold text-slate-900">{{ str_replace('_', ' ', $order->payment_method) }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Comprobante</dt>
                            <dd class="font-semibold text-slate-900">{{ $order->receipt_label ?: 'No definido' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Documento fiscal</dt>
                            <dd class="font-semibold text-slate-900">{{ trim(($order->tipo_documento ? $order->tipo_documento.' ' : '').$order->numero_documento) ?: 'No registrado' }}</dd>
                        </div>
                        @if ($order->tipo_comprobante === 'factura')
                            <div class="flex items-start justify-between gap-3">
                                <dt>Razon social</dt>
                                <dd class="max-w-[14rem] text-right font-semibold text-slate-900">{{ $order->razon_social ?: 'No registrada' }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt>Direccion fiscal</dt>
                                <dd class="max-w-[14rem] text-right font-semibold text-slate-900">{{ $order->direccion_fiscal ?: 'No registrada' }}</dd>
                            </div>
                        @endif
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

                @if ($order->status === \App\Models\Order::STATUS_DELIVERED)
                    <div class="card-panel p-6">
                        <h2 class="text-xl font-black text-slate-950">Devoluciones y cambios</h2>
                        <p class="mt-2 text-sm text-slate-500">Si tu pedido llego entregado, puedes registrar una solicitud por producto.</p>

                        <form action="{{ route('customer.orders.returns.store', $order) }}" method="POST" class="mt-5 space-y-4">
                            @csrf
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Producto del pedido</label>
                                <select name="order_item_id" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                    <option value="">Pedido completo</option>
                                    @foreach ($order->items as $item)
                                        <option value="{{ $item->id }}" @selected(old('order_item_id') == $item->id)>{{ $item->product_name }}{{ $item->variant_name ? ' - '.$item->variant_name : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid gap-4 md:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Tipo</label>
                                    <select name="type" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                                        <option value="devolucion" @selected(old('type') === 'devolucion')>Devolucion</option>
                                        <option value="cambio" @selected(old('type') === 'cambio')>Cambio</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-slate-700">Motivo</label>
                                    <input name="reason" type="text" value="{{ old('reason') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="Producto defectuoso, talla incorrecta, etc.">
                                </div>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Descripcion</label>
                                <textarea name="description" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="Describe el inconveniente o el cambio solicitado...">{{ old('description') }}</textarea>
                            </div>
                            <button type="submit" class="btn-primary w-full">Solicitar devolucion/cambio</button>
                        </form>

                        @if ($order->returnRequests->isNotEmpty())
                            <div class="mt-6 space-y-3 border-t border-stone-200 pt-6">
                                @foreach ($order->returnRequests as $returnRequest)
                                    <div class="rounded-2xl border border-stone-200 bg-stone-50/70 p-4">
                                        <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                                            <div>
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="text-sm font-semibold text-slate-900">{{ $returnRequest->type_label }}</span>
                                                    <x-return-request-status-badge :status="$returnRequest->status" />
                                                </div>
                                                <p class="mt-2 text-sm font-medium text-slate-700">{{ $returnRequest->orderItem?->product_name ?: 'Pedido completo' }}</p>
                                                <p class="mt-1 text-sm text-slate-500">{{ $returnRequest->reason }}</p>
                                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $returnRequest->description }}</p>
                                                @if ($returnRequest->admin_note)
                                                    <p class="mt-2 text-sm leading-6 text-slate-600"><span class="font-semibold text-slate-800">Respuesta admin:</span> {{ $returnRequest->admin_note }}</p>
                                                @endif
                                            </div>
                                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">{{ $returnRequest->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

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
            </div>
        </div>
    </div>
@endsection
