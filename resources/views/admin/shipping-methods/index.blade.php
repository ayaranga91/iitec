<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Metodos de envio</h1>
                <p class="mt-2 text-sm text-slate-500">Configura delivery, recojo en tienda y envio gratis.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.shipping-zones.index') }}" class="btn-secondary">Ver zonas</a>
                <a href="{{ route('admin.shipping-methods.create') }}" class="btn-primary">Nuevo metodo</a>
            </div>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-4">
                <select name="type" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los tipos</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ $type === 'pickup' ? 'Recojo' : 'Delivery' }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activos</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivos</option>
                </select>
                <div class="flex gap-3 md:col-span-2">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.shipping-methods.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($methods->count())
            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Metodo</th>
                                <th class="px-6 py-4 font-semibold">Tipo</th>
                                <th class="px-6 py-4 font-semibold">Costo</th>
                                <th class="px-6 py-4 font-semibold">Envio gratis</th>
                                <th class="px-6 py-4 font-semibold">Tiempo</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($methods as $method)
                                <tr>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-950">{{ $method->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $method->slug }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $method->type === 'pickup' ? 'Recojo' : 'Delivery' }}</td>
                                    <td class="px-6 py-4 text-slate-600">S/ {{ number_format((float) $method->base_cost, 2) }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $method->free_from ? 'Desde S/ '.number_format((float) $method->free_from, 2) : 'No aplica' }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $method->estimated_time ?: 'Sin definir' }}</td>
                                    <td class="px-6 py-4"><x-admin.status-badge :active="$method->is_active" /></td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.shipping-methods.edit', $method) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                            <form action="{{ route('admin.shipping-methods.toggle', $method) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">
                                                    {{ $method->is_active ? 'Inactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                            <x-admin.delete-button :action="route('admin.shipping-methods.destroy', $method)" message="Se eliminara el metodo {{ $method->name }}. Si ya fue usado en pedidos, la accion sera bloqueada." />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $methods->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin metodos de envio" description="Crea el primer metodo de entrega para activar el checkout logístico." />
        @endif
    </div>
</x-app-layout>
