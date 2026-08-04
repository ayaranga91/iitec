<?php

namespace Tests\Feature\Checkout;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\ShippingZone;
use App\Models\User;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShippingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_pickup_method_creates_order_without_shipping_cost(): void
    {
        $this->configureNotifications();
        $product = $this->createProduct(price: 100, stock: 5);
        $customer = User::factory()->create(['email' => 'juan@example.com']);
        $pickup = ShippingMethod::query()->where('type', 'pickup')->firstOrFail();

        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 1])->assertRedirect(route('cart.index'));

        $this->actingAs($customer)->post(route('checkout.store'), array_merge($this->checkoutPayload(), [
            'shipping_method_id' => $pickup->id,
            'delivery_method' => 'recojo_tienda',
            'address_line_1' => '',
        ]))->assertRedirect();

        $order = Order::query()->firstOrFail();

        $this->assertSame('recojo_tienda', $order->delivery_method);
        $this->assertSame($pickup->id, $order->shipping_method_id);
        $this->assertEquals(0.00, (float) $order->shipping);
    }

    public function test_delivery_uses_zone_cost_and_updates_order_total(): void
    {
        $this->configureNotifications();
        $product = $this->createProduct(price: 100, stock: 5);
        $customer = User::factory()->create(['email' => 'juan@example.com']);
        $delivery = ShippingMethod::query()->where('type', 'delivery')->firstOrFail();

        ShippingZone::query()->create([
            'name' => 'Arequipa Centro',
            'department' => 'Arequipa',
            'province' => 'Arequipa',
            'district' => null,
            'cost' => 20,
            'free_from' => null,
            'is_active' => true,
        ]);

        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 1])->assertRedirect(route('cart.index'));

        $this->actingAs($customer)->post(route('checkout.store'), array_merge($this->checkoutPayload(), [
            'shipping_method_id' => $delivery->id,
            'delivery_method' => 'delivery',
            'department' => 'Arequipa',
            'province' => 'Arequipa',
            'district' => 'Cercado',
        ]))->assertRedirect();

        $order = Order::query()->firstOrFail();

        $this->assertSame($delivery->id, $order->shipping_method_id);
        $this->assertSame('Arequipa Centro', $order->shipping_zone_name);
        $this->assertEquals(20.00, (float) $order->shipping);
        $this->assertEquals(138.00, (float) $order->total);
    }

    private function createProduct(float $price, int $stock): Product
    {
        $brand = Brand::query()->create([
            'name' => 'Marca Test',
            'slug' => 'marca-test',
            'is_active' => true,
        ]);

        $category = Category::query()->create([
            'name' => 'Categoria Test',
            'slug' => 'categoria-test',
            'is_active' => true,
        ]);

        return Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Producto Shipping '.(int) $price,
            'slug' => 'producto-shipping-'.(int) $price,
            'sku' => 'SHP-'.(int) $price,
            'price' => $price,
            'stock' => $stock,
            'min_stock' => 1,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);
    }

    private function checkoutPayload(): array
    {
        return [
            'first_name' => 'Juan',
            'last_name' => 'Perez',
            'document_type' => 'DNI',
            'document_number' => '12345678',
            'phone' => '999999999',
            'email' => 'juan@example.com',
            'address_line_1' => 'Av. Demo 123',
            'department' => 'Lima',
            'province' => 'Lima',
            'district' => 'Miraflores',
            'reference' => 'Frente al parque',
            'delivery_method' => 'delivery',
            'payment_method' => 'contra_entrega',
        ];
    }

    private function configureNotifications(): void
    {
        app(SettingService::class)->putMany([
            'notifications.admin_email' => 'operaciones@iitec.test',
            'notifications.customer_order_created' => false,
            'notifications.customer_payment_approved' => false,
            'notifications.customer_payment_rejected' => false,
            'notifications.customer_order_status_changed' => false,
            'notifications.customer_order_cancelled' => false,
            'notifications.admin_order_created' => false,
            'notifications.admin_payment_proof_uploaded' => false,
        ]);
    }
}
