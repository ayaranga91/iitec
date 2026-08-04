<?php

namespace Tests\Feature\Checkout;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\AdminOrderCreatedNotification;
use App\Notifications\OrderCreatedCustomerNotification;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CouponFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_apply_coupon_and_checkout_registers_usage(): void
    {
        Notification::fake();
        $this->configureNotifications();

        $product = $this->createProduct(price: 200, stock: 5);
        $user = User::factory()->create(['email' => 'juan@example.com']);
        $coupon = Coupon::query()->create([
            'code' => 'IITEC10',
            'name' => 'Descuento de bienvenida',
            'type' => Coupon::TYPE_PERCENT,
            'value' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('cart.store', $product), ['quantity' => 1])->assertRedirect(route('cart.index'));
        $this->actingAs($user)->post(route('cart.coupon.store'), ['code' => 'IITEC10'])->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('carts', [
            'coupon_id' => $coupon->id,
            'coupon_code' => 'IITEC10',
            'discount_total' => 20.00,
        ]);

        $this->actingAs($user)->post(route('checkout.store'), $this->checkoutPayload())->assertRedirect();

        $order = Order::query()->firstOrFail();

        $this->assertSame('IITEC10', $order->coupon_code);
        $this->assertEquals(20.00, (float) $order->discount_total);
        $this->assertEquals(224.40, (float) $order->total);
        $this->assertDatabaseHas('coupon_usages', [
            'coupon_id' => $coupon->id,
            'order_id' => $order->id,
            'email' => 'juan@example.com',
            'discount_amount' => 20.00,
        ]);
        $this->assertSame(1, $coupon->fresh()->used_count);
        $this->assertDatabaseHas('carts', [
            'id' => 1,
            'coupon_id' => null,
            'coupon_code' => null,
            'discount_total' => 0,
        ]);

        Notification::assertSentOnDemand(OrderCreatedCustomerNotification::class);
        Notification::assertSentOnDemand(AdminOrderCreatedNotification::class);
    }

    public function test_coupon_is_rejected_when_minimum_amount_is_not_met(): void
    {
        $product = $this->createProduct(price: 80, stock: 5);

        Coupon::query()->create([
            'code' => 'IITEC50',
            'name' => 'Cupon minimo',
            'type' => Coupon::TYPE_FIXED,
            'value' => 50,
            'minimum_amount' => 100,
            'is_active' => true,
        ]);

        $this->post(route('cart.store', $product), ['quantity' => 1])->assertRedirect(route('cart.index'));

        $this->post(route('cart.coupon.store'), ['code' => 'IITEC50'])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('carts', [
            'id' => 1,
            'coupon_id' => null,
            'coupon_code' => null,
            'discount_total' => 0,
        ]);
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
            'name' => 'Producto Cupon',
            'slug' => 'producto-cupon-'.$price,
            'sku' => 'CPN-'.(int) $price,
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
            'notifications.customer_order_created' => true,
            'notifications.customer_payment_approved' => true,
            'notifications.customer_payment_rejected' => true,
            'notifications.customer_order_status_changed' => true,
            'notifications.customer_order_cancelled' => true,
            'notifications.admin_order_created' => true,
            'notifications.admin_payment_proof_uploaded' => true,
        ]);
    }
}
