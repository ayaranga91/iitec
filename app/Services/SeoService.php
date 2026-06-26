<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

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
            description: $category->meta_description ?: ($category->description ?: 'Explora nuestra categoria '.$category->name.'.'),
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
            title: $brand->name.' | '.config('app.name'),
            description: 'Explora productos y contenido relacionado con la marca '.$brand->name.'.',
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

    public function forBlogPost(string $title, string $slug): array
    {
        return $this->make(
            title: $title.' | '.config('app.name'),
            description: 'Articulo optimizado para responder preguntas y fortalecer la autoridad tematica de IITEC.',
            type: 'article',
            breadcrumbs: [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Blog', 'url' => route('blog.index')],
                ['label' => $title, 'url' => route('blog.show', $slug)],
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
        string $robots = 'index,follow'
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
        ];
    }
}
