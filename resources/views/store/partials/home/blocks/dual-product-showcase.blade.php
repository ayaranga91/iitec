<x-store-dual-product-showcase
    :sections="[
        [
            'title' => 'CES 2027 Arrivals',
            'tabs' => [
                ['key' => 'top20', 'label' => 'Top 20', 'products' => $primaryProducts ?? $latestProducts],
                ['key' => 'audio-video', 'label' => 'Audio & Video', 'products' => $offerProducts ?? collect()],
                ['key' => 'laptops-computers', 'label' => 'Laptops & Computers', 'products' => $featuredProducts ?? collect()],
                ['key' => 'video-cameras', 'label' => 'Video Cameras', 'products' => $latestProducts ?? collect()],
            ],
        ],
        [
            'title' => 'Virtual Reality Headsets',
            'tabs' => [
                ['key' => 'best-choice', 'label' => 'Best Choice', 'products' => $secondaryProducts ?? $featuredProducts],
                ['key' => 'cardboards', 'label' => 'Cardboards', 'products' => $offerProducts ?? collect()],
                ['key' => 'android', 'label' => 'For Android', 'products' => $latestProducts ?? collect()],
                ['key' => 'ios', 'label' => 'For iOS', 'products' => $featuredProducts ?? collect()],
            ],
        ],
    ]"
    :banners="($sidebarBanners ?? collect())->map(fn ($banner) => [
        'eyebrow' => $banner->subtitle,
        'title' => $banner->title,
        'text' => $banner->description,
        'cta' => $banner->button_text,
        'url' => $banner->button_url ?: route('catalog.index'),
        'image' => $banner->image,
        'alt_text' => $banner->alt_text,
        'text_color' => $banner->text_color,
    ])"
/>
