@props([
    'sections' => [],
    'banners' => [],
])

@php
    $fallbackProducts = collect([
        ['name' => 'ZenBook Ultrabook 8GB 512SSD', 'current_price' => 2749.99, 'original_price' => 2780.99],
        ['name' => 'Smart Watches 3 SWR50', 'current_price' => 309.95, 'original_price' => 459.99],
        ['name' => 'Mirrorless Digital Camera Lens', 'current_price' => 898.00, 'original_price' => null],
        ['name' => 'Headset 3D Glasses VR for Android', 'current_price' => 189.00, 'original_price' => null],
        ['name' => 'Premium Over-Ear Headphones', 'current_price' => 139.99, 'original_price' => null],
    ]);

    $normalizeProducts = function ($items, $minimum = 5) use ($fallbackProducts) {
        $collection = collect($items)->values();

        if ($collection->count() >= $minimum) {
            return $collection->take($minimum);
        }

        return $collection->concat($fallbackProducts->take($minimum - $collection->count()))->take($minimum);
    };

    $defaultSections = [
        [
            'title' => 'CES 2027 Arrivals',
            'tabs' => [
                ['key' => 'top20', 'label' => 'Top 20', 'products' => []],
                ['key' => 'audio-video', 'label' => 'Audio & Video', 'products' => []],
                ['key' => 'laptops-computers', 'label' => 'Laptops & Computers', 'products' => []],
                ['key' => 'video-cameras', 'label' => 'Video Cameras', 'products' => []],
            ],
        ],
        [
            'title' => 'Virtual Reality Headsets',
            'tabs' => [
                ['key' => 'best-choice', 'label' => 'Best Choice', 'products' => []],
                ['key' => 'cardboards', 'label' => 'Cardboards', 'products' => []],
                ['key' => 'android', 'label' => 'For Android', 'products' => []],
                ['key' => 'ios', 'label' => 'For iOS', 'products' => []],
            ],
        ],
    ];

    $resolvedSections = collect($sections)->isNotEmpty()
        ? collect($sections)->values()->map(function ($section, $sectionIndex) use ($normalizeProducts) {
            return [
                'title' => $section['title'] ?? 'Coleccion',
                'tabs' => collect($section['tabs'] ?? [])->values()->map(function ($tab, $tabIndex) use ($normalizeProducts, $sectionIndex) {
                    return [
                        'key' => $tab['key'] ?? 'dual_'.$sectionIndex.'_'.$tabIndex,
                        'label' => $tab['label'] ?? 'Tab',
                        'products' => $normalizeProducts($tab['products'] ?? []),
                    ];
                }),
            ];
        })
        : collect($defaultSections)->map(function ($section, $sectionIndex) use ($normalizeProducts) {
            return [
                'title' => $section['title'],
                'tabs' => collect($section['tabs'])->map(function ($tab, $tabIndex) use ($normalizeProducts, $sectionIndex) {
                    return [
                        'key' => $tab['key'] ?? 'dual_'.$sectionIndex.'_'.$tabIndex,
                        'label' => $tab['label'],
                        'products' => $normalizeProducts($tab['products'] ?? []),
                    ];
                }),
            ];
        });

    $defaultBanners = [
        [
            'eyebrow' => 'Best Gift Idea',
            'title' => 'Mini Two Wheel',
            'text' => 'Self Balancing Scooter',
            'cta' => 'S/ 339.99',
            'url' => route('catalog.index'),
        ],
        [
            'eyebrow' => 'Oferta especial',
            'title' => '20% Off Tech',
            'text' => 'Laptops, tablets y accesorios',
            'cta' => 'Ver ofertas',
            'url' => route('offers.index'),
        ],
        [
            'eyebrow' => 'New Arrivals',
            'title' => 'Nuevos accesorios',
            'text' => 'Tecnologia para tu dia a dia',
            'cta' => 'Ver todo',
            'url' => route('catalog.index'),
        ],
    ];

    $resolvedBanners = collect($banners)->isNotEmpty()
        ? collect($banners)->take(3)->values()
        : collect($defaultBanners);

    $componentId = 'dual-product-showcase-'.md5($resolvedSections->pluck('title')->join('-'));
@endphp

