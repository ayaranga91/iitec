<?php

namespace Tests\Feature\Admin;

use App\Models\AdminNotification;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentProof;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminNotificationCenterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_layout_displays_notification_center_data(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        AdminNotification::query()->create([
            'type' => 'manual.demo',
            'title' => 'Notificacion demo',
            'message' => 'Contenido de prueba',
            'severity' => AdminNotification::SEVERITY_INFO,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Notificaciones')
            ->assertSee('Notificacion demo');
    }

    public function test_order_and_payment_events_create_admin_notifications(): void
    {
        Storage::fake('public');

        $product = $this->makeProduct();
        $customer = User::factory()->create(['email' => 'julia@example.com']);

        $this->actingAs($customer)->post(route('cart.store', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), [
            'first_name' => 'Julia',
            'last_name' => 'Soto',
            'document_type' => 'DNI',
            'document_number' => '12345678',
            'phone' => '999999999',
            'email' => $customer->email,
            'address_line_1' => 'Av. Demo 123',
            'department' => 'Lima',
            'province' => 'Lima',
            'district' => 'Miraflores',
            'reference' => 'Puerta gris',
            'delivery_method' => 'delivery',
            'payment_method' => 'yape',
            'amount' => 100,
            'operation_number' => 'YAPE-NOTIF-01',
            'proof_image' => UploadedFile::fake()->image('proof.jpg'),
        ])->assertRedirect();

        $order = Order::query()->firstOrFail();
        $proof = PaymentProof::query()->firstOrFail();

        $this->assertDatabaseHas('admin_notifications', [
            'type' => 'order.created.'.$order->id,
            'title' => 'Nuevo pedido recibido',
        ]);

        $this->assertDatabaseHas('admin_notifications', [
            'type' => 'payment.proof_submitted.'.$proof->id,
            'title' => 'Nuevo comprobante enviado',
        ]);
    }

    public function test_system_notifications_page_can_mark_read_and_delete(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $notification = AdminNotification::query()->create([
            'type' => 'system.demo',
            'title' => 'Sistema',
            'message' => 'Mensaje demo',
            'severity' => AdminNotification::SEVERITY_WARNING,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.notifications.read', $notification))
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);

        $this->actingAs($admin)
            ->delete(route('admin.notifications.destroy', $notification))
            ->assertRedirect();

        $this->assertDatabaseMissing('admin_notifications', [
            'id' => $notification->id,
        ]);
    }

    public function test_dashboard_syncs_low_stock_and_failed_job_notifications(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $product = $this->makeProduct();
        $product->update([
            'stock' => 1,
            'min_stock' => 2,
        ]);

        DB::table('failed_jobs')->insert([
            'uuid' => '22222222-2222-2222-2222-222222222222',
            'connection' => 'database',
            'queue' => 'default',
            'payload' => json_encode(['displayName' => 'Sync Notification Job']),
            'exception' => 'RuntimeException: sync',
            'failed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->assertDatabaseHas('admin_notifications', [
            'type' => 'stock_low.'.$product->id,
            'title' => 'Stock bajo detectado',
        ]);

        $this->assertDatabaseHas('admin_notifications', [
            'type' => 'failed_job.22222222-2222-2222-2222-222222222222',
            'title' => 'Job fallido en cola',
        ]);
    }

    private function makeProduct(): Product
    {
        $brand = Brand::query()->create([
            'name' => 'Marca Notif',
            'slug' => 'marca-notif',
            'is_active' => true,
        ]);

        $category = Category::query()->create([
            'name' => 'Categoria Notif',
            'slug' => 'categoria-notif',
            'is_active' => true,
        ]);

        return Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Producto Notif',
            'slug' => 'producto-notif',
            'sku' => 'NOTIF-001',
            'price' => 100,
            'stock' => 10,
            'min_stock' => 2,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);
    }
}
