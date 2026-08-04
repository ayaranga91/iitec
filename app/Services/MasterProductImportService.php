<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeGroup;
use App\Models\ProductImage;
use App\Models\ProductImportRun;
use App\Models\ProductOptionGroup;
use App\Models\ProductOptionValue;
use App\Models\ProductTag;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

class MasterProductImportService
{
    private const SESSION_PREFIX = 'master_product_import.';

    private const PASTE_MERGEABLE_HEADERS = [
        'tags',
        'imagenes',
        'palabras_clave_secundarias',
        'alt_galeria',
        'beneficios',
        'contenido_caja',
        'aplicaciones',
        'preguntas_frecuentes',
    ];

    private const REQUIRED_TEMPLATE_HEADERS = [
        'sku',
        'nombre',
        'slug',
        'categoria',
        'subcategoria',
        'marca',
        'descripcion_corta',
        'descripcion_larga',
        'costo_proveedor',
        'precio_manual',
        'usar_precio_manual',
        'stock',
        'stock_minimo',
        'proveedor_nombre',
        'proveedor_telefono',
        'proveedor_whatsapp',
        'proveedor_web',
        'proveedor_url_producto',
        'tags',
        'atributos_json',
        'variantes_json',
        'meta_title',
        'meta_description',
        'estado',
    ];

    private const OPTIONAL_TEMPLATE_HEADERS = [
        'modelo',
        'imagen_principal',
        'imagenes',
        'video_youtube',
        'manual_pdf',
        'ficha_tecnica_pdf',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'twitter_title',
        'twitter_description',
        'robots',
        'palabra_clave_principal',
        'palabras_clave_secundarias',
        'intencion_busqueda',
        'publico_objetivo',
        'alt_imagen_principal',
        'alt_galeria',
        'titulo_imagen',
        'peso',
        'alto',
        'ancho',
        'profundidad',
        'volumen',
        'garantia_meses',
        'garantia_texto',
        'ean',
        'upc',
        'isbn',
        'mpn',
        'pais_origen',
        'condicion',
        'tiempo_entrega',
        'beneficios',
        'porque_comprar',
        'contenido_caja',
        'aplicaciones',
        'preguntas_frecuentes',
        'es_destacado',
        'es_nuevo',
        'es_oferta',
        'es_mas_vendido',
        'orden_visualizacion',
        'ia_status',
        'ultima_revision',
        'fecha_actualizacion',
        'fuente_informacion',
    ];

    public function __construct(
        private readonly PricingRuleService $pricingRuleService,
    ) {
    }

    public function templateHeaders(): array
    {
        return [
            ...self::REQUIRED_TEMPLATE_HEADERS,
            ...self::OPTIONAL_TEMPLATE_HEADERS,
        ];
    }

    public function requiredTemplateHeaders(): array
    {
        return self::REQUIRED_TEMPLATE_HEADERS;
    }

    public function templateExample(): array
    {
        return [[
            'sku' => 'LAP-DEMO-001',
            'nombre' => 'Laptop Demo 14"',
            'slug' => 'laptop-demo-14',
            'categoria' => 'Laptops',
            'subcategoria' => 'Ultrabooks',
            'marca' => 'Lenovo',
            'descripcion_corta' => 'Equipo ligero para trabajo y estudio.',
            'descripcion_larga' => 'Descripcion breve de ejemplo para importar el producto.',
            'costo_proveedor' => '1200',
            'precio_manual' => '',
            'usar_precio_manual' => '0',
            'stock' => '8',
            'stock_minimo' => '2',
            'proveedor_nombre' => 'Mayorista Demo',
            'proveedor_telefono' => '999888777',
            'proveedor_whatsapp' => '51999888777',
            'proveedor_web' => 'https://proveedor.test',
            'proveedor_url_producto' => 'https://proveedor.test/lap-demo-001',
            'tags' => 'Nuevos ingresos|Para oficina|Alto rendimiento',
            'atributos_json' => '{"Procesador":"Intel Core i5","Memoria RAM":"16 GB","Almacenamiento":"512 GB SSD"}',
            'variantes_json' => '[{"sku":"LAP-DEMO-001-16-512","cost_price":1200,"stock":5,"manual_price_override":false,"options":{"RAM":"16 GB","Capacidad":"512 GB SSD"}},{"sku":"LAP-DEMO-001-32-1TB","cost_price":1490,"stock":3,"manual_price_override":false,"options":{"RAM":"32 GB","Capacidad":"1 TB SSD"}}]',
            'meta_title' => 'Laptop Demo 14 para trabajo y estudio',
            'meta_description' => 'Plantilla de importacion masiva para IITEC.',
            'estado' => 'activo',
            'modelo' => 'IdeaPad 14 Demo',
            'imagen_principal' => 'LAP-DEMO-001_main.webp',
            'imagenes' => 'LAP-DEMO-001_01.webp|LAP-DEMO-001_02.webp',
            'video_youtube' => 'https://www.youtube.com/watch?v=demo12345',
            'manual_pdf' => 'LAP-DEMO-001_manual.pdf',
            'ficha_tecnica_pdf' => 'LAP-DEMO-001_ficha.pdf',
            'meta_keywords' => 'laptop, ultrabook, oficina',
            'canonical_url' => 'https://iitec.test/producto/laptop-demo-14',
            'og_title' => 'Laptop Demo 14',
            'og_description' => 'Equipo demo para importacion masiva IITEC.',
            'og_image' => 'LAP-DEMO-001_main.webp',
            'twitter_title' => 'Laptop Demo 14',
            'twitter_description' => 'Demo de producto para la plantilla maestra.',
            'robots' => 'index,follow',
            'palabra_clave_principal' => 'laptop ultrabook',
            'palabras_clave_secundarias' => 'laptop oficina|laptop estudio',
            'intencion_busqueda' => 'comercial',
            'publico_objetivo' => 'oficina y estudiantes',
            'alt_imagen_principal' => 'Laptop Demo abierta de 14 pulgadas',
            'alt_galeria' => 'Vista frontal|Vista lateral',
            'titulo_imagen' => 'Laptop Demo 14',
            'peso' => '1.350',
            'alto' => '1.790',
            'ancho' => '32.100',
            'profundidad' => '21.500',
            'volumen' => '1246.000',
            'garantia_meses' => '12',
            'garantia_texto' => 'Garantia de fabrica por 12 meses.',
            'ean' => '7751234567890',
            'upc' => '123456789012',
            'isbn' => '',
            'mpn' => 'LAP-DEMO-14-I5',
            'pais_origen' => 'China',
            'condicion' => 'nuevo',
            'tiempo_entrega' => '24 a 48 horas',
            'beneficios' => 'Ligera|Rapida|Buena autonomia',
            'porque_comprar' => 'Ideal para trabajo hibrido y estudio.',
            'contenido_caja' => 'Laptop, cargador, manual rapido',
            'aplicaciones' => 'Ofimatica|Videollamadas|Navegacion',
            'preguntas_frecuentes' => '[{"pregunta":"Incluye cargador?","respuesta":"Si, incluye cargador original."}]',
            'es_destacado' => '1',
            'es_nuevo' => '1',
            'es_oferta' => '0',
            'es_mas_vendido' => '0',
            'orden_visualizacion' => '10',
            'ia_status' => 'pendiente',
            'ultima_revision' => '2026-06-28',
            'fecha_actualizacion' => '2026-06-28',
            'fuente_informacion' => 'Catalogo interno IITEC',
        ]];
    }

