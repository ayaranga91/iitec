<x-home-builder.block-shell :section="$section">
    <x-section-title
        :kicker="$section['subtitle'] ?: 'Categorias destacadas'"
        :title="$section['title'] ?: 'Explora lineas principales de la tienda'"
        :subtitle="$section['description'] ?: 'Categorias activas y ordenadas desde el Home Builder.'"
        :link="route('catalog.index')"
        link-label="Ver catalogo"
    />

    <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        @forelse ($section['categories'] as $category)
            <x-category-card :category="$category" />
        @empty
            <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-4">
                No hay categorias activas configuradas para este bloque.
            </div>
        @endforelse
    </div>
</x-home-builder.block-shell>
