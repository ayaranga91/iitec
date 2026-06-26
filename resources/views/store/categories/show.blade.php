@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="text-sm font-semibold uppercase tracking-[0.35em] text-orange-600">Categoria</p>
        <h1 class="mt-3 text-4xl font-black text-slate-950">{{ $category->name }}</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">{{ $category->description ?: 'Configura aqui el contenido SEO y comercial de la categoria.' }}</p>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($category->products as $product)
                <article class="card-panel p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">{{ $product->brand?->name ?: 'Marca pendiente' }}</p>
                    <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $product->name }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $product->short_description ?: 'Producto listo para optimizacion SEO individual.' }}</p>
                    <div class="mt-6 flex items-center justify-between">
                        <div>
                            <span class="text-lg font-black text-orange-700">S/ {{ number_format($product->current_price, 2) }}</span>
                            @if ($product->original_price)
                                <p class="mt-1 text-xs text-slate-400 line-through">S/ {{ number_format($product->original_price, 2) }}</p>
                            @endif
                        </div>
                        <a href="{{ route('products.show', $product) }}" class="text-sm font-semibold text-slate-900 hover:text-orange-600">Ver producto</a>
                    </div>
                </article>
            @empty
                <div class="card-panel p-6 text-slate-600 md:col-span-2 xl:col-span-3">
                    Esta categoria aun no tiene productos asignados.
                </div>
            @endforelse
        </div>
    </section>
@endsection
