<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comprobante {{ $order->number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; margin: 0; background: #f8fafc; }
        .page { max-width: 960px; margin: 0 auto; padding: 32px 24px 48px; background: #ffffff; }
        .actions { display: {{ $isPdf ? 'none' : 'flex' }}; justify-content: flex-end; gap: 12px; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 10px 16px; border-radius: 999px; text-decoration: none; font-size: 13px; font-weight: 700; }
        .btn-primary { background: #0f172a; color: #ffffff; }
        .btn-secondary { border: 1px solid #cbd5e1; color: #334155; }
        .header { display: table; width: 100%; border-bottom: 1px solid #e2e8f0; padding-bottom: 20px; margin-bottom: 24px; }
        .header-left, .header-right { display: table-cell; vertical-align: top; }
        .header-right { text-align: right; }
        .logo { max-height: 56px; max-width: 180px; margin-bottom: 12px; }
        .eyebrow { text-transform: uppercase; letter-spacing: 0.18em; font-size: 10px; color: #64748b; }
        h1 { margin: 8px 0 4px; font-size: 28px; }
        h2 { margin: 0 0 12px; font-size: 16px; }
        p { margin: 0 0 4px; font-size: 12px; }
        .muted { color: #64748b; }
        .grid { width: 100%; border-collapse: separate; border-spacing: 16px; margin: 0 -16px 24px; }
        .card { border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; vertical-align: top; background: #fff; }
        .pill { display: inline-block; padding: 6px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; margin-left: 8px; }
        .pill-order { background: #ffedd5; color: #9a3412; }
        .pill-payment { background: #dbeafe; color: #1d4ed8; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 12px 10px; text-align: left; font-size: 12px; vertical-align: top; }
        th { background: #f8fafc; font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #475569; }
        .text-right { text-align: right; }
        .totals { width: 320px; margin-left: auto; margin-top: 20px; }
        .totals td { border-bottom: none; padding: 6px 0; }
        .total-row td { border-top: 1px solid #cbd5e1; padding-top: 10px; font-size: 16px; font-weight: 700; }
        .section { margin-top: 26px; }
        @media print {
            body { background: #fff; }
            .page { max-width: none; padding: 0; }
            .actions { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="actions">
            <button onclick="window.print()" class="btn btn-secondary" type="button">Imprimir</button>
            <a href="{{ url()->previous() }}" class="btn btn-primary">Volver</a>
        </div>

        <div class="header">
            <div class="header-left">
                @if ($logoDataUri)
                    <img src="{{ $logoDataUri }}" alt="Logo {{ $company['trade_name'] }}" class="logo">
                @endif
                <div class="eyebrow">IITEC</div>
                <h1>Comprobante de pedido</h1>
                <p class="muted">{{ $company['trade_name'] }}</p>
                @if ($company['ruc'])
                    <p class="muted">RUC: {{ $company['ruc'] }}</p>
                @endif
                @if ($company['full_address'])
                    <p class="muted">{{ $company['full_address'] }}</p>
                @endif
                <p class="muted">{{ $company['phone'] }} | {{ $company['main_email'] }}</p>
            </div>
            <div class="header-right">
                <div class="eyebrow">Pedido</div>
                <h2>{{ $order->number }}</h2>
                <p>Fecha: {{ optional($order->placed_at)->format('d/m/Y H:i') }}</p>
                <p>
                    Estado:
                    <span class="pill pill-order">{{ $order->status_label }}</span>
                </p>
                <p style="margin-top: 8px;">
                    Pago:
                    <span class="pill pill-payment">{{ $order->payment_status_label }}</span>
                </p>
            </div>
        </div>

        <table class="grid">
            <tr>
                <td class="card">
                    <h2>Cliente</h2>
                    <p><strong>{{ $order->customer_name }}</strong></p>
                    <p>{{ $order->customer_email }}</p>
                    <p>{{ trim(($order->document_type ? $order->document_type.' ' : '').$order->document_number) ?: 'Sin documento' }}</p>
                    <p>{{ $order->phone ?: 'Sin telefono' }}</p>
                </td>
                <td class="card">
                    <h2>Entrega y pago</h2>
                    <p><strong>Comprobante:</strong> {{ $order->receipt_label ?: 'No definido' }}</p>
                    <p><strong>Documento fiscal:</strong> {{ trim(($order->tipo_documento ? $order->tipo_documento.' ' : '').$order->numero_documento) ?: 'Sin documento' }}</p>
                    @if ($order->tipo_comprobante === 'factura')
                        <p><strong>Razon social:</strong> {{ $order->razon_social ?: 'No registrada' }}</p>
                        <p><strong>Nombre comercial:</strong> {{ $order->nombre_comercial ?: 'No registrado' }}</p>
                        <p><strong>Direccion fiscal:</strong> {{ $order->direccion_fiscal ?: 'No registrada' }}</p>
                    @endif
                    <p><strong>Entrega:</strong> {{ $order->shipping_method_name ?: str_replace('_', ' ', $order->delivery_method) }}</p>
                    <p><strong>Zona:</strong> {{ $order->shipping_zone_name ?: ($order->delivery_method === 'recojo_tienda' ? 'Recojo en tienda' : 'Zona general') }}</p>
                    <p><strong>Estimado:</strong> {{ $order->delivery_estimate ?: 'Por confirmar' }}</p>
                    <p><strong>Pago:</strong> {{ str_replace('_', ' ', $order->payment_method) }}</p>
                    <p><strong>Direccion:</strong> {{ $order->shippingAddress?->single_line ?: $order->address_line_1 ?: 'Recojo en tienda' }}</p>
                </td>
            </tr>
        </table>

        <div class="section">
            <h2>Productos</h2>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>SKU</th>
                        <th class="text-right">Cantidad</th>
                        <th class="text-right">Precio</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->product_name }}</strong>
                                @if ($item->variant_name)
                                    <div class="muted">Variante: {{ $item->variant_name }}</div>
                                @endif
                            </td>
                            <td>
                                {{ $item->variant_sku ?: $item->product_sku }}
                                @if ($item->variant_sku)
                                    <div class="muted">Base: {{ $item->product_sku }}</div>
                                @endif
                            </td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="text-right">S/ {{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="text-right">S/ {{ number_format((float) $item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <table class="totals">
                <tr>
                    <td>Subtotal</td>
                    <td class="text-right">S/ {{ number_format((float) $order->subtotal, 2) }}</td>
                </tr>
                @if ((float) $order->discount_total > 0)
                    <tr>
                        <td>Descuento{{ $order->coupon_code ? ' ('.$order->coupon_code.')' : '' }}</td>
                        <td class="text-right">- S/ {{ number_format((float) $order->discount_total, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td>Envio</td>
                    <td class="text-right">S/ {{ number_format((float) $order->shipping, 2) }}</td>
                </tr>
                <tr>
                    <td>IGV</td>
                    <td class="text-right">S/ {{ number_format((float) $order->tax, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td>Total</td>
                    <td class="text-right">S/ {{ number_format((float) $order->total, 2) }}</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
