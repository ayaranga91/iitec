@props([
    'eyebrow' => 'Selección',
    'title',
    'description',
    'href' => '#',
    'tone' => 'light',
])

<a
    href="{{ $href }}"
    @class([
        'group block overflow-hidden rounded-[1.75rem] border p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-xl lg:p-6',
        'border-slate-200 bg-white' => $tone === 'light',
        'border-sky-200 bg-[linear-gradient(135deg,_#eff6ff_0%,_#ffffff_100%)]' => $tone === 'sky',
        'border-orange-200 bg-[linear-gradient(135deg,_#fff7ed_0%,_#ffffff_100%)]' => $tone === 'warm',
    ])
>
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.22em] text-slate-500">{{ $eyebrow }}</p>
            <h3 class="mt-3 text-xl font-black leading-7 text-slate-950">{{ $title }}</h3>
            <p class="mt-3 text-sm leading-7 text-slate-600">{{ $description }}</p>
        </div>
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-slate-950 text-white shadow-lg transition group-hover:translate-x-1">
            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M4.167 10h11.666m0 0-4.166-4.167M15.833 10l-4.166 4.167" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
            </svg>
        </span>
    </div>
</a>
