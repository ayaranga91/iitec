<?php

namespace Tests\Feature\Admin;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeGroup;
use App\Models\ProductAttributeValue;
use App\Models\ProductRelation;
use App\Models\ProductTag;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_store_manual_product_relations(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create(['is_admin' => true]);
        $user->assignRole('admin');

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

        $related = Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Dock USB-C',
            'slug' => 'dock-usb-c',
            'sku' => 'DOCK-001',
            'price' => 249,
            'stock' => 8,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.store'), [
            'name' => 'Laptop Lenovo Pro',
            'slug' => 'laptop-lenovo-pro',
            'sku' => 'LAP-LEN-PRO',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'price' => 3999,
            'stock' => 6,
            'min_stock' => 1,
            'stock_max' => 10,
            'is_active' => 1,
            'is_featured' => 0,
            'relations' => [
                [
                    'related_product_id' => $related->id,
                    'relation_type' => ProductRelation::TYPE_ACCESSORY,
                    'sort_order' => 0,
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'laptop-lenovo-pro')->firstOrFail();

        $this->assertDatabaseHas('product_relations', [
            'product_id' => $product->id,
            'related_product_id' => $related->id,
            'relation_type' => ProductRelation::TYPE_ACCESSORY,
            'sort_order' => 0,
        ]);
    }

    public function test_public_product_page_shows_manual_relation_sections(): void
    {
        [$category, $brand] = $this->catalogContext();

        $product = $this->makeProduct($category, $brand, 'Laptop Base', 'laptop-base', 'LAP-BASE', 3200);
        $accessory = $this->makeProduct($category, $brand, 'Hub USB-C 7 en 1', 'hub-usb-c-7-en-1', 'HUB-701', 179);

        $product->manualRelations()->create([
            'related_product_id' => $accessory->id,
            'relation_type' => ProductRelation::TYPE_ACCESSORY,
            'sort_order' => 0,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Accesorios compatibles')
            ->assertSee('Hub USB-C 7 en 1');
    }

    public function test_public_product_page_generates_automatic_relations_when_manual_ones_do_not_exist(): void
    {
        [$category, $brand] = $this->catalogContext();

        $product = $this->makeProduct($category, $brand, 'Monitor Creator 27', 'monitor-creator-27', 'MON-CR-27', 1299);
        $candidate = $this->makeProduct($category, $brand, 'Monitor Creator 24', 'monitor-creator-24', 'MON-CR-24', 1149);

        $tag = ProductTag::query()->create([
            'name' => 'Oficina',
            'slug' => 'oficina',
            'type' => ProductTag::TYPE_COMMERCIAL,
            'is_active' => true,
        ]);

        $product->tags()->attach($tag->id);
        $candidate->tags()->attach($tag->id);

        $group = ProductAttributeGroup::query()->create([
            'category_id' => $category->id,
            'name' => 'Pantalla',
            'is_active' => true,
        ]);

        $attribute = ProductAttribute::query()->create([
            'product_attribute_group_id' => $group->id,
            'name' => 'Resolucion',
            'slug' => 'resolucion',
            'type' => ProductAttribute::TYPE_TEXT,
            'is_visible' => true,
            'is_active' => true,
        ]);

        ProductAttributeValue::query()->create([
            'product_id' => $product->id,
            'product_attribute_id' => $attribute->id,
            'value' => 'QHD',
        ]);

        ProductAttributeValue::query()->create([
            'product_id' => $candidate->id,
            'product_attribute_id' => $attribute->id,
            'value' => 'QHD',
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Productos relacionados')
            ->assertSee('Monitor Creator 24');
    }

    private function catalogContext(): array
    {
        $category = Category::query()->create([
            'name' => 'Computo',
            'slug' => 'computo',
            'is_active' => true,
        ]);

        $brand = Brand::query()->create([
            'name' => 'IITEC',
            'slug' => 'iitec',
            'is_active' => true,
        ]);

        return [$category, $brand];
    }

    private function makeProduct(Category $category, Brand $brand, string $name, string $slug, string $sku, float $price): Product
    {
        return Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => $name,
            'slug' => $slug,
            'sku' => $sku,
            'short_description' => 'Demo comercial',
            'description' => 'Demo comercial extendida',
            'price' => $price,
            'stock' => 10,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);
    }
}
