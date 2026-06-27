@props([
    'title' => 'Video, Camaras y Fotografia',
    'products' => collect(),
    'visibleDesktop' => 5,
    'visibleTablet' => 3,
    'visibleMobile' => 2,
])

@php
    $fallbackProducts = collect([
        ['name' => 'Camara compacta 4K IITEC', 'current_price' => 349.00, 'original_price' => null],
        ['name' => 'Digital 20.1 4K Video', 'current_price' => 850.99, 'original_price' => null],
        ['name' => 'Mirrorless White Pro', 'current_price' => 1299.99, 'original_price' => null],
        ['name' => 'Action Cam GPS Edition', 'current_price' => 529.00, 'original_price' => 649.00],
        ['name' => 'Camara Creator Kit', 'current_price' => 999.90, 'original_price' => 1149.00],
    ]);

    $items = collect($products)->values();

    if ($items->count() < 5) {
        $items = $items->concat($fallbackProducts->take(5 - $items->count()))->take(5);
    } else {
        $items = $items->take(10);
    }

    $carouselId = 'category_carousel_'.md5($title);
@endphp

<section
    x-data="{
        scroll(direction) {
            const element = this.$refs.track;
            if (! element) return;
            element.scrollBy({ left: direction * Math.max(element.clientWidth * 0.78, 260), behavior: 'smooth' });
        },
        startDrag(event) {
            const element = this.$refs.track;
            if (! element) return;
            element.dataset.dragging = 'true';
            element.dataset.startX = event.pageX;
            element.dataset.scrollLeft = element.scrollLeft;
            element.classList.add('cursor-grabbing');
        },
        onDrag(event) {
            const element = this.$refs.track;
            if (! element || element.dataset.dragging !== 'true') return;
            const startX = Number(element.dataset.startX || 0);
            const scrollLeft = Number(element.dataset.scrollLeft || 0);
            element.scrollLeft = scrollLeft - (event.pageX - startX);
        },
        endDrag() {
            const element = this.$refs.track;
            if (! element) return;
            element.dataset.dragging = 'false';
            element.classList.remove('cursor-grabbing');
        },
    }"
    class="iitec-container iitec-section"
>
    <div class="border-b border-slate-200 pb-4">
        <div class="flex items-end justify-between gap-4">
            <h2 class="iitec-section-title text-xl sm:text-2xl">{{ $title }}</h2>

            <div class="hidden items-center gap-2 text-slate-300 md:flex">
                <button
                    type="button"
                    x-on:click="scroll(-1)"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white transition hover:border-sky-200 hover:text-sky-600"
                    aria-label="Anterior"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M11.667 5 6.667 10l5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                    </svg>
                </button>
                <button
                    type="button"
                    x-on:click="scroll(1)"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white transition hover:border-sky-200 hover:text-sky-600"
                    aria-label="Siguiente"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m8.333 5 5 5-5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="pt-6">
        <div
            id="{{ $carouselId }}"
            x-ref="track"
            x-on:mousedown="startDrag($event)"
            x-on:mousemove="onDrag($event)"
            x-on:mouseup="endDrag()"
            x-on:mouseleave="endDrag()"
            class="no-scrollbar flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth px-1 pb-3 select-none"
        >
            @foreach ($items as $item)
                @php
                    $isModel = $item instanceof \App\Models\Product;
                    $imagePath = $isModel ? ($item->main_image ?: $item->images->first()?->path) : ($item['image'] ?? null);
                    $imageUrl = $imagePath
                        ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://', '/storage/']) ? $imagePath : \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath))
                        : null;
                    $name = $isModel ? $item->name : ($item['name'] ?? 'Producto IITEC');
                    $currentPrice = $isModel ? $item->current_price : ($item['current_price'] ?? 199.90);
                    $originalPrice = $isModel ? $item->original_price : ($item['original_price'] ?? null);
                @endphp

                <article class="iitec-card min-w-[calc(50%-0.5rem)] snap-start p-4 sm:min-w-[calc(50%-0.5rem)] lg:min-w-[calc(33.333%-0.7rem)] xl:min-w-[calc(20%-0.8rem)]">
                    <div class="flex h-40 items-center justify-center rounded-[1.5rem] bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.10),_transparent_35%),linear-gradient(180deg,_#fff,_#f8fafc)] p-4">
                        @if ($imageUrl)
                            <img src="{{ $imageUrl }}" alt="{{ $name }}" class="max-h-28 w-auto object-contain">
                        @else
                            <svg class="h-20 w-20 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M4 7.5 12 4l8 3.5v9L12 20l-8-3.5v-9Z" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M12 4v16M4 7.5l8 3.5 8-3.5" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                        @endif
                    </div>

                    <div class="mt-4">
                        <div class="flex flex-wrap items-end gap-2">
                            <span class="iitec-price">S/ {{ number_format($currentPrice, 2) }}</span>
                            @if ($originalPrice)
                                <span class="iitec-old-price">S/ {{ number_format($originalPrice, 2) }}</span>
                            @endif
                        </div>

                        <h3 class="mt-2 line-clamp-2 text-sm font-medium leading-6 text-slate-700 sm:text-base">
                            {{ $name }}
                        </h3>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
