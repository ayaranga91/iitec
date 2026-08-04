<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductPriceImportRequest;
use App\Http\Requests\Admin\ProductPriceRecalculationRequest;
use App\Models\Product;
use App\Services\ProductPricingService;
use App\Services\PricingRuleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductPriceController extends Controller
{
    public function preview(ProductPriceRecalculationRequest $request, ProductPricingService $productPricingService)
    {
        $filters = $request->validated();

        return view('admin.products.pricing-preview', [
            'rows' => $productPricingService->preview($filters),
            'filters' => $filters,
            'options' => $productPricingService->adminOptions(),
        ]);
    }

    public function apply(ProductPriceRecalculationRequest $request, ProductPricingService $productPricingService): RedirectResponse
    {
        $count = $productPricingService->apply($request->validated());

        return redirect()->route('admin.products.index')->with('success', "Recálculo aplicado correctamente en {$count} registros.");
    }

    public function importExport(ProductPricingService $productPricingService)
    {
        return view('admin.products.import-export', [
            'options' => $productPricingService->adminOptions(),
        ]);
    }

    public function export(Request $request, ProductPricingService $productPricingService): StreamedResponse
    {
        $filters = [
            'category_id' => $request->integer('category_id') ?: null,
            'brand_id' => $request->integer('brand_id') ?: null,
            'tag_id' => $request->integer('tag_id') ?: null,
            'manual_only' => $request->boolean('manual_only'),
        ];

        $products = $productPricingService->productQuery($filters)->ordered()->get();
        $rows = $productPricingService->exportRows($products);

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'wb');
            fputcsv($handle, array_keys($rows[0] ?? [
                'SKU' => '',
                'Nombre' => '',
                'Categoria' => '',
                'Marca' => '',
                'Costo proveedor' => '',
                'Precio actual' => '',
                'Stock' => '',
                'Proveedor' => '',
                'Telefono proveedor' => '',
                'URL proveedor' => '',
                'Utilidad manual' => '',
                'Precio manual' => '',
                'Estado' => '',
            ]));

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, 'productos-precios.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function import(ProductPriceImportRequest $request, PricingRuleService $pricingRuleService): RedirectResponse
    {
        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'rb');

        if (! $handle) {
            return back()->with('error', 'No se pudo leer el archivo importado.');
        }

        $headers = fgetcsv($handle);

        if (! is_array($headers)) {
            fclose($handle);

            return back()->with('error', 'El archivo CSV no contiene encabezados válidos.');
        }

        $normalizedHeaders = collect($headers)
            ->map(fn ($value) => trim((string) $value))
            ->all();

        $updated = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $payload = array_combine($normalizedHeaders, array_pad($row, count($normalizedHeaders), null));

            if (! is_array($payload) || blank($payload['SKU'] ?? null)) {
                continue;
            }

            $product = Product::query()->firstWhere('sku', trim((string) $payload['SKU']));

            if (! $product) {
                continue;
            }

            $product->fill([
                'supplier_cost' => $this->nullableNumber($payload['Costo proveedor'] ?? null),
                'stock' => $this->nullableInt($payload['Stock'] ?? null) ?? $product->stock,
                'supplier_name' => $this->nullableString($payload['Proveedor'] ?? null),
                'supplier_phone' => $this->nullableString($payload['Telefono proveedor'] ?? null),
                'supplier_product_url' => $this->nullableString($payload['URL proveedor'] ?? null),
                'price' => $this->nullableNumber($payload['Precio manual'] ?? null) ?? $product->price,
                'manual_price_override' => filled($payload['Precio manual'] ?? null),
                'is_active' => strtolower(trim((string) ($payload['Estado'] ?? ''))) !== 'inactivo',
                'last_supplier_update_at' => now(),
            ]);

            $pricingRuleService->applyToProduct($product);
            $product->save();
            $updated++;
        }

        fclose($handle);

        return back()->with('success', "Importación completada. {$updated} productos actualizados por SKU.");
    }

    private function nullableNumber(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float) str_replace(',', '.', (string) $value);
    }

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    private function nullableString(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
