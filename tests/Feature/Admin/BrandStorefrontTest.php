<?php

namespace Tests\Feature\Admin;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandStorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_store_brand_with_storefront_fields(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create(['is_admin' => true]);
        $user->assignRole('admin');

        $response = $this->actingAs($user)->post(route('admin.brands.store'), [
            'name' => 'Logitech',
            'slug' => 'logitech',
            'website' => 'https://www.logitech.com',
            'country' => 'Suiza',
            'short_description' => 'Perifericos y soluciones para productividad.',
            'description' => 'Descripcion extendida de marca.',
            'is_active' => 1,
            'show_in_home' => 1,
            'show_in_menu' => 1,
            'home_order' => 2,
            'color' => '#0f172a',
            'meta_title' => 'Logitech | IITEC',
            'meta_description' => 'Marca profesional para perifericos y productividad.',
        ]);

        $response->assertRedirect(route('admin.brands.index'));

        $this->assertDatabaseHas('brands', [
            'slug' => 'logitech',
            'country' => 'Suiza',
            'show_in_home' => true,
            'show_in_menu' => true,
            'home_order' => 2,
        ]);
    }

    public function test_home_only_shows_brands_marked_for_home(): void
    {
        Brand::query()->create([
            'name' => 'Marca Home Visible',
            'slug' => 'marca-home-visible',
            'is_active' => true,
            'show_in_home' => true,
        ]);

        Brand::query()->create([
            'name' => 'Marca Home Oculta',
            'slug' => 'marca-home-oculta',
            'is_active' => true,
            'show_in_home' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Marca Home Visible')
            ->assertDontSee('Marca Home Oculta');
    }

    public function test_public_brand_page_renders_banner_filters_and_products(): void
    {
        $brand = Brand::query()->create([
            'name' => 'Canon',
            'slug' => 'canon',
            'short_description' => 'Camaras y soluciones visuales.',
            'description' => 'Descripcion institucional de la marca.',
            'country' => 'Japon',
            'is_active' => true,
        ]);

        $category = Category::query()->create([
            'name' => 'Camaras',
            'slug' => 'camaras',
            'is_active' => true,
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Camara EOS',
            'slug' => 'camara-eos',
            'sku' => 'CAM-001',
            'price' => 2999,
            'stock' => 8,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Camara Archivo',
            'slug' => 'camara-archivo',
            'sku' => 'CAM-002',
            'price' => 1999,
            'stock' => 0,
            'currency' => 'PEN',
            'is_active' => false,
        ]);

        $this->get(route('brands.show', ['brand' => $brand, 'q' => 'EOS', 'stock' => 'in']))
            ->assertOk()
            ->assertSee('Canon')
            ->assertSee('Camaras y soluciones visuales.')
            ->assertSee('Filtrar productos')
            ->assertSee('Camara EOS')
            ->assertDontSee('Camara Archivo');
    }
}
