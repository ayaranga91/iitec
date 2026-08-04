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

    <section class="container-shell pb-20" x-data="{ filtersOpen: false }">
        <div class="grid gap-8 lg:grid-cols-[320px_1fr]">
            <aside class="hidden space-y-5 lg:block">
                @include('store.partials.catalog-filters', [
                    'action' => route('catalog.index'),
                    'filters' => $filters,
                    'filterData' => $filterData,
                    'clearUrl' => $clearUrl,
                ])
            </aside>

            <div class="space-y-6">
                @include('store.partials.catalog-toolbar', [
                    'products' => $products,
                    'activeFilterChips' => $activeFilterChips,
                    'filters' => $filters,
                    'sortOptions' => $filterData['sortOptions'] ?? [],
                ])

                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @forelse ($products as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-3">
                            No encontramos productos con esos filtros. Puedes limpiar la seleccion y volver a intentar.
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            </div>
        </div>

        <div
            x-cloak
            x-show="filtersOpen"
            class="fixed inset-0 z-[90] lg:hidden"
            aria-modal="true"
            role="dialog"
        >
            <div class="absolute inset-0 bg-slate-950/50" @click="filtersOpen = false"></div>
            <div class="absolute inset-y-0 left-0 w-full max-w-sm overflow-y-auto bg-slate-50 p-4">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-black text-slate-950">Filtros</h2>
                    <button type="button" class="store-icon-button h-10 w-10" @click="filtersOpen = false" aria-label="Cerrar filtros">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M5 5 15 15M15 5 5 15" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                        </svg>
                    </button>
                </div>

                @include('store.partials.catalog-filters', [
                    'action' => route('catalog.index'),
                    'filters' => $filters,
                    'filterData' => $filterData,
                    'clearUrl' => $clearUrl,
                    'mobile' => true,
                ])
            </div>
        </div>
    </section>
@endsection
