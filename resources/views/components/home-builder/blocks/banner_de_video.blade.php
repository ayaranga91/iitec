<x-home-builder.block-shell :section="$section">
    <div class="overflow-hidden rounded-[2rem] border border-stone-200 bg-slate-950 text-white">
        <div class="grid gap-0 lg:grid-cols-[1fr_1.1fr]">
            <div class="p-8 md:p-12">
                <p class="text-xs font-black uppercase tracking-[0.22em] text-sky-300">{{ $section['subtitle'] ?: 'Video promocional' }}</p>
                <h2 class="mt-4 text-3xl font-black text-white">{{ $section['title'] ?: 'Banner de video listo para campanas' }}</h2>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300">{{ $section['description'] ?: 'Conecta un video de YouTube o MP4 administrable sin tocar la estructura del Home.' }}</p>
                @if (! empty($section['settings']['button_text']))
                    <a href="{{ $section['settings']['button_url'] ?? route('catalog.index') }}" class="btn-primary mt-6 inline-flex">{{ $section['settings']['button_text'] }}</a>
                @endif
            </div>
            <div class="min-h-[280px] bg-[radial-gradient(circle_at_center,_rgba(59,130,246,0.35),_transparent_40%),linear-gradient(180deg,_#111827,_#020617)] p-6">
                @if (! empty($section['settings']['video_url']))
                    <div class="aspect-video overflow-hidden rounded-[1.5rem] border border-white/10">
                        <iframe src="{{ $section['settings']['video_url'] }}" title="{{ $section['title'] ?: 'Video promocional IITEC' }}" class="h-full w-full" allowfullscreen loading="lazy"></iframe>
                    </div>
                @else
                    <div class="flex h-full min-h-[240px] items-center justify-center rounded-[1.5rem] border border-dashed border-white/20 bg-white/5">
                        <span class="text-sm font-semibold text-slate-300">Agrega una URL de video desde Home Builder</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-home-builder.block-shell>
