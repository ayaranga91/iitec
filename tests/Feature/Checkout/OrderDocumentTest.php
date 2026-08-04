<?php

namespace Tests\Feature\Checkout;

use App\Models\Order;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderDocumentTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_printable_order_and_download_pdf(): void
    {
        $user = User::factory()->create();
        $order = Order::query()->create([
            'user_id' => $user->id,
            'number' => 'PED-TEST-1001',
            'status' => 'pendiente',
            'subtotal' => 100,
            'discount_total' => 10,
            'tax' => 16.20,
            'shipping' => 12,
            'total' => 118.20,
            'currency' => 'PEN',
            'customer_email' => $user->email,
            'first_name' => 'Juan',
            'last_name' => 'Perez',
            'phone' => '999999999',
            'delivery_method' => 'delivery',
            'shipping_method_name' => 'Delivery estandar',
            'shipping_zone_name' => 'Lima Metropolitana',
            'delivery_estimate' => '24 a 72 horas habiles',
            'payment_method' => 'contra_entrega',
            'payment_status' => 'pendiente',
            'department' => 'Lima',
            'province' => 'Lima',
            'district' => 'Miraflores',
            'address_line_1' => 'Av. Demo 123',
            'placed_at' => now(),
        ]);

        $order->items()->create([
            'product_name' => 'Laptop Test',
            'variant_name' => '16 GB / 512 SSD',
            'product_sku' => 'LPT-001',
            'variant_sku' => 'LPT-001-16-512',
            'quantity' => 1,
            'subtotal' => 100,
            'unit_price' => 100,
            'total' => 100,
        ]);

        $this->actingAs($user)
            ->get(route('customer.orders.print', $order))
            ->assertOk()
            ->assertSee('Comprobante de pedido')
            ->assertSee($order->number);

        $this->actingAs($user)
            ->get(route('customer.orders.pdf', $order))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_can_download_order_pdf(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('super_admin');

        $order = Order::query()->create([
            'number' => 'PED-TEST-2001',
            'status' => 'pendiente',
            'subtotal' => 150,
            'discount_total' => 0,
            'tax' => 27,
            'shipping' => 0,
            'total' => 177,
            'currency' => 'PEN',
            'customer_email' => 'cliente@example.com',
            'first_name' => 'Ana',
            'last_name' => 'Lopez',
            'phone' => '999999998',
            'delivery_method' => 'recojo_tienda',
            'shipping_method_name' => 'Recojo en tienda',
            'payment_method' => 'contra_entrega',
            'payment_status' => 'pendiente',
            'department' => 'Lima',
            'province' => 'Lima',
            'district' => 'Surco',
            'address_line_1' => 'Recojo en tienda',
            'placed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.pdf', $order))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
