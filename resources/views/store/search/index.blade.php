@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="section-kicker">Buscador</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">{{ $term !== '' ? 'Resultados para "'.$term.'"' : 'Explora el buscador interno' }}</h1>
        <form action="{{ route('search.index') }}" method="GET" class="mt-6 flex max-w-xl gap-3">
            <input type="search" name="q" value="{{ $term }}" placeholder="Buscar productos, categorias o SKU" class="w-full rounded-full border border-stone-300 px-5 py-3 text-sm">
            <button type="submit" class="btn-primary">Buscar</button>
        </form>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($products as $product)
                <article class="card-panel p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">{{ $product->category?->name }}</p>
                    <h2 class="mt-2 text-xl font-bold text-slate-900">{{ $product->name }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $product->short_description ?: 'Coincidencia encontrada en el catalogo.' }}</p>
                </article>
            @empty
                <div class="card-panel p-6 text-slate-600 md:col-span-2 xl:col-span-3">No se encontraron resultados. Esta vista queda lista para sumar sugerencias, autocompletado y analitica de busqueda.</div>
            @endforelse
        </div>
    </section>
@endsection
