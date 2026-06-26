<x-app-layout>
    <x-slot name="header">
        <div class="mt-2">
            <h1 class="text-2xl font-black text-slate-950">Registrar movimiento</h1>
            <p class="mt-2 text-sm text-slate-500">Entradas, salidas y ajustes con trazabilidad de responsable.</p>
        </div>
    </x-slot>

    <div class="panel-shell">
        @include('admin.partials.form-errors')

        <form action="{{ route('admin.inventory.movements.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="card-panel p-6" x-data="{ type: '{{ old('type', 'entry') }}' }">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="product_id" class="mb-2 block text-sm font-semibold text-slate-700">Producto</label>
                        <select id="product_id" name="product_id" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            <option value="">Selecciona un producto</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected((string) old('product_id', $selectedProductId) === (string) $product->id)>{{ $product->name }} ({{ $product->sku }}) - Stock {{ $product->stock }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="type" class="mb-2 block text-sm font-semibold text-slate-700">Tipo de movimiento</label>
                        <select id="type" name="type" x-model="type" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                            <option value="entry">Entrada</option>
                            <option value="exit">Salida</option>
                            <option value="adjustment">Ajuste</option>
                        </select>
                    </div>
                    <div x-show="type !== 'adjustment'">
                        <label for="quantity" class="mb-2 block text-sm font-semibold text-slate-700">Cantidad</label>
                        <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    </div>
                    <div x-show="type === 'adjustment'">
                        <label for="adjustment_stock" class="mb-2 block text-sm font-semibold text-slate-700">Stock final del ajuste</label>
                        <input id="adjustment_stock" name="adjustment_stock" type="number" min="0" value="{{ old('adjustment_stock') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label for="reason" class="mb-2 block text-sm font-semibold text-slate-700">Motivo del movimiento</label>
                        <input id="reason" name="reason" type="text" value="{{ old('reason') }}" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm" placeholder="Ejemplo: compra proveedor, venta mostrador, conteo fisico">
                    </div>
                    <div class="md:col-span-2">
                        <label for="notes" class="mb-2 block text-sm font-semibold text-slate-700">Notas</label>
                        <textarea id="notes" name="notes" rows="4" class="w-full rounded-2xl border border-stone-300 px-4 py-3 text-sm">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.inventory.movements.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Guardar movimiento</button>
            </div>
        </form>
    </div>
</x-app-layout>
