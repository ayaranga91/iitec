<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CouponService $couponService,
        private readonly ShippingService $shippingService,
        private readonly InventoryService $inventoryService,
        private readonly OrderStatusHistoryService $orderStatusHistoryService,
        private readonly CommerceNotificationService $notificationService,
    ) {
    }

    public function createFromCart(Cart $cart, array $payload, ?User $user = null): Order
    {
        $cart->loadMissing('items.product', 'items.productVariant.optionValues.group');

        if ($cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Tu carrito esta vacio.',
            ]);
        }

        $this->cartService->assertStock($cart);
        $coupon = $this->couponService->validateAppliedCoupon($cart);
        $shippingMethod = $this->shippingService->resolveCheckoutMethod(
            shippingMethodId: isset($payload['shipping_method_id']) ? (int) $payload['shipping_method_id'] : null,
            legacyDeliveryMethod: $payload['delivery_method'] ?? null,
        );
        $shippingQuote = $this->shippingService->quote($cart, $shippingMethod, $payload);

        $order = DB::transaction(function () use ($cart, $payload, $user, $coupon, $shippingMethod, $shippingQuote) {
            $customer = $this->resolveCustomer($payload, $user);
            $billingDocumentType = $payload['tipo_documento'] ?? $payload['document_type'] ?? null;
            $billingDocumentNumber = $payload['numero_documento'] ?? $payload['document_number'] ?? null;

            $subtotal = (float) $cart->items->sum(fn ($item) => $item->total);
            $discountTotal = round((float) $cart->discount_amount, 2);
            $taxableSubtotal = round(max($subtotal - $discountTotal, 0), 2);
            $tax = round($taxableSubtotal * 0.18, 2);
            $shipping = (float) $shippingQuote['shipping_cost'];
            $total = round($taxableSubtotal + $tax + $shipping, 2);

            $order = Order::query()->create([
                'user_id' => $user?->id,
                'customer_id' => $customer?->id,
                'coupon_id' => $coupon?->id,
                'shipping_method_id' => $shippingMethod->id,
                'shipping_zone_id' => $shippingQuote['zone']?->id,
                'number' => $this->generateOrderNumber(),
                'coupon_code' => $coupon?->code,
                'status' => $this->initialOrderStatus($payload['payment_method']),
                'subtotal' => $subtotal,
                'discount_total' => $discountTotal,
                'tax' => $tax,
                'shipping' => $shipping,
                'total' => $total,
                'currency' => $cart->currency ?: 'PEN',
                'customer_email' => $payload['email'],
                'tipo_comprobante' => $payload['tipo_comprobante'] ?? 'boleta',
                'tipo_documento' => $billingDocumentType,
                'numero_documento' => $billingDocumentNumber,
                'razon_social' => $payload['razon_social'] ?? null,
                'nombre_comercial' => $payload['nombre_comercial'] ?? null,
                'direccion_fiscal' => $payload['direccion_fiscal'] ?? null,
                'first_name' => $payload['first_name'],
                'last_name' => $payload['last_name'],
                'document_type' => $billingDocumentType,
                'document_number' => $billingDocumentNumber,
                'phone' => $payload['phone'],
                'delivery_method' => $shippingMethod->type === \App\Models\ShippingMethod::TYPE_PICKUP ? 'recojo_tienda' : 'delivery',
                'shipping_method_name' => $shippingMethod->name,
                'shipping_zone_name' => $shippingQuote['zone']?->name,
                'delivery_estimate' => $shippingQuote['delivery_estimate'],
                'payment_method' => $payload['payment_method'],
                'payment_status' => $this->initialPaymentStatus($payload['payment_method']),
                'department' => $payload['department'],
                'province' => $payload['province'],
                'district' => $payload['district'],
                'address_line_1' => $payload['address_line_1'],
                'reference' => $payload['reference'] ?? null,
                'notes' => $payload['notes'] ?? null,
                'placed_at' => now(),
                'confirmed_at' => $payload['payment_method'] === 'contra_entrega' ? now() : null,
            ]);

            foreach ($cart->items as $item) {
                $product = $item->product;
                $variant = $item->productVariant;

                $order->items()->create([
                    'product_id' => $product?->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $item->product_name ?: ($product?->name ?? $item->product_id),
                    'variant_name' => $item->variant_name,
                    'product_sku' => $product?->sku ?? 'SIN-SKU',
                    'variant_sku' => $item->variant_sku,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->total,
                    'unit_price' => $item->unit_price,
                    'total' => $item->total,
                ]);

                if ($product instanceof Product) {
                    $this->inventoryService->record(
                        product: $product->fresh(),
                        type: 'exit',
                        quantity: $item->quantity,
                        reason: 'Pedido '.$order->number.' confirmado',
                        user: $user,
                        notes: 'Salida automatica por compra en tienda',
                        meta: ['order_number' => $order->number],
                        variant: $variant instanceof ProductVariant ? $variant->fresh('optionValues.group') : null,
                    );
                }
            }

            Address::query()->create([
                'customer_id' => $customer?->id,
                'order_id' => $order->id,
                'label' => 'pedido',
                'full_name' => trim($payload['first_name'].' '.$payload['last_name']),
                'phone' => $payload['phone'],
                'country' => 'PE',
                'state' => $payload['department'],
                'city' => $payload['province'],
                'district' => $payload['district'],
                'address_line_1' => $payload['address_line_1'] ?: ($shippingMethod->type === \App\Models\ShippingMethod::TYPE_PICKUP ? 'Recojo en tienda' : 'Direccion por confirmar'),
                'address_line_2' => $payload['reference'] ?? null,
            ]);

            if ($coupon) {
                $this->couponService->registerUsage($coupon, $order, $user, $payload['email']);
            }

            $cart->update([
                'coupon_id' => null,
                'coupon_code' => null,
                'discount_total' => 0,
            ]);
            $cart->items()->delete();

            $this->orderStatusHistoryService->record(
                order: $order,
                previousStatus: null,
                newStatus: $order->status,
                user: $user,
                note: 'Pedido creado desde checkout.',
            );

            return $order->load(['items.product', 'shippingAddress', 'customer', 'user']);
        });

        $this->notificationService->sendOrderCreated($order);

        return $order;
    }

    public function cancel(Order $order, ?User $user = null, ?string $note = null): Order
    {
        if (! $order->canBeCancelled()) {
            throw ValidationException::withMessages([
                'order' => 'Este pedido ya no puede cancelarse.',
            ]);
        }

        $cancelledOrder = DB::transaction(function () use ($order, $user, $note) {
            $order->loadMissing('items.product');
            $previousStatus = $order->status;

            if ($order->shouldRestoreStockOnCancellation()) {
                foreach ($order->items as $item) {
                    if (! $item->product) {
                        continue;
                    }

                    $this->inventoryService->record(
                        product: $item->product->fresh(),
                        type: 'entry',
                        quantity: $item->quantity,
                        reason: 'Cancelacion del pedido '.$order->number,
                        user: $user,
                        notes: 'Reposicion automatica por cancelacion',
                        meta: ['order_number' => $order->number],
                        variant: $item->productVariant?->fresh('optionValues.group'),
                    );
                }
            }

            $order->update([
                'status' => Order::STATUS_CANCELLED,
                'cancelled_at' => now(),
            ]);

            $this->orderStatusHistoryService->record(
                order: $order,
                previousStatus: $previousStatus,
                newStatus: Order::STATUS_CANCELLED,
                user: $user,
                note: $note ?: 'Pedido cancelado desde administracion.',
            );

            return $order->fresh(['items.product', 'shippingAddress', 'customer', 'user']);
        });

        $this->notificationService->sendOrderCancelled($cancelledOrder);

        return $cancelledOrder;
    }

    public function updateStatus(Order $order, string $status, ?User $user = null, ?string $note = null): Order
    {
        if ($order->status === $status) {
            return $order;
        }

        $updatedOrder = DB::transaction(function () use ($order, $status, $user, $note) {
            $previousStatus = $order->status;
            $attributes = [
                'status' => $status,
                'confirmed_at' => $status === Order::STATUS_CONFIRMED && ! $order->confirmed_at ? now() : $order->confirmed_at,
            ];

            if ($status === Order::STATUS_PAID && ! $order->paid_at) {
                $attributes['paid_at'] = now();
            }

            $order->update($attributes);

            $this->orderStatusHistoryService->record(
                order: $order,
                previousStatus: $previousStatus,
                newStatus: $status,
                user: $user,
                note: $note,
            );

            return $order->fresh(['items.product', 'shippingAddress', 'customer', 'user', 'paymentProof']);
        });

        if ($updatedOrder->status !== Order::STATUS_CANCELLED) {
            $this->notificationService->sendOrderStatusChanged($updatedOrder);
        }

        return $updatedOrder;
    }

    private function resolveCustomer(array $payload, ?User $user = null): ?Customer
    {
        if ($user) {
            return Customer::query()->updateOrCreate([
                'user_id' => $user->id,
            ], [
                'first_name' => $payload['first_name'],
                'last_name' => $payload['last_name'],
                'email' => $payload['email'],
                'phone' => $payload['phone'],
                'document_type' => $payload['tipo_documento'] ?? $payload['document_type'] ?? null,
                'document_number' => $payload['numero_documento'] ?? $payload['document_number'] ?? null,
            ]);
        }

        return Customer::query()->create([
            'first_name' => $payload['first_name'],
            'last_name' => $payload['last_name'],
            'email' => $payload['email'],
            'phone' => $payload['phone'],
            'document_type' => $payload['tipo_documento'] ?? $payload['document_type'] ?? null,
            'document_number' => $payload['numero_documento'] ?? $payload['document_number'] ?? null,
        ]);
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'PED-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }

    private function initialOrderStatus(string $paymentMethod): string
    {
        return $paymentMethod === 'contra_entrega'
            ? Order::STATUS_CONFIRMED
            : Order::STATUS_PENDING;
    }

    private function initialPaymentStatus(string $paymentMethod): string
    {
        return $paymentMethod === 'contra_entrega'
            ? Order::PAYMENT_PENDING
            : Order::PAYMENT_PENDING;
    }
}
