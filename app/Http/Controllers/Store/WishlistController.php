<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\SeoService;
use App\Services\WishlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(WishlistService $wishlistService, SeoService $seoService): View
    {
        return view('store.wishlist.index', [
            'products' => $wishlistService->products(),
            'seo' => $seoService->forInformationalPage(
                'Favoritos',
                'Guarda productos favoritos y recuperalos cuando quieras para seguir comparando o comprando.'
            ),
            'breadcrumbs' => [
                ['label' => 'Inicio', 'url' => route('home')],
                ['label' => 'Favoritos', 'url' => route('wishlist.index')],
            ],
        ]);
    }

    public function store(Product $product, WishlistService $wishlistService): RedirectResponse
    {
        $wishlistService->add($product);

        return back()->with('status', 'Producto agregado a favoritos.');
    }

    public function destroy(Product $product, WishlistService $wishlistService): RedirectResponse
    {
        $wishlistService->remove($product);

        return back()->with('status', 'Producto eliminado de favoritos.');
    }
}
