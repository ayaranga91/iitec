<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Atributos tecnicos</h1>
                <p class="mt-2 text-sm text-slate-500">Define grupos y atributos por categoria para especificaciones tecnicas de productos.</p>
            </div>
            <a href="{{ route('admin.product-attribute-groups.create') }}" class="btn-primary">Nuevo grupo</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-4">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar grupo" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="category_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Categorias</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activos</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivos</option>
                </select>
                <div class="flex gap-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.product-attribute-groups.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($groups->count())
            <div class="space-y-4">
                @foreach ($groups as $group)
                    <div class="card-panel p-6">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-3">
                                    <h2 class="text-xl font-black text-slate-950">{{ $group->name }}</h2>
                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                        {{ $group->category?->name ?: 'Global' }}
                                    </span>
                                    <x-admin.status-badge :active="$group->is_active" />
                                </div>
                                <p class="mt-2 text-sm text-slate-500">Orden: {{ $group->sort_order }} / {{ $group->attributes->count() }} atributos</p>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.product-attribute-groups.edit', $group) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                <form action="{{ route('admin.product-attribute-groups.toggle', $group) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">
                                        {{ $group->is_active ? 'Inactivar' : 'Activar' }}
                                    </button>
                                </form>
                                <x-admin.delete-button :action="route('admin.product-attribute-groups.destroy', $group)" :message="'Se eliminara el grupo '.$group->name.' junto con sus atributos.'" />
                            </div>
                        </div>

                        <div class="mt-5 overflow-x-auto">
                            <table class="min-w-full divide-y divide-stone-200 text-sm">
                                <thead class="bg-stone-50 text-left text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3 font-semibold">Atributo</th>
                                        <th class="px-4 py-3 font-semibold">Tipo</th>
                                        <th class="px-4 py-3 font-semibold">Flags</th>
                                        <th class="px-4 py-3 font-semibold">Orden</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-200">
                                    @forelse ($group->attributes as $attribute)
                                        <tr>
                                            <td class="px-4 py-3">
                                                <div class="font-semibold text-slate-900">{{ $attribute->name }}</div>
                                                <div class="mt-1 text-xs text-slate-500">{{ $attribute->slug }}</div>
                                            </td>
                                            <td class="px-4 py-3 text-slate-600">{{ $attribute->type }}</td>
                                            <td class="px-4 py-3 text-xs text-slate-600">
                                                Visible: {{ $attribute->is_visible ? 'Si' : 'No' }} / Filtrable: {{ $attribute->is_filterable ? 'Si' : 'No' }} / Requerido: {{ $attribute->is_required ? 'Si' : 'No' }}
                                            </td>
                                            <td class="px-4 py-3 text-slate-600">{{ $attribute->sort_order }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-6 text-center text-slate-500">Este grupo aun no tiene atributos.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>{{ $groups->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin atributos tecnicos" description="Crea el primer grupo tecnico para empezar a estructurar especificaciones por categoria." />
        @endif
    </div>
</x-app-layout>
