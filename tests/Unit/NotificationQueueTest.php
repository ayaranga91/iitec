<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Models\PaymentProof;
use App\Notifications\AdminOrderCreatedNotification;
use App\Notifications\AdminPaymentProofSubmittedNotification;
use App\Notifications\OrderCancelledCustomerNotification;
use App\Notifications\OrderCreatedCustomerNotification;
use App\Notifications\OrderStatusChangedCustomerNotification;
use App\Notifications\PaymentApprovedCustomerNotification;
use App\Notifications\PaymentRejectedCustomerNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Tests\TestCase;

class NotificationQueueTest extends TestCase
{
    public function test_business_notifications_are_queued(): void
    {
        $order = new Order([
            'number' => 'PED-TEST-001',
            'status' => 'pendiente',
            'payment_status' => 'pendiente',
            'payment_method' => 'contra_entrega',
            'total' => 100,
            'first_name' => 'Juan',
            'last_name' => 'Perez',
            'customer_email' => 'juan@example.com',
            'user_id' => 1,
        ]);

        $proof = new PaymentProof([
            'payment_method' => 'yape',
            'operation_number' => 'OP-001',
            'admin_note' => 'Observacion de prueba',
        ]);
        $proof->setRelation('order', $order);

        $company = [
            'trade_name' => 'IITEC',
            'main_email' => 'contacto@iitec.test',
            'sales_email' => 'ventas@iitec.test',
            'support_email' => 'soporte@iitec.test',
            'phone' => '+51 999 999 999',
            'full_address' => 'Lima, Peru',
            'logo_main_url' => null,
        ];

        $notifications = [
            new OrderCreatedCustomerNotification($order, $company),
            new AdminOrderCreatedNotification($order, $company),
            new AdminPaymentProofSubmittedNotification($proof, $company),
            new PaymentApprovedCustomerNotification($proof, $company),
            new PaymentRejectedCustomerNotification($proof, $company),
            new OrderStatusChangedCustomerNotification($order, $company),
            new OrderCancelledCustomerNotification($order, $company),
        ];

        foreach ($notifications as $notification) {
            $this->assertInstanceOf(ShouldQueue::class, $notification);
        }
    }
}
