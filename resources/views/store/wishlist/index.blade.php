@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="mb-8">
            <p class="section-kicker">Favoritos</p>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">Tus productos favoritos</h1>
            <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">
                Guarda productos para revisarlos luego, compararlos o moverlos directamente al carrito.
            </p>
        </div>

        @guest
            <div class="mb-6 rounded-[1.75rem] border border-sky-200 bg-sky-50 p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Guarda tus favoritos de forma permanente</p>
                        <p class="mt-1 text-sm text-slate-600">Si inicias sesion, los favoritos temporales se vincularan a tu cuenta.</p>
                    </div>
                    <button type="button" x-data x-on:click="window.dispatchEvent(new CustomEvent('auth-modal:open', { detail: { tab: 'login' } }))" class="inline-flex items-center justify-center rounded-full bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
                        Iniciar sesion
                    </button>
                </div>
            </div>
        @endguest

        @if ($products->isEmpty())
            <div class="store-surface p-10 text-center">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 20.25s-7-4.35-7-10.05A4.2 4.2 0 0 1 9.2 6c1.3 0 2.23.53 2.8 1.35A3.55 3.55 0 0 1 14.8 6 4.2 4.2 0 0 1 19 10.2c0 5.7-7 10.05-7 10.05Z" stroke="currentColor" stroke-width="1.6"/>
                    </svg>
                </div>
                <h2 class="mt-6 text-2xl font-black text-slate-950">Aun no tienes favoritos</h2>
                <p class="mt-3 text-slate-600">Explora el catalogo y guarda productos para seguir comparandolos despues.</p>
                <a href="{{ route('catalog.index') }}" class="btn-primary mt-6">Explorar productos</a>
            </div>
        @else
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($products as $product)
                    <div class="space-y-3">
                        <x-product-card :product="$product" />
                        <div class="grid gap-3 sm:grid-cols-2">
                            @if ($product->has_variants)
                                <a href="{{ route('products.show', $product) }}" class="btn-primary w-full">Ver opciones</a>
                            @else
                                <form action="{{ route('cart.store', $product) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-primary w-full {{ $product->stock <= 0 ? 'pointer-events-none opacity-50' : '' }}">Mover al carrito</button>
                                </form>
                            @endif
                            <form action="{{ route('wishlist.destroy', $product) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-secondary w-full">Quitar</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
