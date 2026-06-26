<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte ejecutivo IITEC</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
        .header { margin-bottom: 24px; }
        .eyebrow { text-transform: uppercase; letter-spacing: 0.18em; font-size: 10px; color: #64748b; }
        h1 { margin: 6px 0 4px; font-size: 26px; }
        h2 { margin: 0 0 10px; font-size: 16px; }
        .muted { color: #64748b; }
        .grid { width: 100%; border-collapse: separate; border-spacing: 12px; margin: 0 -12px 16px; }
        .card { border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; vertical-align: top; }
        .metric-label { font-size: 10px; text-transform: uppercase; color: #475569; }
        .metric-value { font-size: 20px; font-weight: bold; margin: 8px 0; }
        .pill { display: inline-block; padding: 4px 8px; border-radius: 999px; font-size: 10px; }
        .up { background: #dcfce7; color: #166534; }
        .down { background: #ffe4e6; color: #be123c; }
        .same { background: #e2e8f0; color: #334155; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th, td { border: 1px solid #e2e8f0; padding: 8px; text-align: left; }
        th { background: #f8fafc; font-size: 11px; }
        .section { margin-top: 22px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="eyebrow">IITEC</div>
        <h1>Reporte ejecutivo</h1>
        <p class="muted">Periodo: {{ $report['filters']['label'] }} | {{ \Carbon\CarbonImmutable::parse($report['filters']['date_from'])->format('d/m/Y') }} - {{ \Carbon\CarbonImmutable::parse($report['filters']['date_to'])->format('d/m/Y') }}</p>
        <p class="muted">Comparado con: {{ $report['filters']['previous_label'] }} | Generado: {{ $report['export']['generated_at']->format('d/m/Y H:i') }}</p>
    </div>

    <table class="grid">
        <tr>
            @foreach (collect($report['metric_cards'])->filter(fn ($metric) => $metric['value'] !== null)->take(4) as $metric)
                <td class="card">
                    <div class="metric-label">{{ $metric['label'] }}</div>
                    <div class="metric-value">{{ $metric['value'] }}</div>
                    @if (! empty($metric['comparison']))
                        <span class="pill {{ $metric['comparison']['direction'] }}">{{ $metric['comparison']['label'] }} {{ number_format((float) $metric['comparison']['percentage'], 2) }}%</span>
                    @endif
                </td>
            @endforeach
        </tr>
        <tr>
            @foreach (collect($report['metric_cards'])->filter(fn ($metric) => $metric['value'] !== null)->slice(4, 4) as $metric)
                <td class="card">
                    <div class="metric-label">{{ $metric['label'] }}</div>
                    <div class="metric-value">{{ $metric['value'] }}</div>
                    @if (! empty($metric['comparison']))
                        <span class="pill {{ $metric['comparison']['direction'] }}">{{ $metric['comparison']['label'] }} {{ number_format((float) $metric['comparison']['percentage'], 2) }}%</span>
                    @endif
                </td>
            @endforeach
        </tr>
    </table>

    @if ($report['export']['sections']['sales_by_day'])
        <div class="section">
            <h2>Ventas por dia</h2>
            <table>
                <thead>
                    <tr><th>Fecha</th><th>Ventas</th></tr>
                </thead>
                <tbody>
                    @foreach ($report['charts']['sales_by_day']['labels'] as $index => $label)
                        <tr>
                            <td>{{ $label }}</td>
                            <td>S/ {{ number_format((float) ($report['charts']['sales_by_day']['datasets'][0]['data'][$index] ?? 0), 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($report['export']['sections']['orders_by_status'])
        <div class="section">
            <h2>Pedidos por estado</h2>
            <table>
                <thead>
                    <tr><th>Estado</th><th>Total</th></tr>
                </thead>
                <tbody>
                    @foreach ($report['charts']['orders_by_status']['labels'] as $index => $label)
                        <tr>
                            <td>{{ $label }}</td>
                            <td>{{ $report['charts']['orders_by_status']['datasets'][0]['data'][$index] ?? 0 }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($report['export']['sections']['payments_by_status'])
        <div class="section">
            <h2>Pagos por estado</h2>
            <table>
                <thead>
                    <tr><th>Estado</th><th>Total</th></tr>
                </thead>
                <tbody>
                    @foreach ($report['charts']['payments_by_status']['labels'] as $index => $label)
                        <tr>
                            <td>{{ $label }}</td>
                            <td>{{ $report['charts']['payments_by_status']['datasets'][0]['data'][$index] ?? 0 }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($report['export']['sections']['top_products'])
        <div class="section">
            <h2>Top productos vendidos</h2>
            <table>
                <thead>
                    <tr><th>Producto</th><th>Unidades</th><th>Ingreso</th></tr>
                </thead>
                <tbody>
                    @foreach ($report['top_products'] as $row)
                        <tr>
                            <td>{{ $row->product_name }}</td>
                            <td>{{ $row->quantity_sold }}</td>
                            <td>{{ $report['visibility']['financial'] ? 'S/ '.number_format((float) $row->revenue, 2) : 'Restringido' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($report['export']['sections']['top_categories'])
        <div class="section">
            <h2>Top categorias vendidas</h2>
            <table>
                <thead>
                    <tr><th>Categoria</th><th>Unidades</th><th>Ingreso</th></tr>
                </thead>
                <tbody>
                    @foreach ($report['top_categories'] as $row)
                        <tr>
                            <td>{{ $row->category_name }}</td>
                            <td>{{ $row->quantity_sold }}</td>
                            <td>{{ $report['visibility']['financial'] ? 'S/ '.number_format((float) $row->revenue, 2) : 'Restringido' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($report['export']['sections']['top_customers'])
        <div class="section">
            <h2>Clientes con mas compras</h2>
            <table>
                <thead>
                    <tr><th>Cliente</th><th>Correo</th><th>Pedidos</th><th>Total</th></tr>
                </thead>
                <tbody>
                    @foreach ($report['top_customers'] as $row)
                        <tr>
                            <td>{{ $row->customer_name }}</td>
                            <td>{{ $row->customer_email }}</td>
                            <td>{{ $row->orders_count }}</td>
                            <td>{{ $report['visibility']['financial'] ? 'S/ '.number_format((float) $row->total_spent, 2) : 'Restringido' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($report['export']['sections']['low_stock_products'])
        <div class="section">
            <h2>Productos con bajo stock</h2>
            <table>
                <thead>
                    <tr><th>Producto</th><th>SKU</th><th>Stock</th><th>Minimo</th></tr>
                </thead>
                <tbody>
                    @foreach ($report['low_stock_products_records'] as $row)
                        <tr>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->sku }}</td>
                            <td>{{ $row->stock }}</td>
                            <td>{{ $row->min_stock }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</body>
</html>
