@props([
    'title',
    'subtitle' => null,
    'products',
])

@php
    $items = collect($products)->filter()->take(8)->values();
@endphp

@if ($items->isNotEmpty())
    <section
        class="store-surface p-8 lg:p-10"
        x-data="{
            move(direction) {
                this.$refs.track.scrollBy({ left: direction * 320, behavior: 'smooth' });
            },
        }"
    >
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-black uppercase tracking-[0.24em] text-sky-600">Relacion comercial</p>
                <h2 class="mt-2 text-2xl font-black text-slate-950">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-600">{{ $subtitle }}</p>
                @endif
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="move(-1)"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 text-slate-600 transition hover:border-sky-200 hover:text-sky-600"
                    aria-label="Desplazar {{ $title }} hacia la izquierda"
                >
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m12.5 4.5-5 5 5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <button
                    type="button"
                    @click="move(1)"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 text-slate-600 transition hover:border-sky-200 hover:text-sky-600"
                    aria-label="Desplazar {{ $title }} hacia la derecha"
                >
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m7.5 4.5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>

        <div
            x-ref="track"
            class="mt-8 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
        >
            @foreach ($items as $relatedProduct)
                <div class="min-w-[18rem] snap-start sm:min-w-[19rem] lg:min-w-[20rem] xl:min-w-[18.5rem]">
                    <x-product-card :product="$relatedProduct" />
                </div>
            @endforeach
        </div>
    </section>
@endif
