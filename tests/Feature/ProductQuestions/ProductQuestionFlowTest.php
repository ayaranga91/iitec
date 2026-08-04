<?php

namespace Tests\Feature\ProductQuestions;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductQuestionFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_product_question(): void
    {
        $product = $this->makeProduct('Mouse Gamer');

        $this->post(route('products.questions.store', $product), [
            'customer_name' => 'Cliente Demo',
            'customer_email' => 'cliente@example.com',
            'question' => 'Este mouse incluye software de configuracion?',
        ])->assertRedirect();

        $this->assertDatabaseHas('product_questions', [
            'product_id' => $product->id,
            'customer_name' => 'Cliente Demo',
            'customer_email' => 'cliente@example.com',
            'status' => ProductQuestion::STATUS_PENDING,
        ]);
    }

    public function test_answered_questions_are_visible_on_product_page(): void
    {
        $product = $this->makeProduct('Monitor Curvo');

        ProductQuestion::create([
            'product_id' => $product->id,
            'customer_name' => 'Maria',
            'customer_email' => 'maria@example.com',
            'question' => 'Incluye cable HDMI?',
            'answer' => 'Si, incluye cable HDMI en la caja.',
            'status' => ProductQuestion::STATUS_ANSWERED,
            'answered_at' => now(),
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Incluye cable HDMI?')
            ->assertSee('Si, incluye cable HDMI en la caja.');
    }

    public function test_admin_can_answer_product_question(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Role::findOrCreate('super_admin', 'web');
        $admin->assignRole('super_admin');
        $product = $this->makeProduct('Laptop Oficina');
        $question = ProductQuestion::create([
            'product_id' => $product->id,
            'customer_name' => 'Jose',
            'customer_email' => 'jose@example.com',
            'question' => 'Se puede ampliar la memoria RAM?',
            'status' => ProductQuestion::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.product-questions.update', $question), [
                'status' => ProductQuestion::STATUS_ANSWERED,
                'answer' => 'Si, soporta ampliacion segun la ficha tecnica del modelo.',
                'admin_note' => 'Respuesta publicada',
            ])->assertRedirect();

        $this->assertDatabaseHas('product_questions', [
            'id' => $question->id,
            'status' => ProductQuestion::STATUS_ANSWERED,
            'answer' => 'Si, soporta ampliacion segun la ficha tecnica del modelo.',
            'admin_note' => 'Respuesta publicada',
            'answered_by' => $admin->id,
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
            'price' => 599.90,
            'stock' => 20,
            'currency' => 'PEN',
            'is_active' => true,
        ]);
    }
}
