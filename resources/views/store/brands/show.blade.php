@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="section-kicker">Marca</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">{{ $brand->name }}</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">Pagina de aterrizaje lista para contenido institucional, FAQs y catalogo por marca.</p>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($brand->products as $product)
                <article class="card-panel p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">{{ $product->category?->name }}</p>
                    <h2 class="mt-2 text-xl font-bold text-slate-900">{{ $product->name }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $product->short_description ?: 'Producto asociado a esta marca.' }}</p>
                    <div class="mt-5 flex items-center justify-between">
                        <span class="text-lg font-black text-orange-700">S/ {{ number_format((float) $product->price, 2) }}</span>
                        <a href="{{ route('products.show', $product) }}" class="text-sm font-semibold text-slate-900 hover:text-orange-600">Ver producto</a>
                    </div>
                </article>
            @empty
                <div class="card-panel p-6 text-slate-600 md:col-span-2 xl:col-span-3">Esta marca aun no tiene productos visibles.</div>
            @endforelse
        </div>
    </section>
@endsection
