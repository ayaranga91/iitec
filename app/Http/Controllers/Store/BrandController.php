<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(Request $request, SeoService $seoService): View
    {
        return view('store.brands.index', [
            'brands' => Brand::query()
                ->where('is_active', true)
                ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
                ->when($request->filled('q'), function ($query) use ($request) {
                    $term = trim((string) $request->string('q'));

                    $query->where(function ($builder) use ($term) {
                        $builder
                            ->where('name', 'like', "%{$term}%")
                            ->orWhere('country', 'like', "%{$term}%")
                            ->orWhere('slug', 'like', "%{$term}%");
                    });
                })
                ->ordered()
                ->paginate(12)
                ->withQueryString(),
            'seo' => $seoService->forBrandIndex(),
            'filters' => $request->only('q'),
        ]);
    }

    public function show(Brand $brand, Request $request, SeoService $seoService): View
    {
        $products = $brand->products()
            ->with(['category', 'brand', 'images'])
            ->where('is_active', true)
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));

                $query->where(function ($builder) use ($term) {
                    $builder
                        ->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->filled('stock'), function ($query) use ($request) {
                if ($request->string('stock') === 'in') {
                    $query->where('stock', '>', 0);
                }
            })
            ->when($request->filled('sort'), function ($query) use ($request) {
                match ((string) $request->string('sort')) {
                    'price_asc' => $query->orderBy('price'),
                    'price_desc' => $query->orderByDesc('price'),
                    'name' => $query->orderBy('name'),
                    default => $query->latest(),
                };
            }, fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        return view('store.brands.show', [
            'brand' => $brand,
            'products' => $products,
            'categories' => $brand->products()
                ->where('is_active', true)
                ->with('category:id,name,slug')
                ->get()
                ->pluck('category')
                ->filter()
                ->unique('id')
                ->sortBy('name')
                ->values(),
            'seo' => $seoService->forBrand($brand),
            'filters' => $request->only(['q', 'category', 'stock', 'sort']),
        ]);
    }
}
