<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Páginas SEO</h1>
                <p class="mt-2 text-sm text-slate-500">Gestiona páginas administrables y su metadata técnica.</p>
            </div>
            <a href="{{ route('admin.seo-pages.create') }}" class="btn-primary">Nueva página</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-3">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar por título o slug" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activas</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivas</option>
                </select>
                <div class="flex gap-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.seo.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($defaults->count())
            <div class="card-panel p-6">
                <h2 class="text-lg font-black text-slate-950">Estructura sugerida</h2>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($defaults as $default)
                        <span class="inline-flex rounded-full bg-stone-100 px-3 py-2 text-xs font-semibold text-slate-700">{{ $default->title }} · {{ $default->slug }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($pages->count())
            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Página</th>
                                <th class="px-6 py-4 font-semibold">Canonical</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($pages as $page)
                                <tr>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-950">{{ $page->title }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $page->slug }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $page->canonical_url ?: 'Se autogenera' }}</td>
                                    <td class="px-6 py-4"><x-admin.status-badge :active="$page->is_active" /></td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.seo-pages.edit', $page) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                            <x-admin.delete-button :action="route('admin.seo-pages.destroy', $page)" :message="'Se eliminará la página '.$page->title.'.'" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $pages->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin páginas SEO" description="Crea páginas administrables para nosotros, políticas y condiciones." />
        @endif
    </div>
</x-app-layout>
