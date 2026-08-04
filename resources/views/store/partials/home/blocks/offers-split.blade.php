<section class="container-shell iitec-section">
    <div class="grid gap-6 lg:grid-cols-[0.7fr_1.3fr]">
        <x-promo-banner
            eyebrow="Ofertas"
            title="Promociones listas para empujar conversion sin perder orden visual"
            description="Espacio ideal para campanas, liquidaciones, bundles y tickets de compra rapida."
            href="{{ route('offers.index') }}"
            cta="Ver promociones"
            tone="dark"
        />

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @forelse (($products ?? $offerProducts) as $product)
                <x-product-card :product="$product" :show-brand="false" />
            @empty
                <div class="store-surface p-8 text-slate-600 md:col-span-2 xl:col-span-4">
                    Todavia no hay ofertas activas. La seccion ya esta lista para cuando las publiques desde admin.
                </div>
            @endforelse
        </div>
    </div>
</section>
