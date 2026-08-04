<section class="container-shell iitec-section">
    <x-section-title
        kicker="Marcas"
        title="Fabricantes y lineas comerciales visibles desde la home"
        subtitle="Bloques sobrios para marcas tecnologicas, integradores o partners del catalogo."
        link="{{ route('brands.index') }}"
        link-label="Ver marcas"
    />

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($brands as $brand)
            <a href="{{ route('brands.show', $brand) }}" class="store-surface group flex items-center justify-between p-5 transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl border border-stone-200 bg-white">
                        @if ($brand->logo)
                            <img src="{{ asset('storage/'.$brand->logo) }}" alt="{{ $brand->name }}" class="h-full w-full object-contain p-2">
                        @else
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Marca</span>
                        @endif
                    </div>
                    <p class="text-lg font-black text-slate-950 transition group-hover:text-orange-600">{{ $brand->name }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-slate-500">{{ $brand->products_count }} productos</p>
                    @if ($brand->country)
                        <p class="mt-1 text-xs text-slate-400">{{ $brand->country }}</p>
                    @endif
                </div>
            </a>
        @endforeach
    </div>
</section>
