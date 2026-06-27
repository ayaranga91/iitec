@props([
    'title' => 'Productos mas vendidos',
    'tabs' => [],
    'products' => collect(),
])

@php
    $fallbackProducts = collect([
        ['name' => 'Router dual band IITEC', 'current_price' => 299.00, 'original_price' => 349.00, 'rating' => 4],
        ['name' => 'Camara mirrorless compacta', 'current_price' => 1299.99, 'original_price' => null, 'rating' => 5],
        ['name' => 'Laptop ultrabook ejecutiva', 'current_price' => 875.99, 'original_price' => 980.99, 'rating' => 4],
        ['name' => 'Headset VR edition', 'current_price' => 189.00, 'original_price' => null, 'rating' => 4],
        ['name' => 'Speaker bluetooth neon', 'current_price' => 129.99, 'original_price' => 159.99, 'rating' => 4],
        ['name' => 'Smartwatch activity pro', 'current_price' => 280.99, 'original_price' => null, 'rating' => 5],
    ]);

    $normalizeProducts = function ($items, $minimum = 6) use ($fallbackProducts) {
        $collection = collect($items)->values();

        if ($collection->count() >= $minimum) {
            return $collection->take($minimum);
        }

        return $collection->concat($fallbackProducts->take($minimum - $collection->count()))->take($minimum);
    };

    $resolvedTabs = collect($tabs)->map(function ($tab, $index) use ($normalizeProducts) {
        return [
            'key' => $tab['key'] ?? 'tab_'.$index,
            'label' => $tab['label'] ?? 'Coleccion',
            'products' => $normalizeProducts($tab['products'] ?? []),
        ];
    });

    if ($resolvedTabs->isEmpty()) {
        $resolvedTabs = collect([
            [
                'key' => 'top',
                'label' => 'Mas vendidos',
                'products' => $normalizeProducts($products),
            ],
        ]);
    }
@endphp

<section
    x-data="{
        activeTab: '{{ $resolvedTabs->first()['key'] }}',
        scroll(ref, direction) {
            const element = this.$refs[ref];
            if (! element) return;
            element.scrollBy({ left: direction * Math.max(element.clientWidth * 0.75, 280), behavior: 'smooth' });
        },
        startDrag(event, ref) {
            const element = this.$refs[ref];
            if (! element) return;
            element.dataset.dragging = 'true';
            element.dataset.startX = event.pageX;
            element.dataset.scrollLeft = element.scrollLeft;
            element.classList.add('cursor-grabbing');
        },
        onDrag(event, ref) {
            const element = this.$refs[ref];
            if (! element || element.dataset.dragging !== 'true') return;
            const startX = Number(element.dataset.startX || 0);
            const scrollLeft = Number(element.dataset.scrollLeft || 0);
            element.scrollLeft = scrollLeft - (event.pageX - startX);
        },
        endDrag(ref) {
            const element = this.$refs[ref];
            if (! element) return;
            element.dataset.dragging = 'false';
            element.classList.remove('cursor-grabbing');
        },
    }"
    class="iitec-container iitec-section"
