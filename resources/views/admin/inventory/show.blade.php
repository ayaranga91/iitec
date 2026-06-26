<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Kardex de {{ $product->name }}</h1>
                <p class="mt-2 text-sm text-slate-500">Historial basico de entradas, salidas y ajustes del producto.</p>
            </div>
            <a href="{{ route('admin.inventory.movements.create', ['product_id' => $product->id]) }}" class="btn-primary">Registrar movimiento</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="grid gap-6 lg:grid-cols-4">
            <div class="card-panel p-6">
                <p class="text-sm text-slate-500">Stock actual</p>
                <p class="mt-2 text-3xl font-black text-slate-950">{{ $product->stock }}</p>
            </div>
            <div class="card-panel p-6">
                <p class="text-sm text-slate-500">Stock minimo</p>
                <p class="mt-2 text-3xl font-black text-slate-950">{{ $product->min_stock }}</p>
            </div>
            <div class="card-panel p-6">
                <p class="text-sm text-slate-500">Stock maximo</p>
                <p class="mt-2 text-3xl font-black text-slate-950">{{ $product->stock_max ?: 'N/A' }}</p>
            </div>
            <div class="card-panel p-6">
                <p class="text-sm text-slate-500">Ubicacion</p>
                <p class="mt-2 text-xl font-black text-slate-950">{{ $product->warehouse_location ?: 'Sin definir' }}</p>
            </div>
        </div>

        <div class="card-panel overflow-hidden">
            <div class="flex items-center justify-between border-b border-stone-200 px-6 py-5">
                <div>
                    <h2 class="text-xl font-black text-slate-950">Movimientos</h2>
                    <p class="mt-1 text-sm text-slate-500">Cada registro deja trazabilidad de responsable y stock final.</p>
                </div>
                <a href="{{ route('admin.inventory.movements.index', ['product_id' => $product->id]) }}" class="btn-secondary">Ver historial completo</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Fecha</th>
                            <th class="px-6 py-4 font-semibold">Tipo</th>
                            <th class="px-6 py-4 font-semibold">Cantidad</th>
                            <th class="px-6 py-4 font-semibold">De / A</th>
                            <th class="px-6 py-4 font-semibold">Motivo</th>
                            <th class="px-6 py-4 font-semibold">Responsable</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($product->inventoryMovements as $movement)
                            <tr>
                                <td class="px-6 py-4 text-slate-600">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $movement->type === 'entry' ? 'bg-emerald-100 text-emerald-700' : ($movement->type === 'exit' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                        {{ $movement->type === 'entry' ? 'Entrada' : ($movement->type === 'exit' ? 'Salida' : 'Ajuste') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $movement->quantity }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $movement->previous_stock }} → {{ $movement->new_stock }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $movement->reason }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $movement->user?->name ?: 'Sistema' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">Aun no hay movimientos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
