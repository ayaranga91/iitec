<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Movimientos de inventario</h1>
                <p class="mt-2 text-sm text-slate-500">Historial consolidado de entradas, salidas y ajustes.</p>
            </div>
            <a href="{{ route('admin.inventory.movements.create') }}" class="btn-primary">Nuevo movimiento</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-4">
                <select name="product_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los productos</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected((string) ($filters['product_id'] ?? '') === (string) $product->id)>{{ $product->name }} ({{ $product->sku }})</option>
                    @endforeach
                </select>
                <select name="type" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los tipos</option>
                    <option value="entry" @selected(($filters['type'] ?? '') === 'entry')>Entradas</option>
                    <option value="exit" @selected(($filters['type'] ?? '') === 'exit')>Salidas</option>
                    <option value="adjustment" @selected(($filters['type'] ?? '') === 'adjustment')>Ajustes</option>
                </select>
                <div class="flex gap-3 md:col-span-2">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.inventory.movements.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="card-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Fecha</th>
                            <th class="px-6 py-4 font-semibold">Producto</th>
                            <th class="px-6 py-4 font-semibold">Tipo</th>
                            <th class="px-6 py-4 font-semibold">Cantidad</th>
                            <th class="px-6 py-4 font-semibold">Stock</th>
                            <th class="px-6 py-4 font-semibold">Responsable</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($movements as $movement)
                            <tr>
                                <td class="px-6 py-4 text-slate-600">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-950">{{ $movement->product?->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $movement->reason }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $movement->type }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $movement->quantity }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $movement->previous_stock }} → {{ $movement->new_stock }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $movement->user?->name ?: 'Sistema' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">No hay movimientos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $movements->links() }}</div>
    </div>
</x-app-layout>
