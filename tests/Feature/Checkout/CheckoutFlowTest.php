<?php

namespace Tests\Feature\Checkout;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentProof;
use App\Models\Product;
use App\Models\ProductOptionGroup;
use App\Models\ProductOptionValue;
use App\Models\User;
use App\Notifications\AdminPaymentProofSubmittedNotification;
use App\Notifications\PaymentApprovedCustomerNotification;
use App\Services\SettingService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CheckoutFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_products(): void
    {
        $product = $this->createProduct(stock: 5);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($product->name);
    }

    public function test_guest_can_add_product_to_cart(): void
    {
        $product = $this->createProduct(stock: 5);

        $this->post(route('cart.store', $product), [
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_guest_can_view_cart(): void
    {
        $product = $this->createProduct(stock: 5);

        $this->post(route('cart.store', $product), [
            'quantity' => 1,
        ]);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name);
    }

    public function test_guest_cannot_confirm_order(): void
    {
        $product = $this->createProduct(stock: 5);

        $this->post(route('cart.store', $product), [
            'quantity' => 1,
        ]);

        $this->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Para finalizar tu compra, inicia sesion o crea una cuenta');

        $this->post(route('checkout.store'), $this->checkoutPayload())
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_authenticated_user_can_confirm_order(): void
    {
        $this->configureNotifications();

        $product = $this->createProduct(stock: 5);
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('cart.store', $product), [
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->actingAs($user)->post(route('checkout.store'), array_merge($this->checkoutPayload(), [
            'email' => $user->email,
        ]))->assertRedirect();

        $order = Order::query()->first();

        $this->assertNotNull($order);
        $this->assertSame(Order::STATUS_CONFIRMED, $order->status);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'exit',
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_guest_cart_is_kept_after_login(): void
    {
        $product = $this->createProduct(stock: 5);
        $user = User::factory()->create();

        $this->post(route('cart.store', $product), ['quantity' => 2])
            ->assertRedirect(route('cart.index'));

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
            'intended' => route('checkout.index'),
        ])->assertRedirect(route('checkout.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'session_id' => null,
        ]);
        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_cancelled_order_restores_stock_from_admin(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $product = $this->createProduct(stock: 5);
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create();
        $admin->assignRole('super_admin');

        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 2]);
        $this->actingAs($customer)->post(route('checkout.store'), array_merge($this->checkoutPayload(), [
            'email' => $customer->email,
        ]));

        $order = Order::query()->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.orders.cancel', $order))
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame('cancelado', $order->fresh()->status);
        $this->assertSame(5, $product->fresh()->stock);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'entry',
            'quantity' => 2,
        ]);
    }

    public function test_customer_cannot_view_other_users_order(): void
    {
        $buyer = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = $this->createProduct(stock: 5);

        $this->actingAs($buyer)->post(route('cart.store', $product), ['quantity' => 1]);
        $this->actingAs($buyer)->post(route('checkout.store'), array_merge($this->checkoutPayload(), [
            'email' => $buyer->email,
        ]));

        $order = Order::query()->firstOrFail();

        $this->actingAs($otherUser)
            ->get(route('customer.orders.show', $order))
            ->assertForbidden();
    }

    public function test_manual_payment_checkout_stores_payment_proof(): void
    {
        Storage::fake('public');
        Notification::fake();
        $this->configureNotifications();

        $product = $this->createProduct(stock: 5);
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('cart.store', $product), [
            'quantity' => 1,
        ])->assertRedirect(route('cart.index'));

        $this->actingAs($user)->post(route('checkout.store'), array_merge($this->checkoutPayload(), [
            'email' => $user->email,
            'payment_method' => 'transferencia_bancaria',
            'amount' => 100,
            'operation_number' => 'OP-123456',
            'proof_image' => UploadedFile::fake()->image('proof.jpg'),
            'customer_note' => 'Transferencia realizada desde banca movil.',
        ]))->assertRedirect();

        $order = Order::query()->with('paymentProof')->firstOrFail();

        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame(Order::PAYMENT_SENT, $order->payment_status);
        $this->assertNotNull($order->paymentProof);
        $this->assertDatabaseHas('payment_proofs', [
            'order_id' => $order->id,
            'payment_method' => 'transferencia_bancaria',
            'status' => PaymentProof::STATUS_SENT,
            'operation_number' => 'OP-123456',
        ]);
        Storage::disk('public')->assertExists($order->paymentProof->proof_image);
        Notification::assertSentOnDemand(AdminPaymentProofSubmittedNotification::class);
    }

    public function test_admin_can_approve_manual_payment_and_mark_order_as_paid(): void
    {
        Storage::fake('public');
        $this->seed(RolesAndPermissionsSeeder::class);
        Notification::fake();
        $this->configureNotifications();

        $product = $this->createProduct(stock: 5);
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create();
        $admin->assignRole('super_admin');

        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), array_merge($this->checkoutPayload(), [
            'email' => $customer->email,
            'payment_method' => 'yape',
            'amount' => 100,
            'operation_number' => 'YAPE-0001',
            'proof_image' => UploadedFile::fake()->image('yape.jpg'),
        ]));

        $proof = PaymentProof::query()->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.payments.review', $proof), [
                'action' => 'approve',
                'admin_note' => 'Pago validado correctamente.',
            ])
            ->assertRedirect(route('admin.payments.show', $proof));

        $this->assertDatabaseHas('payment_proofs', [
            'id' => $proof->id,
            'status' => PaymentProof::STATUS_APPROVED,
            'reviewed_by' => $admin->id,
        ]);
        $this->assertSame(Order::STATUS_PAID, $proof->fresh()->order->status);
        $this->assertSame(Order::PAYMENT_APPROVED, $proof->fresh()->order->payment_status);
        Notification::assertSentOnDemand(PaymentApprovedCustomerNotification::class);
    }

    public function test_checkout_only_shows_active_payment_methods(): void
    {
        app(SettingService::class)->putMany([
            'payment.methods.contra_entrega.active' => true,
            'payment.methods.transferencia_bancaria.active' => false,
            'payment.methods.yape.active' => true,
            'payment.methods.plin.active' => false,
        ]);

        $product = $this->createProduct(stock: 5);

        $this->post(route('cart.store', $product), [
            'quantity' => 1,
        ]);

        $this->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Contra entrega')
            ->assertSee('Yape')
            ->assertDontSee('Transferencia bancaria')
            ->assertDontSee('Plin');
    }

    public function test_variant_product_requires_variant_before_adding_to_cart(): void
    {
        $product = $this->createProduct(stock: 0);

        $group = ProductOptionGroup::query()->create([
            'name' => 'RAM',
            'slug' => 'ram',
            'is_active' => true,
        ]);

        $value = ProductOptionValue::query()->create([
            'product_option_group_id' => $group->id,
            'name' => '16 GB',
            'slug' => '16-gb',
        ]);

        $variant = $product->variants()->create([
            'sku' => 'CHECK-001-16GB',
            'price' => 120,
            'stock' => 4,
            'status' => true,
            'sort_order' => 0,
        ]);

        $variant->optionValues()->sync([$value->id]);

        $this->post(route('cart.store', $product), [
            'quantity' => 1,
        ])->assertSessionHas('error');
    }

    public function test_authenticated_checkout_with_variant_discounts_variant_stock_and_saves_variant_snapshot(): void
    {
        $this->configureNotifications();

        $product = $this->createProduct(stock: 0);
        $user = User::factory()->create();

        $group = ProductOptionGroup::query()->create([
            'name' => 'RAM',
            'slug' => 'ram',
            'is_active' => true,
        ]);

        $value = ProductOptionValue::query()->create([
            'product_option_group_id' => $group->id,
            'name' => '16 GB',
            'slug' => '16-gb',
        ]);

        $variant = $product->variants()->create([
            'sku' => 'CHECK-001-16GB',
            'barcode' => '9999999999999',
            'price' => 120,
            'sale_price' => 110,
            'stock' => 4,
            'status' => true,
            'sort_order' => 0,
        ]);

        $variant->optionValues()->sync([$value->id]);
        $product->forceFill(['stock' => 4])->save();

        $this->actingAs($user)->post(route('cart.store', $product), [
            'quantity' => 2,
            'variant_id' => $variant->id,
        ])->assertRedirect(route('cart.index'));

        $this->actingAs($user)->post(route('checkout.store'), array_merge($this->checkoutPayload(), [
            'email' => $user->email,
        ]))->assertRedirect();

        $order = Order::query()->firstOrFail();
        $item = $order->items()->firstOrFail();

        $this->assertSame(2, $variant->fresh()->stock);
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertSame($variant->id, $item->product_variant_id);
        $this->assertSame('16 GB', $item->variant_name);
        $this->assertSame($variant->sku, $item->variant_sku);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
        ]);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'exit',
            'quantity' => 2,
        ]);
    }

    private function createProduct(int $stock): Product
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
            'name' => 'Producto Checkout',
            'slug' => 'producto-checkout',
            'sku' => 'CHECK-001',
            'price' => 100,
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
