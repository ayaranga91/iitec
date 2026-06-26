<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderCancelledCustomerNotification extends Notification implements ShouldQueue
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
            ->view('emails.orders.status-changed', [
                'subject' => 'Pedido cancelado: '.$this->order->number,
                'heading' => 'Tu pedido fue cancelado',
                'summary' => 'El pedido ha sido cancelado y el equipo de IITEC queda disponible para ayudarte con una nueva compra o aclaracion.',
                'order' => $this->order,
                'company' => $this->company,
                'buttonUrl' => $actionUrl,
                'buttonLabel' => 'Ver pedido',
                'bodyLines' => ['Si necesitas ayuda adicional, responde a este correo o contacta a nuestro equipo.'],
            ]);
    }
}
