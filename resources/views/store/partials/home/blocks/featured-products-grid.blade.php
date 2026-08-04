<section class="container-shell iitec-section">
    <x-section-title
        kicker="Productos destacados"
        title="Selecciones visibles con estilo de e-commerce tecnologico"
        subtitle="Cards preparadas para badges de oferta, stock, accesos directos y futuras etiquetas comerciales."
        link="{{ route('catalog.index') }}"
        link-label="Explorar productos"
    />

    <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        @foreach (($products ?? (($featuredProducts->isNotEmpty() ? $featuredProducts : $latestProducts))) as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>
