<x-home-builder.block-shell :section="$section">
    <div class="overflow-hidden rounded-[2rem] border border-stone-200 bg-slate-950 px-6 py-10 text-white md:px-10">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-3xl">
                <p class="text-xs font-black uppercase tracking-[0.22em] text-sky-300">{{ $section['subtitle'] ?: 'Newsletter IITEC' }}</p>
                <h2 class="mt-4 text-3xl font-black">{{ $section['title'] ?: 'Suscribete para recibir novedades y campañas' }}</h2>
                <p class="mt-4 text-sm leading-7 text-slate-300">{{ $section['description'] ?: 'Bloque listo para integrarse luego con una herramienta de email marketing o formulario interno.' }}</p>
            </div>
            <div class="flex w-full max-w-xl gap-3">
                <input type="email" placeholder="Tu correo electronico" class="w-full rounded-full border border-white/15 bg-white/10 px-5 py-3 text-sm text-white placeholder:text-slate-300">
                <button type="button" class="btn-primary whitespace-nowrap">{{ $section['settings']['button_text'] ?? 'Suscribirme' }}</button>
            </div>
        </div>
    </div>
</x-home-builder.block-shell>
