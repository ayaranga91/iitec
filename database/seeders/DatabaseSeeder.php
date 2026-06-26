<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate([
            'email' => 'admin@iitec.test',
        ], [
            'name' => 'Administrador',
            'is_admin' => true,
            'email_verified_at' => now(),
            'password' => 'password',
        ]);

        User::query()->updateOrCreate([
            'email' => 'cliente@iitec.test',
        ], [
            'name' => 'Cliente Demo',
            'email_verified_at' => now(),
            'password' => 'password',
        ]);

        $brand = Brand::query()->updateOrCreate([
            'slug' => 'marca-demo',
        ], [
            'name' => 'Marca Demo',
            'is_active' => true,
        ]);

        $category = Category::query()->updateOrCreate([
            'slug' => 'categoria-demo',
        ], [
            'name' => 'Categoria Demo',
            'description' => 'Categoria de muestra para validar rutas amigables, SEO y estructura del catalogo.',
            'meta_title' => 'Categoria Demo | IITEC',
            'meta_description' => 'Categoria de ejemplo lista para SEO desde el inicio.',
            'is_active' => true,
        ]);

        Product::query()->updateOrCreate([
            'slug' => 'producto-demo',
        ], [
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Producto Demo',
            'sku' => 'DEMO-001',
            'short_description' => 'Producto inicial de referencia para el escaparate.',
            'description' => 'Este producto de ejemplo ayuda a validar vistas, metadatos y datos estructurados antes de cargar el catalogo real.',
            'price' => 199.90,
            'compare_price' => 249.90,
            'stock' => 15,
            'min_stock' => 3,
            'stock_max' => 40,
            'warehouse_location' => 'A-01',
            'cost_price' => 120.00,
            'currency' => 'PEN',
            'meta_title' => 'Producto Demo | IITEC',
            'meta_description' => 'Producto de ejemplo con SEO y Schema.org Product.',
            'is_active' => true,
            'published_at' => now(),
        ]);

        $this->call(RolesAndPermissionsSeeder::class);
    }
}
