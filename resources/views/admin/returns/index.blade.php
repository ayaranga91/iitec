<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Devoluciones y cambios</h1>
                <p class="mt-2 text-sm text-slate-500">Gestiona solicitudes postventa registradas por clientes.</p>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-5">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <select name="type" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los tipos</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <div class="flex gap-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.returns.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="card-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Pedido / Producto</th>
                            <th class="px-6 py-4 font-semibold">Cliente</th>
                            <th class="px-6 py-4 font-semibold">Tipo</th>
                            <th class="px-6 py-4 font-semibold">Estado</th>
                            <th class="px-6 py-4 font-semibold">Fecha</th>
                            <th class="px-6 py-4 font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($returnRequests as $requestItem)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-950">{{ $requestItem->order->number }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $requestItem->orderItem?->product_name ?: 'Pedido completo' }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $requestItem->user?->name ?: $requestItem->order->customer_name }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $requestItem->type_label }}</td>
                                <td class="px-6 py-4"><x-return-request-status-badge :status="$requestItem->status" /></td>
                                <td class="px-6 py-4 text-slate-600">{{ $requestItem->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.returns.show', $requestItem) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Ver detalle</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">No hay solicitudes registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $returnRequests->links() }}</div>
    </div>
</x-app-layout>
