@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <div class="grid gap-6 xl:grid-cols-[0.85fr_1.15fr]">
            <x-promo-banner
                eyebrow="Ofertas"
                title="Promociones activas listas para empujar conversion"
                description="Espacio visual para campañas, descuentos y decisiones rapidas de compra."
                href="{{ route('catalog.index') }}"
                cta="Ir al catalogo"
                tone="dark"
            />
            <div class="store-surface p-8">
                <p class="section-kicker">Ahorro visible</p>
                <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950 md:text-5xl">Seleccion de productos con precio especial</h1>
                <p class="mt-4 max-w-3xl text-base leading-8 text-slate-600 md:text-lg">La tienda conserva su flujo actual y ahora suma una presentacion mas comercial para destacar descuentos y oportunidades.</p>
            </div>
        </div>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @forelse ($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-4">
                    Todavia no hay ofertas configuradas.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </section>
@endsection
