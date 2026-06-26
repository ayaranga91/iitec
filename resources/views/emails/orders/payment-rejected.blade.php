@include('emails.layout', [
    'subject' => 'Pago rechazado: '.$order->number,
    'company' => $company,
    'kicker' => 'Pago rechazado',
    'heading' => 'Tu comprobante necesita una nueva revision',
    'summary' => 'Encontramos una observacion en el comprobante enviado. Puedes revisar el detalle y reenviarlo cuando corresponda.',
    'order' => $order,
    'buttonUrl' => $buttonUrl,
    'buttonLabel' => 'Revisar pedido',
    'bodyLines' => [
        'Motivo registrado: '.($proof->admin_note ?: 'No se proporciono detalle adicional.'),
    ],
])
