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
    <section class="container-shell py-16">
        <div class="grid gap-10 lg:grid-cols-[1fr_0.95fr]">
            <div class="card-panel h-[28rem] bg-gradient-to-br from-orange-100 via-amber-50 to-stone-100"></div>
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-orange-600">{{ $product->category?->name }}</p>
                <h1 class="mt-3 text-4xl font-black text-slate-950">{{ $product->name }}</h1>
                <p class="mt-4 text-lg leading-8 text-slate-600">{{ $product->short_description ?: 'Completa aqui la propuesta de valor corta para SEO y conversion.' }}</p>
                <div class="mt-8 flex items-end gap-4">
                    <span class="text-4xl font-black text-orange-700">S/ {{ number_format($product->current_price, 2) }}</span>
                    @if ($product->original_price)
                        <span class="pb-1 text-lg text-slate-400 line-through">S/ {{ number_format($product->original_price, 2) }}</span>
                    @endif
                </div>
                <div class="mt-8 flex flex-wrap gap-4">
                    <form action="{{ route('cart.store', $product) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary">Agregar al carrito</button>
                    </form>
                    <a href="{{ route('cart.index') }}" class="btn-secondary">Ver carrito</a>
                </div>
                <dl class="mt-10 grid gap-4 rounded-3xl border border-stone-200 bg-white p-6 text-sm text-slate-600 sm:grid-cols-2">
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
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="card-panel p-8">
            <h2 class="text-2xl font-black text-slate-950">Descripcion</h2>
            <div class="prose mt-4 max-w-none text-slate-700">
                {!! nl2br(e($product->description ?: 'Agrega aqui fichas tecnicas, beneficios y contenido enriquecido del producto.')) !!}
            </div>
        </div>
    </section>
@endsection
