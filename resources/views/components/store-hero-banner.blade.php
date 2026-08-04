@props([
    'slides' => [],
])

@php
    $heroSlides = collect($slides)->isNotEmpty()
        ? collect($slides)->map(function ($slide) {
            if ($slide instanceof \App\Models\Banner) {
                return [
                    'badge' => 'Banner IITEC',
                    'title' => $slide->title,
                    'subtitle' => $slide->subtitle ?: ($slide->description ?: 'Banner administrable para campanas comerciales.'),
                    'description' => $slide->description,
                    'primary_label' => $slide->button_text ?: 'Comprar ahora',
                    'primary_href' => $slide->button_url ?: route('catalog.index'),
                    'secondary_label' => 'Ver ofertas',
                    'secondary_href' => route('offers.index'),
                    'image' => $slide->image,
                    'alt_text' => $slide->alt_text ?: $slide->title,
                    'background_color' => $slide->background_color,
                    'text_color' => $slide->text_color,
                    'accent' => 'sky',
                ];
            }

            return $slide;
        })->values()->all()
        : [
            [
                'badge' => 'Nueva temporada',
                'title' => 'Tecnología para tu día a día',
                'subtitle' => 'Equipa tu oficina, hogar o negocio con productos seleccionados',
                'description' => 'Desde S/ 99.00',
                'primary_label' => 'Comprar ahora',
                'primary_href' => route('catalog.index'),
                'secondary_label' => 'Ver ofertas',
                'secondary_href' => route('offers.index'),
                'accent' => 'sky',
            ],
            [
                'badge' => 'Oferta destacada',
                'title' => 'Rendimiento, diseño y conectividad en un solo lugar',
                'subtitle' => 'Encuentra equipos y accesorios listos para renovar tu espacio',
                'description' => 'Promociones pensadas para oficina, hogar y negocio',
                'primary_label' => 'Explorar catálogo',
                'primary_href' => route('catalog.index'),
                'secondary_label' => 'Comprar ofertas',
                'secondary_href' => route('offers.index'),
                'accent' => 'slate',
            ],
            [
                'badge' => 'Selección IITEC',
                'title' => 'Soluciones elegidas para vender mejor y trabajar con confianza',
                'subtitle' => 'Una experiencia moderna para descubrir productos con claridad',
                'description' => 'Banners preparados para imagen real, promociones y campañas futuras',
                'primary_label' => 'Ver productos',
                'primary_href' => route('catalog.index'),
                'secondary_label' => 'Ir al blog',
                'secondary_href' => route('blog.index'),
                'accent' => 'orange',
            ],
        ];
@endphp

<section
    x-data="{
        active: 0,
        total: {{ count($heroSlides) }},
        timer: null,
        start() {
            this.stop();
            this.timer = setInterval(() => this.next(), 5000);
        },
        stop() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },
        next() {
            this.active = (this.active + 1) % this.total;
        },
        prev() {
            this.active = (this.active - 1 + this.total) % this.total;
        },
        goTo(index) {
            this.active = index;
        },
    }"
    x-init="start()"
    x-on:mouseenter="stop()"
    x-on:mouseleave="start()"
    class="relative w-full overflow-hidden bg-slate-100"
