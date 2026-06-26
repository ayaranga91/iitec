<?php

namespace App\Services;

use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardExportService
{
    public function __construct(
        private readonly AdminDashboardService $dashboardService,
    ) {
    }

    public function export(User $user, array $filters): Response
    {
        abort_unless($user->canAccessAdminPanel(), 403);

        $report = $this->dashboardService->buildReport($user, $filters);

        abort_unless($report['visibility']['can_export'], 403);

        return match ($filters['format']) {
            'csv' => $this->toCsv($report),
            'pdf' => $this->toPdf($report),
            default => abort(404),
        };
    }

    private function toCsv(array $report): StreamedResponse
    {
        $filename = 'dashboard-ejecutivo-'.$report['filters']['date_from'].'-'.$report['filters']['date_to'].'.csv';
        $sections = $report['export']['sections'];

        return response()->streamDownload(function () use ($report, $sections) {
            $handle = fopen('php://output', 'wb');

            $this->writeCsvSection($handle, 'Resumen ejecutivo', [
                ['Metrica', 'Valor actual', 'Comparacion', 'Periodo anterior'],
                ...collect($report['metric_cards'])
                    ->filter(fn ($metric) => $metric['value'] !== null)
                    ->map(function ($metric) {
                        $comparison = $metric['comparison'];

                        return [
                            $metric['label'],
                            $metric['value'],
                            $comparison ? $comparison['label'].' '.number_format((float) $comparison['percentage'], 2).'%' : '-',
                            $comparison ? $comparison['previous'] : '-',
                        ];
                    })
                    ->values()
                    ->all(),
            ]);

            if ($sections['sales_by_day']) {
                $this->writeCsvSection($handle, 'Ventas por dia', [
                    ['Fecha', 'Ventas'],
                    ...collect($report['charts']['sales_by_day']['labels'])
                        ->map(fn ($label, $index) => [
                            $label,
                            $report['charts']['sales_by_day']['datasets'][0]['data'][$index] ?? 0,
                        ])->all(),
                ]);
            }

            if ($sections['orders_by_status']) {
                $this->writeCsvSection($handle, 'Pedidos por estado', $this->chartRows($report['charts']['orders_by_status']));
            }

            if ($sections['payments_by_status']) {
                $this->writeCsvSection($handle, 'Pagos por estado', $this->chartRows($report['charts']['payments_by_status']));
            }

            if ($sections['top_products']) {
                $this->writeCsvSection($handle, 'Top productos vendidos', [
                    ['Producto', 'Unidades', 'Ingreso'],
                    ...$report['top_products']->map(fn ($row) => [
                        $row->product_name,
                        $row->quantity_sold,
                        $row->revenue,
                    ])->all(),
                ]);
            }

            if ($sections['top_categories']) {
                $this->writeCsvSection($handle, 'Top categorias vendidas', [
                    ['Categoria', 'Unidades', 'Ingreso'],
                    ...$report['top_categories']->map(fn ($row) => [
                        $row->category_name,
                        $row->quantity_sold,
                        $row->revenue,
                    ])->all(),
                ]);
            }

            if ($sections['top_customers']) {
                $this->writeCsvSection($handle, 'Clientes con mas compras', [
                    ['Cliente', 'Correo', 'Pedidos', 'Total'],
                    ...$report['top_customers']->map(fn ($row) => [
                        $row->customer_name,
                        $row->customer_email,
                        $row->orders_count,
                        $report['visibility']['financial'] ? $row->total_spent : 'Restringido',
                    ])->all(),
                ]);
            }

            if ($sections['low_stock_products']) {
                $this->writeCsvSection($handle, 'Productos con bajo stock', [
                    ['Producto', 'SKU', 'Stock', 'Stock minimo'],
                    ...$report['low_stock_products_records']->map(fn ($row) => [
                        $row->name,
                        $row->sku,
                        $row->stock,
                        $row->min_stock,
                    ])->all(),
                ]);
            }

            if ($sections['inventory_movements']) {
                $this->writeCsvSection($handle, 'Ultimos movimientos de inventario', [
                    ['Producto', 'Tipo', 'Cantidad', 'Motivo', 'Fecha'],
                    ...$report['latest_inventory_movements']->map(fn ($row) => [
                        $row->product?->name ?? 'Producto eliminado',
                        $row->type,
                        $row->quantity,
                        $row->reason,
                        optional($row->created_at)->format('d/m/Y H:i'),
                    ])->all(),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function toPdf(array $report): Response
    {
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('admin.reports.dashboard-pdf', [
            'report' => $report,
        ])->render());
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'dashboard-ejecutivo-'.$report['filters']['date_from'].'-'.$report['filters']['date_to'].'.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function writeCsvSection($handle, string $title, array $rows): void
    {
        fputcsv($handle, [$title]);

        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }

        fputcsv($handle, []);
    }

    private function chartRows(array $chart): array
    {
        return [
            ['Etiqueta', 'Valor'],
            ...collect($chart['labels'])
                ->map(fn ($label, $index) => [
                    $label,
                    $chart['datasets'][0]['data'][$index] ?? 0,
                ])
                ->all(),
        ];
    }
}
