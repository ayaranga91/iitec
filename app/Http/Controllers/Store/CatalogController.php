<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\CatalogFilterRequest;
use App\Models\Category;
use App\Services\CatalogFilterService;
use App\Services\SeoService;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(CatalogFilterRequest $request, SeoService $seoService, CatalogFilterService $filterService): View
    {
        $filters = $request->validated();
        $scopeQuery = $filterService->publicQuery();
        $filterData = $filterService->collectFilterData(clone $scopeQuery);
        $products = $filterService->apply($scopeQuery, $filters)
            ->paginate(12)
            ->withQueryString();

        return view('store.catalog.index', [
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'products' => $products,
            'filters' => $filters,
            'filterData' => $filterData,
            'activeFilterChips' => $filterService->activeFilters($filters, $filterData),
            'clearUrl' => route('catalog.index'),
            'seo' => $seoService->forCatalog(),
        ]);
    }
}
