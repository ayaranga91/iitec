<?php

namespace Tests\Feature\Admin;

use App\Services\PaymentSettingsService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Tests\TestCase;

class PaymentSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_payment_settings(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->put(route('admin.payment-settings.update'), [
                'payment' => [
                    'methods' => [
                        'contra_entrega' => ['active' => true],
                        'transferencia_bancaria' => ['active' => true],
                        'yape' => ['active' => false],
                        'plin' => ['active' => false],
                    ],
                    'transfer' => [
                        'bank' => 'Interbank',
                        'account_holder' => 'IITEC SAC',
                        'account_number' => '123456789',
                        'cci' => '12345678901234567890',
                        'currency' => 'PEN',
                        'instructions' => 'Transferir y adjuntar voucher.',
                    ],
                ],
                'notifications' => [
                    'admin_email' => 'operaciones@iitec.test',
                    'customer_order_created' => true,
                    'customer_payment_approved' => true,
                    'customer_payment_rejected' => true,
                    'customer_order_status_changed' => true,
                    'customer_order_cancelled' => true,
                    'admin_order_created' => true,
                    'admin_payment_proof_uploaded' => true,
                ],
            ])
            ->assertRedirect(route('admin.payment-settings.edit'));

        $settings = app(PaymentSettingsService::class);

        $this->assertSame('Interbank', $settings->get('payment.transfer.bank'));
        $this->assertFalse($settings->get('payment.methods.yape.active'));
        $this->assertSame('operaciones@iitec.test', $settings->adminNotificationEmail());
    }

    public function test_sales_user_cannot_access_payment_settings(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $sales = User::factory()->create(['is_admin' => true]);
        $sales->assignRole('ventas');

        $this->actingAs($sales)
            ->get(route('admin.payment-settings.edit'))
            ->assertForbidden();
    }
}
