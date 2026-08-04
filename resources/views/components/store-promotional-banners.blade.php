@props([
    'leftBanner' => [],
    'rightBanner' => [],
])

@php
    $left = array_merge([
        'title' => 'Tecnologia para impulsar tu productividad',
        'subtitle' => 'Renueva tu oficina con equipos seleccionados y ofertas especiales.',
        'button' => 'Explorar coleccion',
        'url' => route('catalog.index'),
        'image' => null,
        'alt_text' => null,
        'background' => 'bg-[linear-gradient(135deg,_#eff6ff_0%,_#ffffff_45%,_#e0f2fe_100%)]',
        'accent' => 'sky',
        'background_color' => null,
        'text_color' => null,
    ], $leftBanner);

    $right = array_merge([
        'title' => 'Power Bank 10000 mAh',
        'subtitle' => 'Desde S/ 89.90',
        'button' => 'Comprar ahora',
        'url' => route('catalog.index'),
        'image' => null,
        'alt_text' => null,
        'background' => 'bg-[linear-gradient(160deg,_#ffffff_0%,_#f8fafc_45%,_#e2e8f0_100%)]',
        'accent' => 'slate',
        'background_color' => null,
        'text_color' => null,
    ], $rightBanner);

    $resolveImage = function ($image) {
        if (! $image) {
            return null;
        }

        return \Illuminate\Support\Str::startsWith($image, ['http://', 'https://', '/storage/'])
            ? $image
            : \Illuminate\Support\Facades\Storage::disk('public')->url($image);
    };

    $leftImage = $resolveImage($left['image']);
    $rightImage = $resolveImage($right['image']);
@endphp

<section class="iitec-container iitec-section">
    <div class="grid gap-4 lg:grid-cols-[minmax(0,3fr)_minmax(280px,1fr)]">
        <article class="relative overflow-hidden rounded-2xl border border-slate-200">
            <div @class([
                'absolute inset-0',
                $left['background'],
            ]) @if($left['background_color']) style="background-color: {{ $left['background_color'] }};" @endif></div>

            @if ($leftImage)
                <div class="absolute inset-0">
                    <img src="{{ $leftImage }}" alt="{{ $left['alt_text'] ?: $left['title'] }}" class="h-full w-full object-cover">
                </div>
                <div class="absolute inset-0 bg-slate-950/20"></div>
            @endif

            <div class="relative z-10 grid min-h-[280px] gap-6 p-6 lg:grid-cols-[minmax(180px,0.9fr)_minmax(0,1.1fr)] lg:items-center lg:p-8" @if($left['text_color']) style="color: {{ $left['text_color'] }};" @endif>
                <div class="flex items-center justify-center">
                    @if (! $leftImage)
                        <div class="flex h-44 w-full max-w-[280px] items-center justify-center rounded-[1.5rem] bg-white/65 p-6 backdrop-blur">
                            <svg class="h-28 w-28 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="4.5" y="5" width="15" height="10" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M9 19h6M12 15v4" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                                <path d="M7.5 9.25h9" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                            </svg>
                        </div>
                    @endif
                </div>

                <div class="max-w-[38rem]">
                    <p class="text-xs font-black uppercase tracking-[0.22em] {{ $leftImage ? 'text-white/70' : ($left['text_color'] ? 'opacity-70' : 'text-sky-600') }}">
                        Campana destacada
                    </p>
                    <h2 class="mt-3 text-2xl font-black leading-tight text-slate-950 sm:text-3xl lg:text-[2.2rem] {{ $leftImage ? 'text-white' : ($left['text_color'] ? '!text-current' : '') }}">
                        {{ $left['title'] }}
                    </h2>
                    <p class="mt-4 max-w-[32rem] text-sm leading-7 {{ $leftImage ? 'text-white/85' : ($left['text_color'] ? 'opacity-85' : 'text-slate-600') }}">
                        {{ $left['subtitle'] }}
                    </p>
                    <div class="mt-6">
                        <a href="{{ $left['url'] }}" class="{{ $leftImage ? 'inline-flex items-center justify-center rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-slate-100' : 'iitec-btn-primary' }}">
                            {{ $left['button'] }}
                        </a>
                    </div>
                </div>
            </div>
        </article>

        <article class="relative overflow-hidden rounded-2xl border border-slate-200">
            <div @class([
                'absolute inset-0',
                $right['background'],
            ]) @if($right['background_color']) style="background-color: {{ $right['background_color'] }};" @endif></div>

            @if ($rightImage)
                <div class="absolute inset-0">
                    <img src="{{ $rightImage }}" alt="{{ $right['alt_text'] ?: $right['title'] }}" class="h-full w-full object-cover">
                </div>
                <div class="absolute inset-0 bg-slate-950/10"></div>
            @endif

            <div class="relative z-10 flex min-h-[280px] flex-col justify-between p-6 lg:p-7" @if($right['text_color']) style="color: {{ $right['text_color'] }};" @endif>
                <div class="max-w-[14rem]">
                    <p class="text-xs font-black uppercase tracking-[0.22em] {{ $rightImage ? 'text-white/70' : ($right['text_color'] ? 'opacity-70' : 'text-sky-600') }}">
                        Recomendado
                    </p>
                    <h3 class="mt-3 text-2xl font-black leading-tight text-slate-950 {{ $rightImage ? 'text-white' : ($right['text_color'] ? '!text-current' : '') }}">
                        {{ $right['title'] }}
                    </h3>
                    <p class="mt-3 text-lg font-semibold {{ $rightImage ? 'text-white/90' : ($right['text_color'] ? 'opacity-90' : 'text-sky-600') }}">
                        {{ $right['subtitle'] }}
                    </p>
                </div>

                <div class="mt-6 flex items-end justify-between gap-4">
                    <a href="{{ $right['url'] }}" class="{{ $rightImage ? 'inline-flex items-center justify-center rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-slate-100' : 'iitec-btn-outline' }}">
                        {{ $right['button'] }}
                    </a>

                    @if (! $rightImage)
                        <div class="flex h-28 w-28 items-center justify-center rounded-[1.5rem] bg-white/70 p-4 backdrop-blur">
                            <svg class="h-16 w-16 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="7" y="4.5" width="10" height="15" rx="2.5" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M9.5 7.5h5M10.25 16.5h3.5" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>
        </article>
    </div>
</section>
