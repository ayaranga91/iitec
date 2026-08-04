<?php

namespace Tests\Feature\Admin;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductOptionGroup;
use App\Models\ProductOptionValue;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductVariantsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_variant_option_groups(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create(['is_admin' => true]);
        $user->assignRole('admin');

        $this->actingAs($user)
            ->get(route('admin.product-option-groups.index'))
            ->assertOk();
    }

    public function test_admin_can_store_product_with_variants(): void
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

        $ramGroup = ProductOptionGroup::query()->create([
            'name' => 'RAM',
            'slug' => 'ram',
            'is_active' => true,
        ]);

        $storageGroup = ProductOptionGroup::query()->create([
            'name' => 'Capacidad',
            'slug' => 'capacidad',
            'is_active' => true,
        ]);

        $ram8 = ProductOptionValue::query()->create([
            'product_option_group_id' => $ramGroup->id,
            'name' => '8 GB',
            'slug' => '8-gb',
        ]);

        $ram16 = ProductOptionValue::query()->create([
            'product_option_group_id' => $ramGroup->id,
            'name' => '16 GB',
            'slug' => '16-gb',
        ]);

        $storage256 = ProductOptionValue::query()->create([
            'product_option_group_id' => $storageGroup->id,
            'name' => '256 SSD',
            'slug' => '256-ssd',
        ]);

        $storage512 = ProductOptionValue::query()->create([
            'product_option_group_id' => $storageGroup->id,
            'name' => '512 SSD',
            'slug' => '512-ssd',
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.store'), [
            'name' => 'Laptop Lenovo',
            'slug' => 'laptop-lenovo',
            'sku' => 'LAP-LEN-BASE',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'price' => 2999,
            'offer_price' => 2799,
            'stock' => 0,
            'min_stock' => 0,
            'stock_max' => 10,
            'is_active' => 1,
            'is_featured' => 0,
            'variants' => [
                [
                    'sku' => 'LAP-LEN-I5-8-256',
                    'barcode' => '1111111111111',
                    'price' => 2999,
                    'sale_price' => 2799,
                    'stock' => 5,
                    'weight' => 1.8,
                    'sort_order' => 0,
                    'status' => true,
                    'remove' => false,
                    'option_value_ids' => [$ram8->id, $storage256->id],
                ],
                [
                    'sku' => 'LAP-LEN-I7-16-512',
                    'barcode' => '2222222222222',
                    'price' => 3899,
                    'sale_price' => 0,
                    'stock' => 3,
                    'weight' => 1.9,
                    'sort_order' => 1,
                    'status' => true,
                    'remove' => false,
                    'option_value_ids' => [$ram16->id, $storage512->id],
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'laptop-lenovo')->firstOrFail();

        $this->assertCount(2, $product->variants);
        $this->assertDatabaseHas('product_variants', [
            'product_id' => $product->id,
            'sku' => 'LAP-LEN-I5-8-256',
        ]);
        $this->assertDatabaseHas('product_variant_options', [
            'product_variant_id' => $product->variants()->where('sku', 'LAP-LEN-I7-16-512')->value('id'),
            'product_option_value_id' => $storage512->id,
        ]);
    }

    public function test_public_product_page_renders_variant_selector(): void
    {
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

        $product = Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Laptop Lenovo',
            'slug' => 'laptop-lenovo',
            'sku' => 'LAP-LEN-BASE',
            'price' => 2999,
            'stock' => 1,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);

        $ramGroup = ProductOptionGroup::query()->create([
            'name' => 'RAM',
            'slug' => 'ram',
            'is_active' => true,
        ]);

        $ram8 = ProductOptionValue::query()->create([
            'product_option_group_id' => $ramGroup->id,
            'name' => '8 GB',
            'slug' => '8-gb',
        ]);

        $ram16 = ProductOptionValue::query()->create([
            'product_option_group_id' => $ramGroup->id,
            'name' => '16 GB',
            'slug' => '16-gb',
        ]);

        $variantOne = $product->variants()->create([
            'sku' => 'LAP-LEN-I5-8',
            'price' => 2999,
            'sale_price' => 2799,
            'stock' => 5,
            'status' => true,
            'sort_order' => 0,
        ]);

        $variantTwo = $product->variants()->create([
            'sku' => 'LAP-LEN-I7-16',
            'price' => 3499,
            'stock' => 2,
            'status' => true,
            'sort_order' => 1,
        ]);

        $variantOne->optionValues()->sync([$ram8->id]);
        $variantTwo->optionValues()->sync([$ram16->id]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Selecciona tu variante')
            ->assertSee('RAM')
            ->assertSee('8 GB')
            ->assertSee('16 GB')
            ->assertSee('LAP-LEN-I5-8');
    }
}
