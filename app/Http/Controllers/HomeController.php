<?php

namespace App\Http\Controllers;

use App\Models\BlogArticle;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\SeoService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(SeoService $seoService): View
    {
        return view('store.home', [
            'categories' => Category::query()
                ->where('is_active', true)
                ->withCount('products')
                ->ordered()
                ->take(8)
                ->get(),
            'featuredProducts' => Product::query()
                ->with(['category', 'brand', 'images'])
                ->where('is_active', true)
                ->where('is_featured', true)
                ->latest()
                ->take(8)
                ->get(),
            'latestProducts' => Product::query()
                ->with(['category', 'brand', 'images'])
                ->where('is_active', true)
                ->latest()
                ->take(8)
                ->get(),
            'offerProducts' => Product::query()
                ->with(['category', 'brand', 'images'])
                ->where('is_active', true)
                ->where(function ($query) {
                    $query->whereNotNull('offer_price')->orWhereNotNull('compare_price');
                })
                ->latest('updated_at')
                ->take(4)
                ->get(),
            'brands' => Brand::query()
                ->where('is_active', true)
                ->withCount('products')
                ->ordered()
                ->take(8)
                ->get(),
            'posts' => BlogArticle::query()
                ->with(['category', 'author'])
                ->published()
                ->ordered()
                ->take(3)
                ->get(),
            'seo' => $seoService->forHome(),
            'breadcrumbs' => [],
        ]);
    }
}
