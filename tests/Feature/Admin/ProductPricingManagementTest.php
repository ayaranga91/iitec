<?php

namespace Tests\Feature\Admin;

use App\Models\Brand;
use App\Models\Category;
use App\Models\PricingRule;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProductPricingManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_preview_product_recalculation(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $category = Category::query()->create([
            'name' => 'Audio',
            'slug' => 'audio',
            'is_active' => true,
        ]);

        $brand = Brand::query()->create([
            'name' => 'Sony',
            'slug' => 'sony',
            'is_active' => true,
        ]);

        PricingRule::query()->create([
            'name' => 'Regla base',
            'min_cost' => 0,
            'max_cost' => 100,
            'profit_type' => 'percent',
            'profit_value' => 50,
            'round_to' => 'none',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Audifonos Pro',
            'slug' => 'audifonos-pro',
            'sku' => 'AUD-001',
            'price' => 20,
            'supplier_cost' => 20,
            'stock' => 5,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.products.pricing.preview'), [
                'category_id' => $category->id,
                'brand_id' => '',
                'tag_id' => '',
                'manual_only' => 0,
                'include_variants' => 0,
                'force' => 0,
            ])
            ->assertOk()
            ->assertSee('Audifonos Pro')
            ->assertSee('S/ 30.00');
    }

    public function test_admin_can_import_supplier_updates_by_sku(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $admin->assignRole('admin');

        $category = Category::query()->create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'is_active' => true,
        ]);

        $brand = Brand::query()->create([
            'name' => 'Lenovo',
            'slug' => 'lenovo',
            'is_active' => true,
        ]);

        PricingRule::query()->create([
            'name' => 'Portatiles',
            'min_cost' => 0,
            'max_cost' => 500,
            'profit_type' => 'percent',
            'profit_value' => 25,
            'round_to' => 'none',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Laptop Demo',
            'slug' => 'laptop-demo',
            'sku' => 'LAP-001',
            'price' => 100,
            'stock' => 3,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);

        $csv = implode("\n", [
            'SKU,Costo proveedor,Stock,Proveedor,Telefono proveedor,URL proveedor,Precio manual,Estado',
            'LAP-001,80,7,Mayorista Demo,999888777,https://proveedor.test/lap-001,,activo',
        ]);

        $file = UploadedFile::fake()->createWithContent('productos.csv', $csv);

        $this->actingAs($admin)
            ->post(route('admin.products.import-export.import'), [
                'file' => $file,
            ])
            ->assertRedirect();

        $product->refresh();

        $this->assertSame(80.0, (float) $product->supplier_cost);
        $this->assertSame(7, $product->stock);
        $this->assertSame('Mayorista Demo', $product->supplier_name);
        $this->assertSame(100.0, (float) $product->price);
    }
}
