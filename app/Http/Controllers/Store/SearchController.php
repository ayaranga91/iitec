<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request, SeoService $seoService): View
    {
        $term = trim((string) $request->string('q'));

        $products = Product::query()
            ->with(['category', 'brand', 'images'])
            ->where('is_active', true)
            ->when($term !== '', function ($query) use ($term) {
                $query->where(function ($builder) use ($term) {
                    $builder
                        ->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%")
                        ->orWhere('short_description', 'like', "%{$term}%")
                        ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('brand', fn ($brandQuery) => $brandQuery->where('name', 'like', "%{$term}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('store.search.index', [
            'products' => $products,
            'term' => $term,
            'seo' => $seoService->forSearch($term),
        ]);
    }
}
