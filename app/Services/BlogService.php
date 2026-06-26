<?php

namespace App\Services;

use App\Models\BlogArticle;
use App\Models\BlogCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class BlogService
{
    public function categoriesForPublic(): Collection
    {
        return BlogCategory::query()
            ->where('is_active', true)
            ->ordered()
            ->get();
    }

    public function paginatedPublishedArticles(int $perPage = 9): LengthAwarePaginator
    {
        return BlogArticle::query()
            ->with(['category', 'author'])
            ->published()
            ->ordered()
            ->paginate($perPage);
    }

    public function paginatedPublishedArticlesByCategory(BlogCategory $category, int $perPage = 9): LengthAwarePaginator
    {
        return BlogArticle::query()
            ->with(['category', 'author'])
            ->whereBelongsTo($category, 'category')
            ->published()
            ->ordered()
            ->paginate($perPage);
    }

    public function findPublishedArticleBySlug(string $slug): BlogArticle
    {
        return BlogArticle::query()
            ->with(['category', 'author'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();
    }
}
