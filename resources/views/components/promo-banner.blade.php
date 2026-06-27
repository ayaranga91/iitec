@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'href' => '#',
    'cta' => 'Explorar',
    'tone' => 'dark',
    'compact' => false,
])

<a href="{{ $href }}" @class([
    'group relative overflow-hidden rounded-[2rem] p-6 transition hover:-translate-y-1 hover:shadow-2xl',
    'lg:p-8' => ! $compact,
    'p-5' => $compact,
    'bg-slate-950 text-white' => $tone === 'dark',
    'bg-gradient-to-br from-orange-500 via-amber-400 to-orange-300 text-slate-950' => $tone === 'warm',
    'bg-white text-slate-950 ring-1 ring-slate-200' => $tone === 'light',
])>
    <div class="absolute right-0 top-0 h-32 w-32 translate-x-6 -translate-y-6 rounded-full bg-white/15 blur-2xl"></div>
    <div class="relative">
        @if ($eyebrow)
            <p class="text-xs font-black uppercase tracking-[0.28em] {{ $tone === 'dark' ? 'text-orange-200' : 'text-slate-700/80' }}">{{ $eyebrow }}</p>
        @endif
        <h3 class="mt-2 max-w-xl text-2xl font-black leading-tight md:text-3xl">{{ $title }}</h3>
        @if ($description)
            <p class="mt-3 max-w-lg text-sm leading-7 {{ $tone === 'dark' ? 'text-slate-200' : 'text-slate-700' }}">{{ $description }}</p>
        @endif
        <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold">
            {{ $cta }}
            <svg class="h-4 w-4 transition group-hover:translate-x-1" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M4.167 10h11.666m0 0-4.166-4.167M15.833 10l-4.166 4.167" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
            </svg>
        </span>
    </div>
</a>
