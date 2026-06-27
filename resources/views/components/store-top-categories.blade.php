@props([
    'categories' => collect(),
])

@php
    $demoCategories = collect([
        ['name' => 'Laptops', 'slug' => null, 'icon' => 'laptop'],
        ['name' => 'Computadoras', 'slug' => null, 'icon' => 'desktop'],
        ['name' => 'Monitores', 'slug' => null, 'icon' => 'monitor'],
        ['name' => 'Audio', 'slug' => null, 'icon' => 'audio'],
        ['name' => 'Camaras', 'slug' => null, 'icon' => 'camera'],
        ['name' => 'Impresoras', 'slug' => null, 'icon' => 'printer'],
    ]);

    $items = collect($categories)
        ->take(6)
        ->values();

    if ($items->count() < 6) {
        $items = $items->concat($demoCategories->take(6 - $items->count()))->take(6)->values();
    }

    $resolveUrl = function ($item) {
        if ($item instanceof \App\Models\Category) {
            return route('catalog.index', ['category' => $item->slug]);
        }

        return route('catalog.index');
    };
@endphp

<section class="iitec-promo-strip">
    <div class="iitec-container">
        <p class="text-center text-sm font-medium sm:text-base lg:text-lg">
            Descubre tecnologia para tu hogar, oficina y negocio con ofertas seleccionadas.
        </p>
    </div>
</section>

<section class="iitec-container py-10 lg:py-12">
    <div class="grid gap-8 lg:grid-cols-[minmax(220px,25%)_minmax(0,75%)] lg:items-start">
        <div class="flex flex-col gap-6">
            <div>
                <p class="text-sm text-slate-500">Destacadas</p>
                <h2 class="iitec-section-title mt-4 max-w-[10ch] lg:text-4xl">
                    Categorias destacadas esta semana
                </h2>
            </div>

            <div class="flex items-center gap-3 text-slate-300">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M11.667 5 6.667 10l5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                    </svg>
                </span>
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m8.333 5 5 5-5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                    </svg>
                </span>
            </div>

            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 text-sm font-black uppercase tracking-[0.18em] text-slate-950 transition hover:text-sky-600">
                <span>Ver catalogo completo</span>
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="m8.333 5 5 5-5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/>
                </svg>
            </a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($items as $index => $item)
                @php
                    $isModel = $item instanceof \App\Models\Category;
                    $name = $isModel ? $item->name : $item['name'];
                    $icon = $isModel ? match (strtolower($item->name)) {
                        'laptops' => 'laptop',
                        'computadoras' => 'desktop',
                        'monitores' => 'monitor',
                        'audio' => 'audio',
                        'camaras' => 'camera',
                        'impresoras' => 'printer',
                        default => 'grid',
                    } : $item['icon'];
                    $url = $resolveUrl($item);
                @endphp

                <a
                    href="{{ $url }}"
                    class="{{ $index >= 4 ? 'sm:col-span-1 xl:col-span-2' : '' }} iitec-card group p-5 transition hover:-translate-y-1 hover:shadow-md"
                >
                    <div class="flex h-48 items-center justify-center rounded-[1.5rem] bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.10),_transparent_35%),linear-gradient(180deg,_#ffffff,_#f8fafc)] p-6">
                        @switch($icon)
                            @case('laptop')
                                <svg class="h-28 w-28 text-slate-300 transition group-hover:text-sky-500" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="6" y="5" width="12" height="9" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M4 17.5h16M8.5 17.5 9.5 19h5l1-1.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                                </svg>
                                @break
                            @case('desktop')
                                <svg class="h-28 w-28 text-slate-300 transition group-hover:text-sky-500" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="4" y="5" width="16" height="10" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M10 19h4M12 15v4" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                                </svg>
                                @break
                            @case('monitor')
                                <svg class="h-28 w-28 text-slate-300 transition group-hover:text-sky-500" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="4" y="5" width="16" height="10" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M9 19h6M12 15v4" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                                </svg>
                                @break
                            @case('audio')
                                <svg class="h-28 w-28 text-slate-300 transition group-hover:text-sky-500" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M7 12a5 5 0 0 1 10 0v1a2 2 0 0 1-2 2h-1v-3.5a2.5 2.5 0 1 0-5 0V15H8a2 2 0 0 1-2-2v-1a6 6 0 0 1 1-3.354" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                                </svg>
                                @break
                            @case('camera')
                                <svg class="h-28 w-28 text-slate-300 transition group-hover:text-sky-500" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="4" y="7" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                    <circle cx="12" cy="12.5" r="3" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M8 7 9.5 5.5h5L16 7" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                                </svg>
                                @break
                            @case('printer')
                                <svg class="h-28 w-28 text-slate-300 transition group-hover:text-sky-500" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M7 8V5h10v3M7 15H6a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-1" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M7 12h10v7H7z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M9.5 15h5" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                                </svg>
                                @break
                            @default
                                <svg class="h-28 w-28 text-slate-300 transition group-hover:text-sky-500" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M4 7.5 12 4l8 3.5v9L12 20l-8-3.5v-9Z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M12 4v16M4 7.5l8 3.5 8-3.5" stroke="currentColor" stroke-width="1.5"/>
                                </svg>
                        @endswitch
                    </div>

                    <p class="mt-5 text-center text-lg font-semibold text-slate-900 transition group-hover:text-sky-600">
                        {{ $name }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>
</section>
