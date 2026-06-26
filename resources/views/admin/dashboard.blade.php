<x-app-layout>
    <x-slot name="header">
        <div class="mt-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-950">Dashboard ejecutivo</h1>
                <p class="mt-2 text-sm text-slate-500">Analiza ventas, conversion, pedidos, pagos e inventario desde una sola vista.</p>
            </div>
        </div>
    </x-slot>

    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    @endpush

    @php
        $comparisonStyles = [
            'up' => 'bg-emerald-100 text-emerald-700',
            'down' => 'bg-rose-100 text-rose-700',
            'same' => 'bg-slate-200 text-slate-700',
        ];
    @endphp

    <div class="panel-shell space-y-6">
        <section class="card-panel p-6">
            <div class="flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">
                <div class="space-y-3">
                    <div>
                        <p class="section-kicker">Filtro activo</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-950">{{ $filters['label'] }}</h2>
                        <p class="mt-2 text-sm text-slate-500">Desde {{ \Carbon\CarbonImmutable::parse($filters['date_from'])->format('d/m/Y') }} hasta {{ \Carbon\CarbonImmutable::parse($filters['date_to'])->format('d/m/Y') }}</p>
                        <p class="mt-1 text-xs uppercase tracking-[0.28em] text-slate-400">Comparado con {{ $filters['previous_label'] }}</p>
                    </div>

                    @if (! empty($exportRoutes))
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ $exportRoutes['csv'] }}" class="btn-secondary">Exportar CSV</a>
                            <a href="{{ $exportRoutes['pdf'] }}" class="btn-primary">Exportar PDF</a>
                        </div>
                    @endif
                </div>

                <form method="GET" class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                    <select name="preset" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                        @foreach ($filters['presets'] as $key => $label)
                            <option value="{{ $key }}" @selected($filters['preset'] === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="date_from" value="{{ request('date_from', $filters['date_from']) }}" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <input type="date" name="date_to" value="{{ request('date_to', $filters['date_to']) }}" class="rounded-2xl border border-stone-300 px-4 py-3 text-sm">
                    <button class="btn-primary" type="submit">Aplicar filtro</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Limpiar</a>
                </form>
            </div>
        </section>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($metrics as $metric)
                @if ($metric['value'] !== null)
                    <div class="card-panel p-6">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $metric['accent'] }}">{{ $metric['label'] }}</span>
                        <p class="mt-4 text-3xl font-black text-slate-950">{{ $metric['value'] }}</p>

                        @if (! empty($metric['comparison']))
                            <div class="mt-4 flex items-center justify-between gap-3 rounded-2xl bg-stone-50 px-4 py-3 text-sm">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $comparisonStyles[$metric['comparison']['direction']] }}">
                                    {{ $metric['comparison']['label'] }} {{ number_format((float) $metric['comparison']['percentage'], 2) }}%
                                </span>
                                <span class="text-slate-500">Periodo anterior: {{ $metric['comparison']['previous'] }}</span>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            @if ($visibility['financial'])
                <section class="card-panel p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-black text-slate-950">Ventas por dia</h2>
                            <p class="mt-2 text-sm text-slate-500">Comportamiento diario de ingresos en el rango seleccionado.</p>
                        </div>
                    </div>
                    <div class="mt-6 h-80">
                        <canvas id="salesByDayChart"></canvas>
                    </div>
                </section>
            @endif

            @if ($visibility['orders'])
                <section class="card-panel p-6">
                    <div>
                        <h2 class="text-lg font-black text-slate-950">Pedidos por estado</h2>
                        <p class="mt-2 text-sm text-slate-500">Distribucion del pipeline comercial durante el periodo analizado.</p>
                    </div>
                    <div class="mt-6 h-80">
                        <canvas id="ordersByStatusChart"></canvas>
                    </div>
                </section>
            @endif
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            @if ($visibility['payments'])
                <section class="card-panel p-6">
                    <div>
                        <h2 class="text-lg font-black text-slate-950">Pagos por estado</h2>
                        <p class="mt-2 text-sm text-slate-500">Revision del avance de comprobantes y validaciones.</p>
                    </div>
                    <div class="mt-6 h-80">
                        <canvas id="paymentsByStatusChart"></canvas>
                    </div>
                </section>
            @endif

            @if ($visibility['catalog_insights'])
                <section class="card-panel p-6">
                    <div>
                        <h2 class="text-lg font-black text-slate-950">Top 5 productos vendidos</h2>
                        <p class="mt-2 text-sm text-slate-500">Ranking de productos con mayor volumen de unidades.</p>
                    </div>
                    <div class="mt-6 h-80">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                </section>
            @endif
        </div>

        @if ($visibility['catalog_insights'])
            <section class="card-panel p-6">
                <div>
                    <h2 class="text-lg font-black text-slate-950">Top 5 categorias vendidas</h2>
                    <p class="mt-2 text-sm text-slate-500">Categorias con mejor salida comercial dentro del rango.</p>
                </div>
                <div class="mt-6 h-80">
                    <canvas id="topCategoriesChart"></canvas>
                </div>
            </section>
        @endif

        <div class="grid gap-6 xl:grid-cols-2">
            @if ($visibility['orders'])
                <section class="card-panel overflow-hidden">
                    <div class="border-b border-stone-200 px-6 py-5">
                        <h2 class="text-lg font-black text-slate-950">Clientes con mas compras</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-stone-200 text-sm">
                            <thead class="bg-stone-50 text-left text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Cliente</th>
                                    <th class="px-6 py-4 font-semibold">Correo</th>
                                    <th class="px-6 py-4 font-semibold">Pedidos</th>
                                    @if ($visibility['financial'])
                                        <th class="px-6 py-4 font-semibold">Total</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200">
                                @forelse ($topCustomers as $customer)
                                    <tr>
                                        <td class="px-6 py-4 font-semibold text-slate-950">{{ $customer->customer_name }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ $customer->customer_email }}</td>
                                        <td class="px-6 py-4 text-slate-900">{{ $customer->orders_count }}</td>
                                        @if ($visibility['financial'])
                                            <td class="px-6 py-4 font-semibold text-slate-900">S/ {{ number_format((float) $customer->total_spent, 2) }}</td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr><td colspan="{{ $visibility['financial'] ? '4' : '3' }}" class="px-6 py-10 text-center text-slate-500">No hay clientes destacados en este rango.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            @if ($visibility['catalog_insights'])
                <section class="card-panel overflow-hidden">
                    <div class="border-b border-stone-200 px-6 py-5">
                        <h2 class="text-lg font-black text-slate-950">Productos mas vendidos</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-stone-200 text-sm">
                            <thead class="bg-stone-50 text-left text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Producto</th>
                                    <th class="px-6 py-4 font-semibold">Unidades</th>
                                    @if ($visibility['financial'])
                                        <th class="px-6 py-4 font-semibold">Ingreso</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200">
                                @forelse ($topProducts as $product)
                                    <tr>
                                        <td class="px-6 py-4 font-semibold text-slate-950">{{ $product->product_name }}</td>
                                        <td class="px-6 py-4 text-slate-900">{{ $product->quantity_sold }}</td>
                                        @if ($visibility['financial'])
                                            <td class="px-6 py-4 font-semibold text-slate-900">S/ {{ number_format((float) $product->revenue, 2) }}</td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr><td colspan="{{ $visibility['financial'] ? '3' : '2' }}" class="px-6 py-10 text-center text-slate-500">No hay productos vendidos en este rango.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            @if ($visibility['catalog_insights'])
                <section class="card-panel overflow-hidden">
                    <div class="border-b border-stone-200 px-6 py-5">
                        <h2 class="text-lg font-black text-slate-950">Categorias mas vendidas</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-stone-200 text-sm">
                            <thead class="bg-stone-50 text-left text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Categoria</th>
                                    <th class="px-6 py-4 font-semibold">Unidades</th>
                                    @if ($visibility['financial'])
                                        <th class="px-6 py-4 font-semibold">Ingreso</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200">
                                @forelse ($topCategories as $category)
                                    <tr>
                                        <td class="px-6 py-4 font-semibold text-slate-950">{{ $category->category_name }}</td>
                                        <td class="px-6 py-4 text-slate-900">{{ $category->quantity_sold }}</td>
                                        @if ($visibility['financial'])
                                            <td class="px-6 py-4 font-semibold text-slate-900">S/ {{ number_format((float) $category->revenue, 2) }}</td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr><td colspan="{{ $visibility['financial'] ? '3' : '2' }}" class="px-6 py-10 text-center text-slate-500">No hay categorias con ventas en este rango.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            @if ($visibility['inventory'])
                <section class="card-panel overflow-hidden">
                    <div class="border-b border-stone-200 px-6 py-5">
                        <h2 class="text-lg font-black text-slate-950">Productos con bajo stock</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-stone-200 text-sm">
                            <thead class="bg-stone-50 text-left text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Producto</th>
                                    <th class="px-6 py-4 font-semibold">SKU</th>
                                    <th class="px-6 py-4 font-semibold">Stock</th>
                                    <th class="px-6 py-4 font-semibold">Alerta</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200">
                                @forelse ($lowStockProducts as $product)
                                    <tr class="{{ $product->stock <= 0 ? 'bg-rose-50/40' : 'bg-amber-50/40' }}">
                                        <td class="px-6 py-4 font-semibold text-slate-950">{{ $product->name }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ $product->sku }}</td>
                                        <td class="px-6 py-4 text-slate-900">{{ $product->stock }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $product->stock <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                                {{ $product->stock <= 0 ? 'Sin stock' : 'Stock bajo' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-10 text-center text-slate-500">No hay alertas de stock.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            @if ($visibility['orders'])
                <section class="card-panel overflow-hidden">
                    <div class="border-b border-stone-200 px-6 py-5">
                        <h2 class="text-lg font-black text-slate-950">Ultimos pedidos</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-stone-200 text-sm">
                            <thead class="bg-stone-50 text-left text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Pedido</th>
                                    <th class="px-6 py-4 font-semibold">Cliente</th>
                                    <th class="px-6 py-4 font-semibold">Estado</th>
                                    <th class="px-6 py-4 font-semibold">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200">
                                @forelse ($latestOrders as $order)
                                    <tr>
                                        <td class="px-6 py-4 font-semibold text-slate-950">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="hover:text-orange-600">{{ $order->number }}</a>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">{{ $order->customer_name }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col gap-2">
                                                <x-order-status-badge :status="$order->status" />
                                                <x-payment-status-badge :status="$order->payment_status" />
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-slate-900">S/ {{ number_format((float) $order->total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-10 text-center text-slate-500">No hay pedidos recientes.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            @if ($visibility['payments'])
                <section class="card-panel overflow-hidden">
                    <div class="border-b border-stone-200 px-6 py-5">
                        <h2 class="text-lg font-black text-slate-950">Pagos pendientes</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-stone-200 text-sm">
                            <thead class="bg-stone-50 text-left text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Pedido</th>
                                    <th class="px-6 py-4 font-semibold">Metodo</th>
                                    <th class="px-6 py-4 font-semibold">Estado</th>
                                    <th class="px-6 py-4 font-semibold">Accion</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200">
                                @forelse ($pendingPayments as $proof)
                                    <tr class="bg-amber-50/40">
                                        <td class="px-6 py-4 font-semibold text-slate-950">{{ $proof->order?->number }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ str_replace('_', ' ', $proof->payment_method) }}</td>
                                        <td class="px-6 py-4"><x-payment-status-badge :status="$proof->status" /></td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('admin.payments.show', $proof) }}" class="font-semibold text-orange-600 hover:text-orange-700">Revisar</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-10 text-center text-slate-500">No hay pagos pendientes.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        </div>

        @if ($visibility['inventory'])
            <section class="card-panel overflow-hidden">
                <div class="border-b border-stone-200 px-6 py-5">
                    <h2 class="text-lg font-black text-slate-950">Ultimos movimientos de inventario</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-slate-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Producto</th>
                                <th class="px-6 py-4 font-semibold">Tipo</th>
                                <th class="px-6 py-4 font-semibold">Cantidad</th>
                                <th class="px-6 py-4 font-semibold">Motivo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @forelse ($latestInventoryMovements as $movement)
                                <tr>
                                    <td class="px-6 py-4 font-semibold text-slate-950">{{ $movement->product?->name ?? 'Producto eliminado' }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $movement->type === 'exit' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ $movement->type === 'exit' ? 'Salida' : 'Entrada' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-900">{{ $movement->quantity }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $movement->reason }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-10 text-center text-slate-500">No hay movimientos recientes.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        @if ($visibility['queues'] && $queueState)
            <section class="card-panel p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-black text-slate-950">Estado de colas</h2>
                        <p class="mt-2 text-sm text-slate-500">Supervisa jobs pendientes y fallidos del sistema.</p>
                    </div>
                    <a href="{{ route('admin.queues.index') }}" class="btn-secondary">Ver colas</a>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div class="rounded-3xl border border-stone-200 p-5">
                        <p class="text-sm font-semibold text-slate-500">Jobs pendientes</p>
                        <p class="mt-3 text-3xl font-black text-slate-950">{{ $queueState['pending_jobs'] }}</p>
                    </div>
                    <div class="rounded-3xl border border-rose-200 bg-rose-50 p-5">
                        <p class="text-sm font-semibold text-rose-700">Jobs fallidos</p>
                        <p class="mt-3 text-3xl font-black text-rose-800">{{ $queueState['failed_jobs'] }}</p>
                    </div>
                </div>
            </section>
        @endif
    </div>

    @if ($visibility['financial'] || $visibility['orders'] || $visibility['payments'] || $visibility['catalog_insights'])
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const charts = @json($charts);

                const renderChart = (id, type, config = {}) => {
                    const element = document.getElementById(id);
                    if (!element || !charts[config.key] || charts[config.key].labels.length === 0) {
                        return;
                    }

                    new Chart(element, {
                        type,
                        data: charts[config.key],
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: config.legend ?? true,
                                },
                            },
                            scales: type === 'bar' || type === 'line' ? {
                                y: {
                                    beginAtZero: true,
                                },
                            } : {},
                        },
                    });
                };

                renderChart('salesByDayChart', 'line', { key: 'sales_by_day', legend: false });
                renderChart('ordersByStatusChart', 'doughnut', { key: 'orders_by_status' });
                renderChart('paymentsByStatusChart', 'doughnut', { key: 'payments_by_status' });
                renderChart('topProductsChart', 'bar', { key: 'top_products', legend: false });
                renderChart('topCategoriesChart', 'bar', { key: 'top_categories', legend: false });
            });
        </script>
    @endif
</x-app-layout>
