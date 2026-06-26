<?php

namespace Tests\Feature\Admin;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentProof;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_manage_users_module(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create([
            'is_admin' => true,
        ]);
        $user->assignRole('super_admin');

        $this->actingAs($user)
            ->get(route('admin.users.index'))
            ->assertOk();
    }

    public function test_almacen_can_access_inventory_but_not_categories(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create([
            'is_admin' => true,
        ]);
        $user->assignRole('almacen');

        $this->actingAs($user)
            ->get(route('admin.inventory.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('admin.categories.index'))
            ->assertForbidden();
    }

    public function test_ventas_dashboard_shows_orders_and_payments_but_not_inventory_alerts(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $sales = User::factory()->create([
            'is_admin' => true,
        ]);
        $sales->assignRole('ventas');

        $order = Order::query()->create([
            'number' => 'PED-VENTAS-001',
            'status' => 'pendiente',
            'subtotal' => 100,
            'tax' => 18,
            'shipping' => 0,
            'total' => 118,
            'currency' => 'PEN',
            'customer_email' => 'cliente@test.com',
            'first_name' => 'Ana',
            'last_name' => 'Lopez',
            'phone' => '999999999',
            'delivery_method' => 'delivery',
            'payment_method' => 'transferencia_bancaria',
            'payment_status' => 'enviado',
            'department' => 'Lima',
            'province' => 'Lima',
            'district' => 'Lima',
            'address_line_1' => 'Av. Demo 123',
            'placed_at' => now(),
        ]);

        PaymentProof::query()->create([
            'order_id' => $order->id,
            'payment_method' => 'transferencia_bancaria',
            'amount' => 118,
            'status' => 'enviado',
        ]);

        $this->actingAs($sales)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ultimos pedidos')
            ->assertSee('Pagos pendientes')
            ->assertDontSee('Productos con bajo stock')
            ->assertDontSee('Estado de colas');
    }

    public function test_almacen_dashboard_shows_inventory_sections_only(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $warehouse = User::factory()->create([
            'is_admin' => true,
        ]);
        $warehouse->assignRole('almacen');

        $brand = Brand::query()->create([
            'name' => 'Marca',
            'slug' => 'marca',
            'is_active' => true,
        ]);

        $category = Category::query()->create([
            'name' => 'Categoria',
            'slug' => 'categoria',
            'is_active' => true,
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Producto bajo stock',
            'slug' => 'producto-bajo-stock',
            'sku' => 'LOW-001',
            'price' => 50,
            'stock' => 1,
            'min_stock' => 2,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);

        $this->actingAs($warehouse)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Productos con bajo stock')
            ->assertSee('Ultimos movimientos de inventario')
            ->assertDontSee('Ultimos pedidos')
            ->assertDontSee('Pagos pendientes');
    }

    public function test_only_full_admin_can_access_queue_module(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $marketing = User::factory()->create(['is_admin' => true]);
        $marketing->assignRole('marketing');

        DB::table('failed_jobs')->insert([
            'uuid' => '11111111-1111-1111-1111-111111111111',
            'connection' => 'database',
            'queue' => 'default',
            'payload' => json_encode(['displayName' => 'Test Job']),
            'exception' => 'RuntimeException: test',
            'failed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.queues.index'))
            ->assertOk()
            ->assertSee('Jobs fallidos');

        $this->actingAs($marketing)
            ->get(route('admin.queues.index'))
            ->assertForbidden();
    }

    public function test_marketing_dashboard_sees_catalog_insights_but_not_financial_metrics(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $marketing = User::factory()->create(['is_admin' => true]);
        $marketing->assignRole('marketing');

        $brand = Brand::query()->create([
            'name' => 'Marca MKT',
            'slug' => 'marca-mkt',
            'is_active' => true,
        ]);

        $category = Category::query()->create([
            'name' => 'Categoria MKT',
            'slug' => 'categoria-mkt',
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Producto Marketing',
            'slug' => 'producto-marketing',
            'sku' => 'MKT-001',
            'price' => 90,
            'stock' => 10,
            'min_stock' => 2,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);

        $order = Order::query()->create([
            'number' => 'PED-MKT-001',
            'status' => 'pagado',
            'subtotal' => 90,
            'tax' => 16.2,
            'shipping' => 0,
            'total' => 106.2,
            'currency' => 'PEN',
            'customer_email' => 'mkt@test.com',
            'first_name' => 'Mario',
            'last_name' => 'Campos',
            'phone' => '999888777',
            'delivery_method' => 'delivery',
            'payment_method' => 'contra_entrega',
            'payment_status' => 'aprobado',
            'department' => 'Lima',
            'province' => 'Lima',
            'district' => 'Lima',
            'address_line_1' => 'Av. Market 123',
            'placed_at' => now(),
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'quantity' => 2,
            'unit_price' => 90,
            'total' => 180,
        ]);

        $this->actingAs($marketing)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Top 5 productos vendidos')
            ->assertSee('Categorias mas vendidas')
            ->assertDontSee('Ventas totales')
            ->assertDontSee('Pagos por estado')
            ->assertDontSee('Clientes con mas compras');
    }

    public function test_admin_dashboard_shows_period_comparison_context(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Comparado con');
    }

    public function test_admin_can_export_dashboard_csv(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard.export.csv', [
                'preset' => 'today',
            ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $response->assertHeader('content-disposition');
        $this->assertStringContainsString('Resumen ejecutivo', $response->streamedContent());
    }

    public function test_almacen_csv_export_is_limited_to_inventory_sections(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $warehouse = User::factory()->create(['is_admin' => true]);
        $warehouse->assignRole('almacen');

        $brand = Brand::query()->create([
            'name' => 'Marca Stock',
            'slug' => 'marca-stock',
            'is_active' => true,
        ]);

        $category = Category::query()->create([
            'name' => 'Categoria Stock',
            'slug' => 'categoria-stock',
            'is_active' => true,
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Producto critico',
            'slug' => 'producto-critico',
            'sku' => 'STK-001',
            'price' => 50,
            'stock' => 1,
            'min_stock' => 2,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);

        $response = $this->actingAs($warehouse)
            ->get(route('admin.dashboard.export.csv', [
                'preset' => 'today',
            ]));

        $csv = $response->streamedContent();

        $response->assertOk();
        $this->assertStringContainsString('Productos con bajo stock', $csv);
        $this->assertStringContainsString('Ultimos movimientos de inventario', $csv);
        $this->assertStringNotContainsString('Ventas por dia', $csv);
    }

    public function test_marketing_pdf_export_is_available(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $marketing = User::factory()->create(['is_admin' => true]);
        $marketing->assignRole('marketing');

        $response = $this->actingAs($marketing)
            ->get(route('admin.dashboard.export.pdf', [
                'preset' => 'today',
            ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }
}
