<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartUpdateRequest;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cartService): View
    {
        return view('store.cart.index', [
            'cart' => $cartService->currentWithItems(),
        ]);
    }

    public function store(Request $request, Product $product, CartService $cartService): RedirectResponse
    {
        $quantity = max(1, (int) $request->integer('quantity', 1));

        try {
            $cartService->add($product, $quantity);
        } catch (ValidationException $exception) {
            return back()->with('error', collect($exception->errors())->flatten()->first());
        }

        return redirect()->route('cart.index')->with('status', 'Producto agregado al carrito.');
    }

    public function update(CartUpdateRequest $request, CartItem $item, CartService $cartService): RedirectResponse
    {
        try {
            $cartService->updateQuantity($item, $request->integer('quantity'));
        } catch (ValidationException $exception) {
            return back()->with('error', collect($exception->errors())->flatten()->first());
        }

        return redirect()->route('cart.index')->with('status', 'Carrito actualizado correctamente.');
    }

    public function destroy(CartItem $item, CartService $cartService): RedirectResponse
    {
        try {
            $cartService->remove($item);
        } catch (ValidationException $exception) {
            return back()->with('error', collect($exception->errors())->flatten()->first());
        }

        return redirect()->route('cart.index')->with('status', 'Producto eliminado del carrito.');
    }

    public function clear(CartService $cartService): RedirectResponse
    {
        $cartService->clear();

        return redirect()->route('cart.index')->with('status', 'Carrito vaciado correctamente.');
    }
}
