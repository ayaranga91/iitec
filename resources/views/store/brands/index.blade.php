@extends('layouts.store')

@section('content')
    <section class="container-shell py-10">
        <x-section-title
            kicker="Marcas"
            title="Explora el catalogo por fabricante o linea comercial"
            subtitle="Vista pensada para busquedas navegacionales, landings de marca y futuro contenido institucional."
        />
    </section>

    <section class="container-shell pb-20">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($brands as $brand)
                <a href="{{ route('brands.show', $brand) }}" class="group store-surface flex h-full flex-col justify-between p-6 transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl">
                    <div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-700">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="4" y="5" width="16" height="14" rx="4" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M8 12h8M8 9h5M8 15h4" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                            </svg>
                        </div>
                        <h2 class="mt-5 text-2xl font-black text-slate-950 transition group-hover:text-orange-600">{{ $brand->name }}</h2>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $brand->description ?: 'Landing de marca lista para productos, FAQs y contenido comercial.' }}</p>
                    </div>
                    <div class="mt-6 flex items-center justify-between text-sm font-semibold text-slate-700">
                        <span>{{ $brand->products_count }} productos</span>
                        <span class="text-orange-600">Ver marca</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection
