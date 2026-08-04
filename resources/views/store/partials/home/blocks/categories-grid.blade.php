<section class="container-shell iitec-section">
    <x-section-title
        kicker="Categorias destacadas"
        title="Atajos rapidos a las lineas principales de la tienda"
        subtitle="Cada bloque puede evolucionar despues con imagenes reales, iconografia por rubro y contenido comercial por categoria."
        link="{{ route('catalog.index') }}"
        link-label="Ver catalogo completo"
    />

    <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        @forelse ($categories as $category)
            <x-category-card :category="$category" />
        @empty
            <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-4">
                Aun no hay categorias activas para mostrar en portada.
            </div>
        @endforelse
    </div>
</section>
