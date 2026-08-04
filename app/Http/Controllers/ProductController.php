<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductQuestionService;
use App\Services\ProductRelationService;
use App\Services\ProductReviewService;
use App\Services\SeoService;
use App\Services\ProductVariantService;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product, SeoService $seoService, ProductVariantService $variantService, ProductReviewService $reviewService, ProductQuestionService $questionService, ProductRelationService $relationService): View
    {
        $product->load([
            'category',
            'brand',
            'images',
            'tags',
            'attributeValues.attribute.group',
            'variants.optionValues.group',
        ]);

        $approvedReviews = $reviewService->approvedForProduct($product);
        $reviewMetrics = $reviewService->approvedMetrics($product);
        $answeredQuestions = $questionService->answeredForProduct($product);
        $relatedSections = $relationService->sectionsForProduct($product, 8);

        return view('store.products.show', [
            'product' => $product,
            'seo' => $seoService->forProduct($product),
            'variantSelector' => $variantService->selectorData($product),
            'approvedReviews' => $approvedReviews,
            'reviewMetrics' => $reviewMetrics,
            'reviewSchema' => $reviewService->reviewSchema($product, $approvedReviews, $reviewMetrics),
            'verifiedPurchaseOrder' => auth()->check() ? $reviewService->verifiedOrder($product, auth()->user()) : null,
            'answeredQuestions' => $answeredQuestions,
            'relatedSections' => $relatedSections,
            'sidebarRecommendations' => $this->sidebarRecommendations($product, $relatedSections),
            'categoryRelatedProducts' => $this->categoryRelatedProducts($product),
            'breadcrumbs' => [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Catalogo', 'url' => route('catalog.index')],
                ['label' => $product->category?->name ?? 'Categoria', 'url' => $product->category ? route('categories.show', $product->category) : route('catalog.index')],
                ['label' => $product->name, 'url' => route('products.show', $product)],
            ],
        ]);
    }

    private function sidebarRecommendations(Product $product, Collection $relatedSections, int $limit = 4): Collection
    {
        $recommendations = $relatedSections
            ->pluck('products')
            ->flatten(1)
            ->filter(fn (?Product $item) => $item && $item->is_active && $item->id !== $product->id)
            ->unique('id')
            ->values();

        if ($recommendations->count() >= $limit) {
            return $recommendations->take($limit)->values();
        }

        $excludedIds = $recommendations
            ->pluck('id')
            ->push($product->id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $sameCategory = Product::query()
            ->with(['brand', 'images', 'variants'])
            ->where('is_active', true)
            ->whereKeyNot($excludedIds)
            ->when($product->category_id, fn ($query) => $query->where('category_id', $product->category_id))
            ->ordered()
            ->take($limit)
            ->get();

        $recommendations = $recommendations
            ->concat($sameCategory)
            ->unique('id')
            ->values();

        if ($recommendations->count() >= $limit) {
            return $recommendations->take($limit)->values();
        }

        $excludedIds = $recommendations
            ->pluck('id')
            ->push($product->id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $fallback = Product::query()
            ->with(['brand', 'images', 'variants'])
            ->where('is_active', true)
            ->whereKeyNot($excludedIds)
            ->orderByDesc('is_featured')
            ->latest('updated_at')
            ->take($limit)
            ->get();

        return $recommendations
            ->concat($fallback)
            ->unique('id')
            ->take($limit)
            ->values();
    }

    private function categoryRelatedProducts(Product $product, int $limit = 8): Collection
    {
        return Product::query()
            ->with(['brand', 'images', 'variants'])
            ->where('is_active', true)
            ->whereKeyNot($product->id)
            ->when($product->category_id, fn ($query) => $query->where('category_id', $product->category_id))
            ->when($product->brand_id, fn ($query) => $query->orderByRaw('CASE WHEN brand_id = ? THEN 0 ELSE 1 END', [$product->brand_id]))
            ->ordered()
            ->take($limit)
            ->get();
    }
}
