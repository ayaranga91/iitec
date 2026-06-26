<?php

namespace App\Notifications;

use App\Models\PaymentProof;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentRejectedCustomerNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly PaymentProof $proof,
        private readonly array $company,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->proof->order;
        $actionUrl = $order->user_id ? route('customer.orders.show', $order) : route('home');

        return (new MailMessage)
            ->subject('Pago rechazado: '.$order->number)
            ->view('emails.orders.payment-rejected', [
                'order' => $order,
                'proof' => $this->proof,
                'company' => $this->company,
                'buttonUrl' => $actionUrl,
            ]);
    }
}
