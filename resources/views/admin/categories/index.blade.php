<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Categorias</h1>
                <p class="mt-2 text-sm text-slate-500">Gestiona jerarquia, estado, orden y SEO de las categorias.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn-primary">Nueva categoria</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-4">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar por nombre o slug" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activas</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivas</option>
                </select>
                <select name="parent_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todas</option>
                    <option value="root" @selected(($filters['parent_id'] ?? '') === 'root')>Raiz</option>
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->id }}" @selected((string) ($filters['parent_id'] ?? '') === (string) $parent->id)>{{ $parent->name }}</option>
                    @endforeach
                </select>
                <div class="flex gap-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($categories->count())
            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Categoria</th>
                                <th class="px-6 py-4 font-semibold">Padre</th>
                                <th class="px-6 py-4 font-semibold">Productos</th>
                                <th class="px-6 py-4 font-semibold">Orden</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($categories as $category)
                                <tr class="align-top">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-950">{{ $category->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $category->slug }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $category->parent?->name ?: 'Raiz' }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $category->products->count() }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $category->sort_order }}</td>
                                    <td class="px-6 py-4"><x-admin.status-badge :active="$category->is_active" /></td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                            <form action="{{ route('admin.categories.toggle', $category) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">
                                                    {{ $category->is_active ? 'Inactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                            <x-admin.delete-button :action="route('admin.categories.destroy', $category)" message="Se eliminara la categoria {{ $category->name }}. Si tiene productos asociados, la accion sera bloqueada." />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $categories->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin categorias" description="Crea la primera categoria para empezar a estructurar el catalogo." />
        @endif
    </div>
</x-app-layout>
