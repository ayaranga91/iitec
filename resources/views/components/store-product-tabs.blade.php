@props([
    'latestProducts' => collect(),
    'offerProducts' => collect(),
    'featuredProducts' => collect(),
])

@php
    $fallbackProducts = collect([
        ['name' => 'Laptop ejecutiva IITEC', 'current_price' => 2749.99, 'original_price' => 2780.99],
        ['name' => 'Auriculares wireless studio', 'current_price' => 249.95, 'original_price' => 289.99],
        ['name' => 'Smartwatch rendimiento pro', 'current_price' => 425.89, 'original_price' => 545.89],
        ['name' => 'Headphones PureBass', 'current_price' => 99.95, 'original_price' => 99.99],
        ['name' => 'Camara instantanea Snap', 'current_price' => 179.99, 'original_price' => 239.99],
        ['name' => 'Action Cam 4K', 'current_price' => 229.99, 'original_price' => null],
        ['name' => 'Visor VR bluetooth', 'current_price' => 72.00, 'original_price' => 99.99],
        ['name' => 'Proyector pocket X4010', 'current_price' => 1139.00, 'original_price' => 1789.99],
    ]);

    $fillProducts = function ($items) use ($fallbackProducts) {
        $collection = collect($items)->values();

        if ($collection->count() >= 8) {
            return $collection->take(8);
        }

        $needed = 8 - $collection->count();

        return $collection->concat($fallbackProducts->take($needed))->take(8);
    };

    $tabs = [
        'latest' => [
            'label' => 'Nuevos ingresos',
            'items' => $fillProducts($latestProducts),
        ],
        'offers' => [
            'label' => 'En oferta',
            'items' => $fillProducts($offerProducts),
        ],
        'featured' => [
            'label' => 'Mejor valorados',
            'items' => $fillProducts($featuredProducts),
        ],
    ];
@endphp

<section
    x-data="{ activeTab: 'latest' }"
    class="min-w-0"
>
    <div class="flex flex-col gap-4 border-b border-slate-200 pb-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
            @foreach ($tabs as $key => $tab)
                <button
                    type="button"
                    x-on:click="activeTab = '{{ $key }}'"
                    class="relative pb-2 text-base font-medium text-slate-400 transition lg:text-lg"
                    x-bind:class="activeTab === '{{ $key }}' ? 'text-slate-950' : 'hover:text-slate-700'"
                >
                    {{ $tab['label'] }}
                    <span
                        x-show="activeTab === '{{ $key }}'"
                        class="absolute inset-x-0 -bottom-[17px] h-[3px] rounded-full bg-sky-600"
                    ></span>
                </button>
            @endforeach
        </div>

        <div class="hidden items-center gap-2 text-slate-300 lg:flex">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M11.667 5 6.667 10l5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                </svg>
            </span>
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="m8.333 5 5 5-5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                </svg>
            </span>
        </div>
    </div>

    @foreach ($tabs as $key => $tab)
        <div x-show="activeTab === '{{ $key }}'" x-cloak class="pt-6">
            <div class="grid grid-cols-1 overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white md:grid-cols-2 xl:grid-cols-4">
                @foreach ($tab['items'] as $item)
                    <x-store-product-grid-item :product="$item" />
                @endforeach
            </div>
        </div>
    @endforeach
</section>
