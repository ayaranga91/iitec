@props([
    'item',
])

<button
    type="button"
    class="group flex w-full items-center justify-between rounded-2xl px-4 py-3 text-left transition hover:bg-slate-50 focus:bg-slate-50 focus:outline-none"
>
    <span class="flex min-w-0 items-center gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-slate-100 text-slate-600 transition group-hover:bg-slate-200">
            @switch($item['icon'])
                @case('laptop')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6.75A1.75 1.75 0 0 1 5.75 5h12.5A1.75 1.75 0 0 1 20 6.75v8.5H4v-8.5ZM3 17h18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/></svg>
                    @break
                @case('desktop')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="5" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M9 19h6M12 16v3" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/></svg>
                    @break
                @case('monitor')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5" width="17" height="10.5" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M9 19h6M12 15.5V19" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/></svg>
                    @break
                @case('chip')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="7" y="7" width="10" height="10" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M9 1.5v3M15 1.5v3M9 19.5v3M15 19.5v3M19.5 9h3M19.5 15h3M1.5 9h3M1.5 15h3" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/></svg>
                    @break
                @case('printer')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 8V4.75h10V8M7 17h10v2.25H7z" stroke="currentColor" stroke-width="1.6"/><rect x="4" y="8" width="16" height="9" rx="2" stroke="currentColor" stroke-width="1.6"/></svg>
                    @break
                @case('wifi')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4.5 9.5a11 11 0 0 1 15 0M7.5 12.5a7 7 0 0 1 9 0M10.5 15.5a3 3 0 0 1 3 0M12 19h.01" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/></svg>
                    @break
                @case('phone')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="7" y="3.5" width="10" height="17" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M11 17.5h2" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/></svg>
                    @break
                @case('tablet')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="6" y="3.5" width="12" height="17" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M11.5 17.5h1" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/></svg>
                    @break
                @case('audio')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14 5v14M14 9c3.5 0 5.5-1.5 5.5-3.5V18a2.5 2.5 0 1 1-1.5-2.29V7.22C17.05 8.02 15.75 8.5 14 8.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/></svg>
                    @break
                @case('gamepad')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7.5 10h9a4 4 0 0 1 3.88 4.97l-.63 2.51A2.5 2.5 0 0 1 17.33 19h-.66a2 2 0 0 1-1.58-.77l-1.1-1.39a2.5 2.5 0 0 0-3.98 0l-1.1 1.39a2 2 0 0 1-1.58.77h-.66a2.5 2.5 0 0 1-2.42-1.52l-.63-2.51A4 4 0 0 1 7.5 10Z" stroke="currentColor" stroke-width="1.6"/><path d="M8 13.5h3M9.5 12v3M16.5 13h.01M18 14.5h.01" stroke="currentColor" stroke-linecap="round" stroke-width="1.6"/></svg>
                    @break
                @case('home')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 10.5 12 4l8 6.5V19a1.5 1.5 0 0 1-1.5 1.5H5.5A1.5 1.5 0 0 1 4 19v-8.5Z" stroke="currentColor" stroke-width="1.6"/><path d="M9 20.5V14h6v6.5" stroke="currentColor" stroke-width="1.6"/></svg>
                    @break
                @case('briefcase')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="7" width="16" height="12" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M9 7V5.75A1.75 1.75 0 0 1 10.75 4h2.5A1.75 1.75 0 0 1 15 5.75V7M4 11.5h16" stroke="currentColor" stroke-width="1.6"/></svg>
                    @break
                @case('box')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 8.5 12 4l8 4.5V17.5L12 22l-8-4.5V8.5Z" stroke="currentColor" stroke-width="1.6"/><path d="M12 4v18M4 8.5l8 4.5 8-4.5" stroke="currentColor" stroke-width="1.6"/></svg>
                    @break
                @case('shield')
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3.5 19 6v5.8c0 4.03-2.3 7.75-7 8.7-4.7-.95-7-4.67-7-8.7V6l7-2.5Z" stroke="currentColor" stroke-width="1.6"/></svg>
                    @break
                @default
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 7.5h14M7.5 12h9m-7 4.5h4" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"/><rect x="3.5" y="4" width="17" height="16" rx="4" stroke="currentColor" stroke-width="1.5"/></svg>
            @endswitch
        </span>
        <span class="truncate text-[15px] font-medium text-slate-800">{{ $item['label'] }}</span>
    </span>

    <svg class="h-4 w-4 shrink-0 text-slate-400 transition group-hover:text-slate-600" viewBox="0 0 20 20" fill="none" aria-hidden="true">
        <path d="M7.5 4.167 12.5 10l-5 5.833" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
    </svg>
</button>
