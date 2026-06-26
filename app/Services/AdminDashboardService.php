<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\PaymentProof;
use App\Models\Product;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminDashboardService
{
    public function __construct(
        private readonly QueueMonitorService $queueMonitor,
    ) {
    }

    public function build(User $user, array $filters = []): array
    {
        $report = $this->buildReport($user, $filters);
        $filtersData = $report['filters'];
        $visibility = $report['visibility'];

        return [
            'filters' => $filtersData,
            'visibility' => $visibility,
            'metrics' => $report['metric_cards'],
            'latestOrders' => $report['latest_orders'],
            'pendingPayments' => $report['pending_payments_records'],
            'lowStockProducts' => $report['low_stock_products_records'],
            'latestInventoryMovements' => $report['latest_inventory_movements'],
            'topProducts' => $report['top_products'],
            'topCategories' => $report['top_categories'],
            'topCustomers' => $report['top_customers'],
            'charts' => $report['charts'],
            'queueState' => $report['queue_state'],
            'exportRoutes' => $this->exportRoutes($filtersData, $visibility),
        ];
    }

    public function buildReport(User $user, array $filters = []): array
    {
        $current = $this->resolveRange($filters);
        $previous = $this->previousRange($current);
        $visibility = $this->visibility($user);

        $currentMetrics = $this->metricsForRange($current['from'], $current['to']);
        $previousMetrics = $this->metricsForRange($previous['from'], $previous['to']);
        $comparisons = [
            'sales_total' => $this->comparison($currentMetrics['sales_total'], $previousMetrics['sales_total']),
            'orders_count' => $this->comparison($currentMetrics['orders_count'], $previousMetrics['orders_count']),
            'ticket_average' => $this->comparison($currentMetrics['ticket_average'], $previousMetrics['ticket_average']),
            'approved_payments' => $this->comparison($currentMetrics['approved_payments'], $previousMetrics['approved_payments']),
            'cancelled_orders' => $this->comparison($currentMetrics['cancelled_orders'], $previousMetrics['cancelled_orders']),
            'conversion_rate' => $this->comparison($currentMetrics['conversion_rate'], $previousMetrics['conversion_rate']),
        ];

        $topProducts = $visibility['catalog_insights'] ? $this->topProducts($current['from'], $current['to']) : collect();
        $topCategories = $visibility['catalog_insights'] ? $this->topCategories($current['from'], $current['to']) : collect();
        $topCustomers = $visibility['orders'] ? $this->topCustomers($current['from'], $current['to']) : collect();
        $lowStockProducts = $visibility['inventory'] ? $this->lowStockProducts() : collect();

        return [
            'filters' => [
                'preset' => $current['preset'],
                'date_from' => $current['from']->toDateString(),
                'date_to' => $current['to']->toDateString(),
                'presets' => [
                    'today' => 'Hoy',
                    'last_7_days' => 'Ultimos 7 dias',
                    'this_month' => 'Este mes',
                    'previous_month' => 'Mes anterior',
                    'custom' => 'Rango personalizado',
                ],
                'label' => $current['label'],
                'previous_label' => $previous['label'],
            ],
            'visibility' => $visibility,
            'metrics' => $currentMetrics,
            'comparisons' => $comparisons,
            'metric_cards' => [
                $this->metric('sales_total', 'Ventas totales', $visibility['financial'] ? $this->currency($currentMetrics['sales_total']) : null, 'bg-slate-950 text-white', $comparisons['sales_total']),
                $this->metric('orders_count', 'Cantidad de pedidos', $visibility['orders'] ? $currentMetrics['orders_count'] : null, 'bg-sky-100 text-sky-800', $comparisons['orders_count']),
                $this->metric('ticket_average', 'Ticket promedio', $visibility['financial'] ? $this->currency($currentMetrics['ticket_average']) : null, 'bg-indigo-100 text-indigo-800', $comparisons['ticket_average']),
                $this->metric('approved_payments', 'Pagos aprobados', $visibility['payments'] ? $currentMetrics['approved_payments'] : null, 'bg-emerald-100 text-emerald-800', $comparisons['approved_payments']),
                $this->metric('pending_payments', 'Pagos pendientes', $visibility['payments'] ? $currentMetrics['pending_payments'] : null, 'bg-orange-100 text-orange-800'),
                $this->metric('cancelled_orders', 'Pedidos cancelados', $visibility['orders'] ? $currentMetrics['cancelled_orders'] : null, 'bg-rose-100 text-rose-800', $comparisons['cancelled_orders']),
                $this->metric('conversion_rate', 'Conversion pendiente a pagado', $visibility['financial'] ? $this->percentage($currentMetrics['conversion_rate']) : null, 'bg-violet-100 text-violet-800', $comparisons['conversion_rate']),
                $this->metric('low_stock_products', 'Productos con bajo stock', $visibility['inventory'] ? $currentMetrics['low_stock_products'] : null, 'bg-amber-100 text-amber-800'),
            ],
            'charts' => [
                'sales_by_day' => $visibility['financial'] ? $this->salesSeries($current['from'], $current['to']) : ['labels' => [], 'datasets' => []],
                'orders_by_status' => $visibility['orders'] ? $this->ordersByStatus($current['from'], $current['to']) : ['labels' => [], 'datasets' => []],
                'payments_by_status' => $visibility['payments'] ? $this->paymentsByStatus($current['from'], $current['to']) : ['labels' => [], 'datasets' => []],
                'top_products' => $visibility['catalog_insights'] ? $this->barChartData($topProducts, 'product_name', 'quantity_sold', 'Top 5 productos') : ['labels' => [], 'datasets' => []],
                'top_categories' => $visibility['catalog_insights'] ? $this->barChartData($topCategories, 'category_name', 'quantity_sold', 'Top 5 categorias') : ['labels' => [], 'datasets' => []],
            ],
            'top_products' => $topProducts,
            'top_categories' => $topCategories,
            'top_customers' => $topCustomers,
            'low_stock_products_records' => $lowStockProducts,
            'latest_orders' => $visibility['orders'] ? Order::query()->latest('placed_at')->take(8)->get() : collect(),
            'pending_payments_records' => $visibility['payments']
                ? PaymentProof::query()
                    ->with('order')
                    ->whereIn('status', [PaymentProof::STATUS_PENDING, PaymentProof::STATUS_SENT])
                    ->latest()
                    ->take(8)
                    ->get()
                : collect(),
            'latest_inventory_movements' => $visibility['inventory']
                ? InventoryMovement::query()->with(['product', 'user'])->latest()->take(8)->get()
                : collect(),
            'queue_state' => $visibility['queues'] ? $this->queueMonitor->summary() : null,
            'export' => [
                'generated_at' => now(),
                'sections' => $this->exportSections($visibility),
            ],
        ];
    }

    private function visibility(User $user): array
    {
        $isFullAdmin = $user->hasAnyRole(['super_admin', 'admin']);
        $isSales = $user->hasRole('ventas');
        $isWarehouse = $user->hasRole('almacen');
        $isMarketing = $user->hasRole('marketing');

        return [
            'full_admin' => $isFullAdmin,
            'financial' => $isFullAdmin || $isSales,
            'orders' => $isFullAdmin || $isSales,
            'payments' => $isFullAdmin || $isSales,
            'inventory' => $isFullAdmin || $isWarehouse,
            'catalog_insights' => $isFullAdmin || $isSales || $isMarketing,
            'queues' => $isFullAdmin,
            'can_export' => $isFullAdmin || $isSales || $isWarehouse || $isMarketing,
        ];
    }

    private function exportSections(array $visibility): array
    {
        return [
            'executive_summary' => $visibility['financial'] || $visibility['orders'] || $visibility['inventory'] || $visibility['catalog_insights'],
            'sales_by_day' => $visibility['financial'],
            'orders_by_status' => $visibility['orders'],
            'payments_by_status' => $visibility['payments'],
            'top_products' => $visibility['catalog_insights'],
            'top_categories' => $visibility['catalog_insights'],
            'top_customers' => $visibility['orders'],
            'low_stock_products' => $visibility['inventory'],
            'inventory_movements' => $visibility['inventory'],
        ];
    }

    private function exportRoutes(array $filters, array $visibility): array
    {
        if (! $visibility['can_export']) {
            return [];
        }

        $query = http_build_query([
            'preset' => $filters['preset'],
            'date_from' => $filters['date_from'],
            'date_to' => $filters['date_to'],
        ]);

        return [
            'csv' => route('admin.dashboard.export.csv').'?'.$query,
            'pdf' => route('admin.dashboard.export.pdf').'?'.$query,
        ];
    }

    private function resolveRange(array $filters): array
    {
        $now = CarbonImmutable::now();
        $preset = $filters['preset'] ?? 'today';

        return match ($preset) {
            'last_7_days' => [
                'preset' => $preset,
                'from' => $now->subDays(6)->startOfDay(),
                'to' => $now->endOfDay(),
                'label' => 'Ultimos 7 dias',
            ],
            'this_month' => [
                'preset' => $preset,
                'from' => $now->startOfMonth(),
                'to' => $now->endOfDay(),
                'label' => 'Este mes',
            ],
            'previous_month' => [
                'preset' => $preset,
                'from' => $now->subMonthNoOverflow()->startOfMonth(),
                'to' => $now->subMonthNoOverflow()->endOfMonth(),
                'label' => 'Mes anterior',
            ],
            'custom' => [
                'preset' => $preset,
                'from' => CarbonImmutable::parse($filters['date_from'] ?? $now->toDateString())->startOfDay(),
                'to' => CarbonImmutable::parse($filters['date_to'] ?? $now->toDateString())->endOfDay(),
                'label' => 'Rango personalizado',
            ],
            default => [
                'preset' => 'today',
                'from' => $now->startOfDay(),
                'to' => $now->endOfDay(),
                'label' => 'Hoy',
            ],
        };
    }

    private function previousRange(array $current): array
    {
        if ($current['preset'] === 'previous_month') {
            $from = $current['from']->subMonthNoOverflow()->startOfMonth();
            $to = $current['from']->subMonthNoOverflow()->endOfMonth();

            return [
                'from' => $from,
                'to' => $to,
                'label' => 'Mes previo',
            ];
        }

        $days = $current['from']->startOfDay()->diffInDays($current['to']->startOfDay()) + 1;
        $to = $current['from']->subDay()->endOfDay();
        $from = $to->subDays($days - 1)->startOfDay();

        return [
            'from' => $from,
            'to' => $to,
            'label' => 'Periodo anterior',
        ];
    }

    private function metricsForRange(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $orderRangeQuery = Order::query()->whereBetween('placed_at', [$from, $to]);
        $salesTotal = (float) (clone $orderRangeQuery)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total');

        $ordersCount = (clone $orderRangeQuery)->count();
        $cancelledCount = (clone $orderRangeQuery)->where('status', Order::STATUS_CANCELLED)->count();
        $paidOrdersCount = (clone $orderRangeQuery)->where('status', Order::STATUS_PAID)->count();
        $pendingOrdersCount = (clone $orderRangeQuery)->where('status', Order::STATUS_PENDING)->count();

        $approvedPaymentsCount = PaymentProof::query()
            ->where('status', PaymentProof::STATUS_APPROVED)
            ->whereHas('order', fn ($query) => $query->whereBetween('placed_at', [$from, $to]))
            ->count();

        $pendingPaymentsCount = PaymentProof::query()
            ->whereIn('status', [PaymentProof::STATUS_PENDING, PaymentProof::STATUS_SENT])
            ->whereHas('order', fn ($query) => $query->whereBetween('placed_at', [$from, $to]))
            ->count();

        $ticketAverage = $ordersCount > 0 ? $salesTotal / max($ordersCount - $cancelledCount, 1) : 0;
        $conversionRate = $pendingOrdersCount > 0 ? round(($paidOrdersCount / $pendingOrdersCount) * 100, 2) : 0;

        return [
            'sales_total' => round($salesTotal, 2),
            'orders_count' => $ordersCount,
            'ticket_average' => round($ticketAverage, 2),
            'approved_payments' => $approvedPaymentsCount,
            'pending_payments' => $pendingPaymentsCount,
            'cancelled_orders' => $cancelledCount,
            'conversion_rate' => round($conversionRate, 2),
            'low_stock_products' => $this->lowStockProducts()->count(),
        ];
    }

    private function salesSeries(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $period = collect();
        $cursor = $from->startOfDay();

        while ($cursor->lte($to->startOfDay())) {
            $period->push($cursor->toDateString());
            $cursor = $cursor->addDay();
        }

        $rows = Order::query()
            ->selectRaw('DATE(placed_at) as sale_date, SUM(total) as total_amount')
            ->whereBetween('placed_at', [$from, $to])
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->groupBy(DB::raw('DATE(placed_at)'))
            ->pluck('total_amount', 'sale_date');

        return [
            'labels' => $period->map(fn ($date) => CarbonImmutable::parse($date)->format('d/m'))->all(),
            'datasets' => [[
                'label' => 'Ventas por dia',
                'data' => $period->map(fn ($date) => round((float) ($rows[$date] ?? 0), 2))->all(),
                'borderColor' => '#ea580c',
                'backgroundColor' => 'rgba(234, 88, 12, 0.15)',
                'fill' => true,
                'tension' => 0.35,
            ]],
        ];
    }

    private function ordersByStatus(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $statuses = collect(Order::statuses());
        $rows = Order::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->whereBetween('placed_at', [$from, $to])
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'labels' => $statuses->map(fn ($status) => ucfirst($status))->all(),
            'datasets' => [[
                'label' => 'Pedidos por estado',
                'data' => $statuses->map(fn ($status) => (int) ($rows[$status] ?? 0))->all(),
                'backgroundColor' => ['#f59e0b', '#38bdf8', '#16a34a', '#f97316', '#2563eb', '#7c3aed', '#ef4444'],
            ]],
        ];
    }

    private function paymentsByStatus(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $statuses = collect(PaymentProof::statuses());
        $rows = PaymentProof::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->whereHas('order', fn ($query) => $query->whereBetween('placed_at', [$from, $to]))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'labels' => $statuses->map(fn ($status) => ucfirst($status))->all(),
            'datasets' => [[
                'label' => 'Pagos por estado',
                'data' => $statuses->map(fn ($status) => (int) ($rows[$status] ?? 0))->all(),
                'backgroundColor' => ['#f59e0b', '#fb923c', '#16a34a', '#ef4444', '#64748b'],
            ]],
        ];
    }

    private function topProducts(CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('orders.placed_at', [$from, $to])
            ->where('orders.status', '!=', Order::STATUS_CANCELLED)
            ->selectRaw('order_items.product_name, SUM(order_items.quantity) as quantity_sold, SUM(order_items.total) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('quantity_sold')
            ->limit(5)
            ->get();
    }

    private function topCategories(CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->whereBetween('orders.placed_at', [$from, $to])
            ->where('orders.status', '!=', Order::STATUS_CANCELLED)
            ->selectRaw('categories.name as category_name, SUM(order_items.quantity) as quantity_sold, SUM(order_items.total) as revenue')
            ->groupBy('categories.name')
            ->orderByDesc('quantity_sold')
            ->limit(5)
            ->get();
    }

    private function topCustomers(CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        return Order::query()
            ->select([
                'first_name',
                'last_name',
                'customer_email',
                DB::raw('COUNT(*) as orders_count'),
                DB::raw('SUM(total) as total_spent'),
            ])
            ->whereBetween('placed_at', [$from, $to])
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->groupBy('first_name', 'last_name', 'customer_email')
            ->orderByDesc('orders_count')
            ->limit(5)
            ->get()
            ->map(function (Order $order) {
                $order->customer_name = trim(collect([$order->first_name, $order->last_name])->filter()->implode(' '));

                return $order;
            });
    }

    private function lowStockProducts(): Collection
    {
        return Product::query()
            ->with(['category', 'brand'])
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->take(8)
            ->get();
    }

    private function barChartData(Collection $rows, string $labelKey, string $valueKey, string $datasetLabel): array
    {
        return [
            'labels' => $rows->pluck($labelKey)->all(),
            'datasets' => [[
                'label' => $datasetLabel,
                'data' => $rows->pluck($valueKey)->map(fn ($value) => (int) $value)->all(),
                'backgroundColor' => ['#ea580c', '#fb923c', '#fdba74', '#fed7aa', '#ffedd5'],
            ]],
        ];
    }

    private function metric(string $key, string $label, mixed $value, string $accent, ?array $comparison = null): array
    {
        return compact('key', 'label', 'value', 'accent', 'comparison');
    }

    private function comparison(float|int $current, float|int $previous): array
    {
        $delta = round($current - $previous, 2);

        if ($current === $previous) {
            return [
                'direction' => 'same',
                'label' => 'Igual',
                'percentage' => 0,
                'previous' => $previous,
                'delta' => $delta,
            ];
        }

        if ((float) $previous === 0.0) {
            return [
                'direction' => $current > 0 ? 'up' : 'same',
                'label' => $current > 0 ? 'Subio' : 'Igual',
                'percentage' => $current > 0 ? 100 : 0,
                'previous' => $previous,
                'delta' => $delta,
            ];
        }

        $percentage = round((($current - $previous) / abs((float) $previous)) * 100, 2);

        return [
            'direction' => $current > $previous ? 'up' : 'down',
            'label' => $current > $previous ? 'Subio' : 'Bajo',
            'percentage' => abs($percentage),
            'previous' => $previous,
            'delta' => $delta,
        ];
    }

    private function currency(float|int $value): string
    {
        return 'S/ '.number_format((float) $value, 2);
    }

    private function percentage(float|int $value): string
    {
        return number_format((float) $value, 2).'%';
    }
}
