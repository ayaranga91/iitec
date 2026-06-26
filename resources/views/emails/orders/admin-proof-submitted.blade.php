@include('emails.layout', [
    'subject' => 'Comprobante recibido: '.$order->number,
    'company' => $company,
    'kicker' => 'Comprobante enviado',
    'heading' => 'Un cliente subio un comprobante de pago',
    'summary' => 'El pedido requiere revision administrativa del comprobante para aprobar o rechazar el pago.',
    'order' => $order,
    'buttonUrl' => $buttonUrl,
    'buttonLabel' => 'Revisar comprobante',
    'bodyLines' => [
        'Metodo: '.str_replace('_', ' ', $proof->payment_method),
        'Operacion: '.($proof->operation_number ?: 'No registrada'),
    ],
])
