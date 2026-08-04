<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Vista previa del importador maestro</h1>
                <p class="mt-2 text-sm text-slate-500">Archivo: {{ $file_name }}. Revisa acciones, precios calculados y errores antes de importar.</p>
            </div>
            <a href="{{ route('admin.master-import.index') }}" class="btn-secondary">Volver</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="grid gap-4 md:grid-cols-4">
            <div class="card-panel p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Filas</p>
                <p class="mt-2 text-2xl font-black text-slate-950">{{ $summary['total_rows'] }}</p>
            </div>
            <div class="card-panel p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Crear</p>
                <p class="mt-2 text-2xl font-black text-emerald-700">{{ $summary['creations'] }}</p>
            </div>
            <div class="card-panel p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Actualizar</p>
                <p class="mt-2 text-2xl font-black text-sky-700">{{ $summary['updates'] }}</p>
            </div>
            <div class="card-panel p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Errores críticos</p>
                <p class="mt-2 text-2xl font-black {{ $summary['critical_errors'] > 0 ? 'text-rose-700' : 'text-emerald-700' }}">{{ $summary['critical_errors'] }}</p>
            </div>
        </div>

        <div class="card-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Fila</th>
                            <th class="px-6 py-4 font-semibold">Acción</th>
                            <th class="px-6 py-4 font-semibold">Producto</th>
                            <th class="px-6 py-4 font-semibold">Precio</th>
                            <th class="px-6 py-4 font-semibold">Stock</th>
                            <th class="px-6 py-4 font-semibold">Estructura</th>
                            <th class="px-6 py-4 font-semibold">Validación</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach ($rows as $row)
                            <tr class="align-top">
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $row['line'] }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2 py-1 text-[11px] font-semibold {{ $row['action'] === 'crear' ? 'bg-emerald-100 text-emerald-700' : 'bg-sky-100 text-sky-700' }}">
                                        {{ ucfirst($row['action']) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-950">{{ $row['name'] ?: 'Sin nombre' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $row['sku'] ?: 'Sin SKU' }}</p>
                                    <p class="mt-2 text-xs text-slate-500">{{ $row['category'] ?: 'Sin categoría' }} · {{ $row['brand'] ?: 'Sin marca' }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">{{ $row['calculated_price'] !== null ? 'S/ '.number_format((float) $row['calculated_price'], 2) : 'Sin cálculo' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $row['use_manual_price'] ? 'Manual' : ($row['pricing_rule'] ?: 'Sin regla') }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-700">{{ $row['stock'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">
                                    <p>Tags: {{ count($row['tags']) }}</p>
                                    <p class="mt-1">Atributos: {{ $row['attributes_count'] }}</p>
                                    <p class="mt-1">Variantes: {{ $row['variants_count'] }}</p>
                                    <p class="mt-1">Media: {{ $row['media_count'] }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($row['errors'])
                                        <div class="space-y-2">
                                            @foreach ($row['errors'] as $error)
                                                <p class="rounded-2xl bg-rose-50 px-3 py-2 text-xs text-rose-700">{{ $error }}</p>
                                            @endforeach
                                        </div>
                                    @elseif ($row['warnings'])
                                        <div class="space-y-2">
                                            @foreach ($row['warnings'] as $warning)
                                                <p class="rounded-2xl bg-amber-50 px-3 py-2 text-xs text-amber-700">{{ $warning }}</p>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="inline-flex rounded-full bg-emerald-100 px-2 py-1 text-[11px] font-semibold text-emerald-700">Listo para importar</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.master-import.index') }}" class="btn-secondary">Cancelar</a>
            @if ($summary['critical_errors'] === 0)
                <form action="{{ route('admin.master-import.apply') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <button type="submit" class="btn-primary">Aplicar importación</button>
                </form>
            @else
                <button type="button" disabled class="inline-flex cursor-not-allowed items-center justify-center rounded-full bg-stone-300 px-5 py-3 text-sm font-semibold text-white">Corrige errores para importar</button>
            @endif
        </div>
    </div>
</x-app-layout>
