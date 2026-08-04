<x-store-product-tabs-showcase
    :title="$title ?? 'Hot New Arrivals'"
    :tabs="[
        ['key' => 'top', 'label' => 'Top 20', 'products' => $latestProducts ?? collect()],
        ['key' => 'audio', 'label' => 'Audio & Video', 'products' => $offerProducts ?? collect()],
        ['key' => 'laptops', 'label' => 'Laptops', 'products' => $featuredProducts ?? collect()],
        ['key' => 'camaras', 'label' => 'Video Camaras', 'products' => $latestProducts ?? collect()],
    ]"
    :products="$latestProducts ?? $products ?? collect()"
/>
