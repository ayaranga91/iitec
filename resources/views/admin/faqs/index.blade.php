<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">FAQ</h1>
                <p class="mt-2 text-sm text-slate-500">Prepara preguntas frecuentes reutilizables en páginas públicas y schema FAQPage.</p>
            </div>
            <a href="{{ route('admin.faqs.create') }}" class="btn-primary">Nueva FAQ</a>
        </div>
    </x-slot>

    <div class="panel-shell space-y-6">
        <div class="card-panel p-6">
            <form method="GET" class="grid gap-4 md:grid-cols-4">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Buscar pregunta o categoría" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                <select name="category" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todas las categorías</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Activas</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactivas</option>
                </select>
                <div class="flex gap-3">
                    <button class="btn-primary" type="submit">Filtrar</button>
                    <a href="{{ route('admin.faqs.index') }}" class="btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>

        @if ($faqs->count())
            <div class="card-panel overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Pregunta</th>
                                <th class="px-6 py-4 font-semibold">Categoría</th>
                                <th class="px-6 py-4 font-semibold">Orden</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-6 py-4 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @foreach ($faqs as $faq)
                                <tr>
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-950">{{ $faq->question }}</p>
                                        <p class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $faq->answer ?: 'Respuesta pendiente.' }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $faq->category }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $faq->sort_order }}</td>
                                    <td class="px-6 py-4"><x-admin.status-badge :active="$faq->is_active" /></td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.faqs.edit', $faq) }}" class="inline-flex items-center rounded-xl border border-stone-300 px-3 py-2 font-semibold text-slate-700 transition hover:bg-stone-50">Editar</a>
                                            <x-admin.delete-button :action="route('admin.faqs.destroy', $faq)" :message="'Se eliminará la FAQ '.$faq->question.'.'" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $faqs->links() }}</div>
        @else
            <x-admin.partials.empty-state title="Sin FAQs" description="Crea la primera pregunta frecuente para alimentar el SEO semántico." />
        @endif
    </div>
</x-app-layout>
