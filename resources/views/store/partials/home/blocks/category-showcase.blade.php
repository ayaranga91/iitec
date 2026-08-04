<x-store-category-showcase
    :category="($categories ?? collect())->first()?->name ?? 'Audio'"
    :products="($products ?? $featuredProducts)->take(4)->values()"
    :banner-title="$banner?->title ?? ($categoryBanners->first()?->title ?? 'Experiencias conectadas para tu espacio')"
    :banner-text="$banner?->description ?? ($categoryBanners->first()?->description ?? 'Seccion reutilizable para impulsar una categoria con productos visibles, banner administrable y llamado comercial claro.')"
    :banner-cta="$banner?->button_text ?? ($categoryBanners->first()?->button_text ?? 'Explorar categoria')"
    :banner-href="$banner?->button_url ?? ($categoryBanners->first()?->button_url ?? route('catalog.index'))"
    :banner-image="$banner?->image ?? ($categoryBanners->first()?->image ?? null)"
    :banner-alt="$banner?->alt_text ?? ($categoryBanners->first()?->alt_text ?? null)"
    :banner-background-color="$banner?->background_color ?? ($categoryBanners->first()?->background_color ?? null)"
    :banner-text-color="$banner?->text_color ?? ($categoryBanners->first()?->text_color ?? null)"
/>
