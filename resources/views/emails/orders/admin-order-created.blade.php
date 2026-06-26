@include('emails.layout', [
    'subject' => 'Nuevo pedido: '.$order->number,
    'company' => $company,
    'kicker' => 'Nuevo pedido',
    'heading' => 'Se registro un nuevo pedido en la tienda',
    'summary' => 'Hay una nueva compra que requiere seguimiento operativo y validacion del flujo comercial.',
    'order' => $order,
    'buttonUrl' => $buttonUrl,
    'buttonLabel' => 'Revisar pedido',
    'bodyLines' => [
        'Revisa el detalle del cliente, los items y el estado de pago para continuar el proceso.',
    ],
])
