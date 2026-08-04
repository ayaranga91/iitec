<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Marcas</h1>
                <p class="mt-2 text-sm text-slate-500">Gestiona marcas, branding y metadatos SEO.</p>
            </div>
            <a href="{{ route('admin.brands.create') }}" class="btn-primary">Nueva marca</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-3">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar por nombre o slug" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activas</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivas</option>
                </select>
                <select name="visibility" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Toda visibilidad</option>
                    <option value="home" @selected(($filters['visibility'] ?? '') === 'home')>Mostrar en home</option>
                    <option value="menu" @selected(($filters['visibility'] ?? '') === 'menu')>Mostrar en menu</option>
                </select>
                <div class="flex gap-3 md:col-span-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.brands.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($brands->count())
            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Visual</th>
                                <th class="px-6 py-4 font-semibold">Marca</th>
                                <th class="px-6 py-4 font-semibold">Productos</th>
                                <th class="px-6 py-4 font-semibold">Visibilidad</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($brands as $brand)
                                <tr class="align-top">
                                    <td class="px-6 py-4">
                                        <div class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl border border-stone-200 bg-white">
                                            @if ($brand->logo)
                                                <img src="{{ asset('storage/'.$brand->logo) }}" alt="{{ $brand->name }}" class="h-full w-full object-contain">
                                            @else
                                                <span class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Marca</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-950">{{ $brand->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $brand->slug }}</p>
                                        @if ($brand->country)
                                            <p class="mt-2 text-xs text-slate-500">{{ $brand->country }}</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $brand->products_count }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            @if ($brand->show_in_home)
                                                <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">Home</span>
                                            @endif
                                            @if ($brand->show_in_menu)
                                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Menu</span>
                                            @endif
                                            @if (! $brand->show_in_home && ! $brand->show_in_menu)
                                                <span class="text-xs text-slate-400">Sin destacar</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4"><x-admin.status-badge :active="$brand->is_active" /></td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.brands.edit', $brand) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                            <form action="{{ route('admin.brands.toggle', $brand) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">
                                                    {{ $brand->is_active ? 'Inactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                            <x-admin.delete-button :action="route('admin.brands.destroy', $brand)" message="Se eliminara la marca {{ $brand->name }}. Si tiene productos asociados, la accion sera bloqueada." />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $brands->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin marcas" description="Crea la primera marca para conectar el catalogo con entidades comerciales claras." />
        @endif
    </div>
</x-app-layout>
