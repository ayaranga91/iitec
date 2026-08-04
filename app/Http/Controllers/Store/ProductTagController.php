<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\CatalogFilterRequest;
use App\Models\ProductTag;
use App\Services\CatalogFilterService;
use App\Services\SeoService;
use Illuminate\View\View;

class ProductTagController extends Controller
{
    public function show(ProductTag $productTag, CatalogFilterRequest $request, SeoService $seoService, CatalogFilterService $filterService): View
    {
        abort_unless($productTag->is_active, 404);

        $filters = $request->validated();
        $scopeQuery = $filterService->publicQuery()
            ->whereHas('tags', fn ($query) => $query->where('product_tags.id', $productTag->id));
        $filterData = $filterService->collectFilterData(clone $scopeQuery);
        $products = $filterService->apply($scopeQuery, $filters)
            ->paginate(12)
            ->withQueryString();

        return view('store.tags.show', [
            'tag' => $productTag,
            'products' => $products,
            'productCount' => $products->total(),
            'filters' => $filters,
            'filterData' => $filterData,
            'activeFilterChips' => $filterService->activeFilters($filters, $filterData),
            'clearUrl' => route('tags.show', $productTag),
            'seo' => $seoService->forProductTag($productTag),
            'breadcrumbs' => [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Catalogo', 'url' => route('catalog.index')],
                ['label' => $productTag->name, 'url' => route('tags.show', $productTag)],
            ],
        ]);
    }
}
