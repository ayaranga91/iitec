@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="store-surface p-8 lg:p-10">
            <p class="section-kicker">Buscador</p>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">
                {{ $term !== '' ? 'Resultados para "'.$term.'"' : 'Encuentra productos por nombre o SKU' }}
            </h1>
            <form action="{{ route('search.index') }}" method="GET" class="mt-6 grid max-w-3xl gap-4 md:grid-cols-[1fr_auto]">
                <input type="search" name="q" value="{{ $term }}" placeholder="Buscar productos, categorias o SKU" class="store-input">
                <button type="submit" class="btn-primary">Buscar</button>
            </form>
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="mb-6 text-sm text-slate-500">{{ $products->total() }} coincidencias</div>
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-3">
                    No se encontraron resultados. La vista queda lista para futuras sugerencias y autocompletado.
                </div>
            @endforelse
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    </section>
@endsection
