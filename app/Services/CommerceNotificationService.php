<?php

namespace App\Services;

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
        private readonly PaymentSettingsService $paymentSettings,
        private readonly GeneralSettingsService $generalSettings,
    ) {
    }

    public function sendOrderCreated(Order $order): void
    {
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
        if ($this->paymentSettings->isNotificationEnabled('admin_payment_proof_uploaded') && $this->adminEmail()) {
            Notification::route('mail', $this->adminEmail())
                ->notify(new AdminPaymentProofSubmittedNotification($proof, $this->generalSettings->publicData()));
        }
    }

    public function sendPaymentApproved(PaymentProof $proof): void
    {
        if ($this->paymentSettings->isNotificationEnabled('customer_payment_approved')) {
            Notification::route('mail', $proof->order->customer_email)
                ->notify(new PaymentApprovedCustomerNotification($proof, $this->generalSettings->publicData()));
        }
    }

    public function sendPaymentRejected(PaymentProof $proof): void
    {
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
