@props([
    'description' => null,
    'shortDescription' => null,
    'sections' => [],
])

@php
    $contentSections = collect($sections)->filter(fn ($section) => filled($section['content'] ?? null))->values();
@endphp

<div class="space-y-5">
    <div>
        <h3 class="text-[13px] font-bold uppercase tracking-[0.04em] text-slate-800">Descripcion del producto</h3>
        <p class="mt-1 text-[12px] leading-5 text-slate-500">Contenido comercial preparado para explicar beneficios, usos y razones de compra sin saturar la lectura.</p>
    </div>

    <div class="space-y-4 text-[12px] leading-6 text-slate-600">
        <div class="rounded-2xl border border-slate-200 bg-white px-4 py-4">
            {!! nl2br(e($description ?: $shortDescription ?: 'Aun no hay una descripcion ampliada para este producto.')) !!}
        </div>

        @foreach ($contentSections as $section)
            <div class="rounded-2xl border border-slate-200 bg-white px-4 py-4">
                <h4 class="text-[13px] font-bold uppercase tracking-[0.04em] text-slate-800">{{ $section['title'] }}</h4>
                <div class="mt-2 space-y-2">
                    @foreach ($section['content'] as $item)
                        <p>{{ $item }}</p>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
