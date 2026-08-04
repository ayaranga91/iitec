<?php

namespace App\Services;

use App\Models\Order;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class OrderDocumentService
{
    public function __construct(
        private readonly GeneralSettingsService $generalSettingsService,
    ) {
    }

    public function pdf(Order $order): Response
    {
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view('orders.printable', $this->viewData($order, true))->render());
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="pedido-'.$order->number.'.pdf"',
        ]);
    }

    public function viewData(Order $order, bool $isPdf = false): array
    {
        $settings = $this->generalSettingsService->all();
        $company = $this->generalSettingsService->publicData();

        return [
            'order' => $order->loadMissing(['items.product', 'shippingAddress', 'paymentProof']),
            'company' => $company,
            'logoDataUri' => $this->logoDataUri($settings['company.logo_main_path'] ?? null),
            'isPdf' => $isPdf,
        ];
    }

    private function logoDataUri(?string $path): ?string
    {
        if (! $path || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        $absolutePath = Storage::disk('public')->path($path);
        $mime = mime_content_type($absolutePath) ?: 'image/png';
        $contents = file_get_contents($absolutePath);

        if ($contents === false) {
            return null;
        }

        return 'data:'.$mime.';base64,'.base64_encode($contents);
    }
}
