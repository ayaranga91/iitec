<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductCompareService;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CompareController extends Controller
{
    public function index(ProductCompareService $compareService, SeoService $seoService): View
    {
        $products = $compareService->products();

        return view('store.compare.index', [
            'products' => $products,
            'compareAttributes' => $compareService->visibleAttributes($products),
            'seo' => $seoService->forInformationalPage(
                'Comparador de productos',
                'Compara productos tecnologicos por precio, stock, marca, atributos tecnicos y variantes disponibles.'
            ),
            'breadcrumbs' => [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Comparar', 'url' => route('compare.index')],
            ],
        ]);
    }

    public function store(Product $product, ProductCompareService $compareService): RedirectResponse
    {
        try {
            $compareService->add($product);
        } catch (ValidationException $exception) {
            return back()->with('error', collect($exception->errors())->flatten()->first());
        }

        return back()->with('status', 'Producto agregado al comparador.');
    }

    public function destroy(Product $product, ProductCompareService $compareService): RedirectResponse
    {
        $compareService->remove($product);

        return back()->with('status', 'Producto eliminado del comparador.');
    }

    public function clear(ProductCompareService $compareService): RedirectResponse
    {
        $compareService->clear();

        return redirect()->route('compare.index')->with('status', 'Comparador limpiado correctamente.');
    }
}
