<section class="container-shell iitec-section">
    <div class="store-surface overflow-hidden bg-slate-950 text-white">
        <div class="grid gap-0 lg:grid-cols-[1fr_1.1fr]">
            <div class="p-8 md:p-12">
                <p class="text-xs font-black uppercase tracking-[0.22em] text-sky-300">{{ $subtitle ?? 'Video promocional' }}</p>
                <h2 class="mt-4 text-3xl font-black">{{ $title ?? 'Banner de video' }}</h2>
                <p class="mt-4 text-sm leading-7 text-slate-300">{{ $description ?? 'Bloque disponible para futuras campañas en video.' }}</p>
            </div>
            <div class="flex min-h-[260px] items-center justify-center bg-[radial-gradient(circle_at_center,_rgba(59,130,246,0.35),_transparent_40%),linear-gradient(180deg,_#111827,_#020617)] p-6">
                <span class="text-sm font-semibold text-slate-300">Vista previa de video</span>
            </div>
        </div>
    </div>
</section>
