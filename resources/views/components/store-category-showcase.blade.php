@props([
    'category' => 'Audio',
    'products' => collect(),
    'bannerTitle' => 'Experiencias conectadas para tu espacio',
    'bannerText' => 'Bloque preparado para campañas por categoría, banners administrables y promociones visuales.',
    'bannerCta' => 'Explorar categoría',
    'bannerHref' => null,
    'bannerImage' => null,
    'bannerAlt' => null,
    'bannerBackgroundColor' => null,
    'bannerTextColor' => null,
])

@php
    $fallbackProducts = collect([
        ['name' => 'Sistema de audio IITEC One', 'current_price' => 899.00, 'original_price' => 1029.00],
        ['name' => 'Monitor curvo inmersivo', 'current_price' => 1299.00, 'original_price' => 1499.00],
        ['name' => 'Auriculares wireless studio', 'current_price' => 249.90, 'original_price' => 319.00],
        ['name' => 'Barra de sonido smart', 'current_price' => 579.00, 'original_price' => 699.00],
    ]);

    $items = collect($products)->values();

    if ($items->count() < 4) {
        $items = $items->concat($fallbackProducts->take(4 - $items->count()))->take(4);
    } else {
        $items = $items->take(4);
    }

    $resolvedBannerHref = $bannerHref ?: route('catalog.index');
    $bannerImageUrl = $bannerImage
        ? (\Illuminate\Support\Str::startsWith($bannerImage, ['http://', 'https://', '/storage/']) ? $bannerImage : \Illuminate\Support\Facades\Storage::disk('public')->url($bannerImage))
        : null;
@endphp

<section class="iitec-container iitec-section">
    <div class="overflow-hidden rounded-[2rem] bg-[linear-gradient(180deg,_#f8fafc_0%,_#f1f5f9_100%)] px-4 py-5 sm:px-6 lg:px-8 lg:py-8">
        <div class="grid gap-6 xl:grid-cols-[minmax(0,60%)_minmax(320px,40%)] xl:items-stretch">
            <div class="min-w-0">
                <div class="mb-5">
                    <span class="block h-1.5 w-12 rounded-full bg-sky-600"></span>
                    <h2 class="mt-4 text-2xl font-black tracking-tight text-slate-950 lg:text-[2rem]">
                        {{ $category }}
                    </h2>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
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
                            $productUrl = $isModel ? route('products.show', $item) : route('catalog.index');
                        @endphp

                        <article class="iitec-card flex h-full gap-4 p-4">
                            <a href="{{ $productUrl }}" class="flex h-28 w-28 shrink-0 items-center justify-center rounded-[1.25rem] bg-white p-3 ring-1 ring-slate-100">
                                @if ($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="{{ $name }}" class="max-h-20 w-auto object-contain">
                                @else
                                    <svg class="h-16 w-16 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M4 7.5 12 4l8 3.5v9L12 20l-8-3.5v-9Z" stroke="currentColor" stroke-width="1.5"/>
                                        <path d="M12 4v16M4 7.5l8 3.5 8-3.5" stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                @endif
                            </a>

                            <div class="flex min-w-0 flex-1 flex-col">
                                <div class="flex flex-wrap items-end gap-2">
                                    <span class="iitec-price">S/ {{ number_format($currentPrice, 2) }}</span>
                                    @if ($originalPrice)
                                        <span class="iitec-old-price">S/ {{ number_format($originalPrice, 2) }}</span>
                                    @endif
                                </div>

                                <h3 class="mt-2 line-clamp-2 text-sm font-medium leading-6 text-slate-700 sm:text-base">
                                    <a href="{{ $productUrl }}" class="transition hover:text-sky-600">{{ $name }}</a>
                                </h3>

                                <div class="mt-auto pt-4">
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
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <aside class="relative overflow-hidden rounded-[2rem] bg-[linear-gradient(145deg,_rgba(14,165,233,0.10),_rgba(255,255,255,0.92)_38%,_rgba(226,232,240,0.88)_100%)] p-6 ring-1 ring-slate-200 lg:p-8" @if($bannerBackgroundColor) style="background-color: {{ $bannerBackgroundColor }};" @endif>
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(14,165,233,0.18),_transparent_28%),radial-gradient(circle_at_bottom_left,_rgba(2,132,199,0.10),_transparent_26%)]"></div>

                @if ($bannerImageUrl)
                    <div class="absolute inset-0">
                        <img src="{{ $bannerImageUrl }}" alt="{{ $bannerAlt ?: $category }}" class="h-full w-full object-cover">
                    </div>
                    <div class="absolute inset-0 bg-slate-950/35"></div>
                @endif

                <div class="relative z-10 flex h-full min-h-[320px] flex-col justify-between text-slate-950 {{ $bannerImageUrl ? 'text-white' : '' }}" @if($bannerTextColor) style="color: {{ $bannerTextColor }};" @endif>
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.24em] {{ $bannerImageUrl ? 'text-white/70' : ($bannerTextColor ? 'opacity-70' : 'text-sky-600') }}">
                            Categoria destacada
                        </p>
                        <h3 class="mt-4 max-w-[14ch] text-3xl font-black leading-tight lg:text-4xl">
                            {{ $bannerTitle }}
                        </h3>
                        <p class="mt-4 max-w-[28rem] text-sm leading-7 {{ $bannerImageUrl ? 'text-white/85' : ($bannerTextColor ? 'opacity-85' : 'text-slate-600') }}">
                            {{ $bannerText }}
                        </p>
                    </div>

                    @if (! $bannerImageUrl)
                        <div class="mx-auto my-8 flex flex-1 items-center justify-center">
                            <svg class="h-48 w-48 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="5" y="4.5" width="14" height="15" rx="3" stroke="currentColor" stroke-width="1.4"/>
                                <path d="M9 4.5v15M15 4.5v15M5 9.5h14M5 14.5h14" stroke="currentColor" stroke-opacity=".45" stroke-width="1.1"/>
                                <path d="M10.25 18h3.5" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                            </svg>
                        </div>
                    @endif

                    <div>
                        <a href="{{ $resolvedBannerHref }}" class="{{ $bannerImageUrl ? 'inline-flex items-center justify-center rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-slate-100' : 'iitec-btn-primary' }}">
                            {{ $bannerCta }}
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
