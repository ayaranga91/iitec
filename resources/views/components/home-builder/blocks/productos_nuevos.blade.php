<x-home-builder.block-shell :section="$section">
    <x-section-title
        :kicker="$section['subtitle'] ?: 'Nuevos ingresos'"
        :title="$section['title'] ?: 'Productos nuevos'"
        :subtitle="$section['description'] ?: 'Coleccion administrable desde Home Builder con origen manual o automatico.'"
        :link="route('catalog.index')"
        link-label="Explorar productos"
    />

    <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($section['products'] as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</x-home-builder.block-shell>
