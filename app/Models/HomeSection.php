<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomeSection extends Model
{
    use HasFactory;

    public const TYPE_HERO = 'hero_principal';
    public const TYPE_WEEKLY_DEAL_TABS = 'oferta_semanal_tabs';
    public const TYPE_TOP_CATEGORIES = 'top_categorias';
    public const TYPE_CATEGORY_SHOWCASE = 'categoria_showcase';
    public const TYPE_WIDE_BANNER = 'banner_ancho';
    public const TYPE_PROMO_BANNERS = 'banners_promocionales';
    public const TYPE_FEATURED_CATEGORIES = 'categorias_destacadas';
    public const TYPE_FEATURED_BRANDS = 'marcas_destacadas';
    public const TYPE_NEW_PRODUCTS = 'productos_nuevos';
    public const TYPE_BEST_SELLERS = 'productos_mas_vendidos';
    public const TYPE_OFFER_PRODUCTS = 'productos_en_oferta';
    public const TYPE_RECOMMENDED_PRODUCTS = 'productos_recomendados';
    public const TYPE_PRODUCT_CAROUSEL = 'carrusel_de_productos';
    public const TYPE_DOUBLE_CAROUSEL = 'doble_carrusel';
    public const TYPE_HOT_NEW_ARRIVALS = 'hot_new_arrivals';
    public const TYPE_FEATURED_CATEGORIES_GRID = 'categorias_grid';
    public const TYPE_FEATURE_CARDS = 'beneficios_grid';
    public const TYPE_VIDEO_BANNER = 'banner_de_video';
    public const TYPE_FEATURED_BLOG = 'blog_destacado';
    public const TYPE_NEWSLETTER = 'newsletter';
    public const TYPE_PROMO_TEXT = 'texto_promocional';
    public const TYPE_STORE_BENEFITS = 'beneficios_tienda';
    public const TYPE_TESTIMONIALS = 'carrusel_de_testimonios';
    public const TYPE_SPACER = 'espaciador';
    public const TYPE_CUSTOM_HTML = 'html_personalizado';
    public const TYPE_DIVIDER = 'separador';

    protected $fillable = [
        'type',
        'title',
        'subtitle',
        'description',
        'is_active',
        'sort_order',
        'background_color',
        'text_color',
        'margin_top',
        'margin_bottom',
        'padding',
        'visible_on_mobile',
        'visible_on_desktop',
        'starts_at',
        'ends_at',
        'settings',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'visible_on_mobile' => 'boolean',
            'visible_on_desktop' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'settings' => 'array',
        ];
    }

    public static function types(): array
    {
        return [
            self::TYPE_HERO => 'Hero principal',
            self::TYPE_WEEKLY_DEAL_TABS => 'Oferta de la semana + tabs',
            self::TYPE_TOP_CATEGORIES => 'Top categorias',
            self::TYPE_CATEGORY_SHOWCASE => 'Category showcase',
            self::TYPE_WIDE_BANNER => 'Banner ancho',
            self::TYPE_PROMO_BANNERS => 'Banners promocionales',
            self::TYPE_FEATURED_CATEGORIES => 'Categorias destacadas',
            self::TYPE_FEATURED_BRANDS => 'Marcas destacadas',
            self::TYPE_NEW_PRODUCTS => 'Productos nuevos',
            self::TYPE_BEST_SELLERS => 'Productos mas vendidos',
            self::TYPE_OFFER_PRODUCTS => 'Productos en oferta',
            self::TYPE_RECOMMENDED_PRODUCTS => 'Productos recomendados',
            self::TYPE_PRODUCT_CAROUSEL => 'Carrusel de productos',
            self::TYPE_DOUBLE_CAROUSEL => 'Doble carrusel',
            self::TYPE_HOT_NEW_ARRIVALS => 'Hot new arrivals',
            self::TYPE_FEATURED_CATEGORIES_GRID => 'Grid de categorias',
            self::TYPE_FEATURE_CARDS => 'Grid de beneficios',
            self::TYPE_VIDEO_BANNER => 'Banner de video',
            self::TYPE_FEATURED_BLOG => 'Blog destacado',
            self::TYPE_NEWSLETTER => 'Newsletter',
            self::TYPE_PROMO_TEXT => 'Texto promocional',
            self::TYPE_STORE_BENEFITS => 'Beneficios de la tienda',
            self::TYPE_TESTIMONIALS => 'Carrusel de testimonios',
            self::TYPE_SPACER => 'Espaciador',
            self::TYPE_CUSTOM_HTML => 'HTML personalizado',
            self::TYPE_DIVIDER => 'Separador',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(HomeSectionItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeVisible($query)
    {
        $now = now();

        return $query
            ->where('is_active', true)
            ->where(function ($builder) use ($now) {
                $builder->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($builder) use ($now) {
                $builder->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            });
    }
}
