@extends('layouts.store')

@php
    $variantPayload = $variantSelector['variants'] ?? [];
    $variantGroups = $variantSelector['optionGroups'] ?? [];
    $defaultVariant = collect($variantPayload)->first();
    $displaySku = $defaultVariant['sku'] ?? $product->sku;
    $displayPrice = $defaultVariant['current_price'] ?? $product->current_price;
    $displayStock = $defaultVariant['stock'] ?? $product->stock;
    $displayOriginalPrice = $defaultVariant['formatted_original_price'] ?? ($product->original_price ? number_format($product->original_price, 2) : null);
    $isWishlisted = in_array($product->id, $wishlistSummary['ids'] ?? [], true);
    $compareIds = array_map('intval', $compareSummary['ids'] ?? []);
    $reviewCount = $reviewMetrics['count'] ?? 0;
    $reviewAverage = $reviewMetrics['average'] ?? 0;
    $questionCount = $answeredQuestions->count();
    $mediaItems = $product->gallery_media_items;
    $primaryMedia = $mediaItems->firstWhere('is_primary', true) ?: $mediaItems->first();
    $primarySchemaImage = $primaryMedia['thumbnail'] ?? $primaryMedia['src'] ?? null;
    $providerName = $product->supplier_name ?: null;
    $isExclusiveOnline = (bool) $product->is_featured;
    $defaultDiscountPercent = $product->original_price && $product->current_price < $product->original_price
        ? (int) round((1 - ($product->current_price / $product->original_price)) * 100)
        : null;

    $technicalGroups = $product->attributeValues
        ->filter(fn ($value) => $value->attribute?->is_visible && filled($value->value))
        ->groupBy(fn ($value) => $value->attribute?->group?->name ?? 'Especificaciones');

    $priorityAttributes = [
        'pantalla',
        'procesador',
        'memoria_ram',
        'memoria ram',
        'almacenamiento',
        'tarjeta_grafica',
        'tarjeta grafica',
        'sistema_operativo',
        'frecuencia',
        'tasa de refresco',
    ];

    $attributeHighlights = collect(
        $product->attributeValues
            ->filter(fn ($value) => $value->attribute?->is_visible && filled($value->value))
            ->sortBy(function ($value) use ($priorityAttributes) {
                $attributeKey = \Illuminate\Support\Str::lower($value->attribute->slug ?: $value->attribute->name);
                $index = array_search($attributeKey, $priorityAttributes, true);

                return $index === false ? 999 : $index;
            })
            ->map(function ($value) {
                $suffix = $value->attribute->unit ? ' '.$value->attribute->unit : '';

                return $value->attribute->name.': '.$value->value.$suffix;
            })
            ->all()
    );

    $descriptionHighlights = collect(preg_split('/[\r\n]+|[.;]+/', strip_tags($product->short_description ?: '')))
        ->map(fn ($line) => trim($line))
        ->filter()
        ->take(6);

    $articleHighlights = $attributeHighlights
        ->concat($descriptionHighlights)
        ->unique()
        ->take(6)
        ->values();

    $prioritySpecificationMap = [
        'pantalla' => 'Tamano de pantalla',
        'procesador' => 'Procesador',
        'detalle del procesador' => 'Detalle del procesador',
        'detalle_procesador' => 'Detalle del procesador',
        'memoria ram' => 'Memoria RAM',
        'memoria_ram' => 'Memoria RAM',
        'almacenamiento' => 'Capacidad de disco solido SSD',
        'capacidad de disco sÃ³lido ssd' => 'Capacidad de disco solido SSD',
        'capacidad de disco solido ssd' => 'Capacidad de disco solido SSD',
        'tarjeta grÃ¡fica' => 'Tarjeta grafica',
        'tarjeta grafica' => 'Tarjeta grafica',
        'sistema operativo' => 'Sistema operativo',
        'resoluciÃ³n' => 'Resolucion',
        'resolucion' => 'Resolucion',
        'frecuencia' => 'Frecuencia',
        'tasa de refresco' => 'Frecuencia',
        'color' => 'Color',
        'idioma del teclado' => 'Idioma del teclado',
        'duraciÃ³n de baterÃ­a' => 'Duracion de bateria',
        'duracion de bateria' => 'Duracion de bateria',
        'puertos' => 'Puertos',
        'wifi' => 'WiFi',
        'bluetooth' => 'Bluetooth',
        'peso' => 'Peso',
        'garantÃ­a' => 'Garantia',
        'garantia' => 'Garantia',
    ];

    $attributeLookup = $product->attributeValues
        ->filter(fn ($value) => $value->attribute?->is_visible && filled($value->value))
        ->mapWithKeys(function ($value) {
            $key = \Illuminate\Support\Str::of($value->attribute->slug ?: $value->attribute->name)->lower()->ascii()->replace(['-', '_'], ' ')->squish()->value();
            $suffix = $value->attribute->unit ? ' '.$value->attribute->unit : '';

            return [$key => $value->value.$suffix];
        });

    $specifications = collect($prioritySpecificationMap)
        ->map(function ($label, $key) use ($attributeLookup) {
            $normalizedKey = \Illuminate\Support\Str::of($key)->lower()->ascii()->replace(['-', '_'], ' ')->squish()->value();
            $value = $attributeLookup->get($normalizedKey);

            return filled($value) ? ['label' => $label, 'value' => $value] : null;
        })
        ->filter()
        ->values();

    if (filled($product->weight)) {
        $specifications->push(['label' => 'Peso', 'value' => rtrim(rtrim(number_format((float) $product->weight, 3, '.', ''), '0'), '.').' kg']);
    }

    if (filled($product->warranty_text)) {
        $specifications->push(['label' => 'Garantia', 'value' => $product->warranty_text]);
    } elseif (filled($product->warranty_months)) {
        $specifications->push(['label' => 'Garantia', 'value' => $product->warranty_months.' meses']);
    }

    $remainingSpecifications = $product->attributeValues
        ->filter(fn ($value) => $value->attribute?->is_visible && filled($value->value))
        ->reject(function ($value) use ($specifications) {
            return $specifications->contains('label', $value->attribute->name);
        })
        ->map(function ($value) {
            $suffix = $value->attribute->unit ? ' '.$value->attribute->unit : '';

            return [
                'label' => $value->attribute->name,
                'value' => $value->value.$suffix,
            ];
        });

    $specifications = $specifications
        ->concat($remainingSpecifications)
        ->unique(fn ($item) => \Illuminate\Support\Str::lower($item['label']).'|'.$item['value'])
        ->values();

    $descriptionSections = collect([
        [
            'title' => 'Beneficios',
            'content' => collect(preg_split('/[\r\n]+|[,;]+/', (string) $product->benefits))->map(fn ($item) => trim($item))->filter()->values()->all(),
        ],
        [
            'title' => 'Por que comprar',
            'content' => collect(preg_split('/[\r\n]+|[,;]+/', (string) $product->why_buy))->map(fn ($item) => trim($item))->filter()->values()->all(),
        ],
        [
            'title' => 'Aplicaciones',
            'content' => collect(preg_split('/[\r\n]+|[,;]+/', (string) $product->applications))->map(fn ($item) => trim($item))->filter()->values()->all(),
        ],
        [
            'title' => 'Contenido de la caja',
            'content' => collect(preg_split('/[\r\n]+|[,;]+/', (string) $product->box_contents))->map(fn ($item) => trim($item))->filter()->values()->all(),
        ],
    ])->filter(fn ($section) => ! empty($section['content']))->values()->all();
