<x-home-builder.block-shell :section="$section">
    <x-store-promotional-banners
        :left-banner="$section['leftBanner'] ? [
            'title' => $section['leftBanner']->title,
            'subtitle' => $section['leftBanner']->subtitle ?: $section['leftBanner']->description,
            'button' => $section['leftBanner']->button_text ?: ($section['settings']['button_text'] ?? 'Explorar coleccion'),
            'url' => $section['leftBanner']->button_url ?: ($section['settings']['button_url'] ?? route('catalog.index')),
            'image' => $section['leftBanner']->image,
            'alt_text' => $section['leftBanner']->alt_text,
            'background_color' => $section['leftBanner']->background_color,
            'text_color' => $section['leftBanner']->text_color,
        ] : []"
        :right-banner="$section['rightBanner'] ? [
            'title' => $section['rightBanner']->title,
            'subtitle' => $section['rightBanner']->subtitle ?: $section['rightBanner']->description,
            'button' => $section['rightBanner']->button_text ?: 'Ver detalle',
            'url' => $section['rightBanner']->button_url ?: route('catalog.index'),
            'image' => $section['rightBanner']->image,
            'alt_text' => $section['rightBanner']->alt_text,
            'background_color' => $section['rightBanner']->background_color,
            'text_color' => $section['rightBanner']->text_color,
        ] : []"
    />
</x-home-builder.block-shell>
