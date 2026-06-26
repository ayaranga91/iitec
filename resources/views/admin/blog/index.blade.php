<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Artículos del blog</h1>
                <p class="mt-2 text-sm text-slate-500">Gestiona estructura editorial, publicación y SEO técnico del blog.</p>
            </div>
            <a href="{{ route('admin.blog.create') }}" class="btn-primary">Nuevo artículo</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-4">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar por título o slug" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Borrador</option>
                    <option value="published" @selected(($filters['status'] ?? '') === 'published')>Publicado</option>
                </select>
                <select name="category_id" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todas las categorías</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <div class="flex gap-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.blog.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($articles->count())
            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Artículo</th>
                                <th class="px-6 py-4 font-semibold">Categoría</th>
                                <th class="px-6 py-4 font-semibold">Autor</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-6 py-4 font-semibold">Publicación</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($articles as $article)
                                <tr class="align-top">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-950">{{ $article->title }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $article->slug }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $article->category?->name ?: 'Sin categoría' }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $article->author?->name ?: 'Sin autor' }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $article->status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-200 text-slate-700' }}">
                                            {{ $article->status === 'published' ? 'Publicado' : 'Borrador' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ optional($article->published_at)->format('d/m/Y H:i') ?: 'Pendiente' }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.blog.edit', $article) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                            <x-admin.delete-button :action="route('admin.blog.destroy', $article)" :message="'Se eliminará el artículo '.$article->title.'.'" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $articles->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin artículos" description="Crea el primer artículo para activar la estructura SEO del blog." />
        @endif
    </div>
</x-app-layout>
