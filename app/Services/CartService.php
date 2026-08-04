<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function __construct(
        private readonly CouponService $couponService,
    ) {
    }

    public function current(): Cart
    {
        $sessionId = $this->resolveSessionKey();

        return Cart::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'session_id' => Auth::check() ? null : $sessionId,
            ],
            [
                'currency' => 'PEN',
            ]
        );
    }

    public function currentWithItems(): Cart
    {
        return $this->couponService->refreshCart(
            $this->current()->load('items.product.images', 'items.productVariant.optionValues.group', 'coupon')
        );
    }

    public function add(Product $product, int $quantity = 1, ?int $variantId = null): Cart
    {
        $variant = $this->resolveVariant($product, $variantId);
        $this->ensureProductCanBePurchased($product, $quantity, $variant);

        $cart = $this->current();
        $item = $cart->items()->firstOrNew([
            'product_id' => $product->id,
            'product_variant_id' => $variant?->id,
        ]);

        $newQuantity = ($item->exists ? $item->quantity : 0) + $quantity;
        $this->ensureAvailableStock($product, $newQuantity, $variant);

        $item->quantity = $newQuantity;
        $item->product_name = $product->name;
        $item->variant_name = $variant?->option_summary;
        $item->variant_sku = $variant?->sku;
        $item->image = $variant?->image ?: $product->main_image;
        $item->unit_price = $variant?->current_price ?? $product->current_price;
        $item->save();

        return $this->couponService->refreshCart(
            $cart->fresh('items.product.images', 'items.productVariant.optionValues.group', 'coupon')
        );
    }

    public function updateQuantity(CartItem $item, int $quantity): Cart
    {
        $this->ensureCartOwnership($item);

        if ($quantity <= 0) {
            $item->delete();

            return $this->couponService->refreshCart($this->currentWithItems());
        }

        $product = $item->product()->firstOrFail();
        $variant = $item->productVariant;
        $this->ensureProductCanBePurchased($product, $quantity, $variant);
        $this->ensureAvailableStock($product, $quantity, $variant);

        $item->update([
            'quantity' => $quantity,
            'product_name' => $product->name,
            'variant_name' => $variant?->option_summary,
            'variant_sku' => $variant?->sku,
            'image' => $variant?->image ?: $product->main_image,
            'unit_price' => $variant?->current_price ?? $product->current_price,
        ]);

        return $this->couponService->refreshCart($this->currentWithItems());
    }

    public function remove(CartItem $item): Cart
    {
        $this->ensureCartOwnership($item);
        $item->delete();

        return $this->couponService->refreshCart($this->currentWithItems());
    }

    public function clear(): Cart
    {
        $cart = $this->current();
        $cart->items()->delete();
        $cart->update([
            'coupon_id' => null,
            'coupon_code' => null,
            'discount_total' => 0,
        ]);

        return $cart->fresh('items.product.images', 'coupon');
    }

    public function syncSessionToUser(User $user): void
    {
        $guestKey = Session::get('guest_cart_key');

        if (! $guestKey) {
            return;
        }

        $guestCart = Cart::query()
            ->whereNull('user_id')
            ->where('session_id', $guestKey)
            ->with(['items.product', 'items.productVariant'])
            ->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(
            [
                'user_id' => $user->id,
                'session_id' => null,
            ],
            [
                'currency' => $guestCart->currency ?: 'PEN',
            ]
        );

        foreach ($guestCart->items as $guestItem) {
            $product = $guestItem->product;
            $variant = $guestItem->productVariant;

            if (! $product) {
                continue;
            }

            $mergedItem = $userCart->items()->firstOrNew([
                'product_id' => $guestItem->product_id,
                'product_variant_id' => $guestItem->product_variant_id,
            ]);

            $newQuantity = ($mergedItem->exists ? $mergedItem->quantity : 0) + $guestItem->quantity;

            try {
                $this->ensureProductCanBePurchased($product, $newQuantity, $variant);
                $this->ensureAvailableStock($product, $newQuantity, $variant);
            } catch (ValidationException) {
                continue;
            }

            $mergedItem->fill([
                'quantity' => $newQuantity,
                'product_name' => $guestItem->product_name ?: $product->name,
                'variant_name' => $guestItem->variant_name ?: $variant?->option_summary,
                'variant_sku' => $guestItem->variant_sku ?: $variant?->sku,
                'image' => $guestItem->image ?: ($variant?->image ?: $product->main_image),
                'unit_price' => $guestItem->unit_price ?: ($variant?->current_price ?? $product->current_price),
            ])->save();
        }

        if (! $userCart->coupon_id && $guestCart->coupon_id) {
            $userCart->update([
                'coupon_id' => $guestCart->coupon_id,
                'coupon_code' => $guestCart->coupon_code,
                'discount_total' => $guestCart->discount_total,
            ]);
        }

        $guestCart->items()->delete();
        $guestCart->delete();

        $this->couponService->refreshCart($userCart->fresh('items.product.images', 'items.productVariant.optionValues.group', 'coupon'));
    }

    public function assertStock(Cart $cart): void
    {
        $cart->loadMissing('items.product', 'items.productVariant.optionValues.group');

        foreach ($cart->items as $item) {
            $product = $item->product;

            if (! $product) {
                throw ValidationException::withMessages([
                    'cart' => 'Uno de los productos del carrito ya no esta disponible.',
                ]);
            }

            $variant = $item->productVariant;
            $this->ensureProductCanBePurchased($product, $item->quantity, $variant);
            $this->ensureAvailableStock($product, $item->quantity, $variant);
        }
    }

    private function ensureCartOwnership(CartItem $item): void
    {
        if ($item->cart_id !== $this->current()->id) {
            throw ValidationException::withMessages([
                'cart' => 'No se pudo validar el item del carrito.',
            ]);
        }
    }

    private function ensureProductCanBePurchased(Product $product, int $quantity, ?ProductVariant $variant = null): void
    {
        if (! $product->is_active) {
            throw ValidationException::withMessages([
                'cart' => "El producto {$product->name} no esta disponible para compra.",
            ]);
        }

        if ($variant && (! $variant->status || $variant->product_id !== $product->id)) {
            throw ValidationException::withMessages([
                'cart' => "La variante seleccionada para {$product->name} no esta disponible.",
            ]);
        }

        if ($product->has_variants && ! $variant) {
            throw ValidationException::withMessages([
                'cart' => "Debes seleccionar una variante valida para {$product->name}.",
            ]);
        }

        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'La cantidad debe ser mayor a cero.',
            ]);
        }
    }

    private function ensureAvailableStock(Product $product, int $quantity, ?ProductVariant $variant = null): void
    {
        $availableStock = $variant?->stock ?? $product->stock;
        $label = $variant ? "{$product->name} ({$variant->option_summary})" : $product->name;

        if ($availableStock < $quantity) {
            throw ValidationException::withMessages([
                'cart' => "Stock insuficiente para {$label}. Disponible: {$availableStock}.",
            ]);
        }
    }

    private function resolveVariant(Product $product, ?int $variantId): ?ProductVariant
    {
        if (! $variantId) {
            return null;
        }

        return $product->variants()
            ->with('optionValues.group')
            ->whereKey($variantId)
            ->first();
    }

    private function resolveSessionKey(): string
    {
        if (Auth::check()) {
            return Session::getId();
        }

        $key = Session::get('guest_cart_key');

        if (! $key) {
            $key = (string) Str::uuid();
            Session::put('guest_cart_key', $key);
        }

        return $key;
    }
}
