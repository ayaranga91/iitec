<?php

namespace App\Services;

use App\Models\BlogArticle;
use App\Models\BlogCategory;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SeoPage;

class SitemapService
{
    public function build(): array
    {
        $staticUrls = collect([
            route('home'),
            route('catalog.index'),
            route('brands.index'),
            route('offers.index'),
            route('blog.index'),
            route('pages.about'),
            route('pages.contact'),
            route('pages.policy', 'privacidad'),
            route('pages.policy', 'envios'),
            route('pages.policy', 'garantia'),
            route('pages.policy', 'devoluciones'),
            route('pages.policy', 'terminos'),
        ])->map(fn (string $url) => [
            'loc' => $url,
            'lastmod' => now()->toDateString(),
        ]);

        return [
            'urls' => [
                ...$staticUrls->all(),
                ...Category::query()
                    ->where('is_active', true)
                    ->get()
                    ->map(fn (Category $category) => [
                        'loc' => route('categories.show', $category),
                        'lastmod' => optional($category->updated_at)->toDateString(),
                    ])
                    ->all(),
                ...Product::query()
                    ->where('is_active', true)
                    ->get()
                    ->map(fn (Product $product) => [
                        'loc' => route('products.show', $product),
                        'lastmod' => optional($product->updated_at)->toDateString(),
                    ])
                    ->all(),
                ...Brand::query()
                    ->where('is_active', true)
                    ->get()
                    ->map(fn (Brand $brand) => [
                        'loc' => route('brands.show', $brand),
                        'lastmod' => optional($brand->updated_at)->toDateString(),
                    ])
                    ->all(),
                ...BlogCategory::query()
                    ->where('is_active', true)
                    ->get()
                    ->map(fn (BlogCategory $category) => [
                        'loc' => route('blog.category', $category),
                        'lastmod' => optional($category->updated_at)->toDateString(),
                    ])
                    ->all(),
                ...BlogArticle::query()
                    ->published()
                    ->get()
                    ->map(fn (BlogArticle $article) => [
                        'loc' => route('blog.show', $article->slug),
                        'lastmod' => optional($article->updated_at)->toDateString(),
                    ])
                    ->all(),
                ...SeoPage::query()
                    ->where('is_active', true)
                    ->get()
                    ->map(function (SeoPage $page) {
                        $loc = match ($page->slug) {
                            'nosotros' => route('pages.about'),
                            'contacto' => route('pages.contact'),
                            'politica-de-privacidad' => route('pages.policy', 'privacidad'),
                            'terminos-y-condiciones' => route('pages.policy', 'terminos'),
                            'envios' => route('pages.policy', 'envios'),
                            'garantia' => route('pages.policy', 'garantia'),
                            'devoluciones' => route('pages.policy', 'devoluciones'),
                            default => null,
                        };

                        return $loc ? [
                            'loc' => $loc,
                            'lastmod' => optional($page->updated_at)->toDateString(),
                        ] : null;
                    })
                    ->filter()
                    ->all(),
            ],
        ];
    }
}
