<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Services\SeoService;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(SeoService $seoService): View
    {
        return view('store.brands.index', [
            'brands' => Brand::query()->where('is_active', true)->withCount('products')->orderBy('name')->get(),
            'seo' => $seoService->forBrandIndex(),
        ]);
    }

    public function show(Brand $brand, SeoService $seoService): View
    {
        $brand->load([
            'products' => fn ($query) => $query->with(['category', 'images'])->where('is_active', true)->latest(),
        ]);

        return view('store.brands.show', [
            'brand' => $brand,
            'seo' => $seoService->forBrand($brand),
        ]);
    }
}
