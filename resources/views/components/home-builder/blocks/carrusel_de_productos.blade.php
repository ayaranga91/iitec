<x-home-builder.block-shell :section="$section">
    <x-section-title
        :kicker="$section['subtitle'] ?: 'Carrusel comercial'"
        :title="$section['title'] ?: 'Carrusel de productos'"
        :subtitle="$section['description'] ?: 'Scroll horizontal ligero con productos seleccionados desde el panel.'"
    />

    <div class="mt-8 flex snap-x gap-5 overflow-x-auto pb-4">
        @foreach ($section['products'] as $product)
            <div class="min-w-[290px] max-w-[290px] snap-start">
                <x-product-card :product="$product" />
            </div>
        @endforeach
    </div>
</x-home-builder.block-shell>
