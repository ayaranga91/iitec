<x-home-builder.block-shell :section="$section">
    <x-section-title
        :kicker="$section['subtitle'] ?: 'Ofertas activas'"
        :title="$section['title'] ?: 'Productos en oferta'"
        :subtitle="$section['description'] ?: 'Combina descuentos, etiquetas y reglas comerciales desde un solo bloque.'"
        :link="route('offers.index')"
        link-label="Ver ofertas"
    />

    <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        @forelse ($section['products'] as $product)
            <x-product-card :product="$product" />
        @empty
            <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-4">
                Todavia no hay productos en oferta para esta configuracion.
            </div>
        @endforelse
    </div>
</x-home-builder.block-shell>
