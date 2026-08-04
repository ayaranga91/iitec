<?php

namespace Tests\Feature\Checkout;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentProof;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderStatusHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_initial_order_status_history(): void
    {
        $product = $this->createProduct();
        $customer = User::factory()->create(['email' => 'ana@example.com']);

        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), $this->checkoutPayload())->assertRedirect();

        $order = Order::query()->firstOrFail();

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'previous_status' => null,
            'new_status' => Order::STATUS_CONFIRMED,
        ]);
    }

    public function test_admin_status_update_registers_history_with_user_and_note(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $product = $this->createProduct();
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create(['email' => 'ana@example.com']);
        $admin->assignRole('super_admin');

        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), $this->checkoutPayload());

        $order = Order::query()->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), [
                'status' => Order::STATUS_PREPARING,
                'note' => 'Empaque listo para despacho.',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'previous_status' => Order::STATUS_CONFIRMED,
            'new_status' => Order::STATUS_PREPARING,
            'changed_by' => $admin->id,
            'note' => 'Empaque listo para despacho.',
        ]);
    }

    public function test_payment_approval_registers_paid_history_and_customer_view_hides_note(): void
    {
        Storage::fake('public');
        $this->seed(RolesAndPermissionsSeeder::class);

        $product = $this->createProduct();
        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('super_admin');
        $customer = User::factory()->create(['email' => 'cliente@iitec.test']);

        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), array_merge($this->checkoutPayload(), [
            'email' => $customer->email,
            'payment_method' => 'yape',
            'amount' => 100,
            'operation_number' => 'YAPE-HIST-1',
            'proof_image' => UploadedFile::fake()->image('proof.jpg'),
        ]));

        $proof = PaymentProof::query()->firstOrFail();
        $order = $proof->order;

        $this->actingAs($admin)
            ->patch(route('admin.payments.review', $proof), [
                'action' => 'approve',
                'admin_note' => 'Validado por tesoreria.',
            ])
            ->assertRedirect(route('admin.payments.show', $proof));

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'previous_status' => Order::STATUS_PENDING,
            'new_status' => Order::STATUS_PAID,
            'changed_by' => $admin->id,
            'note' => 'Validado por tesoreria.',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $order))
            ->assertOk()
            ->assertSee('Pagado')
            ->assertDontSee('Validado por tesoreria.');
    }

    private function createProduct(): Product
    {
        $brand = Brand::query()->create([
            'name' => 'Marca Historial',
            'slug' => 'marca-historial',
            'is_active' => true,
        ]);

        $category = Category::query()->create([
            'name' => 'Categoria Historial',
            'slug' => 'categoria-historial',
            'is_active' => true,
        ]);

        return Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Producto Historial',
            'slug' => 'producto-historial',
            'sku' => 'HIST-001',
            'price' => 100,
            'stock' => 8,
            'min_stock' => 1,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);
    }

    private function checkoutPayload(): array
    {
        return [
            'first_name' => 'Ana',
            'last_name' => 'Lopez',
            'document_type' => 'DNI',
            'document_number' => '12345678',
            'phone' => '999999999',
            'email' => 'ana@example.com',
            'address_line_1' => 'Av. Historial 123',
            'department' => 'Lima',
            'province' => 'Lima',
            'district' => 'Surco',
            'reference' => 'Tienda piloto',
            'delivery_method' => 'delivery',
            'payment_method' => 'contra_entrega',
        ];
    }
}
