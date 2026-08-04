<?php

namespace Tests\Feature\Wishlist;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_store_wishlist_in_session_and_view_page(): void
    {
        $product = $this->makeProduct('Router WiFi');

        $this->post(route('wishlist.store', $product))
            ->assertRedirect();

        $this->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('Router WiFi');
    }

    public function test_session_wishlist_is_merged_after_login(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct('Monitor 27');

        $this->post(route('wishlist.store', $product))->assertRedirect();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect();

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_wishlist_does_not_duplicate_same_product(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct('Laptop Slim');

        $this->actingAs($user)
            ->post(route('wishlist.store', $product))
            ->assertRedirect();

        $this->actingAs($user)
            ->post(route('wishlist.store', $product))
            ->assertRedirect();

        $this->assertEquals(1, Wishlist::query()->where('user_id', $user->id)->where('product_id', $product->id)->count());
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
            'price' => 999.90,
            'stock' => 10,
            'currency' => 'PEN',
            'is_active' => true,
        ]);
    }
}
