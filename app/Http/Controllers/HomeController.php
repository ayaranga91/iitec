<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\SeoService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(SeoService $seoService): View
    {
        return view('store.home', [
            'categories' => Category::query()->where('is_active', true)->latest()->take(6)->get(),
            'products' => Product::query()
                ->with(['category', 'brand', 'images'])
                ->where('is_active', true)
                ->latest()
                ->take(8)
                ->get(),
            'seo' => $seoService->forHome(),
            'breadcrumbs' => [],
        ]);
    }
}
