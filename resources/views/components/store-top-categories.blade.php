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
            return route('categories.show', $item);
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
                    $icon = $isModel ? 'grid' : $item['icon'];
                    $imagePath = $isModel ? ($item->banner ?: $item->image ?: $item->image_menu) : null;
                    $imageUrl = $imagePath
                        ? (\Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://', '/storage/']) ? $imagePath : \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath))
                        : null;
                    $iconSvg = $isModel ? $item->icon_svg : null;
                    $color = $isModel ? ($item->color ?: '#0f172a') : '#0f172a';
                    $url = $resolveUrl($item);
                @endphp

                <a
                    href="{{ $url }}"
                    class="{{ $index >= 4 ? 'sm:col-span-1 xl:col-span-2' : '' }} iitec-card group p-5 transition hover:-translate-y-1 hover:shadow-md"
                >
                    <div class="flex h-48 items-center justify-center rounded-[1.5rem] bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.10),_transparent_35%),linear-gradient(180deg,_#ffffff,_#f8fafc)] p-6">
                        @if ($imageUrl)
                            <img src="{{ $imageUrl }}" alt="{{ $name }}" class="h-full w-full rounded-[1.25rem] object-cover">
                        @elseif ($iconSvg)
                            <span class="flex h-28 w-28 items-center justify-center text-slate-300 transition group-hover:text-sky-500 [&_svg]:h-28 [&_svg]:w-28" style="color: {{ $color }};">{!! $iconSvg !!}</span>
                        @else
                            <svg class="h-28 w-28 text-slate-300 transition group-hover:text-sky-500" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M4 7.5 12 4l8 3.5v9L12 20l-8-3.5v-9Z" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M12 4v16M4 7.5l8 3.5 8-3.5" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                        @endif
                    </div>

                    <p class="mt-5 text-center text-lg font-semibold text-slate-900 transition group-hover:text-sky-600">
                        {{ $name }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>
</section>
