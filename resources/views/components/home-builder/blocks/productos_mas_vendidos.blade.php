<x-home-builder.block-shell :section="$section">
    <x-store-best-sellers
        :title="$section['title'] ?: 'Productos mas vendidos'"
        :tabs="[
            ['key' => 'best', 'label' => 'Mas vendidos', 'products' => $section['products']],
        ]"
        :products="$section['products']"
    />
</x-home-builder.block-shell>
