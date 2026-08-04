<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Pedidos</h1>
                <p class="mt-2 text-sm text-slate-500">Gestiona compras, estados, cliente, totales e incidencias de stock.</p>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-5">
                <input type="search" name="customer" value="{{ $filters['customer'] ?? '' }}" placeholder="Cliente, correo o numero" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <select name="tipo_comprobante" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los comprobantes</option>
                    @foreach ($receiptTypes as $receiptType)
                        <option value="{{ $receiptType }}" @selected(($filters['tipo_comprobante'] ?? '') === $receiptType)>{{ ucfirst($receiptType) }}</option>
                    @endforeach
                </select>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <div class="flex gap-3 md:col-span-2">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.orders.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="card-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Pedido</th>
                            <th class="px-6 py-4 font-semibold">Cliente</th>
                            <th class="px-6 py-4 font-semibold">Estado</th>
                            <th class="px-6 py-4 font-semibold">Totales</th>
                            <th class="px-6 py-4 font-semibold">Fecha</th>
                            <th class="px-6 py-4 font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($orders as $order)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-950">{{ $order->number }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $order->items->count() }} productos</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">{{ $order->customer_name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $order->customer_email }}</p>
                                    @if ($order->tipo_comprobante)
                                        <p class="mt-1 text-xs text-slate-500">{{ ucfirst($order->tipo_comprobante) }} - {{ $order->numero_documento }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-2">
                                        <x-order-status-badge :status="$order->status" />
                                        <x-payment-status-badge :status="$order->payment_status" />
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">S/ {{ number_format((float) $order->total, 2) }}</p>
                                    <p class="mt-1 text-xs text-slate-500">IGV: S/ {{ number_format((float) $order->tax, 2) }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ optional($order->placed_at)->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Ver detalle</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">No hay pedidos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $orders->links() }}</div>
    </div>
</x-app-layout>
