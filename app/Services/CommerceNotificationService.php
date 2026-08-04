<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\Order;
use App\Models\PaymentProof;
use App\Notifications\AdminOrderCreatedNotification;
use App\Notifications\AdminPaymentProofSubmittedNotification;
use App\Notifications\OrderCancelledCustomerNotification;
use App\Notifications\OrderCreatedCustomerNotification;
use App\Notifications\OrderStatusChangedCustomerNotification;
use App\Notifications\PaymentApprovedCustomerNotification;
use App\Notifications\PaymentRejectedCustomerNotification;
use Illuminate\Support\Facades\Notification;

class CommerceNotificationService
{
    public function __construct(
        private readonly AdminNotificationService $adminNotificationService,
        private readonly PaymentSettingsService $paymentSettings,
        private readonly GeneralSettingsService $generalSettings,
    ) {
    }

    public function sendOrderCreated(Order $order): void
    {
        $this->adminNotificationService->create(
            type: 'order.created.'.$order->id,
            title: 'Nuevo pedido recibido',
            message: 'Pedido '.$order->number.' registrado por '.$order->customer_name.'.',
            url: route('admin.orders.show', $order),
            severity: AdminNotification::SEVERITY_INFO,
            createdBy: $order->user,
        );

        if ($this->paymentSettings->isNotificationEnabled('customer_order_created')) {
            Notification::route('mail', $order->customer_email)
                ->notify(new OrderCreatedCustomerNotification($order, $this->generalSettings->publicData()));
        }

        if ($this->paymentSettings->isNotificationEnabled('admin_order_created') && $this->adminEmail()) {
            Notification::route('mail', $this->adminEmail())
                ->notify(new AdminOrderCreatedNotification($order, $this->generalSettings->publicData()));
        }
    }

    public function sendPaymentProofSubmitted(PaymentProof $proof): void
    {
        $this->adminNotificationService->create(
            type: 'payment.proof_submitted.'.$proof->id,
            title: 'Nuevo comprobante enviado',
            message: 'El pedido '.$proof->order->number.' tiene un comprobante pendiente de revision.',
            url: route('admin.payments.show', $proof),
            severity: AdminNotification::SEVERITY_WARNING,
            createdBy: $proof->order->user,
        );

        if ($this->paymentSettings->isNotificationEnabled('admin_payment_proof_uploaded') && $this->adminEmail()) {
            Notification::route('mail', $this->adminEmail())
                ->notify(new AdminPaymentProofSubmittedNotification($proof, $this->generalSettings->publicData()));
        }
    }

    public function sendPaymentApproved(PaymentProof $proof): void
    {
        $this->adminNotificationService->create(
            type: 'payment.approved.'.$proof->id,
            title: 'Pago aprobado',
            message: 'El comprobante del pedido '.$proof->order->number.' fue aprobado.',
            url: route('admin.payments.show', $proof),
            severity: AdminNotification::SEVERITY_SUCCESS,
        );

        if ($this->paymentSettings->isNotificationEnabled('customer_payment_approved')) {
            Notification::route('mail', $proof->order->customer_email)
                ->notify(new PaymentApprovedCustomerNotification($proof, $this->generalSettings->publicData()));
        }
    }

    public function sendPaymentRejected(PaymentProof $proof): void
    {
        $this->adminNotificationService->create(
            type: 'payment.rejected.'.$proof->id,
            title: 'Pago rechazado',
            message: 'El comprobante del pedido '.$proof->order->number.' fue rechazado y requiere seguimiento.',
            url: route('admin.payments.show', $proof),
            severity: AdminNotification::SEVERITY_DANGER,
        );

        if ($this->paymentSettings->isNotificationEnabled('customer_payment_rejected')) {
            Notification::route('mail', $proof->order->customer_email)
                ->notify(new PaymentRejectedCustomerNotification($proof, $this->generalSettings->publicData()));
        }
    }

    public function sendOrderStatusChanged(Order $order): void
    {
        if ($this->paymentSettings->isNotificationEnabled('customer_order_status_changed')) {
            Notification::route('mail', $order->customer_email)
                ->notify(new OrderStatusChangedCustomerNotification($order, $this->generalSettings->publicData()));
        }
    }

    public function sendOrderCancelled(Order $order): void
    {
        if ($this->paymentSettings->isNotificationEnabled('customer_order_cancelled')) {
            Notification::route('mail', $order->customer_email)
                ->notify(new OrderCancelledCustomerNotification($order, $this->generalSettings->publicData()));
        }
    }

    private function adminEmail(): ?string
    {
        return $this->paymentSettings->adminNotificationEmail();
    }
}
