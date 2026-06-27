@props([
    'title' => 'Hot New Arrivals',
    'tabs' => [],
    'products' => collect(),
])

@php
    $fallbackProducts = collect([
        ['name' => 'Router dual band IITEC', 'current_price' => 52.00, 'original_price' => 87.00],
        ['name' => 'Yoga ultrabook white core i7', 'current_price' => 875.99, 'original_price' => 890.99],
        ['name' => 'Speaker neon green bluetooth', 'current_price' => 26.99, 'original_price' => 50.99],
        ['name' => 'Photo printer gold sprocket', 'current_price' => 1970.00, 'original_price' => null],
        ['name' => 'Action cam GPS 4K', 'current_price' => 349.00, 'original_price' => null],
        ['name' => 'Fitness tracker wrist watch', 'current_price' => 280.99, 'original_price' => null],
    ]);

    $normalizeProducts = function ($items, $minimum = 9) use ($fallbackProducts) {
        $collection = collect($items)->values();

        if ($collection->count() >= $minimum) {
            return $collection->take($minimum);
        }

        return $collection->concat($fallbackProducts->take($minimum - $collection->count()))->take($minimum);
    };

    $resolvedTabs = collect($tabs)->values()->map(function ($tab, $index) use ($normalizeProducts) {
        return [
            'key' => $tab['key'] ?? 'showcase_'.$index,
            'label' => $tab['label'] ?? 'Coleccion',
            'products' => $normalizeProducts($tab['products'] ?? []),
        ];
    });

    if ($resolvedTabs->isEmpty()) {
        $resolvedTabs = collect([
            [
                'key' => 'top',
                'label' => 'Top 20',
                'products' => $normalizeProducts($products),
            ],
        ]);
    }

    $componentId = 'product-tabs-showcase-'.md5($title.$resolvedTabs->pluck('key')->join('-'));
@endphp

