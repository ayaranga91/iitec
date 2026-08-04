<x-home-builder.block-shell :section="$section">
    <x-section-title
        :kicker="$section['subtitle'] ?: 'Recomendados'"
        :title="$section['title'] ?: 'Productos recomendados'"
        :subtitle="$section['description'] ?: 'Ideal para destacados, picks editoriales o selecciones por campana.'"
        :link="route('catalog.index')"
        link-label="Ver todo"
    />

    <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($section['products'] as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</x-home-builder.block-shell>
