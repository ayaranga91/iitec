<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\SeoService;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product, SeoService $seoService): View
    {
        $product->load(['category', 'brand', 'images']);

        return view('store.products.show', [
            'product' => $product,
            'seo' => $seoService->forProduct($product),
            'breadcrumbs' => [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Catalogo', 'url' => route('catalog.index')],
                ['label' => $product->category?->name ?? 'Categoria', 'url' => $product->category ? route('categories.show', $product->category) : route('catalog.index')],
                ['label' => $product->name, 'url' => route('products.show', $product)],
            ],
        ]);
    }
}
