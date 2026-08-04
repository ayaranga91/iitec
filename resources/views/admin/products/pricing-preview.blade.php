<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Vista previa de recálculo</h1>
                <p class="mt-2 text-sm text-slate-500">Revisa el impacto antes de aplicar precios automáticos al catálogo.</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="btn-secondary">Volver a productos</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <div class="grid gap-4 md:grid-cols-4">
                <div class="rounded-2xl bg-stone-50 p-4 text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">Categoría</p>
                    <p class="mt-2">{{ optional($options['categories']->firstWhere('id', $filters['category_id'] ?? null))->name ?: 'Todas' }}</p>
                </div>
                <div class="rounded-2xl bg-stone-50 p-4 text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">Marca</p>
                    <p class="mt-2">{{ optional($options['brands']->firstWhere('id', $filters['brand_id'] ?? null))->name ?: 'Todas' }}</p>
                </div>
                <div class="rounded-2xl bg-stone-50 p-4 text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">Etiqueta</p>
                    <p class="mt-2">{{ optional($options['tags']->firstWhere('id', $filters['tag_id'] ?? null))->name ?: 'Todas' }}</p>
                </div>
                <div class="rounded-2xl bg-stone-50 p-4 text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">Alcance</p>
                    <p class="mt-2">{{ !empty($filters['manual_only']) ? 'Solo automáticos' : 'Todos los productos' }}{{ !empty($filters['include_variants']) ? ' + variantes' : '' }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.products.pricing.apply') }}" method="POST" class="space-y-6">
            @csrf
            @foreach ($filters as $key => $value)
                @if (is_bool($value))
                    <input type="hidden" name="{{ $key }}" value="{{ $value ? 1 : 0 }}">
                @elseif ($value !== null && $value !== '')
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach

            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Producto</th>
                                <th class="px-6 py-4 font-semibold">Costo</th>
                                <th class="px-6 py-4 font-semibold">Precio anterior</th>
                                <th class="px-6 py-4 font-semibold">Nuevo precio</th>
                                <th class="px-6 py-4 font-semibold">Utilidad</th>
                                <th class="px-6 py-4 font-semibold">Regla</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @forelse ($rows as $row)
                                @php($preview = $row['product_preview'])
                                <tr class="align-top">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-950">{{ $row['product']->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $row['product']->sku }}</p>
                                        @if ($preview['is_manual'])
                                            <p class="mt-2 inline-flex rounded-full bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-600">Precio manual</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">S/ {{ number_format((float) ($preview['cost'] ?? 0), 2) }}</td>
                                    <td class="px-6 py-4">S/ {{ number_format((float) ($preview['old_price'] ?? 0), 2) }}</td>
                                    <td class="px-6 py-4 font-semibold text-emerald-700">{{ $preview['new_price'] !== null ? 'S/ '.number_format((float) $preview['new_price'], 2) : 'Sin regla' }}</td>
                                    <td class="px-6 py-4">{{ $preview['profit_percentage'] !== null ? number_format((float) $preview['profit_percentage'], 2).' %' : '-' }}</td>
                                    <td class="px-6 py-4">{{ $preview['rule_name'] ?: '-' }}</td>
                                </tr>

                                @foreach ($row['variant_previews'] as $variantPreview)
                                    <tr class="bg-stone-50/60 text-sm">
                                        <td class="px-6 py-4 pl-10 text-slate-700">Variante: {{ $variantPreview['variant']->sku }}</td>
                                        <td class="px-6 py-4">S/ {{ number_format((float) ($variantPreview['cost'] ?? 0), 2) }}</td>
                                        <td class="px-6 py-4">S/ {{ number_format((float) ($variantPreview['old_price'] ?? 0), 2) }}</td>
                                        <td class="px-6 py-4 font-semibold text-emerald-700">{{ $variantPreview['new_price'] !== null ? 'S/ '.number_format((float) $variantPreview['new_price'], 2) : 'Sin regla' }}</td>
                                        <td class="px-6 py-4">{{ $variantPreview['profit_percentage'] !== null ? number_format((float) $variantPreview['profit_percentage'], 2).' %' : '-' }}</td>
                                        <td class="px-6 py-4">{{ $variantPreview['rule_name'] ?: '-' }}</td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">No hay productos que coincidan con los filtros seleccionados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="btn-secondary">Cancelar</a>
                <button type="submit" class="btn-primary">Aplicar cambios</button>
            </div>
        </form>
    </div>
</x-app-layout>
