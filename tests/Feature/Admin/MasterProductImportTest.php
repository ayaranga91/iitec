<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductImportRun;
use App\Models\User;
use App\Services\MasterProductImportService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MasterProductImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_blank_and_example_templates(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $blankTemplate = $this->actingAs($admin)->get(route('admin.master-import.template'));
        $blankContent = $blankTemplate->streamedContent();

        $blankTemplate
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->assertStringContainsString('sku,nombre,slug,categoria,subcategoria,marca', $blankContent);
        $this->assertStringContainsString('fuente_informacion', $blankContent);
        $this->assertStringNotContainsString('LAP-DEMO-001', $blankContent);

        $exampleTemplate = $this->actingAs($admin)->get(route('admin.master-import.template.example'));
        $exampleContent = $exampleTemplate->streamedContent();

        $exampleTemplate->assertOk();
        $this->assertStringContainsString('LAP-DEMO-001', $exampleContent);
        $this->assertStringContainsString('Nuevos ingresos|Para oficina|Alto rendimiento', $exampleContent);
        $this->assertStringContainsString('LAP-DEMO-001_main.webp', $exampleContent);
    }

    public function test_preview_fails_with_clear_error_when_required_headers_are_missing(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $csv = implode("\n", [
            'sku,nombre,categoria,marca',
            'SKU-001,Producto demo,Laptops,Lenovo',
        ]);

        $file = UploadedFile::fake()->createWithContent('invalid-master.csv', $csv);

        $this->actingAs($admin)
            ->post(route('admin.master-import.preview'), [
                'file' => $file,
            ])
            ->assertStatus(422)
            ->assertSee('La plantilla no es valida. Faltan columnas obligatorias:', false)
            ->assertSee('slug', false)
            ->assertSee('variantes_json', false);
    }

    public function test_admin_can_preview_and_apply_master_product_import(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $csv = implode("\n", [
            'sku,nombre,slug,categoria,subcategoria,marca,descripcion_corta,descripcion_larga,costo_proveedor,precio_manual,usar_precio_manual,stock,stock_minimo,proveedor_nombre,proveedor_telefono,proveedor_whatsapp,proveedor_web,proveedor_url_producto,tags,atributos_json,variantes_json,meta_title,meta_description,estado',
            'LAP-MASTER-001,Laptop Master,laptop-master,Laptops,Ultrabooks,Lenovo,Corta,Larga,1000,,0,10,2,Mayorista Demo,999888777,51999888777,https://proveedor.test,https://proveedor.test/laptop,"Nuevos ingresos|Para oficina","{""Procesador"":""Intel Core i5""}","[{""sku"":""LAP-MASTER-001-16-512"",""cost_price"":1000,""stock"":6,""manual_price_override"":false,""options"":{""RAM"":""16 GB"",""Capacidad"":""512 GB SSD""}}]",Laptop Master SEO,Meta demo,activo',
        ]);

        $file = UploadedFile::fake()->createWithContent('master.csv', $csv);

        $response = $this->actingAs($admin)->post(route('admin.master-import.preview'), [
            'file' => $file,
            'create_missing_categories' => 1,
            'create_missing_brands' => 1,
            'create_missing_tags' => 1,
        ]);

        $response
            ->assertOk()
            ->assertSee('Laptop Master')
            ->assertSee('LAP-MASTER-001')
            ->assertSee('Aplicar importaci');

        $token = $this->extractToken($response->getContent());

        $this->actingAs($admin)
            ->post(route('admin.master-import.apply'), [
                'token' => $token,
            ])
            ->assertRedirect(route('admin.master-import.index'));

        $product = Product::query()->where('sku', 'LAP-MASTER-001')->firstOrFail();

        $this->assertSame('Laptop Master', $product->name);
        $this->assertSame('Mayorista Demo', $product->supplier_name);
        $this->assertDatabaseHas('brands', ['name' => 'Lenovo']);
        $this->assertDatabaseHas('categories', ['name' => 'Laptops']);
        $this->assertDatabaseHas('categories', ['name' => 'Ultrabooks']);
        $this->assertDatabaseHas('product_tags', ['name' => 'Nuevos ingresos']);
        $this->assertDatabaseHas('product_variants', ['sku' => 'LAP-MASTER-001-16-512']);
        $this->assertDatabaseCount('product_import_runs', 1);

        $run = ProductImportRun::query()->first();
        $this->assertSame('completed', $run->status);
        $this->assertSame(1, $run->created_count);
    }

    public function test_admin_can_import_extended_optional_columns_without_breaking_old_flow(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $headers = app(MasterProductImportService::class)->templateHeaders();
        $row = [
            'sku' => 'LAP-EXT-001',
            'nombre' => 'Laptop Extendida',
            'slug' => 'laptop-extendida',
            'categoria' => 'Laptops',
            'subcategoria' => 'Ultrabooks',
            'marca' => 'Dell',
            'descripcion_corta' => 'Producto con metadata ampliada.',
            'descripcion_larga' => 'Descripcion larga del producto extendido.',
            'costo_proveedor' => '1500',
            'precio_manual' => '',
            'usar_precio_manual' => '0',
            'stock' => '12',
            'stock_minimo' => '3',
            'proveedor_nombre' => 'Proveedor Extend',
            'proveedor_telefono' => '988776655',
            'proveedor_whatsapp' => '51988776655',
            'proveedor_web' => 'https://proveedor.test',
            'proveedor_url_producto' => 'https://proveedor.test/lap-ext-001',
            'tags' => 'Nuevos ingresos|Gaming',
            'atributos_json' => '{"Procesador":"Intel Core Ultra 7","RAM":"32 GB"}',
            'variantes_json' => '[{"sku":"LAP-EXT-001-32-1TB","cost_price":1550,"stock":4,"manual_price_override":false,"options":{"RAM":"32 GB","Capacidad":"1 TB SSD"}}]',
            'meta_title' => 'Laptop Extendida',
            'meta_description' => 'Demo extendida',
            'estado' => 'activo',
            'modelo' => 'Latitude Pro X',
            'imagen_principal' => 'LAP-EXT-001_main.webp',
            'imagenes' => 'LAP-EXT-001_01.webp|LAP-EXT-001_02.webp',
            'video_youtube' => 'https://www.youtube.com/watch?v=demo12345',
            'manual_pdf' => 'LAP-EXT-001_manual.pdf',
            'ficha_tecnica_pdf' => 'LAP-EXT-001_ficha.pdf',
            'meta_keywords' => 'laptop,dell,ultrabook',
            'canonical_url' => 'https://iitec.test/producto/laptop-extendida',
            'og_title' => 'Laptop Extendida OG',
            'og_description' => 'Open Graph demo',
            'og_image' => 'LAP-EXT-001_main.webp',
            'twitter_title' => 'Laptop Extendida TW',
            'twitter_description' => 'Twitter demo',
            'robots' => 'index,follow',
            'palabra_clave_principal' => 'laptop dell',
            'palabras_clave_secundarias' => 'laptop premium|laptop empresa',
            'intencion_busqueda' => 'comercial',
            'publico_objetivo' => 'empresas',
            'alt_imagen_principal' => 'Laptop Extendida abierta',
            'alt_galeria' => 'Vista frontal|Vista lateral',
            'titulo_imagen' => 'Laptop Extendida',
            'peso' => '1.420',
            'alto' => '1.800',
            'ancho' => '31.000',
            'profundidad' => '22.500',
            'volumen' => '1255.000',
            'garantia_meses' => '24',
            'garantia_texto' => 'Garantia extendida de 24 meses.',
            'ean' => '7750001112223',
            'upc' => '123456789999',
            'isbn' => '',
            'mpn' => 'LAT-PRO-X',
            'pais_origen' => 'China',
            'condicion' => 'nuevo',
            'tiempo_entrega' => '48 horas',
            'beneficios' => 'Productividad|Rendimiento',
            'porque_comprar' => 'Pensada para empresas.',
            'contenido_caja' => 'Laptop, cargador y manual',
            'aplicaciones' => 'Trabajo, analisis, videollamadas',
            'preguntas_frecuentes' => '[{"pregunta":"Incluye cargador?","respuesta":"Si"}]',
            'es_destacado' => '1',
            'es_nuevo' => '1',
            'es_oferta' => '1',
            'es_mas_vendido' => '0',
            'orden_visualizacion' => '7',
            'ia_status' => 'revisado',
            'ultima_revision' => '2026-06-28',
            'fecha_actualizacion' => '2026-06-28',
            'fuente_informacion' => 'Ficha del proveedor',
        ];

        $csv = $this->makeCsv([$headers, array_map(fn ($header) => $row[$header] ?? '', $headers)]);
        $file = UploadedFile::fake()->createWithContent('master-extended.csv', $csv);

        $response = $this->actingAs($admin)->post(route('admin.master-import.preview'), [
            'file' => $file,
            'create_missing_categories' => 1,
            'create_missing_brands' => 1,
            'create_missing_tags' => 1,
        ]);

        $response
            ->assertOk()
            ->assertSee('Laptop Extendida')
            ->assertSee('Media: 4');

        $token = $this->extractToken($response->getContent());

        $this->actingAs($admin)
            ->post(route('admin.master-import.apply'), ['token' => $token])
            ->assertRedirect(route('admin.master-import.index'));

        $product = Product::query()->where('sku', 'LAP-EXT-001')->firstOrFail();

        $this->assertSame('Latitude Pro X', $product->model);
        $this->assertSame('LAP-EXT-001_manual.pdf', $product->manual_pdf);
        $this->assertSame('LAP-EXT-001_ficha.pdf', $product->technical_sheet_pdf);
        $this->assertSame('index,follow', $product->robots);
        $this->assertSame('empresas', $product->target_audience);
        $this->assertSame('Laptop Extendida abierta', $product->primary_image_alt);
        $this->assertTrue($product->is_featured);
        $this->assertTrue($product->is_new);
        $this->assertTrue($product->is_on_sale);
        $this->assertSame(7, $product->display_order);

        $this->assertDatabaseHas('product_images', [
            'product_id' => $product->id,
            'type' => ProductImage::TYPE_IMAGE,
            'path' => 'LAP-EXT-001_main.webp',
            'is_primary' => true,
        ]);

        $this->assertDatabaseHas('product_images', [
            'product_id' => $product->id,
            'type' => ProductImage::TYPE_VIDEO_YOUTUBE,
            'url' => 'https://www.youtube.com/watch?v=demo12345',
        ]);
    }

    public function test_admin_can_preview_valid_pipe_separated_line(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $headers = app(MasterProductImportService::class)->templateHeaders();
        $values = array_fill(0, count($headers), '');
        $values[0] = 'PIPE-001';
        $values[1] = 'Producto Pipe';
        $values[2] = 'producto-pipe';
        $values[3] = 'Laptops';
        $values[4] = 'Ultrabooks';
        $values[5] = 'HP';
        $values[6] = 'Descripcion corta';
        $values[7] = 'Descripcion larga';
        $values[8] = '1200';
        $values[10] = '0';
        $values[11] = '5';
        $values[12] = '1';
        $values[18] = 'Nuevos ingresos';

        $response = $this->actingAs($admin)->post(route('admin.master-import.preview'), [
            'pasted_text' => implode('|', $values),
            'create_missing_categories' => 1,
            'create_missing_brands' => 1,
            'create_missing_tags' => 1,
        ]);

        $response
            ->assertOk()
            ->assertSee('Pegado desde ChatGPT')
            ->assertSee('Producto Pipe')
            ->assertSee('PIPE-001');
    }

    public function test_pasted_text_accepts_quoted_fields_with_internal_pipes(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $headers = app(MasterProductImportService::class)->templateHeaders();
        $values = array_fill(0, count($headers), '');
        $values[0] = 'PIPE-QUOTED-001';
        $values[1] = 'Producto Quoted';
        $values[2] = 'producto-quoted';
        $values[3] = 'Laptops';
        $values[4] = 'Ultrabooks';
        $values[5] = 'HP';
        $values[8] = '1200';
        $values[10] = '0';
        $values[11] = '5';
        $values[18] = '"Nuevos ingresos|Gaming"';

        $response = $this->actingAs($admin)->post(route('admin.master-import.preview'), [
            'pasted_text' => implode('|', $values),
            'create_missing_categories' => 1,
            'create_missing_brands' => 1,
            'create_missing_tags' => 1,
        ]);

        $response
            ->assertOk()
            ->assertSee('Producto Quoted')
            ->assertSee('PIPE-QUOTED-001');
    }

    public function test_pasted_text_can_repair_unquoted_internal_pipes_for_supported_fields(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $headers = app(MasterProductImportService::class)->templateHeaders();
        $values = array_fill(0, count($headers), '');
        $values[0] = 'PIPE-REPAIR-001';
        $values[1] = 'Producto Repair';
        $values[2] = 'producto-repair';
        $values[3] = 'Laptops';
        $values[4] = 'Ultrabooks';
        $values[5] = 'HP';
        $values[8] = '1200';
        $values[10] = '0';
        $values[11] = '5';
        $values[18] = 'Nuevos ingresos|Gaming';

        $response = $this->actingAs($admin)->post(route('admin.master-import.preview'), [
            'pasted_text' => implode('|', $values),
            'create_missing_categories' => 1,
            'create_missing_brands' => 1,
            'create_missing_tags' => 1,
        ]);

        $response
            ->assertOk()
            ->assertSee('Producto Repair')
            ->assertSee('PIPE-REPAIR-001');
    }

    public function test_pasted_text_accepts_markdown_link_format_in_supplier_url_field(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $headers = app(MasterProductImportService::class)->templateHeaders();
        $values = array_fill(0, count($headers), '');
        $values[0] = 'NBASFX608TU380';
        $values[1] = 'Laptop ASUS TUF Gaming F16';
        $values[2] = 'laptop-asus-tuf-gaming-f16';
        $values[3] = 'Computadoras';
        $values[4] = 'Laptops';
        $values[5] = 'ASUS';
        $values[6] = 'Descripcion corta';
        $values[7] = 'Descripcion larga';
        $values[8] = '5800.00';
        $values[11] = '0';
        $values[13] = 'Deltron';
        $values[17] = '[https://www.deltron.com.pe/modulos/productos/items/postsql.php?from=new_product&item_number=NBASFX608TU380](https://www.deltron.com.pe/modulos/productos/items/postsql.php?from=new_product&item_number=NBASFX608TU380)';
        $values[18] = 'ASUS,TUF Gaming,F16,RTX 5050,Gaming Laptop';
        $values[19] = '{"procesador":"Intel Core i5-14450HX"}';
        $values[22] = 'Publicado';

        $response = $this->actingAs($admin)->post(route('admin.master-import.preview'), [
            'pasted_text' => implode('|', $values),
            'create_missing_categories' => 1,
            'create_missing_brands' => 1,
            'create_missing_tags' => 1,
        ]);

        $response
            ->assertOk()
            ->assertSee('Laptop ASUS TUF Gaming F16')
            ->assertSee('NBASFX608TU380');
    }

    public function test_pasted_text_detects_missing_columns(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $line = implode('|', array_fill(0, 72, 'demo'));

        $this->actingAs($admin)
            ->post(route('admin.master-import.preview'), [
                'pasted_text' => $line,
            ])
            ->assertStatus(422)
            ->assertSee('La linea 1 tiene 72 columnas, pero se esperaban 73.', false);
    }

    public function test_pasted_text_detects_extra_columns(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $line = implode('|', array_fill(0, 74, 'demo'));

        $this->actingAs($admin)
            ->post(route('admin.master-import.preview'), [
                'pasted_text' => $line,
            ])
            ->assertStatus(422)
            ->assertSee('La linea 1 tiene 74 columnas, pero se esperaban 73.', false);
    }

    public function test_admin_can_import_multiple_pipe_separated_lines(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $headers = app(MasterProductImportService::class)->templateHeaders();
        $base = array_fill(0, count($headers), '');

        $first = $base;
        $first[0] = 'PIPE-MULTI-001';
        $first[1] = 'Producto Pipe Uno';
        $first[2] = 'producto-pipe-uno';
        $first[3] = 'Monitores';
        $first[5] = 'LG';
        $first[8] = '400';
        $first[10] = '0';
        $first[11] = '8';

        $second = $base;
        $second[0] = 'PIPE-MULTI-002';
        $second[1] = 'Producto Pipe Dos';
        $second[2] = 'producto-pipe-dos';
        $second[3] = 'Audio';
        $second[5] = 'Sony';
        $second[8] = '350';
        $second[10] = '0';
        $second[11] = '6';

        $response = $this->actingAs($admin)->post(route('admin.master-import.preview'), [
            'pasted_text' => implode('|', $first)."\n".implode('|', $second),
            'create_missing_categories' => 1,
            'create_missing_brands' => 1,
        ]);

        $token = $this->extractToken($response->getContent());

        $this->actingAs($admin)
            ->post(route('admin.master-import.apply'), ['token' => $token])
            ->assertRedirect(route('admin.master-import.index'));

        $this->assertDatabaseHas('products', ['sku' => 'PIPE-MULTI-001']);
        $this->assertDatabaseHas('products', ['sku' => 'PIPE-MULTI-002']);
    }

    public function test_pasted_text_rejects_invalid_json(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $headers = app(MasterProductImportService::class)->templateHeaders();
        $values = array_fill(0, count($headers), '');
        $values[0] = 'PIPE-JSON-001';
        $values[1] = 'Producto JSON';
        $values[2] = 'producto-json';
        $values[3] = 'Laptops';
        $values[5] = 'Asus';
        $values[8] = '1000';
        $values[10] = '0';
        $values[11] = '4';
        $values[19] = '{"Procesador":"Ryzen 7"';

        $response = $this->actingAs($admin)->post(route('admin.master-import.preview'), [
            'pasted_text' => implode('|', $values),
            'create_missing_categories' => 1,
            'create_missing_brands' => 1,
        ]);

        $response
            ->assertOk()
            ->assertSee('atributos_json tiene un JSON invalido.', false);
    }

    private function extractToken(string $content): string
    {
        preg_match('/name="token" value="([^"]+)"/', $content, $matches);
        $token = $matches[1] ?? null;

        $this->assertNotNull($token);

        return $token;
    }

    private function makeCsv(array $rows): string
    {
        $stream = fopen('php://temp', 'r+');

        foreach ($rows as $row) {
            fputcsv($stream, $row);
        }

        rewind($stream);
        $content = stream_get_contents($stream) ?: '';
        fclose($stream);

        return $content;
    }
}
