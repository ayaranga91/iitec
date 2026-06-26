<?php

namespace Tests\Feature\Seo;

use App\Models\BlogArticle;
use App\Models\BlogCategory;
use App\Models\Faq;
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
            'title' => 'Garantía',
            'slug' => 'garantia',
            'content' => 'Contenido demo de garantía.',
            'is_active' => true,
        ]);

        Faq::query()->create([
            'question' => '¿La garantía ya está definida?',
            'answer' => 'No, es una estructura demo.',
            'category' => 'garantia',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->get(route('pages.policy', 'garantia'))
            ->assertOk()
            ->assertSee('Contenido demo de garantía.')
            ->assertSee('¿La garantía ya está definida?');
    }
}