@endphp

@push('head')
    @php
        $productSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $product->meta_description ?: $product->short_description,
            'sku' => $displaySku,
            'brand' => $product->brand?->name ? ['@type' => 'Brand', 'name' => $product->brand->name] : null,
            'image' => array_values(array_filter([$primarySchemaImage])),
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => $product->currency,
                'price' => number_format((float) $displayPrice, 2, '.', ''),
                'availability' => $displayStock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'url' => route('products.show', $product),
            ],
            'additionalProperty' => $product->attributeValues
                ->filter(fn ($value) => $value->attribute?->is_visible && filled($value->value))
                ->map(fn ($value) => [
                    '@type' => 'PropertyValue',
                    'name' => $value->attribute->name,
                    'value' => $value->value,
                ])
                ->values()
                ->all(),
        ];

        if (! empty($reviewSchema['aggregateRating'])) {
            $productSchema['aggregateRating'] = $reviewSchema['aggregateRating'];
        }

        if (! empty($reviewSchema['review'])) {
            $productSchema['review'] = $reviewSchema['review'];
        }
    @endphp
    <script type="application/ld+json">
        {!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    <section
        class="bg-[#f5f5f5] py-8 lg:py-2"
        x-data="{
            mediaItems: @js($mediaItems->values()),
            activeIndex: 0,
            optionGroups: @js($variantGroups),
            variants: @js($variantPayload),
            selectedOptions: {},
            currentVariant: null,
            quantity: 1,
            init() {
                const initialIndex = this.mediaItems.findIndex((item) => item.is_primary);
                this.activeIndex = initialIndex >= 0 ? initialIndex : 0;

                if (this.variants.length) {
                    const firstVariant = this.variants[0];
                    Object.entries(firstVariant.options).forEach(([groupSlug, option]) => {
                        this.selectedOptions[groupSlug] = String(option.id);
                    });
                    this.syncVariant();
                }
            },
            get activeMedia() {
                return this.mediaItems[this.activeIndex] ?? null;
            },
            setActive(index) {
                if (index < 0 || index >= this.mediaItems.length) {
                    return;
                }

                this.activeIndex = index;
            },
            nextMedia() {
                if (! this.mediaItems.length) {
                    return;
                }

                this.activeIndex = (this.activeIndex + 1) % this.mediaItems.length;
            },
            previousMedia() {
                if (! this.mediaItems.length) {
                    return;
                }

                this.activeIndex = (this.activeIndex - 1 + this.mediaItems.length) % this.mediaItems.length;
            },
            selectOption(groupSlug, valueId) {
                this.selectedOptions[groupSlug] = String(valueId);
                this.syncVariant();
            },
            syncVariant() {
                this.currentVariant = this.variants.find((variant) => {
                    return Object.entries(variant.options).every(([groupSlug, option]) => {
                        return String(this.selectedOptions[groupSlug] ?? '') === String(option.id);
                    });
                }) ?? null;

                if (this.currentVariant?.image) {
                    const variantImageIndex = this.mediaItems.findIndex((item) => item.src === this.currentVariant.image);

                    if (variantImageIndex >= 0) {
                        this.activeIndex = variantImageIndex;
                    } else {
                        this.mediaItems.unshift({
                            id: `variant-${this.currentVariant.id}`,
                            type: 'image',
                            src: this.currentVariant.image,
                            thumbnail: this.currentVariant.image,
                            embed_url: null,
                            alt: this.currentVariant.summary || '{{ $product->name }}',
                            title: this.currentVariant.summary || '{{ $product->name }}',
                            is_primary: false,
                        });
                        this.activeIndex = 0;
                    }
                }

                if (this.quantity > this.maxAllowedQuantity()) {
                    this.quantity = this.maxAllowedQuantity();
                }
            },
            isSelected(groupSlug, valueId) {
                return String(this.selectedOptions[groupSlug] ?? '') === String(valueId);
            },
            optionAvailable(groupSlug, valueId) {
                return this.variants.some((variant) => {
                    return Object.entries(this.selectedOptions).every(([slug, selectedId]) => {
                        if (slug === groupSlug) {
                            return String(variant.options[slug]?.id ?? '') === String(valueId);
                        }

                        return !selectedId || String(variant.options[slug]?.id ?? '') === String(selectedId);
                    });
                });
            },
            displayPrice() {
                return this.currentVariant ? this.currentVariant.formatted_price : '{{ number_format($product->current_price, 2) }}';
            },
            displayOriginalPrice() {
                return this.currentVariant?.formatted_original_price ?? @js($displayOriginalPrice);
            },
            displaySku() {
                return this.currentVariant?.sku || '{{ $product->sku }}';
            },
            displayStock() {
                return this.currentVariant ? this.currentVariant.stock : {{ (int) $product->stock }};
            },
            displaySummary() {
                return this.currentVariant?.summary || '';
            },
            canPurchase() {
                return this.currentVariant ? (this.currentVariant.status && this.currentVariant.stock > 0) : {{ $product->stock > 0 && $product->is_active ? 'true' : 'false' }};
            },
            maxAllowedQuantity() {
                const stock = this.displayStock();
                return stock > 0 ? stock : 1;
            },
            decreaseQuantity() {
                this.quantity = Math.max(1, this.quantity - 1);
            },
            increaseQuantity() {
                this.quantity = Math.min(this.maxAllowedQuantity(), this.quantity + 1);
            },
            discountPercent() {
                const currentPrice = Number(String(this.displayPrice()).replace(',', ''));
                const originalPrice = Number(String(this.displayOriginalPrice() || '').replace(',', ''));

                if (! originalPrice || originalPrice <= currentPrice) {
                    return @js($defaultDiscountPercent);
                }

                return Math.round((1 - (currentPrice / originalPrice)) * 100);
            },
        }"
    >
        <div class="container-shell">
            <nav aria-label="Breadcrumb" class="mb-5">
                <ol class="flex flex-wrap items-center gap-2 text-[12px] text-slate-500">
                    @foreach ($breadcrumbs as $crumb)
                        <li class="flex items-center gap-2">
                            @if (! $loop->first)
                                <span class="text-slate-300">/</span>
                            @endif

                            @if ($loop->last)
                                <span class="font-medium text-slate-700">{{ $crumb['label'] }}</span>
                            @else
                                <a href="{{ $crumb['url'] }}" class="transition hover:text-sky-700">{{ $crumb['label'] }}</a>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>

            <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_320px] xl:grid-rows-[auto_auto] xl:items-start">
                <div class="order-1 rounded-[2rem] bg-white p-4 shadow-sm sm:p-5 lg:p-6">
                    <div class="grid gap-6 xl:grid-cols-[84px_minmax(0,1.1fr)_minmax(0,0.95fr)] xl:gap-8">
                    <div class="order-2 xl:order-1">
                        <div class="flex gap-3 overflow-x-auto pb-2 xl:flex-col xl:overflow-visible xl:pb-0">
                            @foreach ($mediaItems as $index => $media)
                                <button
                                    type="button"
                                    x-on:click="setActive({{ $index }})"
                                    class="relative flex h-[72px] w-[72px] shrink-0 items-center justify-center overflow-hidden rounded-lg border bg-white p-1.5 transition"
                                    :class="activeIndex === {{ $index }} ? 'border-slate-900 ring-1 ring-slate-900/10' : 'border-slate-200 hover:border-sky-500'"
                                >
                                    <img src="{{ $media['thumbnail'] }}" alt="{{ $media['alt'] }}" class="h-full w-full object-contain">
                                    @if (($media['type'] ?? 'image') !== 'image')
                                        <span class="absolute inset-0 flex items-center justify-center bg-slate-950/25">
                                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-900">
                                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path d="M6.5 5.75v8.5L14 10 6.5 5.75Z"/>
                                                </svg>
                                            </span>
                                        </span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="order-1 xl:order-2">
                        <div class="relative flex min-h-[360px] items-center justify-center rounded-[1.5rem] border border-slate-200 bg-white px-6 py-8 lg:min-h-[460px]">
                            <template x-if="activeMedia && activeMedia.type === 'image'">
                                <img :src="activeMedia.src" :alt="activeMedia.alt" class="h-[320px] w-full object-contain lg:h-[460px]">
                            </template>
                            <template x-if="activeMedia && activeMedia.type === 'video_youtube'">
                                <iframe
                                    :src="activeMedia.embed_url"
                                    :title="activeMedia.title"
                                    class="h-[320px] w-full rounded-2xl lg:h-[460px]"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                ></iframe>
                            </template>
                            <template x-if="activeMedia && activeMedia.type === 'video_mp4'">
                                <video controls class="h-[320px] w-full rounded-2xl bg-slate-950 object-contain lg:h-[460px]">
                                    <source :src="activeMedia.src" type="video/mp4">
                                </video>
                            </template>
                            <template x-if="!activeMedia">
                                <div class="flex h-[320px] w-full items-center justify-center rounded-2xl bg-slate-50 lg:h-[460px]">
                                    <svg class="h-24 w-24 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M4 8.5 12 4l8 4.5V17.5L12 22l-8-4.5V8.5Z" stroke="currentColor" stroke-width="1.5"/>
                                        <path d="M12 4v18M4 8.5l8 4.5 8-4.5" stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                </div>
                            </template>

                            <template x-if="mediaItems.length > 1">
                                <div>
                                    <button type="button" x-on:click="previousMedia()" class="absolute left-4 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-slate-200 bg-white/95 text-slate-700 shadow-sm transition hover:border-sky-500 hover:text-sky-600">
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                            <path d="m12.5 4.5-5 5 5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/>
                                        </svg>
                                    </button>
                                    <button type="button" x-on:click="nextMedia()" class="absolute right-4 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-slate-200 bg-white/95 text-slate-700 shadow-sm transition hover:border-sky-500 hover:text-sky-600">
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                            <path d="m7.5 4.5 5 5-5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/>
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <div class="mt-5 flex items-center justify-center gap-2">
                            @foreach ($mediaItems as $index => $media)
                                <button
                                    type="button"
                                    x-on:click="setActive({{ $index }})"
                                    class="h-2.5 w-2.5 rounded-full transition"
                                    :class="activeIndex === {{ $index }} ? 'bg-rose-600' : 'bg-slate-300 hover:bg-slate-400'"
                                    aria-label="Ir a la imagen {{ $index + 1 }}"
                                ></button>
                            @endforeach
                        </div>
                    </div>

                    <div class="order-3 min-w-0">
                        <div class="space-y-5">
                            <div class="flex flex-wrap items-center gap-3 text-[13px] text-slate-500">
                                <span class="font-medium">SKU: <span class="font-semibold text-slate-700" x-text="displaySku()">{{ $displaySku }}</span></span>
                                @if ($product->brand)
                                    <a href="{{ route('brands.show', $product->brand) }}" class="font-semibold text-sky-700 transition hover:text-sky-600">{{ $product->brand->name }}</a>
                                @endif
                            </div>

                            <h1 class="max-w-3xl text-[18px] font-bold leading-[1.2] text-[#333] xl:text-[18px]">{{ $product->name }}</h1>

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[14px] text-[#6b7280]">
                                @if ($providerName)
                                    
                                @endif
                                <div class="flex items-center gap-1.5 text-amber-400">
                                    @for ($star = 1; $star <= 5; $star++)
                                        <svg class="h-4 w-4 {{ $star <= round($reviewAverage) ? 'fill-current' : 'fill-slate-200 text-slate-200' }}" viewBox="0 0 20 20" aria-hidden="true">
                                            <path d="m10 1.75 2.238 4.535 5.005.727-3.622 3.53.855 4.984L10 13.173 5.524 15.526l.855-4.984-3.622-3.53 5.005-.727L10 1.75Z"/>
                                        </svg>
                                    @endfor
                                    <span class="ml-1 text-sm font-semibold text-slate-700">{{ number_format((float) $reviewAverage, 1) }}</span>
                                </div>
                                <span class="text-sm">{{ $reviewCount }} opiniones</span>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                @if ($isWishlisted)
                                    <form action="{{ route('wishlist.destroy', $product) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-rose-200 hover:text-rose-600">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path d="M12 20.25s-7-4.35-7-10.05A4.2 4.2 0 0 1 9.2 6c1.3 0 2.23.53 2.8 1.35A3.55 3.55 0 0 1 14.8 6 4.2 4.2 0 0 1 19 10.2c0 5.7-7 10.05-7 10.05Z"/>
                                            </svg>
                                            Favorito
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('wishlist.store', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-rose-200 hover:text-rose-600">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M12 20.25s-7-4.35-7-10.05A4.2 4.2 0 0 1 9.2 6c1.3 0 2.23.53 2.8 1.35A3.55 3.55 0 0 1 14.8 6 4.2 4.2 0 0 1 19 10.2c0 5.7-7 10.05-7 10.05Z" stroke="currentColor" stroke-width="1.6"/>
                                            </svg>
                                            Favoritos
                                        </button>
                                    </form>
                                @endif

                                @if (in_array((int) $product->id, $compareIds, true))
                                    <form action="{{ route('compare.destroy', $product) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-sky-200 hover:text-sky-700">
                                            Comparando
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('compare.store', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-sky-200 hover:text-sky-700">
                                            Comparar
                                        </button>
                                    </form>
                                @endif

                             <button
    type="button"
    class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:text-slate-900"
    x-on:click="navigator.clipboard && navigator.clipboard.writeText(window.location.href)"
>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        class="h-5 w-5"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
        stroke-width="2"
    >
        <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M8.684 13.342C8.886 12.938 9 12.482 9 12s-.114-.938-.316-1.342m0 2.684a3 3 0 11.632-2.684m-.632 2.684l6.632 3.316m0-9.316L8.684 10.658m6.632-3.316a3 3 0 106.368-2.684 3 3 0 00-6.368 2.684zm0 9.316a3 3 0 106.368 2.684 3 3 0 00-6.368-2.684z"
        />
    </svg>

   
</button>
                            </div>

                            <div class="border-t border-slate-200 pt-5">
                                <h2 class="text-[16px] font-bold text-[#333]">Acerca del articulo</h2>
                                <ul class="mt-2  text-[12px] leading-5 text-[#333]">
                                    @forelse ($articleHighlights as $highlight)
                                        <li class="flex gap-3">
                                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-slate-500"></span>
                                            <span>{{ $highlight }}</span>
                                        </li>
                                    @empty
                                        <li class="text-[#6b7280]">Agrega atributos tecnicos o una descripcion corta estructurada para mostrar un resumen comercial mas completo.</li>
                                    @endforelse
                                </ul>
                                <a href="#especificaciones-tecnicas" class="mt-4 inline-flex text-[15px] font-semibold text-sky-700 transition hover:text-sky-600">Ver mas detalles</a>
                            </div>

                            @if ($variantGroups !== [])
                                <div class="border-t border-slate-200 pt-5">
                                    <div class="flex items-center justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">Selecciona tu variante</p>
                                            <p class="mt-1 text-sm text-slate-500" x-text="displaySummary() || 'Elige la combinacion disponible para este producto.'"></p>
                                        </div>
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Variantes</span>
                                    </div>

                                    <div class="mt-4 space-y-4">
                                        <template x-for="group in optionGroups" :key="group.slug">
                                            <div>
                                                <p class="text-sm font-semibold text-slate-700" x-text="group.name"></p>
                                                <div class="mt-3 flex flex-wrap gap-2">
                                                    <template x-for="value in group.values" :key="value.id">
                                                        <button
                                                            type="button"
                                                            @click="selectOption(group.slug, value.id)"
                                                            :disabled="!optionAvailable(group.slug, value.id)"
                                                            :class="isSelected(group.slug, value.id)
                                                                ? 'border-slate-900 bg-slate-900 text-white'
                                                                : 'border-slate-200 bg-white text-slate-700 hover:border-sky-300 disabled:cursor-not-allowed disabled:opacity-40'"
                                                            class="inline-flex items-center gap-2 rounded-full border px-3 py-2 text-sm font-medium transition"
                                                        >
                                                            <span x-show="value.color_hex" class="inline-flex h-4 w-4 rounded-full border border-white shadow" :style="`background-color:${value.color_hex}`"></span>
                                                            <span x-text="value.name"></span>
                                                        </button>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    <p x-show="!currentVariant" class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                                        Esta combinacion no existe o no tiene stock disponible.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                </div>

                <aside class="order-2 xl:col-start-2 xl:row-span-2 xl:sticky xl:top-28">
                    <div class="rounded-[1.5rem] border border-slate-200 bg-[#fafafa] p-4 shadow-sm">
                        <div class="space-y-4">
                            @if ($isExclusiveOnline)
                                <span class="inline-flex rounded-full bg-slate-900 px-3 py-1 text-xs font-bold uppercase tracking-[0.18em] text-white">Exclusivo online</span>
                            @endif

                            <div>
                                <div class="flex flex-wrap items-end gap-2">
                                    <p class="text-[28px] font-bold leading-none text-[#3f3f46]">S/ <span x-text="displayPrice()">{{ number_format($product->current_price, 2) }}</span></p>
                                    <template x-if="displayOriginalPrice()">
                                        <p class="pb-1 text-[12px] text-red-600 line-through">S/ <span x-text="displayOriginalPrice()"></span></p>
                                    </template>
                                    <template x-if="discountPercent()">
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                                            <span x-text="`${discountPercent()}% DSCTO`"></span>
                                        </span>
                                    </template>
                                </div>
                            </div>

                            <div class="border-y border-slate-200 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="inline-flex items-center rounded-full border border-slate-200 bg-white">
                                        <button type="button" x-on:click="decreaseQuantity()" class="inline-flex h-10 w-10 items-center justify-center text-lg font-semibold text-slate-700 transition hover:text-slate-900">-</button>
                                        <input type="number" x-model="quantity" min="1" :max="maxAllowedQuantity()" class="h-10 w-12 border-x border-slate-200 bg-transparent text-center text-[12px] font-semibold text-slate-900 focus:outline-none">
                                        <button type="button" x-on:click="increaseQuantity()" class="inline-flex h-10 w-10 items-center justify-center text-lg font-semibold text-slate-700 transition hover:text-slate-900">+</button>
                                    </div>
                                    <template x-if="displayStock() > 0 && displayStock() <= 5">
                                        <p class="text-[12px] font-semibold text-emerald-600">Quedan menos de 5 unidades disponibles</p>
                                    </template>
                                </div>
                            </div>

                            <div class="space-y-2.5">
                                <form action="{{ route('cart.store', $product) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="variant_id" :value="currentVariant?.id || ''">
                                    <input type="hidden" name="quantity" :value="quantity">
                                    <button type="submit" class="inline-flex h-[40px] w-full items-center justify-center rounded bg-[#ef0037] px-5 text-[12px] font-bold text-white transition hover:bg-[#d80032]" :class="canPurchase() ? '' : 'pointer-events-none opacity-50'">
                                        Añadir al carrito
                                    </button>
                                </form>

                                <form action="{{ route('cart.store', $product) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="variant_id" :value="currentVariant?.id || ''">
                                    <input type="hidden" name="quantity" :value="quantity">
                                    <input type="hidden" name="redirect_to" value="checkout">
                                    <button type="submit" class="inline-flex h-[40px] w-full items-center justify-center rounded bg-[#2f2f2f] px-5 text-[12px] font-bold text-white transition hover:bg-black" :class="canPurchase() ? '' : 'pointer-events-none opacity-50'">
                                        Comprar ahora
                                    </button>
                                </form>
                            </div>

                            <div class="space-y-4 border-t border-slate-200 pt-2 text-[12px] text-[#6b7280]">
                                <div class="mt-2">
                                    <h2 class="mb-2 text-[12px] font-bold uppercase tracking-wide text-slate-900">
                                        OPCIONES DE ENTREGA
                                    </h2>

                                    <div class="space-y-2">
                                        <div class="group rounded-xl border border-slate-200 bg-white p-3 transition hover:border-sky-300 hover:shadow-sm">
                                            <div class="flex items-start gap-3">
                                                <div class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500 group-hover:bg-sky-50 group-hover:text-sky-600">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17H6a2 2 0 01-2-2V8a2 2 0 012-2h8a2 2 0 012 2v1m0 0h2l3 3v3h-2m-3-6v6m0 0a2 2 0 11-4 0m4 0H9m0 0a2 2 0 11-4 0"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-[12px] font-semibold text-slate-900">Envío a Lima y Provincias</h3>
                                                    <p class="mt-1 text-[12px] text-emerald-600">Despacho a domicilio</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="group rounded-xl border border-slate-200 bg-white p-3 transition hover:border-sky-300 hover:shadow-sm">
                                            <div class="flex items-start gap-3">
                                                <div class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500 group-hover:bg-sky-50 group-hover:text-sky-600">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l2-5h14l2 5M5 10v8a1 1 0 001 1h12a1 1 0 001-1v-8M9 14h6"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-[12px] font-semibold text-slate-900">Retiro en tienda</h3>
                                                    <p class="mt-1 text-[12px] text-emerald-600">¡Gratis!</p>
                                                    <p class="mt-1 text-[12px] leading-5 text-slate-500">
                                                        Jr. Alejandro Deustua N°900 Huancayo<br>
                                                        Jr. Oscar Benavides N°174 Huancavelica
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="hidden xl:block">
                                    <x-store-product-sidebar-recommendations :products="$sidebarRecommendations" />
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>

                <div class="order-3 space-y-6 xl:col-start-1 xl:row-start-2">
            <x-product-tabs
                :product="$product"
                :specifications="$specifications"
                :description-sections="$descriptionSections"
                :approved-reviews="$approvedReviews"
                :review-average="$reviewAverage"
                :review-count="$reviewCount"
                :verified-purchase-order="$verifiedPurchaseOrder"
            />

            @foreach ($relatedSections as $section)
                <x-store-related-products-carousel
                    :title="$section['title']"
                    :subtitle="$section['subtitle']"
                    :products="$section['products']"
                />
            @endforeach

            <x-store-related-products-carousel
                title="Productos relacionados"
                subtitle="Selección de productos de la misma categoría para continuar explorando opciones similares."
                :products="$categoryRelatedProducts"
            />
                </div>

                <div class="order-4 xl:hidden">
                    <x-store-product-sidebar-recommendations :products="$sidebarRecommendations" />
                </div>
            </div>
        </div>
    </section>
@endsection
