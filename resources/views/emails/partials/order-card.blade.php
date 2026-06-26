<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border:1px solid #e7e5e4;border-radius:18px;overflow:hidden;background:#fafaf9;">
    <tr>
        <td style="padding:18px 20px;border-bottom:1px solid #e7e5e4;">
            <p style="margin:0;font-size:13px;color:#78716c;text-transform:uppercase;letter-spacing:0.14em;font-weight:700;">Resumen del pedido</p>
            <p style="margin:8px 0 0;font-size:20px;font-weight:800;color:#0f172a;">{{ $order->number }}</p>
        </td>
    </tr>
    <tr>
        <td style="padding:20px;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                    <td style="padding:0 0 10px;font-size:14px;color:#475569;">Cliente</td>
                    <td style="padding:0 0 10px;font-size:14px;font-weight:700;color:#0f172a;" align="right">{{ $order->customer_name }}</td>
                </tr>
                <tr>
                    <td style="padding:0 0 10px;font-size:14px;color:#475569;">Estado del pedido</td>
                    <td style="padding:0 0 10px;font-size:14px;font-weight:700;color:#0f172a;" align="right">{{ ucfirst($order->status) }}</td>
                </tr>
                <tr>
                    <td style="padding:0 0 10px;font-size:14px;color:#475569;">Estado del pago</td>
                    <td style="padding:0 0 10px;font-size:14px;font-weight:700;color:#0f172a;" align="right">{{ ucfirst($order->payment_status) }}</td>
                </tr>
                <tr>
                    <td style="padding:0 0 10px;font-size:14px;color:#475569;">Metodo de pago</td>
                    <td style="padding:0 0 10px;font-size:14px;font-weight:700;color:#0f172a;" align="right">{{ str_replace('_', ' ', $order->payment_method) }}</td>
                </tr>
                <tr>
                    <td style="padding:0 0 10px;font-size:14px;color:#475569;">Total</td>
                    <td style="padding:0 0 10px;font-size:16px;font-weight:800;color:#c2410c;" align="right">S/ {{ number_format((float) $order->total, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding:0;font-size:14px;color:#475569;">Contacto</td>
                    <td style="padding:0;font-size:14px;font-weight:700;color:#0f172a;" align="right">{{ $order->customer_email }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>
