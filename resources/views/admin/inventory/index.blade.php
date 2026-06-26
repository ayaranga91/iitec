<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Inventario</h1>
                <p class="mt-2 text-sm text-slate-500">Control operativo de stock, ubicacion, costos y alertas.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.inventory.movements.index') }}" class="btn-secondary">Ver movimientos</a>
                <a href="{{ route('admin.inventory.movements.create') }}" class="btn-primary">Registrar movimiento</a>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-[1.5fr_auto_auto]">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar por producto, SKU o ubicacion" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <label class="flex items-center gap-3 rounded-2xl border border-stone-300 px-4 py-3 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="low_stock" value="1" @checked(($filters['low_stock'] ?? false)) class="h-4 w-4 rounded border-stone-300 text-orange-600">
                    Solo stock bajo
                </label>
                <div class="flex gap-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.inventory.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="card-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Producto</th>
                            <th class="px-6 py-4 font-semibold">Stock</th>
                            <th class="px-6 py-4 font-semibold">Ubicacion</th>
                            <th class="px-6 py-4 font-semibold">Costo / Venta</th>
                            <th class="px-6 py-4 font-semibold">Estado</th>
                            <th class="px-6 py-4 font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($products as $product)
                            <tr class="align-top">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-950">{{ $product->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $product->sku }} · {{ $product->category?->name ?: 'Sin categoria' }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-lg font-black text-slate-950">{{ $product->stock }}</p>
                                    <p class="mt-1 text-xs text-slate-500">Min {{ $product->min_stock }} / Max {{ $product->stock_max ?: 'N/A' }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $product->warehouse_location ?: 'Sin ubicacion' }}</td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">Costo S/ {{ number_format((float) $product->cost_price, 2) }}</p>
                                    <p class="mt-1 text-xs text-slate-500">Venta S/ {{ number_format((float) $product->price, 2) }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($product->stock_status === 'out')
                                        <span class="inline-flex rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">Sin stock</span>
                                    @elseif ($product->stock_status === 'low')
                                        <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Alerta minima</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Stock saludable</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.inventory.show', $product) }}" class="inline-flex items-center rounded-xl border border-slate-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Kardex</a>
                                        <a href="{{ route('admin.inventory.movements.create', ['product_id' => $product->id]) }}" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">Movimiento</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">No hay productos para inventario.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $products->links() }}</div>
    </div>
</x-app-layout>