<section class="iitec-container iitec-section">
    <div class="rounded-[1.75rem] bg-slate-100/80 p-4 sm:p-5 lg:p-6" data-dual-product-showcase id="{{ $componentId }}">
        <div class="grid gap-6 xl:grid-cols-[minmax(0,3fr)_minmax(260px,1fr)]">
            <div class="space-y-8">
                @foreach ($resolvedSections as $sectionIndex => $section)
                    @php
                        $sectionId = $componentId.'-section-'.$sectionIndex;
                    @endphp

                    <div class="{{ $sectionIndex > 0 ? 'border-t border-slate-200 pt-8' : '' }}" data-dual-section>
                        <div class="border-b border-slate-200 pb-4">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                                <h2 class="iitec-section-title">{{ $section['title'] }}</h2>

                                <div class="flex flex-wrap items-center gap-x-5 gap-y-2" role="tablist" aria-label="{{ $section['title'] }}">
                                    @foreach ($section['tabs'] as $tabIndex => $tab)
                                        <button
                                            type="button"
                                            class="iitec-dual-tab iitec-tab-trigger {{ $tabIndex === 0 ? 'is-active iitec-tab-trigger-active' : '' }}"
                                            data-dual-tab
                                            data-target="{{ $sectionId }}-{{ $tab['key'] }}"
                                            role="tab"
                                            aria-selected="{{ $tabIndex === 0 ? 'true' : 'false' }}"
                                        >
                                            {{ $tab['label'] }}
                                            <span class="iitec-tab-line {{ $tabIndex === 0 ? 'iitec-tab-line-active' : '' }}" data-dual-tab-line></span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="pt-6">
                            @foreach ($section['tabs'] as $tabIndex => $tab)
                                <div
                                    id="{{ $sectionId }}-{{ $tab['key'] }}"
                                    class="iitec-dual-panel transition duration-300 {{ $tabIndex === 0 ? 'block opacity-100' : 'hidden opacity-0' }}"
                                    data-dual-panel
                                    role="tabpanel"
                                >
                                    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-5">
                                        @foreach ($tab['products'] as $product)
                                            @php
                                                $isModel = $product instanceof \App\Models\Product;
                                                $imagePath = $isModel ? ($product->main_image ?: $product->images->first()?->path) : ($product['image'] ?? null);
                                                $imageUrl = $imagePath
                                                    ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://', '/storage/']) ? $imagePath : \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath))
                                                    : null;
                                                $name = $isModel ? $product->name : ($product['name'] ?? 'Producto IITEC');
                                                $currentPrice = $isModel ? $product->current_price : ($product['current_price'] ?? 149.90);
                                                $originalPrice = $isModel ? $product->original_price : ($product['original_price'] ?? null);
                                                $discountAmount = $originalPrice && $originalPrice > $currentPrice ? $originalPrice - $currentPrice : null;
                                                $productUrl = $isModel ? route('products.show', $product) : route('catalog.index');
                                            @endphp

                                            <article class="group rounded-[1.25rem] bg-white p-4 shadow-sm">
                                                @if ($discountAmount)
                                                    <div class="iitec-badge-sale ml-auto w-fit">
                                                        -S/ {{ number_format($discountAmount, 2) }}
                                                    </div>
                                                @endif

                                                <a href="{{ $productUrl }}" class="mt-2 flex h-36 items-center justify-center">
                                                    @if ($imageUrl)
                                                        <img src="{{ $imageUrl }}" alt="{{ $name }}" class="max-h-28 w-auto object-contain transition duration-300 group-hover:scale-105">
                                                    @else
                                                        <svg class="h-20 w-20 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                            <path d="M4 7.5 12 4l8 3.5v9L12 20l-8-3.5v-9Z" stroke="currentColor" stroke-width="1.5"/>
                                                            <path d="M12 4v16M4 7.5l8 3.5 8-3.5" stroke="currentColor" stroke-width="1.5"/>
                                                        </svg>
                                                    @endif
                                                </a>

                                                <div class="mt-4 flex items-end gap-2">
                                                    <span class="iitec-price">S/ {{ number_format($currentPrice, 2) }}</span>
                                                    @if ($originalPrice)
                                                        <span class="iitec-old-price">S/ {{ number_format($originalPrice, 2) }}</span>
                                                    @endif
                                                </div>

                                                <h3 class="mt-2 line-clamp-2 text-sm font-medium leading-6 text-slate-700">
                                                    <a href="{{ $productUrl }}" class="transition hover:text-sky-600">{{ $name }}</a>
                                                </h3>

                                                <div class="mt-4 translate-y-0 opacity-100 transition duration-300 lg:translate-y-3 lg:opacity-0 lg:group-hover:translate-y-0 lg:group-hover:opacity-100">
                                                    @if ($isModel)
                                                        <form action="{{ route('cart.store', $product) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="iitec-btn-outline w-full {{ $product->stock <= 0 ? 'pointer-events-none opacity-50' : '' }}">
                                                                Add to Cart
                                                            </button>
                                                        </form>
                                                    @else
                                                        <a href="{{ route('catalog.index') }}" class="iitec-btn-outline w-full">
                                                            Add to Cart
                                                        </a>
                                                    @endif

                                                    <a href="{{ $productUrl }}" class="mt-2 hidden items-center justify-center gap-2 text-sm text-slate-500 transition hover:text-sky-600 lg:inline-flex">
                                                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                            <path d="M2.5 10s2.727-5 7.5-5 7.5 5 7.5 5-2.727 5-7.5 5-7.5-5-7.5-5Z" stroke="currentColor" stroke-width="1.5"/>
                                                            <circle cx="10" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/>
                                                        </svg>
                                                        <span>quick view</span>
                                                    </a>
                                                </div>
                                            </article>
                                        @endforeach
                                    </div>

                                    <div class="mt-5 flex items-center justify-center gap-3">
                                        <span class="h-2.5 w-10 rounded-full bg-sky-600"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="space-y-4">
                @foreach ($resolvedBanners as $banner)
                    <article class="overflow-hidden rounded-[1.25rem] border border-slate-200 bg-white p-5">
                        <div class="flex gap-4">
                            <div class="min-w-0 flex-1" @if(! empty($banner['text_color'])) style="color: {{ $banner['text_color'] }};" @endif>
                                <p class="text-xs font-medium text-slate-400 {{ ! empty($banner['text_color']) ? '!text-current opacity-70' : '' }}">{{ $banner['eyebrow'] ?? '' }}</p>
                                <h3 class="mt-3 text-2xl font-black leading-tight text-slate-900 {{ ! empty($banner['text_color']) ? '!text-current' : '' }}">{{ $banner['title'] ?? 'Banner IITEC' }}</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600 {{ ! empty($banner['text_color']) ? '!text-current opacity-85' : '' }}">{{ $banner['text'] ?? '' }}</p>

                                @if (! empty($banner['cta']))
                                    @if (\Illuminate\Support\Str::startsWith($banner['cta'], 'S/'))
                                        <p class="mt-4 text-2xl font-black text-sky-600">{{ $banner['cta'] }}</p>
                                    @else
                                        <a href="{{ $banner['url'] ?? route('catalog.index') }}" class="mt-4 inline-flex items-center justify-center rounded-full border border-sky-600 px-4 py-2 text-sm font-semibold text-sky-600 transition hover:bg-sky-600 hover:text-white">
                                            {{ $banner['cta'] }}
                                        </a>
                                    @endif
                                @endif
                            </div>

                            <div class="flex h-36 w-28 shrink-0 items-center justify-center rounded-[1rem] bg-slate-50">
                                @if (! empty($banner['image']))
                                    @php
                                        $bannerImage = \Illuminate\Support\Str::startsWith($banner['image'], ['http://', 'https://', '/storage/'])
                                            ? $banner['image']
                                            : \Illuminate\Support\Facades\Storage::disk('public')->url($banner['image']);
                                    @endphp
                                    <img src="{{ $bannerImage }}" alt="{{ $banner['alt_text'] ?? ($banner['title'] ?? 'Banner') }}" class="max-h-32 w-auto object-contain">
                                @else
                                    <svg class="h-16 w-16 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M7 5.5h10a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-9a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.5"/>
                                        <path d="M9 9.5h6M10 13h4" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                                    </svg>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </aside>
        </div>
    </div>
</section>