>
    <div class="border-b border-slate-200 pb-4">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <h2 class="iitec-section-title">{{ $title }}</h2>

            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                @foreach ($resolvedTabs as $tab)
                    <button
                        type="button"
                        x-on:click="activeTab = '{{ $tab['key'] }}'"
                        class="relative pb-2 text-sm font-medium text-slate-400 transition sm:text-base"
                        x-bind:class="activeTab === '{{ $tab['key'] }}' ? 'text-slate-950' : 'hover:text-slate-700'"
                    >
                        {{ $tab['label'] }}
                        <span
                            x-show="activeTab === '{{ $tab['key'] }}'"
                            class="absolute inset-x-0 -bottom-[17px] h-[3px] rounded-full bg-sky-600"
                        ></span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    @foreach ($resolvedTabs as $tab)
        @php
            $refName = 'carousel_'.$tab['key'];
        @endphp

        <div x-show="activeTab === '{{ $tab['key'] }}'" x-cloak class="pt-6">
            <div class="relative">
                <button
                    type="button"
                    x-on:click="scroll('{{ $refName }}', -1)"
                    class="absolute left-0 top-1/2 z-10 hidden h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:border-sky-200 hover:text-sky-600 lg:inline-flex"
                    aria-label="Anterior"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M11.667 5 6.667 10l5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                    </svg>
                </button>

                <button
                    type="button"
                    x-on:click="scroll('{{ $refName }}', 1)"
                    class="absolute right-0 top-1/2 z-10 hidden h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:border-sky-200 hover:text-sky-600 lg:inline-flex"
                    aria-label="Siguiente"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m8.333 5 5 5-5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                    </svg>
                </button>

                <div
                    x-ref="{{ $refName }}"
                    x-on:mousedown="startDrag($event, '{{ $refName }}')"
                    x-on:mousemove="onDrag($event, '{{ $refName }}')"
                    x-on:mouseup="endDrag('{{ $refName }}')"
                    x-on:mouseleave="endDrag('{{ $refName }}')"
                    class="no-scrollbar flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth px-1 pb-4 select-none"
                >
                    @foreach ($tab['products'] as $item)
                        @php
                            $isModel = $item instanceof \App\Models\Product;
                            $imagePath = $isModel ? ($item->main_image ?: $item->images->first()?->path) : ($item['image'] ?? null);
                            $imageUrl = $imagePath
                                ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://', '/storage/']) ? $imagePath : \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath))
                                : null;
                            $name = $isModel ? $item->name : ($item['name'] ?? 'Producto IITEC');
                            $currentPrice = $isModel ? $item->current_price : ($item['current_price'] ?? 199.90);
                            $originalPrice = $isModel ? $item->original_price : ($item['original_price'] ?? null);
                            $discountAmount = $originalPrice && $originalPrice > $currentPrice ? $originalPrice - $currentPrice : null;
                            $rating = $isModel ? 5 : ($item['rating'] ?? 4);
                            $productUrl = $isModel ? route('products.show', $item) : route('catalog.index');
                        @endphp

                        <article class="group iitec-product-card min-w-[calc(50%-0.5rem)] snap-start sm:min-w-[calc(50%-0.5rem)] lg:min-w-[calc(25%-0.75rem)] xl:min-w-[calc(16.666%-0.85rem)]">
                            @if ($discountAmount)
                                <div class="iitec-badge-sale absolute left-4 top-4 z-10">
                                    -S/ {{ number_format($discountAmount, 2) }}
                                </div>
                            @endif

                            <a href="{{ $productUrl }}" class="flex h-36 items-center justify-center bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.10),_transparent_35%),linear-gradient(180deg,_#fff,_#f8fafc)] p-4">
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
                                    <span class="iitec-old-price pb-0.5">S/ {{ number_format($originalPrice, 2) }}</span>
                                @endif
                            </div>

                            <h3 class="mt-2 line-clamp-2 text-sm font-medium leading-6 text-slate-700 sm:text-base">
                                <a href="{{ $productUrl }}" class="transition hover:text-sky-600">{{ $name }}</a>
                            </h3>

                            <div class="mt-3 flex items-center gap-1 text-amber-400">
                                @for ($star = 1; $star <= 5; $star++)
                                    <svg class="h-4 w-4 {{ $star <= $rating ? 'fill-current' : 'fill-slate-200 text-slate-200' }}" viewBox="0 0 20 20" aria-hidden="true">
                                        <path d="m10 1.75 2.547 5.162 5.696.828-4.121 4.017.973 5.673L10 14.75l-5.095 2.68.973-5.673-4.121-4.017 5.696-.828L10 1.75Z"/>
                                    </svg>
                                @endfor
                            </div>

                            <div class="mt-auto pt-4 opacity-100 transition lg:opacity-0 lg:group-hover:opacity-100">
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

                                <a href="{{ $productUrl }}" class="mt-3 inline-flex items-center gap-2 text-sm text-slate-500 transition hover:text-sky-600">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                        <path d="M2.5 10s2.727-5 7.5-5 7.5 5 7.5 5-2.727 5-7.5 5-7.5-5-7.5-5Z" stroke="currentColor" stroke-width="1.5"/>
                                        <circle cx="10" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                    <span>Vista rápida</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
</section>
