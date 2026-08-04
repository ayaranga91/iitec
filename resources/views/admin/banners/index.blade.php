<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Banners</h1>
                <p class="mt-2 text-sm text-slate-500">Gestiona banners activos para hero, promos, sliders laterales y home comercial.</p>
            </div>
            <a href="{{ route('admin.banners.create') }}" class="btn-primary">Nuevo banner</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-3">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar por titulo o subtitulo" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="placement" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todas las ubicaciones</option>
                    @foreach ($placements as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['placement'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activos</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivos</option>
                </select>
                <div class="flex gap-3 md:col-span-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.banners.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($banners->count())
            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Vista previa</th>
                                <th class="px-6 py-4 font-semibold">Contenido</th>
                                <th class="px-6 py-4 font-semibold">Ubicacion</th>
                                <th class="px-6 py-4 font-semibold">Vigencia</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($banners as $banner)
                                <tr class="align-top">
                                    <td class="px-6 py-4">
                                        <div class="flex h-20 w-32 items-center justify-center overflow-hidden rounded-2xl border border-stone-200 bg-slate-50" @if($banner->background_color) style="background-color: {{ $banner->background_color }};" @endif>
                                            @if ($banner->image)
                                                <img src="{{ asset('storage/'.$banner->image) }}" alt="{{ $banner->alt_text ?: $banner->title }}" class="h-full w-full object-cover">
                                            @else
                                                <span class="px-3 text-center text-[11px] font-black uppercase tracking-[0.18em] text-slate-400">{{ strtoupper($banner->placement) }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-950">{{ $banner->title }}</p>
                                        @if ($banner->subtitle)
                                            <p class="mt-1 text-xs text-slate-500">{{ $banner->subtitle }}</p>
                                        @endif
                                        <p class="mt-2 text-xs text-slate-400">Orden: {{ $banner->sort_order }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">{{ $placements[$banner->placement] ?? ucfirst($banner->placement) }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-slate-500">
                                        <p>Inicio: {{ $banner->starts_at?->format('d/m/Y H:i') ?: 'Sin limite' }}</p>
                                        <p class="mt-1">Fin: {{ $banner->ends_at?->format('d/m/Y H:i') ?: 'Sin limite' }}</p>
                                    </td>
                                    <td class="px-6 py-4"><x-admin.status-badge :active="$banner->is_active" /></td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.banners.edit', $banner) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                            <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center rounded-xl border border-orange-200 px-3 py-2 font-semibold text-orange-700 transition hover:bg-orange-50">
                                                    {{ $banner->is_active ? 'Inactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                            <x-admin.delete-button :action="route('admin.banners.destroy', $banner)" :message="'Se eliminara el banner '.$banner->title.'. Esta accion no se puede deshacer.'" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $banners->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin banners" description="Crea el primer banner para empezar a reemplazar placeholders del Home con contenido administrable." />
        @endif
    </div>
</x-app-layout>
