<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderCreatedCustomerNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly Order $order,
        private readonly array $company,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $actionUrl = $this->order->user_id
            ? route('customer.orders.show', $this->order)
            : route('home');

        return (new MailMessage)
            ->subject('Pedido recibido: '.$this->order->number)
            ->view('emails.orders.created-customer', [
                'order' => $this->order,
                'company' => $this->company,
                'buttonUrl' => $actionUrl,
            ]);
    }
}
