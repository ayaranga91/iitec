<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Cupones</h1>
                <p class="mt-2 text-sm text-slate-500">Descuentos aplicables al carrito y al pedido final.</p>
            </div>
            <a href="{{ route('admin.coupons.create') }}" class="btn-primary">Nuevo cupon</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-4">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar por codigo o nombre" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activos</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivos</option>
                </select>
                <select name="validity" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Toda vigencia</option>
                    <option value="vigente" @selected(($filters['validity'] ?? '') === 'vigente')>Vigentes</option>
                    <option value="programado" @selected(($filters['validity'] ?? '') === 'programado')>Programados</option>
                    <option value="vencido" @selected(($filters['validity'] ?? '') === 'vencido')>Vencidos</option>
                </select>
                <div class="flex gap-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.coupons.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($coupons->count())
            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Cupon</th>
                                <th class="px-6 py-4 font-semibold">Descuento</th>
                                <th class="px-6 py-4 font-semibold">Reglas</th>
                                <th class="px-6 py-4 font-semibold">Vigencia</th>
                                <th class="px-6 py-4 font-semibold">Usos</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($coupons as $coupon)
                                <tr class="align-top">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-950">{{ $coupon->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $coupon->code }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">
                                        {{ $coupon->type === 'percent' ? rtrim(rtrim(number_format((float) $coupon->value, 2), '0'), '.') . '%' : 'S/ ' . number_format((float) $coupon->value, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <div>Minimo: {{ $coupon->minimum_amount ? 'S/ '.number_format((float) $coupon->minimum_amount, 2) : 'Sin minimo' }}</div>
                                        <div class="mt-1 text-xs text-slate-500">Max. desc.: {{ $coupon->maximum_discount ? 'S/ '.number_format((float) $coupon->maximum_discount, 2) : 'Sin tope' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <div>{{ $coupon->starts_at?->format('d/m/Y H:i') ?: 'Inmediato' }}</div>
                                        <div class="mt-1 text-xs text-slate-500">Hasta {{ $coupon->ends_at?->format('d/m/Y H:i') ?: 'sin fecha' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <div>{{ $coupon->usages_count }} usados</div>
                                        <div class="mt-1 text-xs text-slate-500">Limite: {{ $coupon->usage_limit ?? 'Ilimitado' }}</div>
                                    </td>
                                    <td class="px-6 py-4"><x-admin.status-badge :active="$coupon->is_active" /></td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                            <form action="{{ route('admin.coupons.toggle', $coupon) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">
                                                    {{ $coupon->is_active ? 'Inactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                            <x-admin.delete-button :action="route('admin.coupons.destroy', $coupon)" message="Se eliminara el cupon {{ $coupon->code }}. Si ya tiene usos registrados, la accion sera bloqueada." />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $coupons->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin cupones" description="Crea el primer cupon para activar promociones en carrito y checkout." />
        @endif
    </div>
</x-app-layout>
