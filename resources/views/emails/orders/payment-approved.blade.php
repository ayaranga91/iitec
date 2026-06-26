@include('emails.layout', [
    'subject' => 'Pago aprobado: '.$order->number,
    'company' => $company,
    'kicker' => 'Pago aprobado',
    'heading' => 'Tu pago fue validado correctamente',
    'summary' => 'Confirmamos el comprobante y el pedido ya continua con el siguiente paso operativo.',
    'order' => $order,
    'buttonUrl' => $buttonUrl,
    'buttonLabel' => 'Ver pedido',
    'bodyLines' => [
        'Si necesitas soporte adicional, puedes responder a este correo o contactarnos por nuestros canales oficiales.',
    ],
])
