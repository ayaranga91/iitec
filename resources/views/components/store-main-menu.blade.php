@props([
    'navItems' => [],
])

<nav class="hidden min-[1180px]:block">
    <div class="flex min-w-0 items-center justify-center gap-2 xl:gap-4 2xl:gap-6">
        @foreach ($navItems as $item)
            <div class="group relative">
                <a href="{{ $item['url'] }}" class="inline-flex items-center gap-1 whitespace-nowrap px-2 py-4 text-[13px] font-bold uppercase tracking-[0.01em] text-slate-800 transition hover:text-sky-600 xl:text-[14px]">
                    <span>{{ $item['label'] }}</span>
                    @if (! empty($item['children']))
                        <svg class="h-4 w-4 text-slate-500 transition group-hover:text-sky-600" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="m5.833 7.917 4.167 4.166 4.167-4.166" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                        </svg>
                    @endif
                </a>

                @if (! empty($item['children']))
                    <div class="invisible absolute left-0 top-full z-30 min-w-[15rem] translate-y-2 rounded-[1.25rem] border border-slate-200 bg-white p-2 opacity-0 shadow-xl transition duration-150 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                        @foreach ($item['children'] as $child)
                            <a href="{{ $child['url'] }}" class="flex items-center rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-sky-600">
                                {{ $child['label'] }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</nav>
