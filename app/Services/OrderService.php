<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly InventoryService $inventoryService,
        private readonly CommerceNotificationService $notificationService,
    ) {
    }

    public function createFromCart(Cart $cart, array $payload, ?User $user = null): Order
    {
        $cart->loadMissing('items.product');

        if ($cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Tu carrito esta vacio.',
            ]);
        }

        $this->cartService->assertStock($cart);

        $order = DB::transaction(function () use ($cart, $payload, $user) {
            $customer = $this->resolveCustomer($payload, $user);

            $subtotal = (float) $cart->items->sum(fn ($item) => $item->total);
            $tax = round($subtotal * 0.18, 2);
            $shipping = 0.00;
            $total = round($subtotal + $tax + $shipping, 2);

            $order = Order::query()->create([
                'user_id' => $user?->id,
                'customer_id' => $customer?->id,
                'number' => $this->generateOrderNumber(),
                'status' => $this->initialOrderStatus($payload['payment_method']),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => $shipping,
                'total' => $total,
                'currency' => $cart->currency ?: 'PEN',
                'customer_email' => $payload['email'],
                'first_name' => $payload['first_name'],
                'last_name' => $payload['last_name'],
                'document_type' => $payload['document_type'] ?? null,
                'document_number' => $payload['document_number'] ?? null,
                'phone' => $payload['phone'],
                'delivery_method' => $payload['delivery_method'],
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

                $order->items()->create([
                    'product_id' => $product?->id,
                    'product_name' => $product?->name ?? $item->product_id,
                    'product_sku' => $product?->sku ?? 'SIN-SKU',
                    'quantity' => $item->quantity,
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
                'address_line_1' => $payload['address_line_1'],
                'address_line_2' => $payload['reference'] ?? null,
            ]);

            $cart->items()->delete();

            return $order->load(['items.product', 'shippingAddress', 'customer', 'user']);
        });

        $this->notificationService->sendOrderCreated($order);

        return $order;
    }

    public function cancel(Order $order, ?User $user = null): Order
    {
        if (! $order->canBeCancelled()) {
            throw ValidationException::withMessages([
                'order' => 'Este pedido ya no puede cancelarse.',
            ]);
        }

        $cancelledOrder = DB::transaction(function () use ($order, $user) {
            $order->loadMissing('items.product');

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
                    );
                }
            }

            $order->update([
                'status' => Order::STATUS_CANCELLED,
                'cancelled_at' => now(),
            ]);

            return $order->fresh(['items.product', 'shippingAddress', 'customer', 'user']);
        });

        $this->notificationService->sendOrderCancelled($cancelledOrder);

        return $cancelledOrder;
    }

    public function updateStatus(Order $order, string $status): Order
    {
        if ($order->status === $status) {
            return $order;
        }

        $updatedOrder = DB::transaction(function () use ($order, $status) {
            $attributes = [
                'status' => $status,
                'confirmed_at' => $status === Order::STATUS_CONFIRMED && ! $order->confirmed_at ? now() : $order->confirmed_at,
            ];

            if ($status === Order::STATUS_PAID && ! $order->paid_at) {
                $attributes['paid_at'] = now();
            }

            $order->update($attributes);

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
                'document_type' => $payload['document_type'] ?? null,
                'document_number' => $payload['document_number'] ?? null,
            ]);
        }

        return Customer::query()->create([
            'first_name' => $payload['first_name'],
            'last_name' => $payload['last_name'],
            'email' => $payload['email'],
            'phone' => $payload['phone'],
            'document_type' => $payload['document_type'] ?? null,
            'document_number' => $payload['document_number'] ?? null,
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
