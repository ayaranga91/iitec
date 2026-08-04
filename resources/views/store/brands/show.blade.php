@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="store-surface overflow-hidden">
            <div class="relative">
                <div class="h-56 w-full bg-[linear-gradient(135deg,_#0f172a,_#1e293b_55%,_#334155)]">
                    @if ($brand->banner)
                        <img src="{{ asset('storage/'.$brand->banner) }}" alt="{{ $brand->name }}" class="h-full w-full object-cover">
                    @endif
                </div>
                <div class="grid gap-8 p-8 lg:grid-cols-[180px_1fr] lg:p-10">
                    <div class="-mt-20 flex h-36 w-36 items-center justify-center overflow-hidden rounded-[2rem] border-4 border-white bg-white shadow-xl">
                        @if ($brand->logo)
                            <img src="{{ asset('storage/'.$brand->logo) }}" alt="{{ $brand->name }}" class="h-full w-full object-contain p-4">
                        @else
                            <span class="text-sm font-black uppercase tracking-[0.24em] text-slate-400">Marca</span>
                        @endif
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <p class="section-kicker">Marca</p>
                            @if ($brand->country)
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $brand->country }}</span>
                            @endif
                        </div>
                        <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">{{ $brand->name }}</h1>
                        <p class="mt-4 max-w-4xl text-base leading-8 text-slate-600 md:text-lg">{{ $brand->short_description ?: ($brand->description ?: 'Pagina de marca preparada para catalogo, posicionamiento SEO y contenido institucional.') }}</p>
                        @if ($brand->website)
                            <a href="{{ $brand->website }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center rounded-full border border-stone-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-orange-200 hover:text-orange-600">Sitio oficial</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-8 lg:grid-cols-[280px_1fr]">
            <aside class="space-y-5">
                <div class="store-surface p-6">
                    <h2 class="text-lg font-black text-slate-950">Filtrar productos</h2>
                    <form method="GET" class="mt-5 space-y-4">
                        <div>
                            <label for="q" class="mb-2 block text-sm font-semibold text-slate-700">Buscar</label>
                            <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" class="store-input" placeholder="Nombre o SKU">
                        </div>
                        <div>
                            <label for="category" class="mb-2 block text-sm font-semibold text-slate-700">Categoria</label>
                            <select id="category" name="category" class="store-select">
                                <option value="">Todas</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="stock" class="mb-2 block text-sm font-semibold text-slate-700">Disponibilidad</label>
                            <select id="stock" name="stock" class="store-select">
                                <option value="">Todo el stock</option>
                                <option value="in" @selected(($filters['stock'] ?? '') === 'in')>Solo disponibles</option>
                            </select>
                        </div>
                        <div>
                            <label for="sort" class="mb-2 block text-sm font-semibold text-slate-700">Ordenar</label>
                            <select id="sort" name="sort" class="store-select">
                                <option value="">Mas recientes</option>
                                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Precio menor</option>
                                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Precio mayor</option>
                                <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Nombre</option>
                            </select>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" class="btn-primary flex-1">Aplicar</button>
                            <a href="{{ route('brands.show', $brand) }}" class="btn-secondary">Limpiar</a>
                        </div>
                    </form>
                </div>

                @if ($brand->description)
                    <div class="store-surface p-6">
                        <h2 class="text-lg font-black text-slate-950">Sobre la marca</h2>
                        <p class="mt-4 text-sm leading-7 text-slate-600">{{ $brand->description }}</p>
                    </div>
                @endif
            </aside>

            <div class="space-y-6">
                <div class="store-surface p-6">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-black text-slate-950">Productos de {{ $brand->name }}</h2>
                            <p class="mt-2 text-sm text-slate-500">{{ $products->total() }} resultados visibles para esta marca.</p>
                        </div>
                        <div class="text-sm text-slate-500">URL: /marca/{{ $brand->slug }}</div>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @forelse ($products as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-3">
                            Esta marca aun no tiene productos visibles con los filtros actuales.
                        </div>
                    @endforelse
                </div>

                <div>{{ $products->links() }}</div>
            </div>
        </div>
    </section>
@endsection
