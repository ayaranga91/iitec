@props([
    'item',
])

@php
    $children = collect($item['children'] ?? []);
    $hasChildren = $children->isNotEmpty();
    $color = $item['color'] ?? '#0f172a';
@endphp

<div x-data="{ expanded: false }" class="rounded-2xl">
    <div class="group flex items-center gap-2 rounded-2xl px-2 py-1 transition hover:bg-slate-50">
        <a
            href="{{ $item['url'] ?? route('catalog.index') }}"
            class="flex min-w-0 flex-1 items-center gap-3 rounded-2xl px-2 py-2 text-left"
        >
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-slate-100 transition group-hover:bg-slate-200" style="color: {{ $color }};">
                @if (! empty($item['icon_svg']))
                    <span class="flex h-5 w-5 items-center justify-center [&_svg]:h-5 [&_svg]:w-5">{!! $item['icon_svg'] !!}</span>
                @else
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 7.5h14M7.5 12h9m-7 4.5h4" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"/>
                        <rect x="3.5" y="4" width="17" height="16" rx="4" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                @endif
            </span>
            <span class="truncate text-[15px] font-medium text-slate-800">{{ $item['label'] }}</span>
        </a>

        @if ($hasChildren)
            <button
                type="button"
                x-on:click="expanded = ! expanded"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                :aria-expanded="expanded.toString()"
                aria-label="Mostrar subcategorias de {{ $item['label'] }}"
            >
                <svg class="h-4 w-4 transition" :class="expanded ? 'rotate-90' : ''" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M7.5 4.167 12.5 10l-5 5.833" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                </svg>
            </button>
        @else
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center text-slate-300">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M7.5 4.167 12.5 10l-5 5.833" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                </svg>
            </span>
        @endif
    </div>

    @if ($hasChildren)
        <div x-cloak x-show="expanded" x-transition class="ml-14 mt-1 space-y-1 border-l border-slate-200 pl-4">
            @foreach ($children as $child)
                <a href="{{ $child['url'] }}" class="block rounded-xl px-3 py-2 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-sky-600">
                    {{ $child['label'] }}
                </a>
            @endforeach
        </div>
    @endif
</div>
