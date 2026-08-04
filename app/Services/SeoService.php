<?php

namespace App\Services;

use App\Models\BlogArticle;
use App\Models\BlogCategory;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductTag;
use App\Models\SeoPage;

class SeoService
{
    public function __construct(
        private readonly GeneralSettingsService $generalSettings,
    ) {
    }

    public function forHome(): array
    {
        return $this->make(
            title: config('app.name').' | Tienda online profesional',
            description: 'Catalogo online con productos, categorias, marcas, contenidos informativos y base optimizada para SEO e IA.'
        );
    }

    public function forCategory(Category $category): array
    {
        return $this->make(
            title: $category->meta_title ?: $category->name.' | '.config('app.name'),
            description: $category->meta_description ?: ($category->short_description ?: ($category->description ?: 'Explora nuestra categoria '.$category->name.'.')),
            canonical: $category->canonical_url ?: route('categories.show', $category),
            image: $category->og_image ? asset('storage/'.$category->og_image) : ($category->banner ? asset('storage/'.$category->banner) : null),
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Catalogo', 'url' => route('catalog.index')],
                ['label' => $category->name, 'url' => route('categories.show', $category)],
            ]
        );
    }

    public function forProduct(Product $product): array
    {
        return $this->make(
            title: $product->meta_title ?: $product->name.' | '.config('app.name'),
            description: $product->meta_description ?: ($product->short_description ?: 'Compra '.$product->name.' en nuestra tienda online.'),
            type: 'product',
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Catalogo', 'url' => route('catalog.index')],
                ['label' => $product->category?->name ?? 'Categoria', 'url' => $product->category ? route('categories.show', $product->category) : route('catalog.index')],
                ['label' => $product->name, 'url' => route('products.show', $product)],
            ]
        );
    }

    public function forProductTag(ProductTag $tag): array
    {
        return $this->make(
            title: $tag->meta_title ?: $tag->name.' | '.config('app.name'),
            description: $tag->meta_description ?: ($tag->description ?: 'Explora productos asociados a la etiqueta '.$tag->name.'.'),
            canonical: $tag->canonical_url ?: route('tags.show', $tag),
            image: $tag->og_image ? asset('storage/'.$tag->og_image) : null,
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Catalogo', 'url' => route('catalog.index')],
                ['label' => $tag->name, 'url' => route('tags.show', $tag)],
            ]
        );
    }

    public function forCatalog(): array
    {
        return $this->make(
            title: 'Catalogo de productos | '.config('app.name'),
            description: 'Explora el catalogo completo de IITEC con estructura limpia, filtros preparados y contenido semantico.',
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Catalogo', 'url' => route('catalog.index')],
            ]
        );
    }

    public function forBrandIndex(): array
    {
        return $this->make(
            title: 'Marcas | '.config('app.name'),
            description: 'Descubre las marcas disponibles y sus paginas de aterrizaje tematicas.',
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Marcas', 'url' => route('brands.index')],
            ]
        );
    }

    public function forBrand(Brand $brand): array
    {
        return $this->make(
            title: $brand->meta_title ?: $brand->name.' | '.config('app.name'),
            description: $brand->meta_description ?: ($brand->short_description ?: ($brand->description ?: 'Explora productos y contenido relacionado con la marca '.$brand->name.'.')),
            canonical: $brand->canonical_url ?: route('brands.show', $brand),
            image: $brand->og_image ? asset('storage/'.$brand->og_image) : ($brand->banner ? asset('storage/'.$brand->banner) : ($brand->logo ? asset('storage/'.$brand->logo) : null)),
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Marcas', 'url' => route('brands.index')],
                ['label' => $brand->name, 'url' => route('brands.show', $brand)],
            ]
        );
    }

    public function forOffers(): array
    {
        return $this->make(
            title: 'Ofertas | '.config('app.name'),
            description: 'Reune promociones y oportunidades comerciales en una landing preparada para conversion y SEO.',
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Ofertas', 'url' => route('offers.index')],
            ]
        );
    }

    public function forSearch(string $term): array
    {
        return $this->make(
            title: $term !== '' ? 'Busqueda: '.$term.' | '.config('app.name') : 'Buscador | '.config('app.name'),
            description: 'Pagina de busqueda interna preparada para intencion de compra y navegacion rapida.',
            robots: $term !== '' ? 'noindex,follow' : 'index,follow',
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Buscar', 'url' => route('search.index')],
            ]
        );
    }

    public function forBlogIndex(): array
    {
        return $this->make(
            title: 'Blog | '.config('app.name'),
            description: 'Contenido editorial orientado a dudas reales, comparativas, FAQs e intencion de busqueda.',
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Blog', 'url' => route('blog.index')],
            ]
        );
    }

    public function forBlogCategory(BlogCategory $category): array
    {
        return $this->make(
            title: $category->meta_title ?: $category->name.' | '.config('app.name'),
            description: $category->meta_description ?: ($category->description ?: 'Categoria editorial del blog de IITEC.'),
            canonical: $category->canonical_url ?: route('blog.category', $category),
            image: $category->og_image ? asset('storage/'.$category->og_image) : null,
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Blog', 'url' => route('blog.index')],
                ['label' => $category->name, 'url' => route('blog.category', $category)],
            ]
        );
    }

    public function forBlogArticle(BlogArticle $article): array
    {
        $canonical = $article->canonical_url ?: route('blog.show', $article->slug);

        return $this->make(
            title: $article->meta_title ?: $article->title.' | '.config('app.name'),
            description: $article->meta_description ?: ($article->excerpt ?: 'Articulo optimizado para responder preguntas y fortalecer la autoridad tematica de IITEC.'),
            type: 'article',
            canonical: $canonical,
            image: $article->og_image ? asset('storage/'.$article->og_image) : ($article->main_image ? asset('storage/'.$article->main_image) : null),
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Blog', 'url' => route('blog.index')],
                ...($article->category ? [['label' => $article->category->name, 'url' => route('blog.category', $article->category)]] : []),
                ['label' => $article->title, 'url' => $canonical],
            ],
            schema: [
                '@context' => 'https://schema.org',
                '@type' => $article->schema_type,
                'headline' => $article->title,
                'description' => $article->excerpt ?: $article->meta_description,
                'datePublished' => optional($article->published_at)->toIso8601String(),
                'dateModified' => optional($article->updated_at)->toIso8601String(),
                'image' => $article->main_image ? [asset('storage/'.$article->main_image)] : [],
                'author' => [
                    '@type' => 'Person',
                    'name' => $article->author?->name ?: config('app.name'),
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => $this->generalSettings->publicData()['trade_name'] ?? config('app.name'),
                ],
                'mainEntityOfPage' => $canonical,
            ],
            robots: $article->status === BlogArticle::STATUS_PUBLISHED ? 'index,follow' : 'noindex,nofollow',
        );
    }

    public function forSeoPage(SeoPage $page, string $fallbackTitle, string $fallbackDescription, array $faqs = []): array
    {
        return $this->make(
            title: $page->meta_title ?: $fallbackTitle.' | '.config('app.name'),
            description: $page->meta_description ?: $fallbackDescription,
            canonical: $page->canonical_url ?: url()->current(),
            image: $page->og_image ? asset('storage/'.$page->og_image) : null,
            faqs: $faqs,
            robots: $page->is_active ? 'index,follow' : 'noindex,nofollow',
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => $fallbackTitle, 'url' => url()->current()],
            ]
        );
    }

    public function forInformationalPage(string $title, string $description, array $faqs = []): array
    {
        return $this->make(
            title: $title.' | '.config('app.name'),
            description: $description,
            faqs: $faqs,
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => $title, 'url' => url()->current()],
            ]
        );
    }

    public function forPrivateArea(string $title): array
    {
        return $this->make(
            title: $title.' | '.config('app.name'),
            description: 'Area privada de cliente para autogestion de informacion y pedidos.',
            robots: 'noindex,nofollow'
        );
    }

    public function make(
        string $title,
        string $description,
        string $type = 'website',
        ?string $canonical = null,
        ?string $image = null,
        array $breadcrumbs = [],
        array $faqs = [],
        string $robots = 'index,follow',
        ?array $schema = null,
    ): array {
        $company = $this->generalSettings->publicData();
        $organization = $this->generalSettings->organizationSchema();

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical ?: url()->current(),
            'type' => $type,
            'image' => $image ?: ($company['logo_main_url'] ?: url('/')),
            'robots' => $robots,
            'breadcrumbs' => $breadcrumbs,
            'faqs' => $faqs,
            'organization' => $organization,
            'schema' => $schema,
        ];
    }
}
