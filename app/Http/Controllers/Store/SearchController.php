<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\CatalogFilterRequest;
use App\Services\CatalogFilterService;
use App\Services\SeoService;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(CatalogFilterRequest $request, SeoService $seoService, CatalogFilterService $filterService): View
    {
        $filters = $request->validated();
        $term = trim((string) ($filters['q'] ?? ''));

        $scopeQuery = $filterService->publicQuery()
            ->when($term !== '', function ($query) use ($term) {
                $query->where(function ($builder) use ($term) {
                    $builder
                        ->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%")
                        ->orWhere('short_description', 'like', "%{$term}%")
                        ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('brand', fn ($brandQuery) => $brandQuery->where('name', 'like', "%{$term}%"));
                });
            });

        $filterData = $filterService->collectFilterData(clone $scopeQuery);
        $products = $filterService->apply($scopeQuery, $filters)
            ->paginate(12)
            ->withQueryString();

        return view('store.search.index', [
            'products' => $products,
            'term' => $term,
            'filters' => $filters,
            'filterData' => $filterData,
            'activeFilterChips' => $filterService->activeFilters($filters, $filterData),
            'clearUrl' => route('search.index', ['q' => $term]),
            'seo' => $seoService->forSearch($term),
        ]);
    }
}
