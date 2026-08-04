<x-store-best-sellers
    :title="$title ?? 'Productos mas vendidos'"
    :tabs="[
        ['key' => 'top', 'label' => 'Mas vendidos', 'products' => $products ?? $featuredProducts],
        ['key' => 'audio', 'label' => 'Audio', 'products' => $offerProducts ?? collect()],
        ['key' => 'laptops', 'label' => 'Laptops', 'products' => $latestProducts ?? collect()],
        ['key' => 'camaras', 'label' => 'Camaras', 'products' => $latestProducts ?? collect()],
    ]"
    :products="$products ?? $featuredProducts"
/>
