@extends('layouts.store')

@push('head')
    <script type="application/ld+json">
        @json([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $product->meta_description ?: $product->short_description,
            'sku' => $product->sku,
            'brand' => $product->brand?->name ? ['@type' => 'Brand', 'name' => $product->brand->name] : null,
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => $product->currency,
                'price' => number_format($product->current_price, 2, '.', ''),
                'availability' => $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'url' => route('products.show', $product),
            ],
        ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)
    </script>
@endpush

@section('content')
    @php
        $gallery = collect([$product->main_image])->filter()->merge($product->images->pluck('path'))->unique()->values();
    @endphp

    <section class="container-shell py-10" x-data="{ activeImage: '{{ $gallery->first() }}' }">
        <div class="grid gap-8 xl:grid-cols-[1fr_0.95fr]">
            <div class="space-y-4">
                <div class="store-surface flex aspect-[1/1] items-center justify-center overflow-hidden p-8">
                    <template x-if="activeImage">
                        <img :src="activeImage.startsWith('http') || activeImage.startsWith('/storage/') ? activeImage : '/storage/' + activeImage" alt="{{ $product->name }}" class="max-h-[28rem] w-auto object-contain">
                    </template>
                    @if ($gallery->isEmpty())
                        <div class="flex h-full w-full items-center justify-center rounded-[1.75rem] bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.16),_transparent_30%),linear-gradient(180deg,_#fff,_#f8fafc)]">
                            <svg class="h-24 w-24 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M4 8.5 12 4l8 4.5V17.5L12 22l-8-4.5V8.5Z" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M12 4v18M4 8.5l8 4.5 8-4.5" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                        </div>
                    @endif
                </div>

                @if ($gallery->isNotEmpty())
                    <div class="grid grid-cols-4 gap-3">
                        @foreach ($gallery as $image)
                            <button type="button" x-on:click="activeImage = '{{ $image }}'" class="store-surface flex aspect-square items-center justify-center overflow-hidden p-3 transition hover:border-orange-200">
                                <img src="{{ str_starts_with($image, 'http') || str_starts_with($image, '/storage/') ? $image : '/storage/'.$image }}" alt="{{ $product->name }}" class="max-h-20 w-auto object-contain">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="store-surface p-8 lg:p-10">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($product->category)
                            <a href="{{ route('categories.show', $product->category) }}" class="store-chip">{{ $product->category->name }}</a>
                        @endif
                        @if ($product->brand)
                            <a href="{{ route('brands.show', $product->brand) }}" class="store-chip">{{ $product->brand->name }}</a>
                        @endif
                        <span @class([
                            'rounded-full px-3 py-2 text-xs font-black uppercase tracking-[0.22em]',
                            'bg-emerald-100 text-emerald-700' => $product->stock_status === 'ok',
                            'bg-amber-100 text-amber-700' => $product->stock_status === 'low',
                            'bg-slate-200 text-slate-700' => $product->stock_status === 'out',
                        ])>
                            {{ $product->stock_status === 'ok' ? 'Disponible' : ($product->stock_status === 'low' ? 'Stock bajo' : 'Sin stock') }}
                        </span>
                    </div>

                    <h1 class="mt-5 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">{{ $product->name }}</h1>
                    <p class="mt-4 text-base leading-8 text-slate-600 md:text-lg">{{ $product->short_description ?: 'Completa aqui la propuesta de valor corta para SEO y conversion.' }}</p>

                    <div class="mt-6 flex items-end gap-3">
                        <span class="text-4xl font-black text-slate-950">S/ {{ number_format($product->current_price, 2) }}</span>
                        @if ($product->original_price)
                            <span class="pb-1 text-lg text-slate-400 line-through">S/ {{ number_format($product->original_price, 2) }}</span>
                        @endif
                    </div>

                    <div class="mt-6 grid gap-3 sm:grid-cols-[1fr_auto_auto]">
                        <form action="{{ route('cart.store', $product) }}" method="POST" class="sm:col-span-2">
                            @csrf
                            <div class="grid gap-3 sm:grid-cols-[110px_1fr]">
                                <input type="number" name="quantity" min="1" max="{{ max($product->stock, 1) }}" value="1" class="store-input">
                                <button type="submit" class="btn-primary w-full {{ $product->stock <= 0 ? 'pointer-events-none opacity-50' : '' }}">Agregar al carrito</button>
                            </div>
                        </form>
                        <a href="{{ route('cart.index') }}" class="btn-secondary">Ver carrito</a>
                    </div>

                    <dl class="mt-8 grid gap-4 rounded-[1.75rem] bg-slate-50 p-6 text-sm text-slate-600 sm:grid-cols-2">
                        <div>
                            <dt class="font-semibold text-slate-900">SKU</dt>
                            <dd class="mt-1">{{ $product->sku }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-slate-900">Stock</dt>
                            <dd class="mt-1">{{ $product->stock > 0 ? $product->stock.' disponibles' : 'Sin stock' }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-slate-900">Marca</dt>
                            <dd class="mt-1">{{ $product->brand?->name ?: 'Pendiente' }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-slate-900">URL amigable</dt>
                            <dd class="mt-1">/producto/{{ $product->slug }}</dd>
                        </div>
                    </dl>
                </div>

                <x-promo-banner
                    eyebrow="Compra asistida"
                    title="Necesitas ayuda con compatibilidad, stock o entrega"
                    description="La tienda ya esta preparada para soporte comercial y seguimiento de pedidos."
                    href="{{ route('pages.contact') }}"
                    cta="Hablar con IITEC"
                    tone="light"
                />
            </div>
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-8 lg:grid-cols-[1fr_320px]">
            <div class="store-surface p-8 lg:p-10">
                <x-section-title
                    kicker="Descripcion"
                    title="Detalles del producto"
                    subtitle="Bloque listo para fichas tecnicas, beneficios, especificaciones y contenido enriquecido."
                    align="start"
                />
                <div class="prose mt-6 max-w-none text-slate-700 prose-headings:font-black prose-headings:text-slate-950 prose-p:leading-8">
                    {!! nl2br(e($product->description ?: 'Agrega aqui fichas tecnicas, beneficios y contenido enriquecido del producto.')) !!}
                </div>
            </div>

            <aside class="space-y-5">
                <div class="store-surface p-6">
                    <h2 class="text-lg font-black text-slate-950">Beneficios de compra</h2>
                    <div class="mt-5 space-y-4 text-sm leading-7 text-slate-600">
                        <p>Informacion clara de stock y precio.</p>
                        <p>Checkout con metodos de pago manuales visibles.</p>
                        <p>Seguimiento y estado del pedido desde cuenta cliente.</p>
                    </div>
                </div>
                <div class="store-surface p-6">
                    <h2 class="text-lg font-black text-slate-950">SEO tecnico</h2>
                    <div class="mt-5 space-y-3 text-sm text-slate-600">
                        <p>Canonical configurado</p>
                        <p>Schema Product activo</p>
                        <p>Breadcrumbs visibles</p>
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
