<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogArticleRequest;
use App\Http\Requests\Admin\UpdateBlogArticleRequest;
use App\Models\BlogArticle;
use App\Models\BlogCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlogArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = BlogArticle::query()
            ->with(['category', 'author'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));
                $query->where(fn ($builder) => $builder
                    ->where('title', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%"));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('category_id'), fn ($query) => $query->where('blog_category_id', $request->integer('category_id')))
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.blog.index', [
            'articles' => $articles,
            'categories' => BlogCategory::query()->ordered()->get(['id', 'name']),
            'filters' => $request->only(['q', 'status', 'category_id']),
        ]);
    }

    public function create(): View
    {
        return view('admin.blog.create', [
            'article' => new BlogArticle([
                'status' => BlogArticle::STATUS_DRAFT,
                'schema_type' => 'BlogPosting',
                'published_at' => now(),
            ]),
            'categories' => BlogCategory::query()->ordered()->get(),
            'authors' => User::query()->orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function store(StoreBlogArticleRequest $request): RedirectResponse
    {
        $article = BlogArticle::create($this->payload($request));

        if (blank($article->canonical_url)) {
            $article->update(['canonical_url' => url('/blog/'.$article->slug)]);
        }

        return redirect()->route('admin.blog.index')->with('success', 'Articulo creado correctamente.');
    }

    public function edit(BlogArticle $article): View
    {
        return view('admin.blog.edit', [
            'article' => $article,
            'categories' => BlogCategory::query()->ordered()->get(),
            'authors' => User::query()->orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function update(UpdateBlogArticleRequest $request, BlogArticle $article): RedirectResponse
    {
        $article->update($this->payload($request, $article));

        if (blank($article->canonical_url)) {
            $article->update(['canonical_url' => url('/blog/'.$article->slug)]);
        }

        return redirect()->route('admin.blog.index')->with('success', 'Articulo actualizado correctamente.');
    }

    public function destroy(BlogArticle $article): RedirectResponse
    {
        $this->deleteIfExists($article->main_image);
        $this->deleteIfExists($article->og_image);
        $article->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Articulo eliminado correctamente.');
    }

    private function payload(StoreBlogArticleRequest|UpdateBlogArticleRequest $request, ?BlogArticle $article = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('main_image')) {
            $this->deleteIfExists($article?->main_image);
            $data['main_image'] = $request->file('main_image')->store('blog/articles', 'public');
        } else {
            unset($data['main_image']);
        }

        if ($request->hasFile('og_image')) {
            $this->deleteIfExists($article?->og_image);
            $data['og_image'] = $request->file('og_image')->store('blog/articles/og', 'public');
        } else {
            unset($data['og_image']);
        }

        if (($data['status'] ?? null) === BlogArticle::STATUS_DRAFT && blank($data['published_at'] ?? null)) {
            $data['published_at'] = null;
        }

        return $data;
    }

    private function deleteIfExists(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