    public function adminOptions(): array
    {
        return [
            'categories' => Category::query()->ordered()->get(['id', 'name']),
            'brands' => Brand::query()->ordered()->get(['id', 'name']),
            'tags' => ProductTag::query()->ordered()->get(['id', 'name']),
            'recentRuns' => ProductImportRun::query()->latest()->limit(10)->get(),
        ];
    }

    public function preview(UploadedFile $file, array $options): array
    {
        $rows = $this->readFileRows($file);
        return $this->buildPreviewPayload($rows, $options, $file->getClientOriginalName(), 2);
    }

    public function previewFromPastedText(string $pastedText, array $options): array
    {
        $rows = $this->parsePipeSeparatedInput($pastedText);

        return $this->buildPreviewPayload($rows, $options, 'Pegado desde ChatGPT', 1);
    }

    public function previewFromToken(string $token): ?array
    {
        $payload = Session::get(self::SESSION_PREFIX.$token);

        if (! is_array($payload)) {
            return null;
        }

        return [
            'token' => $token,
            'file_name' => $payload['file_name'],
            'rows' => collect($payload['rows'])
                ->values()
                ->map(fn ($row, $index) => $this->analyzeRow($row, $payload['options'], $index + 2))
                ->all(),
            'summary' => $payload['summary'],
            'options' => $payload['options'],
        ];
    }

    public function apply(string $token, User $user): ProductImportRun
    {
        $payload = Session::get(self::SESSION_PREFIX.$token);

        if (! is_array($payload)) {
            throw new RuntimeException('La vista previa ya no esta disponible. Vuelve a subir el archivo.');
        }

        $previewRows = collect($payload['rows'])
            ->values()
            ->map(fn ($row, $index) => $this->analyzeRow($row, $payload['options'], $index + 2));

        if ($previewRows->contains(fn ($row) => ! empty($row['errors']))) {
            ProductImportRun::query()->create([
                'user_id' => $user->id,
                'file_name' => $payload['file_name'],
                'status' => 'failed',
                'total_rows' => $previewRows->count(),
                'error_count' => $previewRows->sum(fn ($row) => count($row['errors'])),
                'options' => $payload['options'],
                'summary' => $payload['summary'],
                'errors' => $previewRows->pluck('errors')->filter()->values()->all(),
            ]);

            throw new RuntimeException('Existen errores criticos en la vista previa. Corrige el archivo antes de importar.');
        }

        $created = 0;
        $updated = 0;

        DB::transaction(function () use ($payload, &$created, &$updated) {
            foreach ($payload['rows'] as $row) {
                $result = $this->upsertRow($row, $payload['options']);
                $created += $result === 'created' ? 1 : 0;
                $updated += $result === 'updated' ? 1 : 0;
            }
        });

        $run = ProductImportRun::query()->create([
            'user_id' => $user->id,
            'file_name' => $payload['file_name'],
            'status' => 'completed',
            'total_rows' => count($payload['rows']),
            'created_count' => $created,
            'updated_count' => $updated,
            'error_count' => 0,
            'options' => $payload['options'],
            'summary' => array_merge($payload['summary'], [
                'creations_applied' => $created,
                'updates_applied' => $updated,
            ]),
            'applied_at' => now(),
        ]);

        Session::forget(self::SESSION_PREFIX.$token);

        return $run;
    }

    public function exportTemplateCsv(bool $withExample = false): string
    {
        $headers = $this->templateHeaders();
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, $headers);

        if ($withExample) {
            foreach ($this->templateExample() as $row) {
                fputcsv($stream, collect($headers)->map(fn ($header) => $row[$header] ?? '')->all());
            }
        }

        rewind($stream);
        $contents = stream_get_contents($stream) ?: '';
        fclose($stream);

