<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\SeoService;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category, SeoService $seoService): View
    {
        $category->load([
            'products' => fn ($query) => $query->with(['brand', 'images'])->where('is_active', true)->latest(),
        ]);

        return view('store.categories.show', [
            'category' => $category,
            'seo' => $seoService->forCategory($category),
            'breadcrumbs' => [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Catalogo', 'url' => route('catalog.index')],
                ['label' => $category->name, 'url' => route('categories.show', $category)],
            ],
        ]);
    }
}
