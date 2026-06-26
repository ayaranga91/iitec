<?php

namespace App\Http\Controllers\Store;

use App\Models\BlogCategory;
use App\Http\Controllers\Controller;
use App\Services\BlogService;
use App\Services\SeoService;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(SeoService $seoService, BlogService $blogService): View
    {
        return view('store.blog.index', [
            'posts' => $blogService->paginatedPublishedArticles(),
            'categories' => $blogService->categoriesForPublic(),
            'seo' => $seoService->forBlogIndex(),
        ]);
    }

    public function category(BlogCategory $blogCategory, SeoService $seoService, BlogService $blogService): View
    {
        abort_unless($blogCategory->is_active, 404);

        return view('store.blog.index', [
            'posts' => $blogService->paginatedPublishedArticlesByCategory($blogCategory),
            'categories' => $blogService->categoriesForPublic(),
            'activeCategory' => $blogCategory,
            'seo' => $seoService->forBlogCategory($blogCategory),
        ]);
    }

    public function show(string $slug, SeoService $seoService, BlogService $blogService): View
    {
        $post = $blogService->findPublishedArticleBySlug($slug);

        return view('store.blog.show', [
            'post' => $post,
            'seo' => $seoService->forBlogArticle($post),
        ]);
    }
}
