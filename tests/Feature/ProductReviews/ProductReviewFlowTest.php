<?php

namespace Tests\Feature\ProductReviews;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductReviewFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_submit_review_and_verified_purchase_is_detected(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct('Laptop Review');
        $order = Order::create([
            'user_id' => $user->id,
            'number' => 'ORD-1001',
            'status' => Order::STATUS_PAID,
            'subtotal' => 100,
            'tax' => 18,
            'shipping' => 0,
            'total' => 118,
            'currency' => 'PEN',
            'customer_email' => $user->email,
            'first_name' => 'Test',
            'last_name' => 'User',
            'delivery_method' => 'delivery',
            'payment_method' => 'transferencia_bancaria',
            'payment_status' => Order::PAYMENT_APPROVED,
            'department' => 'Lima',
            'province' => 'Lima',
            'district' => 'Lima',
            'address_line_1' => 'Av. Test 123',
            'placed_at' => now(),
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'quantity' => 1,
            'unit_price' => 100,
            'subtotal' => 100,
            'total' => 100,
        ]);

        $this->actingAs($user)
            ->post(route('products.reviews.store', $product), [
                'rating' => 5,
                'title' => 'Excelente compra',
                'comment' => 'Muy buen rendimiento.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('product_reviews', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'title' => 'Excelente compra',
            'status' => ProductReview::STATUS_PENDING,
            'is_verified_purchase' => true,
            'order_id' => $order->id,
        ]);
    }

    public function test_approved_reviews_are_visible_on_product_page(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct('Monitor Review');

        ProductReview::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 4,
            'title' => 'Buen monitor',
            'comment' => 'Color y nitidez correctos.',
            'status' => ProductReview::STATUS_APPROVED,
            'approved_at' => now(),
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Buen monitor')
            ->assertSee('Color y nitidez correctos.');
    }

    public function test_admin_can_moderate_product_reviews(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Role::findOrCreate('super_admin', 'web');
        $admin->assignRole('super_admin');
        $product = $this->makeProduct('Teclado Review');
        $review = ProductReview::create([
            'product_id' => $product->id,
            'rating' => 3,
            'title' => 'Pendiente',
            'comment' => 'Revisar comentario',
            'status' => ProductReview::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.product-reviews.update', $review), [
                'status' => ProductReview::STATUS_APPROVED,
                'admin_note' => 'Opinion aprobada',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('product_reviews', [
            'id' => $review->id,
            'status' => ProductReview::STATUS_APPROVED,
            'admin_note' => 'Opinion aprobada',
        ]);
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
            'price' => 799.90,
            'stock' => 15,
            'currency' => 'PEN',
            'is_active' => true,
        ]);
    }
}
