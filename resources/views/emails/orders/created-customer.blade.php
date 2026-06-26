@include('emails.layout', [
    'subject' => 'Pedido recibido: '.$order->number,
    'company' => $company,
    'kicker' => 'Pedido creado',
    'heading' => 'Recibimos tu pedido correctamente',
    'summary' => 'Tu pedido ya fue registrado en IITEC. Te mantendremos informado sobre el pago, la preparacion y cualquier cambio relevante.',
    'order' => $order,
    'buttonUrl' => $buttonUrl,
    'buttonLabel' => 'Ver pedido',
    'bodyLines' => [
        'Nuestro equipo revisara el pedido y te notificara cualquier actualizacion importante.',
    ],
])
