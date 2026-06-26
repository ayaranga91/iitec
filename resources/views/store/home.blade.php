@extends('layouts.store')

@section('content')
    <section class="container-shell py-16 lg:py-24">
        <div class="grid gap-12 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
            <div>
                <p class="mb-4 text-sm font-semibold uppercase tracking-[0.35em] text-orange-600">Laravel Ecommerce</p>
                <h1 class="max-w-3xl text-5xl font-black leading-tight text-slate-950 lg:text-6xl">
                    Tienda online lista para SEO, catalogo y escalamiento.
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                    Base limpia con categorias, marcas, productos, carrito, pedidos, clientes y panel administrador sobre Blade + Tailwind.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#catalogo" class="btn-primary">Ver catalogo</a>
                    <a href="{{ auth()->check() ? (auth()->user()->is_admin ? route('dashboard') : route('customer.dashboard')) : route('login') }}" class="btn-secondary">Area privada</a>
                </div>
            </div>

            <div class="card-panel overflow-hidden bg-slate-950 text-white">
                <div class="grid gap-6 p-8">
                    <div class="rounded-3xl bg-white/10 p-6">
                        <p class="text-sm uppercase tracking-[0.3em] text-orange-200">SEO inicial</p>
                        <p class="mt-3 text-2xl font-bold">Meta tags, URLs amigables, sitemap.xml y JSON-LD Product.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl bg-white/5 p-5">
                            <p class="text-3xl font-black">{{ $categories->count() }}</p>
                            <p class="mt-2 text-sm text-slate-300">Categorias destacadas</p>
                        </div>
                        <div class="rounded-3xl bg-white/5 p-5">
                            <p class="text-3xl font-black">{{ $products->count() }}</p>
                            <p class="mt-2 text-sm text-slate-300">Productos en portada</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-shell pb-12" id="catalogo">
        <div class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-orange-600">Categorias</p>
            <h2 class="mt-2 text-3xl font-black text-slate-950">Explora la estructura inicial del catalogo</h2>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="card-panel p-6 transition hover:-translate-y-1 hover:shadow-lg">
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-orange-600">Categoria</p>
                    <h3 class="mt-3 text-2xl font-bold text-slate-900">{{ $category->name }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $category->meta_description ?: 'Configura textos SEO y jerarquia desde el panel.' }}</p>
                </a>
            @empty
                <div class="card-panel p-6 text-slate-600 md:col-span-2 xl:col-span-3">
                    Aun no hay categorias cargadas. La estructura ya esta lista para empezar a poblar catalogo.
                </div>
            @endforelse
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-orange-600">Productos</p>
            <h2 class="mt-2 text-3xl font-black text-slate-950">Muestra inicial del escaparate</h2>
        </div>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @forelse ($products as $product)
                <article class="card-panel overflow-hidden">
                    <div class="h-52 bg-gradient-to-br from-orange-100 via-amber-50 to-stone-100"></div>
                    <div class="p-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">{{ $product->category?->name }}</p>
                        <h3 class="mt-2 text-xl font-bold text-slate-900">{{ $product->name }}</h3>
                        <p class="mt-3 text-sm text-slate-600">{{ $product->short_description ?: 'Producto configurado para SEO y venta online.' }}</p>
                        <div class="mt-6 flex items-center justify-between">
                            <div>
                                <span class="text-lg font-black text-orange-700">S/ {{ number_format($product->current_price, 2) }}</span>
                                @if ($product->original_price)
                                    <p class="mt-1 text-xs text-slate-400 line-through">S/ {{ number_format($product->original_price, 2) }}</p>
                                @endif
                            </div>
                            <a href="{{ route('products.show', $product) }}" class="text-sm font-semibold text-slate-900 hover:text-orange-600">Ver detalle</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="card-panel p-6 text-slate-600 md:col-span-2 xl:col-span-4">
                    Aun no hay productos. Las vistas y relaciones ya estan preparadas.
                </div>
            @endforelse
        </div>
    </section>
@endsection
