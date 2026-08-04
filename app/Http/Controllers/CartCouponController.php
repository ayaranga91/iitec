<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplyCouponRequest;
use App\Services\CartService;
use App\Services\CouponService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class CartCouponController extends Controller
{
    public function store(ApplyCouponRequest $request, CartService $cartService, CouponService $couponService): RedirectResponse
    {
        try {
            $couponService->applyToCart($cartService->currentWithItems(), (string) $request->validated('code'));
        } catch (ValidationException $exception) {
            return back()->with('error', collect($exception->errors())->flatten()->first());
        }

        return redirect()->route('cart.index')->with('status', 'Cupon aplicado correctamente.');
    }

    public function destroy(CartService $cartService, CouponService $couponService): RedirectResponse
    {
        $couponService->removeFromCart($cartService->currentWithItems());

        return redirect()->route('cart.index')->with('status', 'Cupon removido correctamente.');
    }
}
