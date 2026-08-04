<?php

namespace App\Services;

use App\Models\Banner;
use App\Models\BlogArticle;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HomeSection;
use App\Models\Product;
use App\Models\ProductTag;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HomeBuilderService
{
    public function availableBlocks(): array
    {
        return collect(HomeSection::types())
            ->map(fn (string $label, string $type) => [
                'type' => $type,
                'label' => $label,
                'description' => $this->blockDescription($type),
            ])
            ->values()
            ->all();
    }

    public function adminSections(): EloquentCollection
    {
        $this->ensureDefaultSections();

        return HomeSection::query()
            ->with('items')
            ->ordered()
            ->get();
    }

    public function storefrontSections(bool $includeInactive = false): Collection
    {
        $this->ensureDefaultSections();

        $query = HomeSection::query()->with('items')->ordered();

        if (! $includeInactive) {
            $query->visible();
        }

        return $query
            ->get()
            ->map(fn (HomeSection $section) => $this->payload($section))
            ->filter()
            ->values();
    }

    public function ensureDefaultSections(): void
    {
        $this->normalizeLegacyDefaultSections();

        $defaults = [
            ['type' => HomeSection::TYPE_HERO, 'title' => 'Hero principal', 'sort_order' => 10, 'settings' => ['banner_placement' => Banner::PLACEMENT_HERO]],
            ['type' => HomeSection::TYPE_STORE_BENEFITS, 'title' => 'Beneficios de la tienda', 'sort_order' => 20],
            ['type' => HomeSection::TYPE_WEEKLY_DEAL_TABS, 'title' => 'Oferta de la semana + tabs', 'sort_order' => 30, 'settings' => ['limit' => 8]],
            ['type' => HomeSection::TYPE_TOP_CATEGORIES, 'title' => 'Top categorias', 'sort_order' => 40, 'settings' => ['limit' => 6]],
            ['type' => HomeSection::TYPE_CATEGORY_SHOWCASE, 'title' => 'Category showcase', 'sort_order' => 50, 'settings' => ['limit' => 4, 'banner_placement' => Banner::PLACEMENT_CATEGORY]],
            ['type' => HomeSection::TYPE_BEST_SELLERS, 'title' => 'Productos mas vendidos', 'sort_order' => 60, 'settings' => ['source' => 'most_sold', 'limit' => 8]],
            ['type' => HomeSection::TYPE_PROMO_BANNERS, 'title' => 'Banners promocionales', 'sort_order' => 70, 'settings' => ['banner_placement' => Banner::PLACEMENT_PROMO, 'secondary_banner_placement' => Banner::PLACEMENT_MINI]],
            ['type' => HomeSection::TYPE_PRODUCT_CAROUSEL, 'title' => 'Carrusel de productos', 'sort_order' => 80, 'settings' => ['source' => 'newest', 'limit' => 8]],
            ['type' => HomeSection::TYPE_HOT_NEW_ARRIVALS, 'title' => 'Hot new arrivals', 'sort_order' => 90, 'settings' => ['source' => 'newest', 'limit' => 8]],
            ['type' => HomeSection::TYPE_WIDE_BANNER, 'title' => 'Banner ancho', 'sort_order' => 100, 'settings' => ['banner_placement' => Banner::PLACEMENT_WIDE]],
            ['type' => HomeSection::TYPE_DOUBLE_CAROUSEL, 'title' => 'Doble showcase', 'sort_order' => 110, 'settings' => ['source' => 'newest', 'secondary_source' => 'featured', 'limit' => 8]],
            ['type' => HomeSection::TYPE_FEATURED_CATEGORIES_GRID, 'title' => 'Grid de categorias', 'sort_order' => 120, 'settings' => ['limit' => 8]],
            ['type' => HomeSection::TYPE_RECOMMENDED_PRODUCTS, 'title' => 'Productos destacados', 'sort_order' => 130, 'settings' => ['source' => 'featured', 'limit' => 8]],
            ['type' => HomeSection::TYPE_OFFER_PRODUCTS, 'title' => 'Productos en oferta', 'sort_order' => 140, 'settings' => ['source' => 'biggest_discount', 'limit' => 8]],
            ['type' => HomeSection::TYPE_FEATURED_BRANDS, 'title' => 'Marcas destacadas', 'sort_order' => 150, 'settings' => ['layout' => 'grid', 'limit' => 8]],
            ['type' => HomeSection::TYPE_NEW_PRODUCTS, 'title' => 'Productos nuevos', 'sort_order' => 160, 'settings' => ['source' => 'newest', 'limit' => 8]],
            ['type' => HomeSection::TYPE_FEATURE_CARDS, 'title' => 'Grid de beneficios', 'sort_order' => 170],
            ['type' => HomeSection::TYPE_FEATURED_BLOG, 'title' => 'Blog destacado', 'sort_order' => 180, 'settings' => ['limit' => 3]],
        ];

        foreach ($defaults as $section) {
            HomeSection::query()->firstOrCreate([
                'type' => $section['type'],
            ], array_merge([
                'is_active' => true,
                'visible_on_mobile' => true,
                'visible_on_desktop' => true,
                'padding' => 'normal',
                'margin_top' => 'normal',
                'margin_bottom' => 'normal',
            ], $section));
        }
    }

    public function store(array $data, $user): HomeSection
    {
        $items = Arr::pull($data, 'items', []);
        $section = HomeSection::query()->create(array_merge($data, [
            'created_by' => $user?->id,
        ]));

        $this->syncItems($section, $items);

        return $section->load('items');
    }

    public function update(HomeSection $section, array $data): HomeSection
    {
        $items = Arr::pull($data, 'items', []);
        $section->update($data);
        $this->syncItems($section, $items);

        return $section->load('items');
    }

    public function syncItems(HomeSection $section, array $items): void
    {
        $section->items()->delete();

        $normalized = collect($items)
            ->filter(fn ($item) => filled($item['item_id'] ?? null) || filled($item['label'] ?? null))
            ->values();

        foreach ($normalized as $index => $item) {
            $section->items()->create([
                'item_type' => $item['item_type'] ?? null,
                'item_id' => $item['item_id'] ?? null,
                'label' => $item['label'] ?? null,
                'sort_order' => $item['sort_order'] ?? ($index + 1),
                'payload' => is_array($item['payload'] ?? null) ? $item['payload'] : null,
            ]);
        }
    }

    public function duplicate(HomeSection $section): HomeSection
    {
        $copy = $section->replicate();
        $copy->title = ($section->title ?: HomeSection::types()[$section->type] ?? 'Bloque').' (copia)';
        $copy->sort_order = (int) HomeSection::query()->max('sort_order') + 10;
        $copy->push();

        foreach ($section->items as $item) {
            $copy->items()->create($item->only([
                'item_type',
                'item_id',
                'label',
                'sort_order',
                'payload',
            ]));
        }

        return $copy->load('items');
    }

    public function move(HomeSection $section, string $direction): void
    {
        $target = HomeSection::query()
            ->when($direction === 'up', fn ($query) => $query->where('sort_order', '<', $section->sort_order)->orderByDesc('sort_order'))
            ->when($direction === 'down', fn ($query) => $query->where('sort_order', '>', $section->sort_order)->orderBy('sort_order'))
            ->first();

        if (! $target) {
            return;
        }

        [$section->sort_order, $target->sort_order] = [$target->sort_order, $section->sort_order];
        $section->save();
        $target->save();
    }

    public function reorder(array $orderedIds): void
    {
        foreach (array_values($orderedIds) as $index => $id) {
            HomeSection::query()->whereKey($id)->update(['sort_order' => ($index + 1) * 10]);
        }
    }

    public function formOptions(): array
    {
        return [
            'blocks' => $this->availableBlocks(),
            'sources' => [
                'manual' => 'Manual',
                'most_sold' => 'Mas vendidos',
                'newest' => 'Mas nuevos',
                'biggest_discount' => 'Mayor descuento',
                'best_rated' => 'Mejor valorados',
                'most_viewed' => 'Mas vistos',
                'featured' => 'Destacados',
                'random' => 'Aleatorios',
                'related' => 'Relacionados',
            ],
            'limits' => [4, 6, 8, 10, 12, 16],
            'layouts' => [
                'grid' => 'Grid',
                'carousel' => 'Carrusel',
                'slider' => 'Slider infinito',
            ],
            'banners' => Banner::query()->ordered()->get(['id', 'title', 'placement']),
            'placements' => Banner::placements(),
            'categories' => Category::query()->ordered()->get(['id', 'name']),
            'brands' => Brand::query()->ordered()->get(['id', 'name']),
            'products' => Product::query()->where('is_active', true)->ordered()->take(150)->get(['id', 'name', 'sku']),
            'posts' => BlogArticle::query()->ordered()->take(50)->get(['id', 'title']),
            'tags' => ProductTag::query()->ordered()->get(['id', 'name']),
        ];
    }

    public function payload(HomeSection $section): ?array
    {
        $settings = $section->settings ?? [];
        $payload = [
            'model' => $section,
            'type' => $section->type,
            'view' => $this->resolveView($section->type),
            'title' => $section->title,
            'subtitle' => $section->subtitle,
            'description' => $section->description,
            'style' => [
                'background_color' => $section->background_color,
                'text_color' => $section->text_color,
                'margin_top' => $section->margin_top ?: 'normal',
                'margin_bottom' => $section->margin_bottom ?: 'normal',
                'padding' => $section->padding ?: 'normal',
                'visible_on_mobile' => $section->visible_on_mobile,
                'visible_on_desktop' => $section->visible_on_desktop,
            ],
            'settings' => $settings,
            'items' => $section->items,
        ];

        return match ($section->type) {
            HomeSection::TYPE_HERO => $payload + [
                'slides' => $this->resolveBanners($settings['selected_banners'] ?? [], $settings['banner_placement'] ?? Banner::PLACEMENT_HERO),
            ],
            HomeSection::TYPE_WEEKLY_DEAL_TABS => $payload + [
                'offerProducts' => $this->resolveProducts($section, array_merge($settings, ['source' => 'biggest_discount', 'limit' => 4])),
                'featuredProducts' => $this->resolveProducts($section, array_merge($settings, ['source' => 'featured', 'limit' => 8])),
                'latestProducts' => $this->resolveProducts($section, array_merge($settings, ['source' => 'newest', 'limit' => 8])),
            ],
            HomeSection::TYPE_TOP_CATEGORIES => $payload + [
                'categories' => $this->resolveCategories($section),
            ],
            HomeSection::TYPE_CATEGORY_SHOWCASE => $payload + [
                'categories' => $this->resolveCategories($section),
                'products' => $this->resolveProducts($section, array_merge($settings, ['source' => $settings['source'] ?? 'featured', 'limit' => 4])),
                'banner' => $this->resolveBanners($settings['selected_banners'] ?? [], $settings['banner_placement'] ?? Banner::PLACEMENT_CATEGORY)->first(),
            ],
            HomeSection::TYPE_WIDE_BANNER => $payload + [
                'banner' => $this->resolveBanners($settings['selected_banners'] ?? [], $settings['banner_placement'] ?? Banner::PLACEMENT_WIDE)->first(),
            ],
            HomeSection::TYPE_PROMO_BANNERS => $payload + [
                'leftBanner' => $this->resolveBanners($settings['selected_banners'] ?? [], $settings['banner_placement'] ?? Banner::PLACEMENT_PROMO)->first(),
                'rightBanner' => $this->resolveBanners([], $settings['secondary_banner_placement'] ?? Banner::PLACEMENT_MINI)->first(),
            ],
            HomeSection::TYPE_FEATURED_CATEGORIES => $payload + [
                'categories' => $this->resolveCategories($section),
            ],
            HomeSection::TYPE_FEATURED_BRANDS => $payload + [
                'brands' => $this->resolveBrands($section),
            ],
            HomeSection::TYPE_NEW_PRODUCTS,
            HomeSection::TYPE_BEST_SELLERS,
            HomeSection::TYPE_OFFER_PRODUCTS,
            HomeSection::TYPE_RECOMMENDED_PRODUCTS,
            HomeSection::TYPE_PRODUCT_CAROUSEL => $payload + [
                'products' => $this->resolveProducts($section),
            ],
            HomeSection::TYPE_DOUBLE_CAROUSEL => $payload + [
                'primaryProducts' => $this->resolveProducts($section),
                'secondaryProducts' => $this->resolveProducts($section, array_merge($settings, ['source' => $settings['secondary_source'] ?? 'featured'])),
                'sidebarBanners' => $this->resolveBanners($settings['selected_banners'] ?? [], Banner::PLACEMENT_SIDEBAR),
            ],
            HomeSection::TYPE_HOT_NEW_ARRIVALS => $payload + [
                'latestProducts' => $this->resolveProducts($section, array_merge($settings, ['source' => 'newest', 'limit' => 8])),
                'offerProducts' => $this->resolveProducts($section, array_merge($settings, ['source' => 'biggest_discount', 'limit' => 8])),
                'featuredProducts' => $this->resolveProducts($section, array_merge($settings, ['source' => 'featured', 'limit' => 8])),
            ],
            HomeSection::TYPE_FEATURED_CATEGORIES_GRID => $payload + [
                'categories' => $this->resolveCategories($section),
            ],
            HomeSection::TYPE_FEATURE_CARDS => $payload,
            HomeSection::TYPE_RECOMMENDED_PRODUCTS => $payload + [
                'products' => $this->resolveProducts($section, array_merge($settings, ['source' => $settings['source'] ?? 'featured', 'limit' => 8])),
            ],
            HomeSection::TYPE_VIDEO_BANNER => $payload,
            HomeSection::TYPE_FEATURED_BLOG => $payload + [
                'posts' => $this->resolvePosts($section),
            ],
            HomeSection::TYPE_NEWSLETTER,
            HomeSection::TYPE_PROMO_TEXT,
            HomeSection::TYPE_STORE_BENEFITS,
            HomeSection::TYPE_TESTIMONIALS,
            HomeSection::TYPE_SPACER,
            HomeSection::TYPE_CUSTOM_HTML,
            HomeSection::TYPE_DIVIDER => $payload,
            default => null,
        };
    }

    protected function resolveProducts(HomeSection $section, ?array $overrideSettings = null): EloquentCollection
    {
        $settings = $overrideSettings ?? ($section->settings ?? []);
        $limit = (int) ($settings['limit'] ?? 8);
        $source = $settings['source'] ?? 'manual';
        $base = Product::query()
            ->with(['category', 'brand', 'images'])
            ->withCount('variants')
            ->where('is_active', true);

        if ($source === 'manual') {
            $ids = $this->selectedIds($section, 'product', $settings['selected_products'] ?? []);

            return $this->orderedProductsByIds($ids, $base);
        }

        return match ($source) {
            'most_sold' => $this->orderedProductsByIds($this->mostSoldProductIds($limit), $base),
            'newest' => $base->latest()->take($limit)->get(),
            'biggest_discount' => $base->whereNotNull('offer_price')->orderByRaw('(price - offer_price) desc')->take($limit)->get(),
            'best_rated' => $base->withAvg(['reviews as approved_reviews_avg' => fn ($query) => $query->where('status', 'approved')], 'rating')->orderByDesc('approved_reviews_avg')->take($limit)->get(),
            'most_viewed' => $base->latest('updated_at')->take($limit)->get(),
            'featured' => $base->where('is_featured', true)->latest()->take($limit)->get(),
            'random' => $base->inRandomOrder()->take($limit)->get(),
            'related' => $base->latest()->take($limit)->get(),
            default => $base->latest()->take($limit)->get(),
        };
    }

    protected function resolveCategories(HomeSection $section): EloquentCollection
    {
        $settings = $section->settings ?? [];
        $ids = $this->selectedIds($section, 'category', $settings['selected_categories'] ?? []);
        $limit = (int) ($settings['limit'] ?? 8);

        $query = Category::query()
            ->homeVisible()
            ->roots()
            ->withCount('products')
            ->with(['children' => fn ($builder) => $builder->menuVisible()]);

        if ($ids !== []) {
            return $query->whereIn('id', $ids)->get()->sortBy(fn ($category) => array_search($category->id, $ids, true))->values();
        }

        return $query->take($limit)->get();
    }

    protected function resolveBrands(HomeSection $section): EloquentCollection
    {
        $settings = $section->settings ?? [];
        $ids = $this->selectedIds($section, 'brand', $settings['selected_brands'] ?? []);
        $limit = (int) ($settings['limit'] ?? 8);

        $query = Brand::query()
            ->homeVisible()
            ->withCount(['products' => fn ($builder) => $builder->where('is_active', true)]);

        if ($ids !== []) {
            return $query->whereIn('id', $ids)->get()->sortBy(fn ($brand) => array_search($brand->id, $ids, true))->values();
        }

        return $query->take($limit)->get();
    }

    protected function resolvePosts(HomeSection $section): EloquentCollection
    {
        $settings = $section->settings ?? [];
        $ids = $this->selectedIds($section, 'post', $settings['selected_posts'] ?? []);
        $limit = (int) ($settings['limit'] ?? 3);

        $query = BlogArticle::query()
            ->with(['category', 'author'])
            ->published()
            ->ordered();

        if ($ids !== []) {
            return $query->whereIn('id', $ids)->get()->sortBy(fn ($post) => array_search($post->id, $ids, true))->values();
        }

        return $query->take($limit)->get();
    }

    protected function resolveBanners(array $selectedIds, string $placement): EloquentCollection
    {
        $query = Banner::query()->visible()->ordered();

        if ($selectedIds !== []) {
            return $query->whereIn('id', $selectedIds)->get()->sortBy(fn ($banner) => array_search($banner->id, $selectedIds, true))->values();
        }

        return $query->placement($placement)->get();
    }

    protected function selectedIds(HomeSection $section, string $itemType, array $settingsIds): array
    {
        $itemIds = $section->items
            ->where('item_type', $itemType)
            ->pluck('item_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->all();

        $ids = $itemIds !== [] ? $itemIds : $settingsIds;

        return collect($ids)
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    protected function orderedProductsByIds(array $ids, $baseQuery): EloquentCollection
    {
        if ($ids === []) {
            return new EloquentCollection();
        }

        return $baseQuery
            ->whereIn('id', $ids)
            ->get()
            ->sortBy(fn ($product) => array_search($product->id, $ids, true))
            ->values();
    }

    protected function mostSoldProductIds(int $limit): array
    {
        if (! DB::getSchemaBuilder()->hasTable('order_items')) {
            return [];
        }

        return DB::table('order_items')
            ->select('product_id', DB::raw('SUM(quantity) as sold_total'))
            ->whereNotNull('product_id')
            ->groupBy('product_id')
            ->orderByDesc('sold_total')
            ->limit($limit)
            ->pluck('product_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    protected function blockDescription(string $type): string
    {
        return match ($type) {
            HomeSection::TYPE_HERO => 'Usa banners existentes en ubicacion hero para el slider principal.',
            HomeSection::TYPE_WEEKLY_DEAL_TABS => 'Reutiliza la seccion original de oferta semanal y tabs de productos.',
            HomeSection::TYPE_TOP_CATEGORIES => 'Renderiza el bloque visual top categories ya existente en la home.',
            HomeSection::TYPE_CATEGORY_SHOWCASE => 'Reutiliza el showcase actual de categoria con banner lateral.',
            HomeSection::TYPE_PROMO_BANNERS => 'Combina banners promocionales y mini banners existentes.',
            HomeSection::TYPE_FEATURED_CATEGORIES => 'Muestra categorias activas manuales o destacadas para home.',
            HomeSection::TYPE_FEATURED_BRANDS => 'Expone marcas con grid o carrusel liviano.',
            HomeSection::TYPE_NEW_PRODUCTS,
            HomeSection::TYPE_BEST_SELLERS,
            HomeSection::TYPE_OFFER_PRODUCTS,
            HomeSection::TYPE_RECOMMENDED_PRODUCTS,
            HomeSection::TYPE_PRODUCT_CAROUSEL => 'Bloques de producto con origen manual o automatico.',
            HomeSection::TYPE_DOUBLE_CAROUSEL => 'Dos rieles o dos colecciones para composicion comercial.',
            HomeSection::TYPE_HOT_NEW_ARRIVALS => 'Usa el bloque actual Hot New Arrivals / tabs showcase.',
            HomeSection::TYPE_FEATURED_CATEGORIES_GRID => 'Muestra el grid de categorias destacado de la home actual.',
            HomeSection::TYPE_FEATURE_CARDS => 'Muestra el grid informativo/beneficios ya existente.',
            HomeSection::TYPE_FEATURED_BLOG => 'Entradas del blog publicadas seleccionadas o automaticas.',
            HomeSection::TYPE_STORE_BENEFITS => 'Barra comercial de beneficios de tienda.',
            HomeSection::TYPE_CUSTOM_HTML => 'Inserta HTML controlado para campañas o embeds ligeros.',
            default => 'Bloque reutilizable para ordenar la portada desde el panel.',
        };
    }

    protected function resolveView(string $type): string
    {
        return match ($type) {
            HomeSection::TYPE_HERO => 'store.partials.home.blocks.hero',
            HomeSection::TYPE_STORE_BENEFITS => 'store.partials.home.blocks.benefits-bar',
            HomeSection::TYPE_WEEKLY_DEAL_TABS => 'store.partials.home.blocks.weekly-deal-tabs',
            HomeSection::TYPE_TOP_CATEGORIES => 'store.partials.home.blocks.top-categories',
            HomeSection::TYPE_CATEGORY_SHOWCASE => 'store.partials.home.blocks.category-showcase',
            HomeSection::TYPE_FEATURED_CATEGORIES => 'store.partials.home.blocks.categories-grid',
            HomeSection::TYPE_BEST_SELLERS => 'store.partials.home.blocks.best-sellers',
            HomeSection::TYPE_PROMO_BANNERS => 'store.partials.home.blocks.promotional-banners',
            HomeSection::TYPE_PRODUCT_CAROUSEL => 'store.partials.home.blocks.category-carousel',
            HomeSection::TYPE_HOT_NEW_ARRIVALS => 'store.partials.home.blocks.hot-new-arrivals',
            HomeSection::TYPE_WIDE_BANNER => 'store.partials.home.blocks.wide-banner',
            HomeSection::TYPE_DOUBLE_CAROUSEL => 'store.partials.home.blocks.dual-product-showcase',
            HomeSection::TYPE_FEATURED_CATEGORIES_GRID => 'store.partials.home.blocks.categories-grid',
            HomeSection::TYPE_RECOMMENDED_PRODUCTS => 'store.partials.home.blocks.featured-products-grid',
            HomeSection::TYPE_OFFER_PRODUCTS => 'store.partials.home.blocks.offers-split',
            HomeSection::TYPE_FEATURED_BRANDS => 'store.partials.home.blocks.brands-grid',
            HomeSection::TYPE_NEW_PRODUCTS => 'store.partials.home.blocks.latest-products-grid',
            HomeSection::TYPE_FEATURE_CARDS => 'store.partials.home.blocks.feature-cards',
            HomeSection::TYPE_FEATURED_BLOG => 'store.partials.home.blocks.blog-grid',
            HomeSection::TYPE_VIDEO_BANNER => 'store.partials.home.blocks.video-banner',
            HomeSection::TYPE_NEWSLETTER => 'store.partials.home.blocks.newsletter',
            HomeSection::TYPE_PROMO_TEXT => 'store.partials.home.blocks.promo-text',
            HomeSection::TYPE_TESTIMONIALS => 'store.partials.home.blocks.testimonials',
            HomeSection::TYPE_SPACER => 'store.partials.home.blocks.spacer',
            HomeSection::TYPE_CUSTOM_HTML => 'store.partials.home.blocks.custom-html',
            HomeSection::TYPE_DIVIDER => 'store.partials.home.blocks.divider',
            default => 'store.partials.home.blocks.divider',
        };
    }

    protected function normalizeLegacyDefaultSections(): void
    {
        $transforms = [
            [
                'from' => HomeSection::TYPE_FEATURED_CATEGORIES,
                'to' => HomeSection::TYPE_TOP_CATEGORIES,
                'expected_title' => 'Categorias destacadas',
                'updates' => ['title' => 'Top categorias', 'sort_order' => 40, 'settings' => ['limit' => 6]],
            ],
            [
                'from' => HomeSection::TYPE_PROMO_BANNERS,
                'to' => HomeSection::TYPE_PROMO_BANNERS,
                'expected_title' => 'Banners promocionales',
                'updates' => ['sort_order' => 70, 'settings' => ['banner_placement' => Banner::PLACEMENT_PROMO, 'secondary_banner_placement' => Banner::PLACEMENT_MINI]],
            ],
            [
                'from' => HomeSection::TYPE_NEW_PRODUCTS,
                'to' => HomeSection::TYPE_NEW_PRODUCTS,
                'expected_title' => 'Productos nuevos',
                'updates' => ['sort_order' => 160, 'settings' => ['source' => 'newest', 'limit' => 8]],
            ],
            [
                'from' => HomeSection::TYPE_OFFER_PRODUCTS,
                'to' => HomeSection::TYPE_OFFER_PRODUCTS,
                'expected_title' => 'Productos en oferta',
                'updates' => ['sort_order' => 140, 'settings' => ['source' => 'biggest_discount', 'limit' => 8]],
            ],
            [
                'from' => HomeSection::TYPE_BEST_SELLERS,
                'to' => HomeSection::TYPE_BEST_SELLERS,
                'expected_title' => 'Productos mas vendidos',
                'updates' => ['sort_order' => 60, 'settings' => ['source' => 'most_sold', 'limit' => 8]],
            ],
            [
                'from' => HomeSection::TYPE_FEATURED_BRANDS,
                'to' => HomeSection::TYPE_FEATURED_BRANDS,
                'expected_title' => 'Marcas destacadas',
                'updates' => ['sort_order' => 150, 'settings' => ['layout' => 'grid', 'limit' => 8]],
            ],
            [
                'from' => HomeSection::TYPE_FEATURED_BLOG,
                'to' => HomeSection::TYPE_FEATURED_BLOG,
                'expected_title' => 'Blog destacado',
                'updates' => ['sort_order' => 180, 'settings' => ['limit' => 3]],
            ],
            [
                'from' => HomeSection::TYPE_WIDE_BANNER,
                'to' => HomeSection::TYPE_WIDE_BANNER,
                'expected_title' => 'Banner ancho',
                'updates' => ['sort_order' => 100, 'settings' => ['banner_placement' => Banner::PLACEMENT_WIDE]],
            ],
        ];

        foreach ($transforms as $transform) {
            $section = HomeSection::query()
                ->where('type', $transform['from'])
                ->whereNull('created_by')
                ->where('title', $transform['expected_title'])
                ->first();

            if (! $section) {
                continue;
            }

            if (
                $transform['from'] !== $transform['to']
                && HomeSection::query()->where('type', $transform['to'])->exists()
            ) {
                continue;
            }

            $section->update(array_merge(['type' => $transform['to']], $transform['updates']));
        }
    }
}
