@props([
    'specifications' => collect(),
    'initialVisible' => 12,
])

@php
    $specifications = collect($specifications)->values();
    $leftColumn = $specifications->values()->filter(fn ($item, $index) => $index % 2 === 0)->values();
    $rightColumn = $specifications->values()->filter(fn ($item, $index) => $index % 2 === 1)->values();
    $showToggle = $specifications->count() > $initialVisible;
@endphp

<div x-data="{ expanded: false }" class="space-y-4">
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-slate-400">Rendimiento</p>
        <h3 class="text-[13px] font-bold uppercase tracking-[0.04em] text-slate-800">Especificaciones tecnicas del producto</h3>
        <p class="mt-1 text-[12px] leading-5 text-slate-500">Informacion tecnica organizada para revisar rapidamente compatibilidad, rendimiento y detalles clave.</p>
    </div>

    <div class="relative">
        <div class="grid gap-4 lg:grid-cols-2" :class="expanded ? '' : 'max-h-[28rem] overflow-hidden'">
            @foreach ([$leftColumn, $rightColumn] as $column)
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    @foreach ($column as $specification)
                        <div @class([
                            'grid min-h-[48px] grid-cols-[minmax(120px,180px)_1fr] items-center gap-3 px-4 py-3 text-[12px]',
                            'bg-[#f7f7f7]' => $loop->odd,
                            'bg-white' => $loop->even,
                        ])>
                            <dt class="font-bold text-slate-700">{{ $specification['label'] }}</dt>
                            <dd class="text-slate-600">{{ $specification['value'] }}</dd>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        @if ($showToggle)
            <div x-show="!expanded" x-transition.opacity.duration.200ms class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-white via-white/95 to-transparent"></div>
        @endif
    </div>

        @if ($showToggle)
            <div class="flex justify-center">
            <button type="button" x-on:click="expanded = !expanded" class="inline-flex min-w-28 items-center justify-center rounded-xl bg-[#2f2f2f] px-5 py-2.5 text-[12px] font-bold text-white transition hover:bg-black" x-text="expanded ? 'Ver menos' : 'Ver mas'"></button>
        </div>
    @endif
</div>
