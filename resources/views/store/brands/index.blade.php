@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="section-kicker">Marcas</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">Landing pages por marca</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">Este modulo ayuda a organizar el catalogo por fabricante, autoridad tematica y busquedas navegacionales.</p>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($brands as $brand)
                <a href="{{ route('brands.show', $brand) }}" class="card-panel p-6 transition hover:-translate-y-1 hover:shadow-lg">
                    <h2 class="text-2xl font-black text-slate-950">{{ $brand->name }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $brand->products_count }} productos asociados.</p>
                </a>
            @endforeach
        </div>
    </section>
@endsection
