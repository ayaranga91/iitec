@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="store-surface overflow-hidden">
            <div class="grid gap-8 p-8 lg:grid-cols-[1.05fr_0.95fr] lg:p-10">
                <div>
                    <p class="section-kicker">Marcas</p>
                    <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">Fabricantes y partners del catalogo IITEC</h1>
                    <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">Encuentra cada marca con su propia landing, logo, productos activos y una estructura lista para SEO navegacional.</p>
                </div>
                <form method="GET" class="rounded-[1.75rem] border border-stone-200 bg-stone-50 p-5">
                    <label for="q" class="mb-2 block text-sm font-semibold text-slate-700">Buscar marca</label>
                    <div class="flex gap-3">
                        <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nombre, pais o slug" class="store-input">
                        <button type="submit" class="btn-primary">Buscar</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($brands as $brand)
                <a href="{{ route('brands.show', $brand) }}" class="group store-surface flex h-full flex-col justify-between overflow-hidden transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl">
                    <div class="p-6">
                        <div class="flex items-center gap-4">
                            <div class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-2xl border border-stone-200 bg-white">
                                @if ($brand->logo)
                                    <img src="{{ asset('storage/'.$brand->logo) }}" alt="{{ $brand->name }}" class="h-full w-full object-contain">
                                @else
                                    <span class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Marca</span>
                                @endif
                            </div>
                            <div>
                                <h2 class="text-2xl font-black text-slate-950 transition group-hover:text-orange-600">{{ $brand->name }}</h2>
                                <p class="mt-1 text-sm text-slate-500">{{ $brand->country ?: 'Marca internacional' }}</p>
                            </div>
                        </div>
                        <p class="mt-5 text-sm leading-7 text-slate-600">{{ $brand->short_description ?: ($brand->description ?: 'Landing de marca lista para catalogo, filtros y contenido institucional.') }}</p>
                    </div>
                    <div class="flex items-center justify-between border-t border-stone-200 px-6 py-4 text-sm font-semibold text-slate-700">
                        <span>{{ $brand->products_count }} productos</span>
                        <span class="text-orange-600">Ver marca</span>
                    </div>
                </a>
            @empty
                <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-3">
                    Aun no hay marcas visibles con productos publicados.
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $brands->links() }}</div>
    </section>
@endsection