>
    <div class="relative min-h-[420px] lg:min-h-[450px]">
        @foreach ($heroSlides as $index => $slide)
            <article
                x-show="active === {{ $index }}"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 scale-[1.02]"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="absolute inset-0"
            >
                <div @class([
                    'absolute inset-0 bg-cover bg-center bg-no-repeat',
                    'bg-[linear-gradient(120deg,_rgba(8,47,73,0.65)_0%,_rgba(15,23,42,0.35)_35%,_rgba(255,255,255,0)_100%),radial-gradient(circle_at_right_center,_rgba(56,189,248,0.32),_transparent_24%),linear-gradient(135deg,_#dbeafe_0%,_#eff6ff_35%,_#e2e8f0_100%)]' => $slide['accent'] === 'sky',
                    'bg-[linear-gradient(120deg,_rgba(15,23,42,0.72)_0%,_rgba(30,41,59,0.45)_35%,_rgba(255,255,255,0)_100%),radial-gradient(circle_at_right_center,_rgba(148,163,184,0.28),_transparent_25%),linear-gradient(135deg,_#e2e8f0_0%,_#f8fafc_38%,_#cbd5e1_100%)]' => $slide['accent'] === 'slate',
                    'bg-[linear-gradient(120deg,_rgba(124,45,18,0.66)_0%,_rgba(15,23,42,0.35)_35%,_rgba(255,255,255,0)_100%),radial-gradient(circle_at_right_center,_rgba(251,146,60,0.25),_transparent_24%),linear-gradient(135deg,_#ffedd5_0%,_#fff7ed_35%,_#fed7aa_100%)]' => $slide['accent'] === 'orange',
                ]) @if(! empty($slide['background_color'])) style="background-color: {{ $slide['background_color'] }};" @endif></div>

                @if (! empty($slide['image']))
                    @php
                        $slideImage = \Illuminate\Support\Str::startsWith($slide['image'], ['http://', 'https://', '/storage/'])
                            ? $slide['image']
                            : \Illuminate\Support\Facades\Storage::disk('public')->url($slide['image']);
                    @endphp
                    <div class="absolute inset-0">
                        <img src="{{ $slideImage }}" alt="{{ $slide['alt_text'] ?? $slide['title'] }}" class="h-full w-full object-cover">
                    </div>
                    <div class="absolute inset-0 bg-slate-950/35"></div>
                @endif

                <div class="absolute inset-y-0 right-0 hidden w-[48%] items-center justify-center lg:flex">
                    <div class="relative flex h-full w-full items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-l from-white/8 via-transparent to-transparent"></div>
                        <div class="absolute right-[8%] top-[10%] h-28 w-28 rounded-full bg-white/10 blur-3xl"></div>
                        <div class="absolute left-[16%] bottom-[16%] h-20 w-20 rounded-full bg-orange-300/15 blur-3xl"></div>
                        <svg class="h-[72%] w-[72%] min-h-[240px] min-w-[240px] text-white/90" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="5" y="4.5" width="14" height="15" rx="3" stroke="currentColor" stroke-width="1.4"/>
                            <path d="M9 4.5v15M15 4.5v15M5 9.5h14M5 14.5h14" stroke="currentColor" stroke-opacity=".4" stroke-width="1.1"/>
                            <path d="M10.25 18h3.5" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                        </svg>
                    </div>
                </div>

                <div class="relative z-10 flex min-h-[420px] w-full max-w-[720px] flex-col justify-center px-5 py-10 text-white sm:px-8 lg:min-h-[450px] lg:px-14 lg:py-12 xl:px-20" @if(! empty($slide['text_color'])) style="color: {{ $slide['text_color'] }};" @endif>
                    <span class="inline-flex w-fit items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-black uppercase tracking-[0.24em] backdrop-blur">
                        <span class="inline-flex h-2 w-2 rounded-full bg-orange-400"></span>
                        {{ $slide['badge'] }}
                    </span>

                    <h1 class="mt-5 max-w-[14ch] text-4xl font-black leading-tight tracking-tight lg:text-5xl">
                        {{ $slide['title'] }}
                    </h1>
                    <p class="mt-4 max-w-[38rem] text-base font-medium leading-7 {{ empty($slide['text_color']) ? 'text-white/90' : 'opacity-90' }} sm:text-lg lg:text-[1.12rem]">
                        {{ $slide['subtitle'] }}
                    </p>
                    <p class="mt-3 max-w-[30rem] text-sm leading-7 {{ empty($slide['text_color']) ? 'text-white/80' : 'opacity-80' }} sm:text-base">
                        {{ $slide['description'] }}
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3 pb-16 lg:pb-20">
                        <a href="{{ $slide['primary_href'] }}" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-slate-100 sm:text-base">
                            {{ $slide['primary_label'] }}
                        </a>
                        <a href="{{ $slide['secondary_href'] }}" class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/15 sm:text-base">
                            {{ $slide['secondary_label'] }}
                        </a>
                    </div>
                </div>
            </article>
        @endforeach

        <button type="button" x-on:click="prev(); start()" class="store-hero-nav left-4 lg:left-5" aria-label="Banner anterior">
            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M12.5 4.167 7.5 10l5 5.833" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
            </svg>
        </button>

        <button type="button" x-on:click="next(); start()" class="store-hero-nav right-4 lg:right-5" aria-label="Banner siguiente">
            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M7.5 4.167 12.5 10l-5 5.833" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
            </svg>
        </button>

        <div class="absolute inset-x-0 bottom-5 z-20 flex items-center justify-center gap-2 lg:bottom-6">
            @foreach ($heroSlides as $index => $slide)
                <button
                    type="button"
                    x-on:click="goTo({{ $index }}); start()"
                    class="h-2.5 rounded-full transition-all duration-300"
                    x-bind:class="active === {{ $index }} ? 'w-8 bg-white' : 'w-2.5 bg-white/45 hover:bg-white/70'"
                    aria-label="Ir al banner {{ $index + 1 }}"
                ></button>
            @endforeach
        </div>
    </div>
</section>