<section class="iitec-container iitec-section bg-white" data-product-tabs-showcase id="{{ $componentId }}">
    <div class="border-b border-slate-200 pb-4">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <h2 class="iitec-section-title">{{ $title }}</h2>

            <div class="flex flex-wrap items-center gap-x-5 gap-y-2" role="tablist" aria-label="{{ $title }}">
                @foreach ($resolvedTabs as $index => $tab)
                    <button
                        type="button"
                        class="iitec-showcase-tab iitec-tab-trigger {{ $index === 0 ? 'is-active iitec-tab-trigger-active' : '' }}"
                        data-showcase-tab
                        data-target="{{ $componentId }}-{{ $tab['key'] }}"
                        role="tab"
                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                    >
                        {{ $tab['label'] }}
                        <span class="iitec-tab-line {{ $index === 0 ? 'iitec-tab-line-active' : '' }}" data-showcase-tab-line></span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="pt-6">
        @foreach ($resolvedTabs as $index => $tab)
            <div
                id="{{ $componentId }}-{{ $tab['key'] }}"
                class="iitec-showcase-panel transition duration-300 {{ $index === 0 ? 'block opacity-100' : 'hidden opacity-0' }}"
                data-showcase-panel
                role="tabpanel"
            >
                @php
                    $compactItems = collect($tab['products'])->take(8)->values();
                    $featuredItem = collect($tab['products'])->slice(8, 1)->first() ?? collect($tab['products'])->last();
                @endphp

                <div class="grid gap-6 xl:grid-cols-[minmax(0,3fr)_minmax(260px,1fr)] xl:items-stretch">
                    <div class="grid grid-cols-2 gap-y-8 md:grid-cols-3 xl:grid-cols-4">
                        @foreach ($compactItems as $item)
                            @php
                                $isModel = $item instanceof \App\Models\Product;
                                $imagePath = $isModel ? ($item->main_image ?: $item->images->first()?->path) : ($item['image'] ?? null);
                                $imageUrl = $imagePath
                                    ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://', '/storage/']) ? $imagePath : \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath))
                                    : null;
                                $name = $isModel ? $item->name : ($item['name'] ?? 'Producto IITEC');
                                $currentPrice = $isModel ? $item->current_price : ($item['current_price'] ?? 149.90);
                                $originalPrice = $isModel ? $item->original_price : ($item['original_price'] ?? null);
                                $discountAmount = $originalPrice && $originalPrice > $currentPrice ? $originalPrice - $currentPrice : null;
                                $productUrl = $isModel ? route('products.show', $item) : route('catalog.index');
                            @endphp

                            <article class="iitec-product-lite {{ ! $loop->last ? 'iitec-product-lite-divider' : '' }}">
                                @if ($discountAmount)
                                    <div class="iitec-badge-sale absolute left-4 top-0 z-10">
                                        -S/ {{ number_format($discountAmount, 2) }}
                                    </div>
                                @endif

                                <a href="{{ $productUrl }}" class="flex h-40 items-center justify-center p-2">
                                    @if ($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="{{ $name }}" class="max-h-32 w-auto object-contain transition duration-300 group-hover:scale-105">
                                    @else
                                        <svg class="h-16 w-16 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M4 7.5 12 4l8 3.5v9L12 20l-8-3.5v-9Z" stroke="currentColor" stroke-width="1.5"/>
                                            <path d="M12 4v16M4 7.5l8 3.5 8-3.5" stroke="currentColor" stroke-width="1.5"/>
                                        </svg>
                                    @endif
                                </a>

                                <div class="mt-3 flex items-end gap-2">
                                    <span class="iitec-price">S/ {{ number_format($currentPrice, 2) }}</span>
                                    @if ($originalPrice)
                                        <span class="iitec-old-price">S/ {{ number_format($originalPrice, 2) }}</span>
                                    @endif
                                </div>

                                <h3 class="mt-2 line-clamp-2 text-sm font-medium leading-6 text-slate-700">
                                    <a href="{{ $productUrl }}" class="transition hover:text-sky-600">{{ $name }}</a>
                                </h3>

                                <div class="mt-auto pt-3">
                                    <div class="translate-y-0 opacity-100 transition duration-300 lg:translate-y-3 lg:opacity-0 lg:group-hover:translate-y-0 lg:group-hover:opacity-100">
                                        @if ($isModel)
                                            <form action="{{ route('cart.store', $item) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="iitec-btn-outline w-full {{ $item->stock <= 0 ? 'pointer-events-none opacity-50' : '' }}">
                                                    Agregar al carrito
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('catalog.index') }}" class="iitec-btn-outline w-full">
                                                Agregar al carrito
                                            </a>
                                        @endif

                                        <a href="{{ $productUrl }}" class="mt-2 hidden items-center justify-center gap-2 text-sm text-slate-500 transition hover:text-sky-600 lg:inline-flex">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                <path d="M2.5 10s2.727-5 7.5-5 7.5 5 7.5 5-2.727 5-7.5 5-7.5-5-7.5-5Z" stroke="currentColor" stroke-width="1.5"/>
                                                <circle cx="10" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/>
                                            </svg>
                                            <span>Vista rapida</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @php
                        $item = $featuredItem;
                        $isModel = $item instanceof \App\Models\Product;
                        $imagePath = $isModel ? ($item->main_image ?: $item->images->first()?->path) : ($item['image'] ?? null);
                        $imageUrl = $imagePath
                            ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://', '/storage/']) ? $imagePath : \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath))
                            : null;
                        $name = $isModel ? $item->name : ($item['name'] ?? 'Producto IITEC');
                        $currentPrice = $isModel ? $item->current_price : ($item['current_price'] ?? 149.90);
                        $originalPrice = $isModel ? $item->original_price : ($item['original_price'] ?? null);
                        $discountAmount = $originalPrice && $originalPrice > $currentPrice ? $originalPrice - $currentPrice : null;
                        $productUrl = $isModel ? route('products.show', $item) : route('catalog.index');
                    @endphp

                    <article class="group flex h-full flex-col bg-white p-4 xl:border-l xl:border-slate-200">
                        @if ($discountAmount)
                            <div class="iitec-badge-sale w-fit">
                                -S/ {{ number_format($discountAmount, 2) }}
                            </div>
                        @endif

                        <a href="{{ $productUrl }}" class="mt-3 flex h-56 items-center justify-center p-3">
                            @if ($imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $name }}" class="max-h-48 w-auto object-contain transition duration-300 group-hover:scale-105">
                            @else
                                <svg class="h-24 w-24 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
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

                        <h3 class="mt-2 line-clamp-3 text-sm font-medium leading-6 text-slate-700">
                            <a href="{{ $productUrl }}" class="transition hover:text-sky-600">{{ $name }}</a>
                        </h3>

                        <div class="mt-auto pt-5">
                            @if ($isModel)
                                <form action="{{ route('cart.store', $item) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="iitec-btn-outline w-full {{ $item->stock <= 0 ? 'pointer-events-none opacity-50' : '' }}">
                                        Agregar al carrito
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('catalog.index') }}" class="iitec-btn-outline w-full">
                                    Agregar al carrito
                                </a>
                            @endif
                        </div>
                    </article>
                </div>
            </div>
        @endforeach
    </div>
</section>
