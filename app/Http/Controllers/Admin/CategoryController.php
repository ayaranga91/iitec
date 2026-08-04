<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->with('parent')
            ->withCount('products')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));

                $query->where(function ($builder) use ($term) {
                    $builder
                        ->where('name', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->string('status') === 'active');
            })
            ->when($request->filled('parent_id'), function ($query) use ($request) {
                if ($request->string('parent_id') === 'root') {
                    $query->whereNull('parent_id');
                    return;
                }

                $query->where('parent_id', $request->integer('parent_id'));
            })
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.categories.index', [
            'categories' => $categories,
            'parents' => Category::query()->ordered()->get(['id', 'name']),
            'filters' => $request->only(['q', 'status', 'parent_id']),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'category' => new Category([
                'is_active' => true,
                'show_in_menu' => true,
                'show_in_home' => false,
                'sort_order' => 0,
                'menu_order' => 0,
                'home_order' => 0,
                'featured_level' => Category::FEATURED_LEVEL_NORMAL,
            ]),
            'parents' => Category::query()->ordered()->get(),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $this->payload($request);

        $category = Category::create($data);

        if (blank($category->canonical_url)) {
            $category->update(['canonical_url' => url('/categoria/'.$category->slug)]);
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Categoria creada correctamente.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
            'parents' => Category::query()
                ->whereKeyNot($category->id)
                ->ordered()
                ->get(),
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($this->payload($request, $category));

        if (blank($category->canonical_url)) {
            $category->update(['canonical_url' => url('/categoria/'.$category->slug)]);
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Categoria actualizada correctamente.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'No se puede eliminar una categoria con productos asociados.');
        }

        $this->deleteIfExists($category->image);
        $this->deleteIfExists($category->image_menu);
        $this->deleteIfExists($category->banner);
        $this->deleteIfExists($category->og_image);
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Categoria eliminada correctamente.');
    }

    public function toggle(Category $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);

        return back()->with('success', 'Estado de la categoria actualizado.');
    }

    private function payload(StoreCategoryRequest|UpdateCategoryRequest $request, ?Category $category = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteIfExists($category?->image);
            $data['image'] = $request->file('image')->store('categories', 'public');
        } else {
            unset($data['image']);
        }

        if ($request->hasFile('image_menu')) {
            $this->deleteIfExists($category?->image_menu);
            $data['image_menu'] = $request->file('image_menu')->store('categories/menu', 'public');
        } else {
            unset($data['image_menu']);
        }

        if ($request->hasFile('banner')) {
            $this->deleteIfExists($category?->banner);
            $data['banner'] = $request->file('banner')->store('categories/banner', 'public');
        } else {
            unset($data['banner']);
        }

        if ($request->hasFile('og_image')) {
            $this->deleteIfExists($category?->og_image);
            $data['og_image'] = $request->file('og_image')->store('categories/og', 'public');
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
