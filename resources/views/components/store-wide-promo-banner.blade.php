@props([
    'title' => 'Tecnologia portatil para cada dia',
    'subtitle' => 'Equipos y accesorios pensados para trabajo, estudio y entretenimiento.',
    'buttonText' => 'Explorar ahora',
    'buttonUrl' => null,
    'image' => null,
    'background' => 'bg-[linear-gradient(135deg,_#f8fafc_0%,_#ffffff_45%,_#e0f2fe_100%)]',
])

@php
    $resolvedUrl = $buttonUrl ?: route('catalog.index');
    $imageUrl = $image
        ? (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://', '/storage/']) ? $image : \Illuminate\Support\Facades\Storage::disk('public')->url($image))
        : null;
@endphp

<section class="iitec-container iitec-section">
    <article class="relative overflow-hidden rounded-[1.75rem] border border-slate-200">
        <div @class([
            'absolute inset-0',
            $background,
        ])></div>

        @if ($imageUrl)
            <div class="absolute inset-0">
                <img src="{{ $imageUrl }}" alt="{{ $title }}" class="h-full w-full object-cover">
            </div>
            <div class="absolute inset-0 bg-white/55"></div>
        @endif

        <div class="relative z-10 grid min-h-[220px] gap-6 px-6 py-8 lg:min-h-[250px] lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center lg:px-10">
            <div class="flex items-center gap-6">
                @if (! $imageUrl)
                    <div class="hidden lg:flex lg:h-36 lg:w-36 lg:shrink-0 lg:items-center lg:justify-center lg:rounded-[1.5rem] lg:bg-white/70 lg:backdrop-blur">
                        <svg class="h-20 w-20 text-slate-300" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="4.5" y="6" width="15" height="10" rx="2" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M8 18h8M10.5 16v2M13.5 16v2" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                            <path d="M8 10.5h8" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"/>
                        </svg>
                    </div>
                @endif

                <div class="max-w-[42rem]">
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-sky-600">Banner destacado</p>
                    <h2 class="mt-3 text-2xl font-black leading-tight text-slate-950 sm:text-3xl lg:text-[2.35rem]">
                        {{ $title }}
                    </h2>
                    <p class="mt-4 max-w-[36rem] text-sm leading-7 text-slate-600 sm:text-base">
                        {{ $subtitle }}
                    </p>
                </div>
            </div>

            <div class="flex items-center lg:justify-end">
                <a href="{{ $resolvedUrl }}" class="iitec-btn-outline min-w-[180px] justify-center sm:min-w-[220px]">
                    {{ $buttonText }}
                </a>
            </div>
        </div>
    </article>
</section>
