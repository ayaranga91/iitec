@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="store-surface p-8 lg:p-10">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-3xl">
                    <p class="section-kicker">Etiqueta comercial</p>
                    <div class="mt-3 flex items-center gap-4">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100" style="color: {{ $tag->color ?: '#0f172a' }}">
                            @if ($tag->icon_svg)
                                <span class="flex h-7 w-7 items-center justify-center [&_svg]:h-7 [&_svg]:w-7">{!! $tag->icon_svg !!}</span>
                            @else
                                <span class="inline-flex h-4 w-4 rounded-full" style="background-color: {{ $tag->color ?: '#0f172a' }}"></span>
                            @endif
                        </div>
                        <div>
                            <h1 class="text-4xl font-black tracking-tight text-slate-950 md:text-5xl">{{ $tag->name }}</h1>
                            <p class="mt-2 text-sm font-medium text-slate-500">{{ ucfirst(str_replace('_', ' ', $tag->type)) }}</p>
                        </div>
                    </div>
                    <p class="mt-5 text-base leading-8 text-slate-600 md:text-lg">
                        {{ $tag->description ?: 'Coleccion de productos agrupados bajo una etiqueta comercial para acceso rapido y SEO tematico.' }}
                    </p>
                </div>

                <div class="rounded-[2rem] bg-slate-950 p-6 text-white lg:w-[20rem]">
                    <p class="text-xs font-black uppercase tracking-[0.28em] text-orange-200">Resumen</p>
                    <div class="mt-4 rounded-3xl bg-white/5 p-5">
                        <p class="text-3xl font-black">{{ $productCount }}</p>
                        <p class="mt-1 text-sm text-slate-300">Productos asociados</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-shell pb-20" x-data="{ filtersOpen: false }">
        <div class="grid gap-8 lg:grid-cols-[320px_1fr]">
            <aside class="hidden lg:block">
                @include('store.partials.catalog-filters', [
                    'action' => route('tags.show', $tag),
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
                            Esta etiqueta aun no tiene productos para los filtros seleccionados.
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">{{ $products->links() }}</div>
            </div>
        </div>

        <div x-cloak x-show="filtersOpen" class="fixed inset-0 z-[90] lg:hidden" aria-modal="true" role="dialog">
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
                    'action' => route('tags.show', $tag),
                    'filters' => $filters,
                    'filterData' => $filterData,
                    'clearUrl' => $clearUrl,
                    'mobile' => true,
                ])
            </div>
        </div>
    </section>
@endsection