        return $contents;
    }

    public function parsePipeSeparatedInput(string $pastedText): array
    {
        $lines = preg_split("/\r\n|\n|\r/", $pastedText) ?: [];
        $lines = collect($lines)
            ->map(fn ($line) => trim((string) $line))
            ->filter()
            ->values();

        if ($lines->isEmpty()) {
            throw new RuntimeException('No se detectaron lineas validas para importar desde ChatGPT.');
        }

        $headers = $this->templateHeaders();
        $expectedColumns = count($headers);
        $rows = [];

        foreach ($lines as $index => $line) {
            $line = $this->normalizePastedLine($line);
            $columns = str_getcsv($line, '|', '"', '\\');
            $actualColumns = count($columns);
            $lineNumber = $index + 1;

            if ($actualColumns > $expectedColumns) {
                $repairedColumns = $this->attemptRepairPastedColumns($line, $headers);

                if ($repairedColumns !== null) {
                    $columns = $repairedColumns;
                    $actualColumns = count($columns);
                }
            }

            if ($actualColumns !== $expectedColumns) {
                throw new RuntimeException("La linea {$lineNumber} tiene {$actualColumns} columnas, pero se esperaban {$expectedColumns}. Si algun campo usa | internamente, encerralo entre comillas dobles.");
            }

            $rows[] = collect($columns)
                ->map(fn ($value) => trim((string) $value))
                ->pipe(fn ($values) => collect($headers)->combine($values))
                ->all();
        }

        return $rows;
    }

    private function normalizePastedLine(string $line): string
    {
        return preg_replace_callback(
            '/\[(.*?)\]\((.*?)\)/u',
            function (array $matches): string {
                $label = trim($matches[1] ?? '');
                $url = trim($matches[2] ?? '');

                if ($label === '' && $url === '') {
                    return '';
                }

                if ($label !== '' && $label === $url) {
                    return $label;
                }

                return $url !== '' ? $url : $label;
            },
            $line
        ) ?? $line;
    }

    private function attemptRepairPastedColumns(string $line, array $headers): ?array
    {
        $rawColumns = array_map('trim', explode('|', $line));

        if (count($rawColumns) <= count($headers)) {
            return null;
        }

        $results = [];
        $this->backtrackPastedColumns($headers, $rawColumns, 0, 0, [], $results, 2);

        if ($results === []) {
            return null;
        }

        foreach ($results as $result) {
            $row = collect($headers)->combine($result)->all();

            if ($this->isLikelyValidPastedRow($row)) {
                return $result;
            }
        }

        return null;
    }

    private function isLikelyValidPastedRow(array $row): bool
    {
        foreach (['sku', 'nombre', 'categoria', 'marca'] as $requiredField) {
            if (blank($row[$requiredField] ?? null)) {
                return false;
            }
        }

        $checks = [
            $this->isNullableNumeric($row['costo_proveedor'] ?? null),
            $this->isNullableBooleanLike($row['usar_precio_manual'] ?? null),
            $this->isNullableNumeric($row['stock'] ?? null),
            $this->isNullableJsonLike($row['atributos_json'] ?? null, '{'),
            $this->isNullableJsonLike($row['variantes_json'] ?? null, '['),
            $this->isNullableStatusLike($row['estado'] ?? null),
        ];

        return count(array_filter($checks)) >= 5;
    }

    private function isNullableNumeric(mixed $value): bool
    {
        if (blank($value)) {
            return true;
        }

        return is_numeric(str_replace(',', '.', trim((string) $value)));
    }

    private function isNullableBooleanLike(mixed $value): bool
    {
        if (blank($value)) {
            return true;
        }

        return in_array(Str::lower(trim((string) $value)), ['1', '0', 'true', 'false', 'si', 'sí', 'yes', 'no', 'on', 'off'], true);
    }

    private function isNullableJsonLike(mixed $value, string $expectedPrefix): bool
    {
        if (blank($value)) {
            return true;
        }

        return Str::startsWith(trim((string) $value), $expectedPrefix);
    }

    private function isNullableStatusLike(mixed $value): bool
    {
        if (blank($value)) {
            return true;
        }

        return in_array(Str::lower(trim((string) $value)), ['activo', 'inactivo', 'draft', 'borrador', '1', '0'], true);
    }

    private function backtrackPastedColumns(
        array $headers,
        array $rawColumns,
        int $headerIndex,
        int $columnIndex,
        array $current,
        array &$results,
        int $maxResults = 2
    ): void {
        if (count($results) >= $maxResults) {
            return;
        }

        $headerCount = count($headers);
        $rawCount = count($rawColumns);

        if ($headerIndex === $headerCount && $columnIndex === $rawCount) {
            $results[] = $current;

            return;
        }

        if ($headerIndex >= $headerCount || $columnIndex >= $rawCount) {
            return;
        }

        $header = $headers[$headerIndex];
        $remainingHeaders = $headerCount - $headerIndex - 1;
        $remainingColumns = $rawCount - $columnIndex - 1;

        $current[] = $rawColumns[$columnIndex];
        $this->backtrackPastedColumns($headers, $rawColumns, $headerIndex + 1, $columnIndex + 1, $current, $results, $maxResults);
        array_pop($current);

        if (! in_array($header, self::PASTE_MERGEABLE_HEADERS, true)) {
            return;
        }

        $maxConsumable = $rawCount - $remainingHeaders;

        for ($consume = $columnIndex + 2; $consume <= $maxConsumable; $consume++) {
            if (($rawCount - $consume) < $remainingHeaders) {
                break;
            }

            $merged = implode('|', array_slice($rawColumns, $columnIndex, $consume - $columnIndex));
            $current[] = $merged;
            $this->backtrackPastedColumns($headers, $rawColumns, $headerIndex + 1, $consume, $current, $results, $maxResults);
            array_pop($current);
        }
    }

    private function analyzeRow(array $row, array $options, int $line): array
    {
        $normalized = $this->normalizeRow($row);
        $errors = [];
        $warnings = [];
        $existing = Product::query()->with(['category.parent', 'brand', 'tags', 'variants', 'images'])->firstWhere('sku', $normalized['sku']);

        if (blank($normalized['sku'])) {
            $errors[] = "Fila {$line}: el SKU es obligatorio.";
        }

        if (! $existing && blank($normalized['nombre'])) {
            $errors[] = "Fila {$line}: el nombre es obligatorio para crear un producto nuevo.";
        }

        if (! $existing && blank($normalized['categoria'])) {
            $errors[] = "Fila {$line}: la categoria es obligatoria para crear un producto nuevo.";
        }

        $categoryCheck = $this->canResolveCategory($normalized, $options, $existing);
        $errors = [...$errors, ...$categoryCheck['errors']];
        $warnings = [...$warnings, ...$categoryCheck['warnings']];

        $brandCheck = $this->canResolveBrand($normalized, $options, $existing);
        $errors = [...$errors, ...$brandCheck['errors']];

        $tagCheck = $this->canResolveTags($normalized, $options);
        $errors = [...$errors, ...$tagCheck['errors']];

        $attributes = $this->decodeJsonObject($normalized['atributos_json'], "Fila {$line}: atributos_json");
        if ($attributes['error']) {
            $errors[] = $attributes['error'];
        }

        $variants = $this->decodeJsonArray($normalized['variantes_json'], "Fila {$line}: variantes_json");
        if ($variants['error']) {
            $errors[] = $variants['error'];
        } else {
            $errors = [...$errors, ...$this->validateVariantRows($variants['value'], $line, $existing)];
        }

        $cost = $this->nullableNumber($normalized['costo_proveedor']);
        $manualPrice = $this->nullableNumber($normalized['precio_manual']);
        $useManual = $this->toBoolean($normalized['usar_precio_manual']);
        $calculated = null;
        $ruleName = null;

        if ($useManual && $manualPrice === null && ! $existing) {
            $errors[] = "Fila {$line}: si usar_precio_manual esta activo, precio_manual es obligatorio para crear.";
        }

        if (! $useManual && $cost === null && ! $existing) {
            $errors[] = "Fila {$line}: costo_proveedor es obligatorio cuando no se usa precio manual para crear.";
        }

        if (! $useManual && $cost !== null) {
            $rule = $this->pricingRuleService->resolveRule($cost);
            $pricing = $this->pricingRuleService->calculate($cost, $rule);
            $calculated = $pricing['rounded_price'];
            $ruleName = $rule?->name;

            if (! $rule) {
                $warnings[] = "Fila {$line}: no existe una regla activa para el costo indicado.";
            }
        }

        $warnings = [...$warnings, ...$this->validateOptionalMediaFields($normalized, $line)];

        return [
            'line' => $line,
            'action' => $existing ? 'actualizar' : 'crear',
            'sku' => $normalized['sku'],
            'name' => $normalized['nombre'] ?: $existing?->name,
            'category' => $normalized['subcategoria'] ?: $normalized['categoria'] ?: $existing?->category?->name,
            'brand' => $normalized['marca'] ?: $existing?->brand?->name,
            'cost' => $cost,
            'manual_price' => $manualPrice,
            'use_manual_price' => $useManual,
            'calculated_price' => $useManual ? $manualPrice : $calculated,
            'pricing_rule' => $ruleName,
            'stock' => $this->nullableInt($normalized['stock']) ?? $existing?->stock,
            'tags' => $this->splitTags($normalized['tags']),
            'attributes_count' => is_array($attributes['value']) ? count($attributes['value']) : 0,
            'variants_count' => is_array($variants['value']) ? count($variants['value']) : 0,
            'media_count' => $this->countMediaEntries($normalized),
            'errors' => array_values(array_unique($errors)),
            'warnings' => array_values(array_unique($warnings)),
        ];
    }

    private function buildPreviewPayload(array $rows, array $options, string $sourceName, int $lineOffset = 2): array
    {
        $previewRows = [];
        $criticalErrors = 0;
        $warnings = 0;

        foreach ($rows as $index => $row) {
            $analysis = $this->analyzeRow($row, $options, $index + $lineOffset);
            $previewRows[] = $analysis;
            $criticalErrors += count($analysis['errors']);
            $warnings += count($analysis['warnings']);
        }

        $token = (string) Str::uuid();
        Session::put(self::SESSION_PREFIX.$token, [
            'file_name' => $sourceName,
            'options' => $options,
            'rows' => $rows,
            'summary' => [
                'total_rows' => count($previewRows),
                'critical_errors' => $criticalErrors,
                'warnings' => $warnings,
                'creations' => collect($previewRows)->where('action', 'crear')->count(),
                'updates' => collect($previewRows)->where('action', 'actualizar')->count(),
            ],
        ]);

        return [
            'token' => $token,
            'file_name' => $sourceName,
            'rows' => $previewRows,
            'summary' => Session::get(self::SESSION_PREFIX.$token.'.summary'),
            'options' => $options,
        ];
    }

    private function upsertRow(array $row, array $options): string
    {
        $normalized = $this->normalizeRow($row);
        $product = Product::query()->with('images')->firstWhere('sku', $normalized['sku']);
        $isNew = ! $product;

        $category = $this->resolveCategory($normalized, $options, $product);
        $brand = $this->resolveBrand($normalized, $options, $product);
        $tags = $this->resolveTags($normalized, $options);
        $attributes = $this->decodeJsonObject($normalized['atributos_json'], 'atributos_json')['value'] ?? [];
        $variants = $this->decodeJsonArray($normalized['variantes_json'], 'variantes_json')['value'] ?? [];
        $manualPrice = $this->nullableNumber($normalized['precio_manual']);
        $useManual = $this->toBoolean($normalized['usar_precio_manual']);

        $payload = [
            'category_id' => $category?->id ?? $product?->category_id,
            'brand_id' => $brand?->id ?? $product?->brand_id,
            'name' => $normalized['nombre'] ?: $product?->name,
            'slug' => $normalized['slug'] ?: Str::slug($normalized['nombre'] ?: $product?->name ?: $normalized['sku']),
            'sku' => $normalized['sku'],
            'model' => $this->coalesceString($normalized['modelo'], $product?->model),
            'short_description' => $normalized['descripcion_corta'] ?: $product?->short_description,
            'description' => $normalized['descripcion_larga'] ?: $product?->description,
            'main_image' => $this->coalesceString($normalized['imagen_principal'], $product?->main_image),
            'supplier_name' => $normalized['proveedor_nombre'] ?: $product?->supplier_name,
            'supplier_phone' => $normalized['proveedor_telefono'] ?: $product?->supplier_phone,
            'supplier_whatsapp' => $normalized['proveedor_whatsapp'] ?: $product?->supplier_whatsapp,
            'supplier_website' => $normalized['proveedor_web'] ?: $product?->supplier_website,
            'supplier_product_url' => $normalized['proveedor_url_producto'] ?: $product?->supplier_product_url,
            'supplier_cost' => $this->nullableNumber($normalized['costo_proveedor']) ?? $product?->supplier_cost,
            'stock' => $this->nullableInt($normalized['stock']) ?? $product?->stock ?? 0,
            'min_stock' => $this->nullableInt($normalized['stock_minimo']) ?? $product?->min_stock ?? 0,
            'price' => $useManual && $manualPrice !== null ? $manualPrice : ($product?->price ?? 0),
            'manual_price_override' => $useManual,
            'meta_title' => $normalized['meta_title'] ?: $product?->meta_title,
            'meta_description' => $normalized['meta_description'] ?: $product?->meta_description,
            'meta_keywords' => $this->coalesceString($normalized['meta_keywords'], $product?->meta_keywords),
            'canonical_url' => $this->coalesceString($normalized['canonical_url'], $product?->canonical_url),
            'og_image' => $this->coalesceString($normalized['og_image'], $product?->og_image),
            'og_title' => $this->coalesceString($normalized['og_title'], $product?->og_title),
            'og_description' => $this->coalesceString($normalized['og_description'], $product?->og_description),
            'twitter_title' => $this->coalesceString($normalized['twitter_title'], $product?->twitter_title),
            'twitter_description' => $this->coalesceString($normalized['twitter_description'], $product?->twitter_description),
            'robots' => $this->coalesceString($normalized['robots'], $product?->robots),
            'primary_keyword' => $this->coalesceString($normalized['palabra_clave_principal'], $product?->primary_keyword),
            'secondary_keywords' => $this->coalesceString($normalized['palabras_clave_secundarias'], $product?->secondary_keywords),
            'search_intent' => $this->coalesceString($normalized['intencion_busqueda'], $product?->search_intent),
            'target_audience' => $this->coalesceString($normalized['publico_objetivo'], $product?->target_audience),
            'primary_image_alt' => $this->coalesceString($normalized['alt_imagen_principal'], $product?->primary_image_alt),
            'gallery_image_alts' => $this->coalesceString($normalized['alt_galeria'], $product?->gallery_image_alts),
            'image_title' => $this->coalesceString($normalized['titulo_imagen'], $product?->image_title),
            'weight' => $this->nullableNumber($normalized['peso']) ?? $product?->weight,
            'height' => $this->nullableNumber($normalized['alto']) ?? $product?->height,
            'width' => $this->nullableNumber($normalized['ancho']) ?? $product?->width,
            'depth' => $this->nullableNumber($normalized['profundidad']) ?? $product?->depth,
            'volume' => $this->nullableNumber($normalized['volumen']) ?? $product?->volume,
            'warranty_months' => $this->nullableInt($normalized['garantia_meses']) ?? $product?->warranty_months,
            'warranty_text' => $this->coalesceString($normalized['garantia_texto'], $product?->warranty_text),
            'ean' => $this->coalesceString($normalized['ean'], $product?->ean),
            'upc' => $this->coalesceString($normalized['upc'], $product?->upc),
            'isbn' => $this->coalesceString($normalized['isbn'], $product?->isbn),
            'mpn' => $this->coalesceString($normalized['mpn'], $product?->mpn),
            'country_of_origin' => $this->coalesceString($normalized['pais_origen'], $product?->country_of_origin),
            'condition_label' => $this->coalesceString($normalized['condicion'], $product?->condition_label),
            'delivery_time' => $this->coalesceString($normalized['tiempo_entrega'], $product?->delivery_time),
            'benefits' => $this->coalesceString($normalized['beneficios'], $product?->benefits),
            'why_buy' => $this->coalesceString($normalized['porque_comprar'], $product?->why_buy),
            'box_contents' => $this->coalesceString($normalized['contenido_caja'], $product?->box_contents),
            'applications' => $this->coalesceString($normalized['aplicaciones'], $product?->applications),
            'frequently_asked_questions' => $this->coalesceString($normalized['preguntas_frecuentes'], $product?->frequently_asked_questions),
            'manual_pdf' => $this->coalesceString($normalized['manual_pdf'], $product?->manual_pdf),
            'technical_sheet_pdf' => $this->coalesceString($normalized['ficha_tecnica_pdf'], $product?->technical_sheet_pdf),
            'is_active' => $this->parseStatus($normalized['estado'], $product?->is_active ?? true),
            'is_featured' => array_key_exists('es_destacado', $normalized) && $normalized['es_destacado'] !== null
                ? $this->toBoolean($normalized['es_destacado'])
                : ($product?->is_featured ?? false),
            'is_new' => array_key_exists('es_nuevo', $normalized) && $normalized['es_nuevo'] !== null
                ? $this->toBoolean($normalized['es_nuevo'])
                : ($product?->is_new ?? false),
            'is_on_sale' => array_key_exists('es_oferta', $normalized) && $normalized['es_oferta'] !== null
                ? $this->toBoolean($normalized['es_oferta'])
                : ($product?->is_on_sale ?? false),
            'is_best_seller' => array_key_exists('es_mas_vendido', $normalized) && $normalized['es_mas_vendido'] !== null
                ? $this->toBoolean($normalized['es_mas_vendido'])
                : ($product?->is_best_seller ?? false),
            'display_order' => $this->nullableInt($normalized['orden_visualizacion']) ?? $product?->display_order ?? 0,
            'ai_status' => $this->coalesceString($normalized['ia_status'], $product?->ai_status),
            'last_review_label' => $this->coalesceString($normalized['ultima_revision'], $product?->last_review_label),
            'content_updated_label' => $this->coalesceString($normalized['fecha_actualizacion'], $product?->content_updated_label),
            'information_source' => $this->coalesceString($normalized['fuente_informacion'], $product?->information_source),
            'published_at' => $this->parseStatus($normalized['estado'], $product?->is_active ?? true)
                ? ($product?->published_at ?? now())
                : null,
            'currency' => $product?->currency ?? 'PEN',
            'last_supplier_update_at' => now(),
        ];

        if ($product) {
            $product->fill($payload);
        } else {
            $product = Product::query()->create($payload);
        }

        $this->pricingRuleService->applyToProduct($product);
        $product->save();

        if ($tags !== []) {
            $product->tags()->sync($tags);
        }

        if (is_array($attributes) && $attributes !== []) {
            $this->syncImportedAttributes($product, $attributes);
        }

        if (is_array($variants) && $variants !== []) {
            $this->syncImportedVariants($product, $variants);
        }

        $this->syncImportedMedia($product, $normalized);

        return $isNew ? 'created' : 'updated';
    }

    private function syncImportedAttributes(Product $product, array $attributes): void
    {
        $group = ProductAttributeGroup::query()->firstOrCreate([
            'category_id' => $product->category_id,
            'name' => 'Importacion',
        ], [
            'sort_order' => 999,
            'is_active' => true,
        ]);

        foreach ($attributes as $attributeName => $value) {
            $attribute = ProductAttribute::query()
                ->where('product_attribute_group_id', $group->id)
                ->whereRaw('LOWER(name) = ?', [Str::lower((string) $attributeName)])
                ->first();

            if (! $attribute) {
                $attribute = ProductAttribute::query()->create([
                    'product_attribute_group_id' => $group->id,
                    'name' => (string) $attributeName,
                    'slug' => Str::slug((string) $attributeName),
                    'type' => is_numeric($value) ? ProductAttribute::TYPE_NUMBER : ProductAttribute::TYPE_TEXT,
                    'is_required' => false,
                    'is_filterable' => false,
                    'is_visible' => true,
                    'is_active' => true,
                    'sort_order' => 999,
                ]);
            }

            $product->attributeValues()->updateOrCreate([
                'product_attribute_id' => $attribute->id,
            ], [
                'value' => is_scalar($value) ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE),
            ]);
        }
    }

    private function syncImportedVariants(Product $product, array $variants): void
    {
        foreach ($variants as $index => $variantData) {
            $variant = ProductVariant::query()
                ->where('sku', trim((string) ($variantData['sku'] ?? '')))
                ->first();

            $payload = [
                'product_id' => $product->id,
                'sku' => trim((string) ($variantData['sku'] ?? '')),
                'barcode' => $this->nullableString($variantData['barcode'] ?? null),
                'price' => $this->nullableNumber($variantData['price'] ?? null) ?? ($variant?->price ?? $product->price),
                'sale_price' => $this->nullableNumber($variantData['sale_price'] ?? null),
                'cost_price' => $this->nullableNumber($variantData['cost_price'] ?? null),
                'manual_price_override' => $this->toBoolean($variantData['manual_price_override'] ?? false),
                'stock' => $this->nullableInt($variantData['stock'] ?? null) ?? ($variant?->stock ?? 0),
                'weight' => $this->nullableNumber($variantData['weight'] ?? null),
                'status' => $this->toBoolean($variantData['status'] ?? true),
                'sort_order' => isset($variantData['sort_order']) ? (int) $variantData['sort_order'] : $index,
            ];

            if ($variant) {
                $variant->fill($payload);
            } else {
                $variant = ProductVariant::query()->create($payload);
            }

            $this->pricingRuleService->applyToVariant($variant);
            $variant->save();

            $optionValueIds = collect((array) ($variantData['options'] ?? []))
                ->map(function ($valueName, $groupName) {
                    $group = ProductOptionGroup::query()->firstOrCreate([
                        'slug' => Str::slug((string) $groupName),
                    ], [
                        'name' => (string) $groupName,
                        'sort_order' => 999,
                        'is_active' => true,
                    ]);

                    return ProductOptionValue::query()->firstOrCreate([
                        'product_option_group_id' => $group->id,
                        'slug' => Str::slug((string) $valueName),
                    ], [
                        'name' => (string) $valueName,
                        'sort_order' => 999,
                    ])->id;
                })
                ->filter()
                ->values()
                ->all();

            if ($optionValueIds !== []) {
                $variant->optionValues()->sync($optionValueIds);
            }
        }
    }

    private function syncImportedMedia(Product $product, array $row): void
    {
        $primaryImage = $this->nullableString($row['imagen_principal'] ?? null);
        $galleryImages = $this->splitMediaList($row['imagenes'] ?? null);
        $galleryAlts = $this->splitMediaList($row['alt_galeria'] ?? null);
        $primaryAlt = $this->nullableString($row['alt_imagen_principal'] ?? null);
        $imageTitle = $this->nullableString($row['titulo_imagen'] ?? null);
        $youtubeUrl = $this->nullableString($row['video_youtube'] ?? null);

        if ($primaryImage === null && $galleryImages === [] && $youtubeUrl === null) {
            return;
        }

        $sortOrder = 1;

        if ($primaryImage !== null) {
            $product->images()->where('type', ProductImage::TYPE_IMAGE)->update(['is_primary' => false]);

            $this->upsertMediaRecord(
                $product,
                ProductImage::TYPE_IMAGE,
                $primaryImage,
                [
                    'alt_text' => $primaryAlt,
                    'title' => $imageTitle,
                    'is_primary' => true,
                    'sort_order' => $sortOrder,
                    'status' => true,
                ]
            );

            $sortOrder++;
        }

        foreach ($galleryImages as $index => $galleryImage) {
            $this->upsertMediaRecord(
                $product,
                ProductImage::TYPE_IMAGE,
                $galleryImage,
                [
                    'alt_text' => $galleryAlts[$index] ?? null,
                    'title' => $imageTitle,
                    'is_primary' => false,
                    'sort_order' => $sortOrder,
                    'status' => true,
                ]
            );

            $sortOrder++;
        }

        if ($youtubeUrl !== null) {
            $this->upsertMediaRecord(
                $product,
                ProductImage::TYPE_VIDEO_YOUTUBE,
                $youtubeUrl,
                [
                    'title' => $imageTitle,
                    'is_primary' => false,
                    'sort_order' => max($sortOrder, 99),
                    'status' => true,
                ]
            );
        }
    }

    private function upsertMediaRecord(Product $product, string $type, string $reference, array $extra = []): void
    {
        $payload = [
            'product_id' => $product->id,
            'type' => $type,
            'path' => $reference,
        ];

        if ($this->isExternalReference($reference)) {
            $payload['url'] = $reference;
        }

        $media = ProductImage::query()->firstOrNew([
            'product_id' => $product->id,
            'type' => $type,
            $type === ProductImage::TYPE_VIDEO_YOUTUBE ? 'url' : 'path' => $reference,
        ]);

        $media->fill(array_merge($payload, array_filter($extra, fn ($value) => $value !== null)));
        $media->save();
    }

    private function canResolveCategory(array $row, array $options, ?Product $existing): array
    {
        $errors = [];
        $warnings = [];

        if (blank($row['categoria'])) {
            return ['errors' => $errors, 'warnings' => $warnings];
        }

        $parent = Category::query()
            ->whereNull('parent_id')
            ->whereRaw('LOWER(name) = ?', [Str::lower($row['categoria'])])
            ->first();

        if (! $parent && ! ($options['create_missing_categories'] ?? false) && ! $existing) {
            $errors[] = "Fila: categoria '{$row['categoria']}' no existe y la creacion automatica esta desactivada.";
        }

        if ($row['subcategoria']) {
            $child = Category::query()
                ->when($parent, fn ($query) => $query->where('parent_id', $parent->id))
                ->whereRaw('LOWER(name) = ?', [Str::lower($row['subcategoria'])])
                ->first();

            if (! $child && ! ($options['create_missing_categories'] ?? false) && ! $existing) {
                $errors[] = "Fila: subcategoria '{$row['subcategoria']}' no existe y la creacion automatica esta desactivada.";
            }
        }

        if (! $parent && ($options['create_missing_categories'] ?? false)) {
            $warnings[] = "Se creara la categoria '{$row['categoria']}'.";
        }

        return ['errors' => $errors, 'warnings' => $warnings];
    }

    private function canResolveBrand(array $row, array $options, ?Product $existing): array
    {
        $errors = [];

        if (blank($row['marca'])) {
            return ['errors' => $errors];
        }

        $brand = Brand::query()->whereRaw('LOWER(name) = ?', [Str::lower($row['marca'])])->first();

        if (! $brand && ! ($options['create_missing_brands'] ?? false) && ! $existing) {
            $errors[] = "Fila: la marca '{$row['marca']}' no existe y la creacion automatica esta desactivada.";
        }

        return ['errors' => $errors];
    }

    private function canResolveTags(array $row, array $options): array
    {
        $errors = [];

        foreach ($this->splitTags($row['tags']) as $tagName) {
            $tag = ProductTag::query()->whereRaw('LOWER(name) = ?', [Str::lower($tagName)])->first();

            if (! $tag && ! ($options['create_missing_tags'] ?? false)) {
                $errors[] = "Fila: la etiqueta '{$tagName}' no existe y la creacion automatica esta desactivada.";
            }
        }

        return ['errors' => $errors];
    }

    private function validateVariantRows(array $variants, int $line, ?Product $existing): array
    {
        $errors = [];
        $seenSkus = [];

        foreach ($variants as $index => $variant) {
            $sku = trim((string) ($variant['sku'] ?? ''));

            if ($sku === '') {
                $errors[] = "Fila {$line}: la variante #".($index + 1).' requiere SKU.';
                continue;
            }

            if (in_array($sku, $seenSkus, true)) {
                $errors[] = "Fila {$line}: el SKU de variante '{$sku}' esta repetido dentro de la misma fila.";
            }

            $conflict = ProductVariant::query()
                ->where('sku', $sku)
                ->when($existing, fn ($query) => $query->where('product_id', '!=', $existing->id))
                ->exists();

            if ($conflict) {
                $errors[] = "Fila {$line}: el SKU de variante '{$sku}' ya pertenece a otro producto.";
            }

            if (! is_array($variant['options'] ?? null) || $variant['options'] === []) {
                $errors[] = "Fila {$line}: la variante '{$sku}' debe incluir options como objeto JSON.";
            }

            $variantUsesManual = $this->toBoolean($variant['manual_price_override'] ?? false);
            $variantManualPrice = $this->nullableNumber($variant['price'] ?? null);
            $variantCost = $this->nullableNumber($variant['cost_price'] ?? null);

            if ($variantUsesManual && $variantManualPrice === null) {
                $errors[] = "Fila {$line}: la variante '{$sku}' usa precio manual y requiere price.";
            }

            if (! $variantUsesManual && $variantCost === null) {
                $errors[] = "Fila {$line}: la variante '{$sku}' requiere cost_price para calculo automatico.";
            }

            $seenSkus[] = $sku;
        }

        return $errors;
    }

    private function validateOptionalMediaFields(array $row, int $line): array
    {
        $warnings = [];

        if ($row['video_youtube'] && ! Str::contains($row['video_youtube'], ['youtube.com', 'youtu.be'])) {
            $warnings[] = "Fila {$line}: video_youtube no parece una URL valida de YouTube.";
        }

        $imageCount = count($this->splitMediaList($row['imagenes']));
        $altCount = count($this->splitMediaList($row['alt_galeria']));

        if ($altCount > 0 && $imageCount > 0 && $altCount !== $imageCount) {
            $warnings[] = "Fila {$line}: alt_galeria tiene {$altCount} valores y imagenes tiene {$imageCount}. Se usaran los ALT disponibles en orden.";
        }

        return $warnings;
    }

    private function resolveCategory(array $row, array $options, ?Product $existing): ?Category
    {
        if (blank($row['categoria'])) {
            return $existing?->category;
        }

        $parent = Category::query()
            ->whereNull('parent_id')
            ->whereRaw('LOWER(name) = ?', [Str::lower($row['categoria'])])
            ->first();

        if (! $parent && ($options['create_missing_categories'] ?? false)) {
            $parent = Category::query()->create([
                'name' => $row['categoria'],
                'slug' => Str::slug($row['categoria']),
                'is_active' => true,
            ]);
        }

        if (! $row['subcategoria']) {
            return $parent ?: $existing?->category;
        }

        $child = Category::query()
            ->where('parent_id', $parent?->id)
            ->whereRaw('LOWER(name) = ?', [Str::lower($row['subcategoria'])])
            ->first();

        if (! $child && ($options['create_missing_categories'] ?? false) && $parent) {
            $child = Category::query()->create([
                'parent_id' => $parent->id,
                'name' => $row['subcategoria'],
                'slug' => Str::slug($row['subcategoria']),
                'is_active' => true,
            ]);
        }

        return $child ?: $parent ?: $existing?->category;
    }

    private function resolveBrand(array $row, array $options, ?Product $existing): ?Brand
    {
        if (blank($row['marca'])) {
            return $existing?->brand;
        }

        $brand = Brand::query()->whereRaw('LOWER(name) = ?', [Str::lower($row['marca'])])->first();

        if (! $brand && ($options['create_missing_brands'] ?? false)) {
            $brand = Brand::query()->create([
                'name' => $row['marca'],
                'slug' => Str::slug($row['marca']),
                'is_active' => true,
            ]);
        }

        return $brand ?: $existing?->brand;
    }

    private function resolveTags(array $row, array $options): array
    {
        return collect($this->splitTags($row['tags']))
            ->map(function ($tagName) use ($options) {
                $tag = ProductTag::query()->whereRaw('LOWER(name) = ?', [Str::lower($tagName)])->first();

                if (! $tag && ($options['create_missing_tags'] ?? false)) {
                    $tag = ProductTag::query()->create([
                        'name' => $tagName,
                        'slug' => Str::slug($tagName),
                        'type' => ProductTag::TYPE_COMMERCIAL,
                        'is_active' => true,
                        'show_in_menu' => false,
                        'show_in_home' => false,
                        'sort_order' => 999,
                    ]);
                }

                return $tag?->id;
            })
            ->filter()
            ->values()
            ->all();
    }

    private function splitTags(?string $value): array
    {
        return collect(preg_split('/[|,]/', (string) $value) ?: [])
            ->map(fn ($tag) => trim((string) $tag))
            ->filter()
            ->values()
            ->all();
    }

    private function splitMediaList(?string $value): array
    {
        return collect(preg_split('/[|,]/', (string) $value) ?: [])
            ->map(fn ($item) => trim((string) $item))
            ->filter()
            ->values()
            ->all();
    }

    private function countMediaEntries(array $row): int
    {
        return (int) ($row['imagen_principal'] ? 1 : 0)
            + count($this->splitMediaList($row['imagenes']))
            + (int) ($row['video_youtube'] ? 1 : 0);
    }

    private function normalizeRow(array $row): array
    {
        $headers = $this->templateHeaders();
        $normalized = [];

        foreach ($headers as $header) {
            $value = isset($row[$header]) ? trim((string) $row[$header]) : null;
            $normalized[$header] = $value === '' ? null : $value;
        }

        return $normalized;
    }

    private function readFileRows(UploadedFile $file): array
    {
        return match (Str::lower($file->getClientOriginalExtension())) {
            'xlsx' => $this->readXlsx($file),
            default => $this->readCsv($file),
        };
    }

    private function readCsv(UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'rb');

        if (! $handle) {
            throw new RuntimeException('No se pudo leer el archivo CSV.');
        }

        $headers = fgetcsv($handle);

        if (! is_array($headers)) {
            fclose($handle);
            throw new RuntimeException('El CSV no contiene encabezados validos.');
        }

        $headers = collect($headers)->map(fn ($value) => trim((string) $value))->all();
        $this->assertRequiredHeaders($headers);
        $rows = [];

        while (($row = fgetcsv($handle)) !== false) {
            $combined = array_combine($headers, array_pad($row, count($headers), null));

            if (is_array($combined) && collect($combined)->filter(fn ($value) => filled($value))->isNotEmpty()) {
                $rows[] = $combined;
            }
        }

        fclose($handle);

        return $rows;
    }

    private function readXlsx(UploadedFile $file): array
    {
        $zip = new ZipArchive();

        if ($zip->open($file->getRealPath()) !== true) {
            throw new RuntimeException('No se pudo abrir el archivo XLSX.');
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $xml = simplexml_load_string($sharedXml);
            if ($xml && isset($xml->si)) {
                foreach ($xml->si as $item) {
                    $sharedStrings[] = trim((string) $item->t);
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml === false) {
            $zip->close();
            throw new RuntimeException('No se encontro la primera hoja del XLSX.');
        }

        $xml = simplexml_load_string($sheetXml);
        $rows = [];
        $table = [];

        foreach ($xml->sheetData->row as $row) {
            $values = [];
            foreach ($row->c as $cell) {
                $reference = (string) ($cell['r'] ?? '');
                $columnLetters = preg_replace('/\d+/', '', $reference) ?: 'A';
                $columnIndex = $this->xlsxColumnIndex($columnLetters);
                $value = (string) $cell->v;
                $type = (string) ($cell['t'] ?? '');
                $values[$columnIndex] = $type === 's' ? ($sharedStrings[(int) $value] ?? '') : $value;
            }
            ksort($values);
            $table[] = array_values(array_replace(array_fill(0, max(array_keys($values) ?: [0]) + 1, ''), $values));
        }

        $headers = collect($table[0] ?? [])->map(fn ($value) => trim((string) $value))->all();
        $this->assertRequiredHeaders($headers);

        foreach (array_slice($table, 1) as $row) {
            $combined = array_combine($headers, array_pad($row, count($headers), null));
            if (is_array($combined) && collect($combined)->filter(fn ($value) => filled($value))->isNotEmpty()) {
                $rows[] = $combined;
            }
        }

        $zip->close();

        return $rows;
    }

    private function xlsxColumnIndex(string $letters): int
    {
        $index = 0;

        foreach (str_split(strtoupper($letters)) as $letter) {
            $index = ($index * 26) + (ord($letter) - 64);
        }

        return max($index - 1, 0);
    }

    private function assertRequiredHeaders(array $headers): void
    {
        $missing = collect($this->requiredTemplateHeaders())
            ->reject(fn ($header) => in_array($header, $headers, true))
            ->values()
            ->all();

        if ($missing === []) {
            return;
        }

        throw new RuntimeException(
            'La plantilla no es valida. Faltan columnas obligatorias: '.implode(', ', $missing).'.'
        );
    }

    private function decodeJsonObject(?string $value, string $label): array
    {
        if (blank($value)) {
            return ['value' => [], 'error' => null];
        }

        try {
            $decoded = json_decode($value, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return ['value' => null, 'error' => "{$label} tiene un JSON invalido."];
        }

        return is_array($decoded) && array_is_list($decoded) === false
            ? ['value' => $decoded, 'error' => null]
            : ['value' => null, 'error' => "{$label} debe ser un objeto JSON."];
    }

    private function decodeJsonArray(?string $value, string $label): array
    {
        if (blank($value)) {
            return ['value' => [], 'error' => null];
        }

        try {
            $decoded = json_decode($value, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return ['value' => null, 'error' => "{$label} tiene un JSON invalido."];
        }

        return is_array($decoded) && array_is_list($decoded)
            ? ['value' => $decoded, 'error' => null]
            : ['value' => null, 'error' => "{$label} debe ser un arreglo JSON."];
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

    private function coalesceString(?string $value, ?string $fallback): ?string
    {
        return $value !== null ? $value : $fallback;
    }

    private function toBoolean(mixed $value): bool
    {
        return in_array(Str::lower(trim((string) $value)), ['1', 'true', 'si', 'sí', 'yes', 'on'], true);
    }

    private function parseStatus(?string $value, bool $default = true): bool
    {
        if (blank($value)) {
            return $default;
        }

        return ! in_array(Str::lower(trim((string) $value)), ['0', 'false', 'inactivo', 'draft'], true);
    }

    private function isExternalReference(string $value): bool
    {
        return Str::startsWith(Str::lower($value), ['http://', 'https://']);
    }
}
