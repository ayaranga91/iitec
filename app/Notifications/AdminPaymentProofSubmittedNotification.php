<?php

namespace App\Notifications;

use App\Models\PaymentProof;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminPaymentProofSubmittedNotification extends Notification implements ShouldQueue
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

        return (new MailMessage)
            ->subject('Nuevo comprobante recibido: '.$order->number)
            ->view('emails.orders.admin-proof-submitted', [
                'order' => $order,
                'proof' => $this->proof,
                'company' => $this->company,
                'buttonUrl' => route('admin.payments.show', $this->proof),
            ]);
    }
}
