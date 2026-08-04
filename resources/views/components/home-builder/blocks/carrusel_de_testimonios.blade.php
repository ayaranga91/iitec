<x-home-builder.block-shell :section="$section">
    <x-section-title
        :kicker="$section['subtitle'] ?: 'Testimonios'"
        :title="$section['title'] ?: 'Opiniones de clientes'"
        :subtitle="$section['description'] ?: 'Estructura preparada para futuras reseñas destacadas o testimonios comerciales.'"
    />

    <div class="mt-8 grid gap-5 lg:grid-cols-3">
        @foreach (range(1, 3) as $testimonial)
            <article class="store-surface p-6">
                <p class="text-sm leading-7 text-slate-600">“Este bloque ya esta listo para integrar testimonios reales desde admin sin tocar el Home.”</p>
                <p class="mt-5 text-sm font-black text-slate-950">Cliente {{ $testimonial }}</p>
                <p class="mt-1 text-xs uppercase tracking-[0.22em] text-slate-400">Testimonio demo</p>
            </article>
        @endforeach
    </div>
</x-home-builder.block-shell>
