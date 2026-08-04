<?php

namespace Tests\Feature\Compare;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeGroup;
use App\Models\ProductAttributeValue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompareFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_added_and_rendered_in_compare_page(): void
    {
        $product = $this->makeProduct('Laptop Pro');
        $group = ProductAttributeGroup::create([
            'category_id' => $product->category_id,
            'name' => 'Rendimiento',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $attribute = ProductAttribute::create([
            'product_attribute_group_id' => $group->id,
            'name' => 'Memoria RAM',
            'slug' => 'memoria-ram',
            'type' => ProductAttribute::TYPE_TEXT,
            'is_required' => false,
            'is_filterable' => true,
            'is_visible' => true,
            'sort_order' => 1,
        ]);
        ProductAttributeValue::create([
            'product_id' => $product->id,
            'product_attribute_id' => $attribute->id,
            'value' => '16 GB',
        ]);

        $this->post(route('compare.store', $product))
            ->assertRedirect();

        $this->get(route('compare.index'))
            ->assertOk()
            ->assertSee('Laptop Pro')
            ->assertSee('Memoria RAM')
            ->assertSee('16 GB');
    }

    public function test_compare_is_limited_to_four_products(): void
    {
        $products = collect(range(1, 5))
            ->map(fn (int $index) => $this->makeProduct("Producto {$index}"));

        $products->take(4)->each(function (Product $product) {
            $this->post(route('compare.store', $product))->assertRedirect();
        });

        $this->post(route('compare.store', $products->last()))
            ->assertRedirect()
            ->assertSessionHas('error', 'Solo puedes comparar hasta 4 productos a la vez.');
    }

    private function makeProduct(string $name): Product
    {
        $category = Category::create([
            'name' => 'Categoria '.uniqid(),
            'slug' => 'categoria-'.uniqid(),
            'is_active' => true,
        ]);

        $brand = Brand::create([
            'name' => 'Marca '.uniqid(),
            'slug' => 'marca-'.uniqid(),
            'is_active' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => $name,
            'slug' => str()->slug($name.'-'.uniqid()),
            'sku' => 'SKU-'.strtoupper(substr(uniqid(), -6)),
            'short_description' => 'Descripcion corta',
            'description' => 'Descripcion larga',
            'price' => 1999.90,
            'stock' => 8,
            'currency' => 'PEN',
            'is_active' => true,
        ]);
    }
}
