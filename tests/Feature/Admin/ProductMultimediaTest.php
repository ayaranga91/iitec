<?php

namespace Tests\Feature\Admin;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductMultimediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_store_product_multimedia_assets(): void
    {
        Storage::fake('public');
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create(['is_admin' => true]);
        $user->assignRole('admin');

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

        $response = $this->actingAs($user)->post(route('admin.products.store'), [
            'name' => 'Parlante Multimedia',
            'slug' => 'parlante-multimedia',
            'sku' => 'AUD-001',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'price' => 399,
            'stock' => 5,
            'min_stock' => 1,
            'stock_max' => 10,
            'is_active' => 1,
            'is_featured' => 0,
            'gallery_images' => [
                UploadedFile::fake()->image('speaker.jpg'),
            ],
            'youtube_videos' => [
                'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            'video_uploads' => [
                UploadedFile::fake()->create('speaker-demo.mp4', 512, 'video/mp4'),
            ],
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'parlante-multimedia')->firstOrFail();

        $this->assertDatabaseHas('product_images', [
            'product_id' => $product->id,
            'type' => ProductImage::TYPE_IMAGE,
        ]);

        $this->assertDatabaseHas('product_images', [
            'product_id' => $product->id,
            'type' => ProductImage::TYPE_VIDEO_YOUTUBE,
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ]);

        $this->assertDatabaseHas('product_images', [
            'product_id' => $product->id,
            'type' => ProductImage::TYPE_VIDEO_MP4,
        ]);
    }

    public function test_public_product_page_renders_multimedia_gallery(): void
    {
        $category = Category::query()->create([
            'name' => 'Camaras',
            'slug' => 'camaras',
            'is_active' => true,
        ]);

        $brand = Brand::query()->create([
            'name' => 'Canon',
            'slug' => 'canon',
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Camara Pro 4K',
            'slug' => 'camara-pro-4k',
            'sku' => 'CAM-4K-01',
            'price' => 2299,
            'stock' => 4,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);

        $product->images()->create([
            'type' => ProductImage::TYPE_IMAGE,
            'path' => 'products/gallery/camara-pro.jpg',
            'alt_text' => 'Camara Pro 4K frontal',
            'title' => 'Vista frontal',
            'sort_order' => 1,
            'is_primary' => true,
            'status' => true,
        ]);

        $product->images()->create([
            'type' => ProductImage::TYPE_VIDEO_YOUTUBE,
            'path' => '',
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'alt_text' => 'Video demostracion',
            'title' => 'Demo de producto',
            'sort_order' => 2,
            'is_primary' => false,
            'status' => true,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Vista frontal')
            ->assertSee('Demo de producto')
            ->assertSee('https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg', false);
    }

    public function test_product_detects_primary_image_from_sku_folder_with_jpg_extension(): void
    {
        Storage::fake('public');

        $product = $this->createStoreProduct('SKU-JPG-001');

        Storage::disk('public')->put('products/SKU-JPG-001/SKU-JPG-001.jpg', 'binary-image');

        $this->assertSame('/storage/products/SKU-JPG-001/SKU-JPG-001.jpg', $product->fresh()->main_image_url);
        $this->assertSame('/storage/products/SKU-JPG-001/SKU-JPG-001.jpg', $product->fresh()->primary_display_image_url);
    }

    public function test_product_detects_primary_image_from_sku_folder_with_png_extension(): void
    {
        Storage::fake('public');

        $product = $this->createStoreProduct('SKU-PNG-001');

        Storage::disk('public')->put('products/SKU-PNG-001/SKU-PNG-001.png', 'binary-image');

        $this->assertSame('/storage/products/SKU-PNG-001/SKU-PNG-001.png', $product->fresh()->main_image_url);
    }

    public function test_registered_jpg_is_ignored_when_real_sku_image_exists_as_png(): void
    {
        Storage::fake('public');

        $product = $this->createStoreProduct('SKU-REAL-PNG-001');
        $product->forceFill(['main_image' => 'SKU-REAL-PNG-001.jpg'])->save();

        Storage::disk('public')->put('products/SKU-REAL-PNG-001/SKU-REAL-PNG-001.png', 'binary-image');

        $freshProduct = $product->fresh();

        $this->assertSame('/storage/products/SKU-REAL-PNG-001/SKU-REAL-PNG-001.png', $freshProduct->main_image_url);
        $this->assertSame('/storage/products/SKU-REAL-PNG-001/SKU-REAL-PNG-001.png', $freshProduct->primary_display_image_url);
    }

    public function test_product_detects_primary_image_from_sku_folder_with_webp_extension(): void
    {
        Storage::fake('public');

        $product = $this->createStoreProduct('SKU-WEBP-001');

        Storage::disk('public')->put('products/SKU-WEBP-001/SKU-WEBP-001.webp', 'binary-image');

        $this->assertSame('/storage/products/SKU-WEBP-001/SKU-WEBP-001.webp', $product->fresh()->main_image_url);
    }

    public function test_product_detects_mixed_gallery_images_from_sku_folder(): void
    {
        Storage::fake('public');

        $product = $this->createStoreProduct('SKU-GALLERY-001');

        Storage::disk('public')->put('products/SKU-GALLERY-001/SKU-GALLERY-001.jpg', 'binary-image');
        Storage::disk('public')->put('products/SKU-GALLERY-001/SKU-GALLERY-001_1.png', 'binary-image');
        Storage::disk('public')->put('products/SKU-GALLERY-001/SKU-GALLERY-001_2.webp', 'binary-image');
        Storage::disk('public')->put('products/SKU-GALLERY-001/SKU-GALLERY-001_3.jpeg', 'binary-image');

        $gallery = $product->fresh()->gallery_media_items;

        $this->assertCount(4, $gallery);
        $this->assertSame('/storage/products/SKU-GALLERY-001/SKU-GALLERY-001.jpg', $gallery[0]['src']);
        $this->assertSame('/storage/products/SKU-GALLERY-001/SKU-GALLERY-001_1.png', $gallery[1]['src']);
        $this->assertSame('/storage/products/SKU-GALLERY-001/SKU-GALLERY-001_2.webp', $gallery[2]['src']);
        $this->assertSame('/storage/products/SKU-GALLERY-001/SKU-GALLERY-001_3.jpeg', $gallery[3]['src']);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('/storage/products/SKU-GALLERY-001/SKU-GALLERY-001.jpg', false)
            ->assertSee('/storage/products/SKU-GALLERY-001/SKU-GALLERY-001_1.png', false);
    }

    public function test_product_page_uses_fallback_when_no_images_exist(): void
    {
        Storage::fake('public');

        $product = $this->createStoreProduct('SKU-NO-IMG-001');

        $this->assertNull($product->fresh()->main_image_url);
        $this->assertCount(0, $product->fresh()->gallery_media_items);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertDontSee('/storage/products/SKU-NO-IMG-001/', false);
    }

    public function test_product_gallery_combines_database_and_sku_folder_images_without_duplicates(): void
    {
        Storage::fake('public');

        $product = $this->createStoreProduct('SKU-MERGE-001');

        Storage::disk('public')->put('products/SKU-MERGE-001/SKU-MERGE-001.jpg', 'binary-image');
        Storage::disk('public')->put('products/SKU-MERGE-001/SKU-MERGE-001_1.png', 'binary-image');

        $product->images()->create([
            'type' => ProductImage::TYPE_IMAGE,
            'path' => 'SKU-MERGE-001.jpg',
            'alt_text' => 'Principal registrada',
            'title' => 'Principal registrada',
            'sort_order' => 1,
            'is_primary' => true,
            'status' => true,
        ]);

        $product->images()->create([
            'type' => ProductImage::TYPE_IMAGE,
            'path' => 'products/gallery/sku-merge-extra.jpg',
            'alt_text' => 'Galeria registrada',
            'title' => 'Galeria registrada',
            'sort_order' => 2,
            'is_primary' => false,
            'status' => true,
        ]);

        $gallery = $product->fresh()->gallery_media_items;

        $this->assertCount(3, $gallery);
        $this->assertSame('database', $gallery[0]['source']);
        $this->assertSame('/storage/products/SKU-MERGE-001/SKU-MERGE-001.jpg', $gallery[0]['src']);
        $this->assertSame('database', $gallery[1]['source']);
        $this->assertSame('sku_folder', $gallery[2]['source']);
        $this->assertSame('/storage/products/SKU-MERGE-001/SKU-MERGE-001_1.png', $gallery[2]['src']);
    }

    private function createStoreProduct(string $sku): Product
    {
        $category = Category::query()->create([
            'name' => 'Categoria '.$sku,
            'slug' => 'categoria-'.strtolower($sku),
            'is_active' => true,
        ]);

        $brand = Brand::query()->create([
            'name' => 'Marca '.$sku,
            'slug' => 'marca-'.strtolower($sku),
            'is_active' => true,
        ]);

        return Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Producto '.$sku,
            'slug' => 'producto-'.strtolower($sku),
            'sku' => $sku,
            'price' => 199,
            'stock' => 8,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);
    }
}
