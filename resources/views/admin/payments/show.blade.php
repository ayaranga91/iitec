<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Comprobante de {{ $proof->order?->number }}</h1>
                <p class="mt-2 text-sm text-slate-500">Revision de pago y trazabilidad del pedido.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-payment-status-badge :status="$proof->status" />
                <x-order-status-badge :status="$proof->order->status" />
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="grid gap-6 lg:grid-cols-[1fr_0.85fr]">
            <div class="space-y-6">
                <div class="card-panel overflow-hidden">
                    <div class="border-b border-stone-200 p-6">
                        <h2 class="text-xl font-black text-slate-950">Comprobante</h2>
                    </div>
                    @if ($proof->proof_image)
                        <img src="{{ asset('storage/'.$proof->proof_image) }}" alt="Comprobante {{ $proof->order?->number }}" class="w-full object-cover">
                    @else
                        <div class="p-6 text-sm text-slate-500">No se adjunto imagen de comprobante.</div>
                    @endif
                </div>

                <div class="card-panel overflow-hidden">
                    <div class="border-b border-stone-200 p-6">
                        <h2 class="text-xl font-black text-slate-950">Pedido</h2>
                    </div>
                    <div class="divide-y divide-stone-200">
                        @foreach ($proof->order->items as $item)
                            <div class="flex items-start justify-between gap-4 p-6">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $item->product_name }}</p>
                                    <p class="mt-1 text-sm text-slate-500">Cantidad: {{ $item->quantity }}</p>
                                </div>
                                <p class="font-semibold text-slate-900">S/ {{ number_format((float) $item->total, 2) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card-panel p-6">
                    <h2 class="text-xl font-black text-slate-950">Datos del pago</h2>
                    <dl class="mt-5 space-y-3 text-sm text-slate-600">
                        <div class="flex items-start justify-between gap-3">
                            <dt>Cliente</dt>
                            <dd class="font-semibold text-slate-900">{{ $proof->order?->customer_name }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Metodo</dt>
                            <dd class="font-semibold text-slate-900">{{ str_replace('_', ' ', $proof->payment_method) }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Monto</dt>
                            <dd class="font-semibold text-slate-900">S/ {{ number_format((float) $proof->amount, 2) }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Operacion</dt>
                            <dd class="font-semibold text-slate-900">{{ $proof->operation_number ?: 'Sin numero' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Nota cliente</dt>
                            <dd class="max-w-[14rem] text-right font-semibold text-slate-900">{{ $proof->customer_note ?: 'Sin nota' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Revisado por</dt>
                            <dd class="font-semibold text-slate-900">{{ $proof->reviewer?->name ?: 'Pendiente' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="card-panel p-6">
                    <h2 class="text-xl font-black text-slate-950">Validacion administrativa</h2>
                    <form action="{{ route('admin.payments.review', $proof) }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Nota administrativa</label>
                            <textarea name="admin_note" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('admin_note', $proof->admin_note) }}</textarea>
                        </div>
                        <div class="grid gap-3 md:grid-cols-2">
                            <button type="submit" name="action" value="approve" class="inline-flex items-center justify-center rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                Aprobar pago
                            </button>
                            <button type="submit" name="action" value="reject" class="inline-flex items-center justify-center rounded-full bg-rose-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-rose-700">
                                Rechazar pago
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
