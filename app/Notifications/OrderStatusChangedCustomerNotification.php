<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChangedCustomerNotification extends Notification implements ShouldQueue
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
            ? route('customer.orders.tracking')
            : route('home');
        $isCancelled = $this->order->status === Order::STATUS_CANCELLED;

        return (new MailMessage)
            ->subject(($isCancelled ? 'Pedido cancelado: ' : 'Actualizacion de pedido: ').$this->order->number)
            ->view('emails.orders.status-changed', [
                'subject' => ($isCancelled ? 'Pedido cancelado: ' : 'Actualizacion de pedido: ').$this->order->number,
                'heading' => $isCancelled ? 'Tu pedido fue cancelado' : 'El estado de tu pedido fue actualizado',
                'summary' => $isCancelled
                    ? 'El pedido fue cancelado. Si necesitas asistencia adicional, nuestro equipo puede ayudarte.'
                    : 'Registramos un cambio en el flujo de tu pedido y te compartimos el estado actual.',
                'order' => $this->order,
                'company' => $this->company,
                'buttonUrl' => $actionUrl,
                'buttonLabel' => $isCancelled ? 'Ver detalle' : 'Ver seguimiento',
                'bodyLines' => $isCancelled
                    ? ['Puedes comunicarte con nuestro equipo si deseas retomar la compra o resolver alguna duda.']
                    : ['Nuevo estado del pedido: '.ucfirst($this->order->status)],
            ]);
    }
}
