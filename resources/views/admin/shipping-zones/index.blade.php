<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Zonas de envio</h1>
                <p class="mt-2 text-sm text-slate-500">Define costos por departamento, provincia o distrito.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.shipping-methods.index') }}" class="btn-secondary">Ver metodos</a>
                <a href="{{ route('admin.shipping-zones.create') }}" class="btn-primary">Nueva zona</a>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-4">
                <input type="search" name="department" value="{{ $filters['department'] ?? '' }}" placeholder="Buscar por departamento" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activas</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivas</option>
                </select>
                <div class="flex gap-3 md:col-span-2">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.shipping-zones.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($zones->count())
            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Zona</th>
                                <th class="px-6 py-4 font-semibold">Cobertura</th>
                                <th class="px-6 py-4 font-semibold">Costo</th>
                                <th class="px-6 py-4 font-semibold">Envio gratis</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($zones as $zone)
                                <tr>
                                    <td class="px-6 py-4 font-semibold text-slate-950">{{ $zone->name }}</td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <div>{{ $zone->department }}</div>
                                        <div class="mt-1 text-xs text-slate-500">{{ $zone->province ?: 'Todas las provincias' }} / {{ $zone->district ?: 'Todos los distritos' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">S/ {{ number_format((float) $zone->cost, 2) }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $zone->free_from ? 'Desde S/ '.number_format((float) $zone->free_from, 2) : 'No aplica' }}</td>
                                    <td class="px-6 py-4"><x-admin.status-badge :active="$zone->is_active" /></td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.shipping-zones.edit', $zone) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                            <form action="{{ route('admin.shipping-zones.toggle', $zone) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">
                                                    {{ $zone->is_active ? 'Inactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                            <x-admin.delete-button :action="route('admin.shipping-zones.destroy', $zone)" message="Se eliminara la zona {{ $zone->name }}. Si fue usada en pedidos, la accion sera bloqueada." />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $zones->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin zonas de envio" description="Crea la primera zona para calcular costos por ubicacion." />
        @endif
    </div>
</x-app-layout>
