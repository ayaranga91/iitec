<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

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
            ],
        ];
    }
}
