<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Etiquetas</h1>
                <p class="mt-2 text-sm text-slate-500">Gestiona etiquetas comerciales y de campaña para productos.</p>
            </div>
            <a href="{{ route('admin.product-tags.create') }}" class="btn-primary">Nueva etiqueta</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-4">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar por nombre o slug" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="type" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los tipos</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activas</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivas</option>
                </select>
                <div class="flex gap-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.product-tags.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($tags->count())
            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Etiqueta</th>
                                <th class="px-6 py-4 font-semibold">Tipo</th>
                                <th class="px-6 py-4 font-semibold">Productos</th>
                                <th class="px-6 py-4 font-semibold">Visibilidad</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($tags as $tag)
                                <tr class="align-top">
                                    <td class="px-6 py-4">
                                        <div class="flex items-start gap-3">
                                            <div class="mt-1 flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100" style="color: {{ $tag->color ?: '#0f172a' }}">
                                                @if ($tag->icon_svg)
                                                    <span class="flex h-5 w-5 items-center justify-center [&_svg]:h-5 [&_svg]:w-5">{!! $tag->icon_svg !!}</span>
                                                @else
                                                    <span class="inline-flex h-3 w-3 rounded-full" style="background-color: {{ $tag->color ?: '#0f172a' }}"></span>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-950">{{ $tag->name }}</p>
                                                <p class="mt-1 text-xs text-slate-500">{{ $tag->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ ucfirst(str_replace('_', ' ', $tag->type)) }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $tag->products_count }}</td>
                                    <td class="px-6 py-4 text-slate-600">
                                        <div>Menu: {{ $tag->show_in_menu ? 'Si' : 'No' }}</div>
                                        <div class="mt-1 text-xs text-slate-500">Home: {{ $tag->show_in_home ? 'Si' : 'No' }}</div>
                                    </td>
                                    <td class="px-6 py-4"><x-admin.status-badge :active="$tag->is_active" /></td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.product-tags.edit', $tag) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                            <form action="{{ route('admin.product-tags.toggle', $tag) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">
                                                    {{ $tag->is_active ? 'Inactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                            <x-admin.delete-button :action="route('admin.product-tags.destroy', $tag)" message="Se eliminara la etiqueta {{ $tag->name }}. Si tiene productos asociados, la accion sera bloqueada." />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $tags->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin etiquetas" description="Crea la primera etiqueta comercial para clasificar mejor el catalogo." />
        @endif
    </div>
</x-app-layout>
