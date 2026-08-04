@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="store-surface overflow-hidden">
            <div class="relative overflow-hidden">
                @if ($category->banner)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($category->banner) }}" alt="{{ $category->name }}" class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 bg-slate-950/50"></div>
                @endif

                <div class="relative grid gap-8 p-8 lg:grid-cols-[1.15fr_0.85fr] lg:p-10 {{ $category->banner ? 'text-white' : '' }}">
                    <div>
                        <p class="section-kicker {{ $category->banner ? '!text-orange-200' : '' }}">Categoria</p>
                        <h1 class="mt-2 text-4xl font-black tracking-tight md:text-5xl {{ $category->banner ? 'text-white' : 'text-slate-950' }}">{{ $category->name }}</h1>
                        <p class="mt-4 max-w-3xl text-base leading-8 md:text-lg {{ $category->banner ? 'text-slate-100' : 'text-slate-600' }}">
                            {{ $category->short_description ?: 'Coleccion lista para contenido SEO, jerarquia de productos y busquedas transaccionales.' }}
                        </p>

                        @if ($category->button_text && $category->button_url)
                            <a href="{{ $category->button_url }}" class="btn-primary mt-6">
                                {{ $category->button_text }}
                            </a>
                        @endif
                    </div>

                    <div class="rounded-[2rem] {{ $category->banner ? 'bg-white/10 backdrop-blur' : 'bg-slate-950 text-white' }} p-6">
                        <p class="text-xs font-black uppercase tracking-[0.28em] {{ $category->banner ? 'text-orange-100' : 'text-orange-200' }}">Resumen</p>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-3xl {{ $category->banner ? 'bg-white/10' : 'bg-white/5' }} p-5">
                                <p class="text-3xl font-black">{{ $productCount }}</p>
                                <p class="mt-1 text-sm {{ $category->banner ? 'text-slate-100' : 'text-slate-300' }}">Productos en esta categoria</p>
                            </div>
                            <div class="rounded-3xl {{ $category->banner ? 'bg-white/10' : 'bg-white/5' }} p-5">
                                <p class="text-3xl font-black">{{ $category->children->count() }}</p>
                                <p class="mt-1 text-sm {{ $category->banner ? 'text-slate-100' : 'text-slate-300' }}">Subcategorias</p>
                            </div>
                        </div>
                        @if ($category->children->isNotEmpty())
                            <div class="mt-5 flex flex-wrap gap-2">
                                @foreach ($category->children as $child)
                                    <a href="{{ route('categories.show', $child) }}" class="store-dark-chip {{ $category->banner ? 'border-white/20 bg-white/10 text-white' : '' }}">{{ $child->name }}</a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-200 px-8 py-8 lg:px-10">
                <div>
                    <h2 class="text-2xl font-black text-slate-950">Descripcion de la categoria</h2>
                    <p class="mt-4 max-w-4xl text-base leading-8 text-slate-600 md:text-lg">
                        {{ $category->description ?: ($category->short_description ?: 'Coleccion lista para contenido SEO, jerarquia de productos y busquedas transaccionales.') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="container-shell pb-20" x-data="{ filtersOpen: false }">
        <div class="grid gap-8 lg:grid-cols-[320px_1fr]">
            <aside class="hidden lg:block">
                @include('store.partials.catalog-filters', [
                    'action' => route('categories.show', $category),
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
                            Esta categoria aun no tiene productos para los filtros seleccionados.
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
                    'action' => route('categories.show', $category),
                    'filters' => $filters,
                    'filterData' => $filterData,
                    'clearUrl' => $clearUrl,
                    'mobile' => true,
                ])
            </div>
        </div>
    </section>
@endsection
