<section class="container-shell iitec-section">
    <x-section-title
        kicker="Productos recientes"
        title="Nuevas incorporaciones al escaparate publico"
        subtitle="Seccion util para rotacion de inventario, novedades comerciales o lanzamientos."
    />

    <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        @foreach (($products ?? $latestProducts) as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>
