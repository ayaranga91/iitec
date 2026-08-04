<?php

namespace Tests\Feature\Seo;

use App\Models\BlogArticle;
use App\Models\BlogCategory;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeGroup;
use App\Models\ProductAttributeValue;
use App\Models\ProductTag;
use App\Models\SeoPage;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_blog_only_shows_published_articles(): void
    {
        $category = BlogCategory::query()->create([
            'name' => 'Guias',
            'slug' => 'guias',
            'is_active' => true,
        ]);

        BlogArticle::query()->create([
            'blog_category_id' => $category->id,
            'title' => 'Articulo visible',
            'slug' => 'articulo-visible',
            'status' => BlogArticle::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
            'schema_type' => 'BlogPosting',
        ]);

        BlogArticle::query()->create([
            'blog_category_id' => $category->id,
            'title' => 'Articulo borrador',
            'slug' => 'articulo-borrador',
            'status' => BlogArticle::STATUS_DRAFT,
            'schema_type' => 'BlogPosting',
        ]);

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Articulo visible')
            ->assertDontSee('Articulo borrador');

        $this->get(route('blog.show', 'articulo-visible'))->assertOk();
        $this->get(route('blog.show', 'articulo-borrador'))->assertNotFound();
    }

    public function test_sitemap_includes_published_blog_content(): void
    {
        $category = BlogCategory::query()->create([
            'name' => 'Noticias',
            'slug' => 'noticias',
            'is_active' => true,
        ]);

        BlogArticle::query()->create([
            'blog_category_id' => $category->id,
            'title' => 'Lanzamiento seo',
            'slug' => 'lanzamiento-seo',
            'status' => BlogArticle::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
            'schema_type' => 'BlogPosting',
        ]);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee(route('blog.category', $category), false)
            ->assertSee(route('blog.show', 'lanzamiento-seo'), false);
    }

    public function test_marketing_can_access_blog_and_seo_admin_structure(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create(['is_admin' => true]);
        $user->assignRole('marketing');

        $this->actingAs($user)->get(route('admin.blog.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.blog-categories.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.seo.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.faqs.index'))->assertOk();
    }

    public function test_public_pages_use_seo_page_and_faq_structure(): void
    {
        SeoPage::query()->create([
            'title' => 'Garantia',
            'slug' => 'garantia',
            'content' => 'Contenido demo de garantia.',
            'is_active' => true,
        ]);

        Faq::query()->create([
            'question' => 'La garantia ya esta definida?',
            'answer' => 'No, es una estructura demo.',
            'category' => 'garantia',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->get(route('pages.policy', 'garantia'))
            ->assertOk()
            ->assertSee('Contenido demo de garantia.')
            ->assertSee('La garantia ya esta definida?');
    }

    public function test_home_and_menu_only_render_categories_marked_for_public_sections(): void
    {
        $menuVisible = Category::query()->create([
            'name' => 'Categoria menu',
            'slug' => 'categoria-menu',
            'is_active' => true,
            'show_in_menu' => true,
            'show_in_home' => true,
        ]);

        Category::query()->create([
            'parent_id' => $menuVisible->id,
            'name' => 'Subcategoria visible',
            'slug' => 'subcategoria-visible',
            'is_active' => true,
            'show_in_menu' => true,
            'show_in_home' => false,
        ]);

        Category::query()->create([
            'name' => 'Categoria home',
            'slug' => 'categoria-home',
            'is_active' => true,
            'show_in_menu' => false,
            'show_in_home' => true,
            'home_order' => 1,
        ]);

        Category::query()->create([
            'name' => 'Categoria oculta',
            'slug' => 'categoria-oculta',
            'is_active' => true,
            'show_in_menu' => false,
            'show_in_home' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Categoria menu')
            ->assertSee('Subcategoria visible')
            ->assertSee('Categoria home')
            ->assertDontSee('Categoria oculta');
    }

    public function test_public_tag_page_shows_associated_products(): void
    {
        $category = Category::query()->create([
            'name' => 'Categoria tag',
            'slug' => 'categoria-tag',
            'is_active' => true,
        ]);

        $brand = Brand::query()->create([
            'name' => 'Marca tag',
            'slug' => 'marca-tag',
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Producto con etiqueta',
            'slug' => 'producto-con-etiqueta',
            'sku' => 'TAG-001',
            'price' => 150,
            'stock' => 5,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);

        $tag = ProductTag::query()->create([
            'name' => 'Ofertas',
            'slug' => 'ofertas',
            'type' => ProductTag::TYPE_PROMOTION,
            'is_active' => true,
        ]);

        $tag->products()->attach($product->id);

        $this->get(route('tags.show', $tag))
            ->assertOk()
            ->assertSee('Ofertas')
            ->assertSee('Producto con etiqueta');
    }

    public function test_product_page_renders_visible_technical_attributes_and_schema_properties(): void
    {
        $category = Category::query()->create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'is_active' => true,
        ]);

        $brand = Brand::query()->create([
            'name' => 'Marca tecnica',
            'slug' => 'marca-tecnica',
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Laptop profesional',
            'slug' => 'laptop-profesional',
            'sku' => 'LAP-500',
            'price' => 4599,
            'stock' => 10,
            'currency' => 'PEN',
            'is_active' => true,
            'published_at' => now(),
        ]);

        $group = ProductAttributeGroup::query()->create([
            'category_id' => $category->id,
            'name' => 'Rendimiento',
            'is_active' => true,
        ]);

        $visibleAttribute = ProductAttribute::query()->create([
            'product_attribute_group_id' => $group->id,
            'name' => 'Memoria RAM',
            'slug' => 'memoria-ram',
            'type' => ProductAttribute::TYPE_TEXT,
            'is_visible' => true,
            'is_active' => true,
        ]);

        $hiddenAttribute = ProductAttribute::query()->create([
            'product_attribute_group_id' => $group->id,
            'name' => 'Codigo interno',
            'slug' => 'codigo-interno',
            'type' => ProductAttribute::TYPE_TEXT,
            'is_visible' => false,
            'is_active' => true,
        ]);

        ProductAttributeValue::query()->create([
            'product_id' => $product->id,
            'product_attribute_id' => $visibleAttribute->id,
            'value' => '16 GB',
        ]);

        ProductAttributeValue::query()->create([
            'product_id' => $product->id,
            'product_attribute_id' => $hiddenAttribute->id,
            'value' => 'INT-44',
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Especificaciones tecnicas')
            ->assertSee('Rendimiento')
            ->assertSee('Memoria RAM')
            ->assertSee('16 GB')
            ->assertDontSee('Codigo interno')
            ->assertDontSee('INT-44')
            ->assertSee('"additionalProperty"', false)
            ->assertSee('"name":"Memoria RAM"', false)
            ->assertDontSee('"name":"Codigo interno"', false);
    }
}
