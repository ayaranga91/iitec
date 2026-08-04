<section class="container-shell iitec-section">
    <x-section-title
        kicker="Testimonios"
        title="{{ $title ?? 'Opiniones de clientes' }}"
        subtitle="{{ $description ?? 'Estructura lista para un carrusel de testimonios futuro.' }}"
    />

    <div class="mt-8 grid gap-5 lg:grid-cols-3">
        @foreach (range(1, 3) as $testimonial)
            <article class="store-surface p-6">
                <p class="text-sm leading-7 text-slate-600">“Este bloque ya esta preparado para mostrar testimonios reales desde admin.”</p>
                <p class="mt-5 text-sm font-black text-slate-950">Cliente {{ $testimonial }}</p>
            </article>
        @endforeach
    </div>
</section>
