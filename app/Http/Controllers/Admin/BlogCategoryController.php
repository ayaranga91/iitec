<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogCategoryRequest;
use App\Http\Requests\Admin\UpdateBlogCategoryRequest;
use App\Models\BlogCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = BlogCategory::query()
            ->withCount('articles')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));
                $query->where(fn ($builder) => $builder
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%"));
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->string('status') === 'active');
            })
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.blog-categories.index', [
            'categories' => $categories,
            'filters' => $request->only(['q', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('admin.blog-categories.create', [
            'category' => new BlogCategory(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(StoreBlogCategoryRequest $request): RedirectResponse
    {
        $category = BlogCategory::create($this->payload($request));

        if (blank($category->canonical_url)) {
            $category->update(['canonical_url' => url('/blog/categoria/'.$category->slug)]);
        }

        return redirect()->route('admin.blog-categories.index')->with('success', 'Categoria de blog creada correctamente.');
    }

    public function edit(BlogCategory $blogCategory): View
    {
        return view('admin.blog-categories.edit', ['category' => $blogCategory]);
    }

    public function update(UpdateBlogCategoryRequest $request, BlogCategory $blogCategory): RedirectResponse
    {
        $blogCategory->update($this->payload($request, $blogCategory));

        if (blank($blogCategory->canonical_url)) {
            $blogCategory->update(['canonical_url' => url('/blog/categoria/'.$blogCategory->slug)]);
        }

        return redirect()->route('admin.blog-categories.index')->with('success', 'Categoria de blog actualizada correctamente.');
    }

    public function destroy(BlogCategory $blogCategory): RedirectResponse
    {
        if ($blogCategory->articles()->exists()) {
            return back()->with('error', 'No se puede eliminar una categoria con articulos asociados.');
        }

        $this->deleteIfExists($blogCategory->og_image);
        $blogCategory->delete();

        return redirect()->route('admin.blog-categories.index')->with('success', 'Categoria de blog eliminada correctamente.');
    }

    private function payload(StoreBlogCategoryRequest|UpdateBlogCategoryRequest $request, ?BlogCategory $blogCategory = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('og_image')) {
            $this->deleteIfExists($blogCategory?->og_image);
            $data['og_image'] = $request->file('og_image')->store('blog/categories', 'public');
        } else {
            unset($data['og_image']);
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
