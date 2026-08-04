<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CouponService
{
    public function applyToCart(Cart $cart, string $code): Cart
    {
        $cart->loadMissing('items', 'coupon');

        $coupon = Coupon::query()
            ->whereRaw('LOWER(code) = ?', [mb_strtolower(trim($code))])
            ->first();

        if (! $coupon) {
            throw ValidationException::withMessages([
                'coupon' => 'El cupon ingresado no existe.',
            ]);
        }

        $discount = $this->validateAndCalculate($coupon, $cart);

        $cart->update([
            'coupon_id' => $coupon->id,
            'coupon_code' => $coupon->code,
            'discount_total' => $discount,
        ]);

        return $cart->fresh(['items.product.images', 'items.productVariant.optionValues.group', 'coupon']);
    }

    public function removeFromCart(Cart $cart): Cart
    {
        $cart->update([
            'coupon_id' => null,
            'coupon_code' => null,
            'discount_total' => 0,
        ]);

        return $cart->fresh(['items.product.images', 'items.productVariant.optionValues.group', 'coupon']);
    }

    public function refreshCart(Cart $cart): Cart
    {
        $cart->loadMissing('items', 'coupon');

        if (! $cart->coupon_id && ! $cart->coupon_code) {
            if ((float) $cart->discount_total !== 0.0) {
                $cart->update(['discount_total' => 0]);
            }

            return $cart->fresh(['items.product.images', 'items.productVariant.optionValues.group', 'coupon']);
        }

        $coupon = $cart->coupon ?: Coupon::query()->where('code', $cart->coupon_code)->first();

        if (! $coupon) {
            return $this->removeFromCart($cart);
        }

        try {
            $discount = $this->validateAndCalculate($coupon, $cart);
        } catch (ValidationException) {
            return $this->removeFromCart($cart);
        }

        $cart->update([
            'coupon_id' => $coupon->id,
            'coupon_code' => $coupon->code,
            'discount_total' => $discount,
        ]);

        return $cart->fresh(['items.product.images', 'items.productVariant.optionValues.group', 'coupon']);
    }

    public function validateAppliedCoupon(Cart $cart): ?Coupon
    {
        $cart->loadMissing('items', 'coupon');

        if (! $cart->coupon_id) {
            return null;
        }

        $coupon = $cart->coupon;

        if (! $coupon) {
            throw ValidationException::withMessages([
                'coupon' => 'El cupon aplicado ya no esta disponible.',
            ]);
        }

        $discount = $this->validateAndCalculate($coupon, $cart);

        $cart->update([
            'coupon_code' => $coupon->code,
            'discount_total' => $discount,
        ]);

        return $coupon;
    }

    public function registerUsage(Coupon $coupon, Order $order, ?User $user = null, ?string $email = null): void
    {
        if ((float) $order->discount_total <= 0) {
            return;
        }

        DB::transaction(function () use ($coupon, $order, $user, $email) {
            $coupon->refresh();

            if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
                throw ValidationException::withMessages([
                    'coupon' => 'El cupon alcanzo su limite de uso.',
                ]);
            }

            $coupon->increment('used_count');

            $coupon->usages()->create([
                'user_id' => $user?->id,
                'order_id' => $order->id,
                'email' => $email,
                'discount_amount' => $order->discount_total,
            ]);
        });
    }

    public function validateAndCalculate(Coupon $coupon, Cart $cart): float
    {
        if (! $coupon->isCurrentlyValid()) {
            throw ValidationException::withMessages([
                'coupon' => 'El cupon no esta activo, vigente o ya alcanzo su limite de uso.',
            ]);
        }

        $subtotal = (float) $cart->items->sum(fn ($item) => $item->total);

        if ($subtotal <= 0) {
            throw ValidationException::withMessages([
                'coupon' => 'Debes tener productos en el carrito para aplicar un cupon.',
            ]);
        }

        if ($coupon->minimum_amount !== null && $subtotal < (float) $coupon->minimum_amount) {
            throw ValidationException::withMessages([
                'coupon' => 'El monto minimo para usar este cupon es S/ '.number_format((float) $coupon->minimum_amount, 2).'.',
            ]);
        }

        $discount = $coupon->type === Coupon::TYPE_PERCENT
            ? round($subtotal * ((float) $coupon->value / 100), 2)
            : round((float) $coupon->value, 2);

        if ($coupon->maximum_discount !== null) {
            $discount = min($discount, (float) $coupon->maximum_discount);
        }

        return round(max(min($discount, $subtotal), 0), 2);
    }
}
