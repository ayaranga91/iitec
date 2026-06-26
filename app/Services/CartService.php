<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CartService
{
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
        return $this->current()->load('items.product.images');
    }

    public function add(Product $product, int $quantity = 1): Cart
    {
        $this->ensureProductCanBePurchased($product, $quantity);

        $cart = $this->current();
        $item = $cart->items()->firstOrNew([
            'product_id' => $product->id,
        ]);

        $newQuantity = ($item->exists ? $item->quantity : 0) + $quantity;
        $this->ensureAvailableStock($product, $newQuantity);

        $item->quantity = $newQuantity;
        $item->unit_price = $product->current_price;
        $item->save();

        return $cart->fresh('items.product.images');
    }

    public function updateQuantity(CartItem $item, int $quantity): Cart
    {
        $this->ensureCartOwnership($item);

        if ($quantity <= 0) {
            $item->delete();

            return $this->currentWithItems();
        }

        $product = $item->product()->firstOrFail();
        $this->ensureProductCanBePurchased($product, $quantity);
        $this->ensureAvailableStock($product, $quantity);

        $item->update([
            'quantity' => $quantity,
            'unit_price' => $product->current_price,
        ]);

        return $this->currentWithItems();
    }

    public function remove(CartItem $item): Cart
    {
        $this->ensureCartOwnership($item);
        $item->delete();

        return $this->currentWithItems();
    }

    public function clear(): Cart
    {
        $cart = $this->current();
        $cart->items()->delete();

        return $cart->fresh('items.product.images');
    }

    public function assertStock(Cart $cart): void
    {
        $cart->loadMissing('items.product');

        foreach ($cart->items as $item) {
            $product = $item->product;

            if (! $product) {
                throw ValidationException::withMessages([
                    'cart' => 'Uno de los productos del carrito ya no esta disponible.',
                ]);
            }

            $this->ensureProductCanBePurchased($product, $item->quantity);
            $this->ensureAvailableStock($product, $item->quantity);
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

    private function ensureProductCanBePurchased(Product $product, int $quantity): void
    {
        if (! $product->is_active) {
            throw ValidationException::withMessages([
                'cart' => "El producto {$product->name} no esta disponible para compra.",
            ]);
        }

        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'La cantidad debe ser mayor a cero.',
            ]);
        }
    }

    private function ensureAvailableStock(Product $product, int $quantity): void
    {
        if ($product->stock < $quantity) {
            throw ValidationException::withMessages([
                'cart' => "Stock insuficiente para {$product->name}. Disponible: {$product->stock}.",
            ]);
        }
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
