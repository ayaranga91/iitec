<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\SeoService;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(SeoService $seoService): View
    {
        return view('store.catalog.index', [
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'products' => Product::query()->with(['category', 'brand', 'images'])->where('is_active', true)->latest()->paginate(12),
            'seo' => $seoService->forCatalog(),
        ]);
    }
}
