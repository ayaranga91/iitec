@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="store-surface p-8 lg:p-10">
            <p class="section-kicker">Marca</p>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">{{ $brand->name }}</h1>
            <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">
                {{ $brand->description ?: 'Pagina de marca preparada para catalogo, posicionamiento SEO y contenido institucional.' }}
            </p>
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($brand->products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-3">
                    Esta marca aun no tiene productos visibles.
                </div>
            @endforelse
        </div>
    </section>
@endsection
