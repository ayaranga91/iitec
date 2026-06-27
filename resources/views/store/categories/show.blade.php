@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="store-surface overflow-hidden">
            <div class="grid gap-8 p-8 lg:grid-cols-[1.15fr_0.85fr] lg:p-10">
                <div>
                    <p class="section-kicker">Categoria</p>
                    <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">{{ $category->name }}</h1>
                    <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">
                        {{ $category->description ?: 'Coleccion lista para contenido SEO, jerarquia de productos y busquedas transaccionales.' }}
                    </p>
                </div>
                <div class="rounded-[2rem] bg-slate-950 p-6 text-white">
                    <p class="text-xs font-black uppercase tracking-[0.28em] text-orange-200">Resumen</p>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl bg-white/5 p-5">
                            <p class="text-3xl font-black">{{ $category->products->count() }}</p>
                            <p class="mt-1 text-sm text-slate-300">Productos en esta categoria</p>
                        </div>
                        <div class="rounded-3xl bg-white/5 p-5">
                            <p class="text-3xl font-black">{{ $category->children->count() }}</p>
                            <p class="mt-1 text-sm text-slate-300">Subcategorias</p>
                        </div>
                    </div>
                    @if ($category->children->isNotEmpty())
                        <div class="mt-5 flex flex-wrap gap-2">
                            @foreach ($category->children as $child)
                                <span class="store-dark-chip">{{ $child->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($category->products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-3">
                    Esta categoria aun no tiene productos asignados.
                </div>
            @endforelse
        </div>
    </section>
@endsection
