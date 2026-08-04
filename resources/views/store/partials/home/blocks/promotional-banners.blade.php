<x-store-promotional-banners
    :left-banner="($leftBanner ?? null) ? [
        'title' => $leftBanner->title,
        'subtitle' => $leftBanner->subtitle ?: $leftBanner->description,
        'button' => $leftBanner->button_text ?: 'Explorar coleccion',
        'url' => $leftBanner->button_url ?: route('catalog.index'),
        'image' => $leftBanner->image,
        'alt_text' => $leftBanner->alt_text,
        'background_color' => $leftBanner->background_color,
        'text_color' => $leftBanner->text_color,
    ] : (($promoBanners->first() ?? null) ? [
        'title' => $promoBanners->first()->title,
        'subtitle' => $promoBanners->first()->subtitle ?: $promoBanners->first()->description,
        'button' => $promoBanners->first()->button_text ?: 'Explorar coleccion',
        'url' => $promoBanners->first()->button_url ?: route('catalog.index'),
        'image' => $promoBanners->first()->image,
        'alt_text' => $promoBanners->first()->alt_text,
        'background_color' => $promoBanners->first()->background_color,
        'text_color' => $promoBanners->first()->text_color,
    ] : [])"
    :right-banner="($rightBanner ?? null) ? [
        'title' => $rightBanner->title,
        'subtitle' => $rightBanner->subtitle ?: $rightBanner->description,
        'button' => $rightBanner->button_text ?: 'Comprar ahora',
        'url' => $rightBanner->button_url ?: route('catalog.index'),
        'image' => $rightBanner->image,
        'alt_text' => $rightBanner->alt_text,
        'background_color' => $rightBanner->background_color,
        'text_color' => $rightBanner->text_color,
    ] : (($miniBanners->first() ?? null) ? [
        'title' => $miniBanners->first()->title,
        'subtitle' => $miniBanners->first()->subtitle ?: $miniBanners->first()->description,
        'button' => $miniBanners->first()->button_text ?: 'Comprar ahora',
        'url' => $miniBanners->first()->button_url ?: route('catalog.index'),
        'image' => $miniBanners->first()->image,
        'alt_text' => $miniBanners->first()->alt_text,
        'background_color' => $miniBanners->first()->background_color,
        'text_color' => $miniBanners->first()->text_color,
    ] : [])"
/>
