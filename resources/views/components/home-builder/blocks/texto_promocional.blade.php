<x-home-builder.block-shell :section="$section" :full-width="true">
    <div class="bg-sky-700 px-6 py-4 text-center text-sm font-medium text-white">
        <span class="font-black">{{ $section['title'] ?: 'Promocion activa' }}</span>
        <span class="mx-2 text-sky-100">{{ $section['description'] ?: 'Texto promocional editable desde Home Builder para comunicar campañas, beneficios o mensajes temporales.' }}</span>
        @if (! empty($section['settings']['button_text']))
            <a href="{{ $section['settings']['button_url'] ?? route('catalog.index') }}" class="ml-2 inline-flex items-center font-black text-white underline underline-offset-4">{{ $section['settings']['button_text'] }}</a>
        @endif
    </div>
</x-home-builder.block-shell>
