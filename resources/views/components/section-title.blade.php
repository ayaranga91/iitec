@props([
    'kicker' => null,
    'title',
    'subtitle' => null,
    'link' => null,
    'linkLabel' => 'Ver mas',
    'align' => 'between',
])

<div @class([
    'flex flex-col gap-4 md:flex-row md:items-end',
    'md:justify-between' => $align === 'between',
])>
    <div class="max-w-3xl">
        @if ($kicker)
            <p class="section-kicker">{{ $kicker }}</p>
        @endif
        <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950 md:text-4xl">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-3 text-base leading-7 text-slate-600 md:text-lg">{{ $subtitle }}</p>
        @endif
    </div>

    @if ($link)
        <a href="{{ $link }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 transition hover:text-orange-600">
            <span>{{ $linkLabel }}</span>
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M4.167 10h11.666m0 0-4.166-4.167M15.833 10l-4.166 4.167" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
            </svg>
        </a>
    @endif
</div>
