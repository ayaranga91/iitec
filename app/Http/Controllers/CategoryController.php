<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogFilterRequest;
use App\Models\Category;
use App\Services\CatalogFilterService;
use App\Services\SeoService;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category, CatalogFilterRequest $request, SeoService $seoService, CatalogFilterService $filterService): View
    {
        $filters = $request->validated();
        $categoryIds = $filterService->categoryScopeIds($category);

        $category->load([
            'children' => fn ($query) => $query->where('is_active', true)->ordered(),
        ]);

        $scopeQuery = $filterService->publicQuery()->whereIn('category_id', $categoryIds);
        $filterData = $filterService->collectFilterData(clone $scopeQuery);
        $products = $filterService->apply($scopeQuery, $filters)
            ->paginate(12)
            ->withQueryString();

        return view('store.categories.show', [
            'category' => $category,
            'products' => $products,
            'productCount' => $products->total(),
            'filters' => $filters,
            'filterData' => $filterData,
            'activeFilterChips' => $filterService->activeFilters($filters, $filterData),
            'clearUrl' => route('categories.show', $category),
            'seo' => $seoService->forCategory($category),
            'breadcrumbs' => [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Catalogo', 'url' => route('catalog.index')],
                ['label' => $category->name, 'url' => route('categories.show', $category)],
            ],
        ]);
    }
}
