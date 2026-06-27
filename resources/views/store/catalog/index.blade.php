@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="grid gap-6 xl:grid-cols-[0.8fr_1.2fr] xl:items-center">
            <div>
                <p class="section-kicker">Catalogo</p>
                <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">Explora el portafolio publico de IITEC</h1>
                <p class="mt-4 max-w-2xl text-base leading-8 text-slate-600 md:text-lg">
                    Vista pensada para una tienda tecnologica moderna: busqueda grande, categorias visibles y cards limpias para recorrer el catalogo con rapidez.
                </p>
            </div>
            <div class="store-surface p-5">
                <form action="{{ route('search.index') }}" method="GET" class="grid gap-4 md:grid-cols-[1fr_auto]">
                    <input type="search" name="q" placeholder="Buscar productos o SKU" class="store-input">
                    <button type="submit" class="btn-primary">Buscar en catalogo</button>
                </form>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($categories->take(8) as $category)
                        <a href="{{ route('categories.show', $category) }}" class="store-chip">{{ $category->name }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-8 lg:grid-cols-[300px_1fr]">
            <aside class="space-y-5">
                <div class="store-surface p-6">
                    <h2 class="text-lg font-black text-slate-950">Categorias</h2>
                    <div class="mt-5 grid gap-3">
                        @foreach ($categories as $category)
                            <a href="{{ route('categories.show', $category) }}" class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700">
                                <span>{{ $category->name }}</span>
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M7.5 4.167 12.5 10l-5 5.833" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>

                <x-promo-banner
                    eyebrow="Servicio"
                    title="Necesitas una recomendacion antes de comprar"
                    description="La capa visual ya deja espacio para venta consultiva y seguimiento comercial."
                    href="{{ route('pages.contact') }}"
                    cta="Contactar a IITEC"
                    tone="dark"
                    compact="true"
                />
            </aside>

            <div>
                <div class="mb-6 flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-500">{{ $products->total() }} resultados visibles</p>
                    <a href="{{ route('offers.index') }}" class="text-sm font-semibold text-orange-600 transition hover:text-orange-700">Ver solo ofertas</a>
                </div>

                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @forelse ($products as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-3">
                            Aun no hay productos visibles en catalogo.
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection
