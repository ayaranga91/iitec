<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Solicitud #{{ $returnRequest->id }}</h1>
                <p class="mt-2 text-sm text-slate-500">Detalle, motivo y gestion administrativa de la solicitud.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-return-request-status-badge :status="$returnRequest->status" />
                <x-order-status-badge :status="$returnRequest->order->status" />
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="grid gap-6 lg:grid-cols-[1fr_0.85fr]">
            <div class="space-y-6">
                <div class="card-panel p-6">
                    <h2 class="text-xl font-black text-slate-950">Solicitud del cliente</h2>
                    <dl class="mt-5 space-y-3 text-sm text-slate-600">
                        <div class="flex items-start justify-between gap-3">
                            <dt>Pedido</dt>
                            <dd class="font-semibold text-slate-900">{{ $returnRequest->order->number }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Producto</dt>
                            <dd class="max-w-[16rem] text-right font-semibold text-slate-900">{{ $returnRequest->orderItem?->product_name ?: 'Pedido completo' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Cliente</dt>
                            <dd class="font-semibold text-slate-900">{{ $returnRequest->user?->name ?: $returnRequest->order->customer_name }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Tipo</dt>
                            <dd class="font-semibold text-slate-900">{{ $returnRequest->type_label }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Motivo</dt>
                            <dd class="max-w-[16rem] text-right font-semibold text-slate-900">{{ $returnRequest->reason }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Descripcion</dt>
                            <dd class="max-w-[16rem] text-right font-semibold text-slate-900">{{ $returnRequest->description }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Registrada</dt>
                            <dd class="font-semibold text-slate-900">{{ $returnRequest->created_at->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt>Revisado por</dt>
                            <dd class="font-semibold text-slate-900">{{ $returnRequest->reviewer?->name ?: 'Pendiente' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="card-panel overflow-hidden">
                    <div class="border-b border-stone-200 p-6">
                        <h2 class="text-xl font-black text-slate-950">Pedido relacionado</h2>
                    </div>
                    <div class="divide-y divide-stone-200">
                        @foreach ($returnRequest->order->items as $item)
                            <div class="flex items-start justify-between gap-4 p-6 {{ $returnRequest->order_item_id === $item->id ? 'bg-amber-50/40' : '' }}">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $item->product_name }}</p>
                                    @if ($item->variant_name)
                                        <p class="mt-1 text-sm text-slate-500">Variante: {{ $item->variant_name }}</p>
                                    @endif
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
                    <h2 class="text-xl font-black text-slate-950">Gestion administrativa</h2>
                    <form action="{{ route('admin.returns.update', $returnRequest) }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected($returnRequest->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Nota administrativa</label>
                            <textarea name="admin_note" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('admin_note', $returnRequest->admin_note) }}</textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full">Actualizar solicitud</button>
                    </form>
                </div>

                <div class="card-panel p-6">
                    <h2 class="text-xl font-black text-slate-950">Estado actual</h2>
                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <x-return-request-status-badge :status="$returnRequest->status" />
                        <p class="text-sm text-slate-500">
                            {{ $returnRequest->reviewed_at ? 'Ultima revision: '.$returnRequest->reviewed_at->format('d/m/Y H:i') : 'Pendiente de revision' }}
                        </p>
                    </div>
                    @if ($returnRequest->admin_note)
                        <p class="mt-4 text-sm leading-7 text-slate-600">{{ $returnRequest->admin_note }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
