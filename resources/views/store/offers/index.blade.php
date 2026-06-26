@extends('layouts.store')

@section('content')
    <section class="container-shell py-16">
        <p class="section-kicker">Ofertas</p>
        <h1 class="mt-2 text-4xl font-black text-slate-950">Promociones listas para conversion</h1>
        <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">Landing transaccional preparada para campañas, cupones y captacion de demanda comercial.</p>
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @forelse ($products as $product)
                <article class="card-panel p-6">
                    <h2 class="text-xl font-bold text-slate-900">{{ $product->name }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $product->short_description ?: 'Oferta activa preparada para SEO comercial.' }}</p>
                    <div class="mt-6 flex items-end gap-3">
                        <span class="text-2xl font-black text-orange-700">S/ {{ number_format($product->current_price, 2) }}</span>
                        @if ($product->original_price)
                            <span class="text-sm text-slate-400 line-through">S/ {{ number_format($product->original_price, 2) }}</span>
                        @endif
                    </div>
                </article>
            @empty
                <div class="card-panel p-6 text-slate-600 md:col-span-2 xl:col-span-4">Todavia no hay ofertas configuradas.</div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </section>
@endsection
