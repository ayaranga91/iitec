<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Reglas de precios</h1>
                <p class="mt-2 text-sm text-slate-500">Automatiza precios según costo, utilidad y redondeo comercial.</p>
            </div>
            <a href="{{ route('admin.pricing-rules.create') }}" class="btn-primary">Nueva regla</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="flex flex-wrap gap-3">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activas</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivas</option>
                </select>
                <button class="btn-primary" type="submit">Filtrar</button>
                <a href="{{ route('admin.pricing-rules.index') }}" class="btn-secondary">Limpiar</a>
            </form>
        </div>

        <div class="card-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Regla</th>
                            <th class="px-6 py-4 font-semibold">Rango</th>
                            <th class="px-6 py-4 font-semibold">Utilidad</th>
                            <th class="px-6 py-4 font-semibold">Redondeo</th>
                            <th class="px-6 py-4 font-semibold">Estado</th>
                            <th class="px-6 py-4 font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($rules as $rule)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-950">{{ $rule->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">Orden {{ $rule->sort_order }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-700">
                                    S/ {{ number_format((float) $rule->min_cost, 2) }}
                                    <span class="text-slate-400">→</span>
                                    {{ $rule->max_cost !== null ? 'S/ '.number_format((float) $rule->max_cost, 2) : 'Sin tope' }}
                                </td>
                                <td class="px-6 py-4 text-slate-700">{{ $rule->profit_type === 'percent' ? number_format((float) $rule->profit_value, 2).' %' : 'S/ '.number_format((float) $rule->profit_value, 2) }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $rule->round_to }}</td>
                                <td class="px-6 py-4"><x-admin.status-badge :active="$rule->is_active" on="Activa" off="Inactiva" /></td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.pricing-rules.edit', $rule) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                        <form action="{{ route('admin.pricing-rules.toggle', $rule) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">
                                                {{ $rule->is_active ? 'Inactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                        <x-admin.delete-button :action="route('admin.pricing-rules.destroy', $rule)" message="Se eliminará la regla {{ $rule->name }}." />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">Aún no existen reglas de precios.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $rules->links() }}</div>
    </div>
</x-app-layout>
