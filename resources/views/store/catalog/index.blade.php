@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="section-kicker">Catalogo</p>
                <h1 class="mt-2 text-4xl font-black text-slate-950">Catalogo profesional listo para crecer</h1>
                <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">Base preparada para filtros, facetas, SEO por categoria y arquitectura semantica orientada a compra.</p>
            </div>
            <form action="{{ route('search.index') }}" method="GET" class="flex gap-3">
                <input type="search" name="q" placeholder="Buscar productos o SKU" class="w-full rounded-full border border-stone-300 px-5 py-3 text-sm md:w-72">
                <button type="submit" class="btn-primary">Buscar</button>
            </form>
        </div>
    </section>

    <section class="container-shell pb-16">
        <div class="grid gap-4 md:grid-cols-3 xl:grid-cols-6">
            @foreach ($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="card-panel p-5 text-sm font-semibold text-slate-700 transition hover:-translate-y-1 hover:text-orange-600">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @forelse ($products as $product)
                <article class="card-panel overflow-hidden">
                    <div class="h-52 bg-gradient-to-br from-orange-100 via-amber-50 to-stone-100"></div>
                    <div class="p-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">{{ $product->category?->name }}</p>
                        <h2 class="mt-2 text-xl font-bold text-slate-900">{{ $product->name }}</h2>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $product->short_description ?: 'Ficha preparada para enriquecer informacion comercial y tecnica.' }}</p>
                        <div class="mt-6 flex items-center justify-between">
                            <span class="text-lg font-black text-orange-700">S/ {{ number_format((float) $product->price, 2) }}</span>
                            <a href="{{ route('products.show', $product) }}" class="text-sm font-semibold text-slate-900 hover:text-orange-600">Ver detalle</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="card-panel p-6 text-slate-600 md:col-span-2 xl:col-span-4">Aun no hay productos visibles en catalogo.</div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </section>
@endsection
