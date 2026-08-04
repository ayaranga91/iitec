<x-store-wide-promo-banner
    :title="$banner?->title ?? ($wideBanners->first()?->title ?? 'Tecnologia portatil para cada dia')"
    :subtitle="$banner?->subtitle ?? ($banner?->description ?? ($wideBanners->first()?->subtitle ?? ($wideBanners->first()?->description ?? 'Equipos y accesorios pensados para trabajo, estudio y entretenimiento.')))"
    :button-text="$banner?->button_text ?? ($wideBanners->first()?->button_text ?? 'Explorar ahora')"
    :button-url="$banner?->button_url ?? ($wideBanners->first()?->button_url ?? route('catalog.index'))"
    :image="$banner?->image ?? ($wideBanners->first()?->image ?? null)"
    :alt-text="$banner?->alt_text ?? ($wideBanners->first()?->alt_text ?? null)"
    :background-color="$banner?->background_color ?? ($wideBanners->first()?->background_color ?? null)"
    :text-color="$banner?->text_color ?? ($wideBanners->first()?->text_color ?? null)"
/>
