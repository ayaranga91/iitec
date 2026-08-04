<x-home-builder.block-shell :section="$section">
    <x-store-wide-promo-banner
        :title="$section['banner']->title ?? $section['title']"
        :subtitle="$section['banner']->subtitle ?? $section['description']"
        :button-text="$section['banner']->button_text ?? ($section['settings']['button_text'] ?? 'Explorar ahora')"
        :button-url="$section['banner']->button_url ?? ($section['settings']['button_url'] ?? route('catalog.index'))"
        :image="$section['banner']->image ?? null"
        :alt-text="$section['banner']->alt_text ?? ($section['banner']->title ?? $section['title'])"
        :background-color="$section['banner']->background_color ?? ($section['style']['background_color'] ?? null)"
        :text-color="$section['banner']->text_color ?? ($section['style']['text_color'] ?? null)"
    />
</x-home-builder.block-shell>
