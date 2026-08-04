<?php

namespace Tests\Feature\Returns;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ReturnRequest;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReturnRequestFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_request_return_for_delivered_order_item(): void
    {
        $customer = User::factory()->create();
        $order = $this->makeDeliveredOrder($customer);
        $item = $order->items()->firstOrFail();

        $this->actingAs($customer)
            ->post(route('customer.orders.returns.store', $order), [
                'order_item_id' => $item->id,
                'type' => ReturnRequest::TYPE_RETURN,
                'reason' => 'Producto con falla de fabrica',
                'description' => 'El equipo presenta una falla luego del primer uso.',
            ])
            ->assertRedirect(route('customer.orders.show', $order));

        $this->assertDatabaseHas('return_requests', [
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'user_id' => $customer->id,
            'type' => ReturnRequest::TYPE_RETURN,
            'status' => ReturnRequest::STATUS_PENDING,
        ]);
    }

    public function test_customer_cannot_request_return_if_order_is_not_delivered(): void
    {
        $customer = User::factory()->create();
        $order = $this->makeDeliveredOrder($customer, Order::STATUS_PAID);
        $item = $order->items()->firstOrFail();

        $this->actingAs($customer)
            ->post(route('customer.orders.returns.store', $order), [
                'order_item_id' => $item->id,
                'type' => ReturnRequest::TYPE_EXCHANGE,
                'reason' => 'Cambio de modelo',
                'description' => 'Deseo cambiarlo por otra opcion.',
            ])
            ->assertRedirect(route('customer.orders.show', $order));

        $this->assertDatabaseCount('return_requests', 0);
    }

    public function test_customer_cannot_create_second_active_request_for_same_item(): void
    {
        $customer = User::factory()->create();
        $order = $this->makeDeliveredOrder($customer);
        $item = $order->items()->firstOrFail();

        ReturnRequest::query()->create([
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'user_id' => $customer->id,
            'type' => ReturnRequest::TYPE_RETURN,
            'reason' => 'Primera solicitud',
            'description' => 'Solicitud previa activa.',
            'status' => ReturnRequest::STATUS_APPROVED,
        ]);

        $this->actingAs($customer)
            ->post(route('customer.orders.returns.store', $order), [
                'order_item_id' => $item->id,
                'type' => ReturnRequest::TYPE_EXCHANGE,
                'reason' => 'Nueva solicitud',
                'description' => 'No deberia permitirse.',
            ])
            ->assertRedirect(route('customer.orders.show', $order));

        $this->assertDatabaseCount('return_requests', 1);
    }

    public function test_admin_can_update_return_request_status(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $customer = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('super_admin');
        $order = $this->makeDeliveredOrder($customer);
        $item = $order->items()->firstOrFail();

        $returnRequest = ReturnRequest::query()->create([
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'user_id' => $customer->id,
            'type' => ReturnRequest::TYPE_RETURN,
            'reason' => 'Producto defectuoso',
            'description' => 'Solicitud pendiente.',
            'status' => ReturnRequest::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.returns.update', $returnRequest), [
                'status' => ReturnRequest::STATUS_APPROVED,
                'admin_note' => 'Solicitud validada para revision fisica.',
            ])
            ->assertRedirect(route('admin.returns.show', $returnRequest));

        $this->assertDatabaseHas('return_requests', [
            'id' => $returnRequest->id,
            'status' => ReturnRequest::STATUS_APPROVED,
            'admin_note' => 'Solicitud validada para revision fisica.',
            'reviewed_by' => $admin->id,
        ]);
    }

    private function makeDeliveredOrder(User $customer, string $status = Order::STATUS_DELIVERED): Order
    {
        $category = Category::query()->create([
            'name' => 'Categoria devoluciones',
            'slug' => 'categoria-devoluciones-'.uniqid(),
            'is_active' => true,
        ]);

        $brand = Brand::query()->create([
            'name' => 'Marca devoluciones',
            'slug' => 'marca-devoluciones-'.uniqid(),
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Producto devolucion',
            'slug' => 'producto-devolucion-'.uniqid(),
            'sku' => 'RET-'.strtoupper(substr(uniqid(), -6)),
            'price' => 199.90,
            'stock' => 10,
            'currency' => 'PEN',
            'is_active' => true,
        ]);

        $order = Order::query()->create([
            'user_id' => $customer->id,
            'number' => 'PED-RET-'.strtoupper(substr(uniqid(), -6)),
            'status' => $status,
            'subtotal' => 199.90,
            'discount_total' => 0,
            'tax' => 0,
            'shipping' => 0,
            'total' => 199.90,
            'currency' => 'PEN',
            'customer_email' => $customer->email,
            'first_name' => 'Cliente',
            'last_name' => 'Demo',
            'phone' => '999999999',
            'delivery_method' => 'delivery',
            'payment_method' => 'contra_entrega',
            'payment_status' => Order::PAYMENT_APPROVED,
            'address_line_1' => 'Av. Demo 123',
            'department' => 'Lima',
            'province' => 'Lima',
            'district' => 'Miraflores',
            'placed_at' => now()->subDays(5),
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'quantity' => 1,
            'unit_price' => 199.90,
            'subtotal' => 199.90,
            'total' => 199.90,
        ]);

        return $order;
    }
}
