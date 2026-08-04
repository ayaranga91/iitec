<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductTagRequest;
use App\Http\Requests\Admin\UpdateProductTagRequest;
use App\Models\ProductTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductTagController extends Controller
{
    public function index(Request $request): View
    {
        $tags = ProductTag::query()
            ->withCount('products')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));
                $query->where(fn ($builder) => $builder
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%"));
            })
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->string('status') === 'active'))
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.product-tags.index', [
            'tags' => $tags,
            'filters' => $request->only(['q', 'type', 'status']),
            'types' => ProductTag::types(),
        ]);
    }

    public function create(): View
    {
        return view('admin.product-tags.create', [
            'tag' => new ProductTag([
                'is_active' => true,
                'show_in_menu' => false,
                'show_in_home' => false,
                'sort_order' => 0,
                'type' => ProductTag::TYPE_COMMERCIAL,
            ]),
            'types' => ProductTag::types(),
        ]);
    }

    public function store(StoreProductTagRequest $request): RedirectResponse
    {
        $tag = ProductTag::create($this->payload($request));

        if (blank($tag->canonical_url)) {
            $tag->update(['canonical_url' => route('tags.show', $tag)]);
        }

        return redirect()->route('admin.product-tags.index')->with('success', 'Etiqueta creada correctamente.');
    }

    public function edit(ProductTag $productTag): View
    {
        return view('admin.product-tags.edit', [
            'tag' => $productTag,
            'types' => ProductTag::types(),
        ]);
    }

    public function update(UpdateProductTagRequest $request, ProductTag $productTag): RedirectResponse
    {
        $productTag->update($this->payload($request, $productTag));

        if (blank($productTag->canonical_url)) {
            $productTag->update(['canonical_url' => route('tags.show', $productTag)]);
        }

        return redirect()->route('admin.product-tags.index')->with('success', 'Etiqueta actualizada correctamente.');
    }

    public function destroy(ProductTag $productTag): RedirectResponse
    {
        if ($productTag->products()->exists()) {
            return back()->with('error', 'No se puede eliminar una etiqueta con productos asociados.');
        }

        $this->deleteIfExists($productTag->og_image);
        $productTag->delete();

        return redirect()->route('admin.product-tags.index')->with('success', 'Etiqueta eliminada correctamente.');
    }

    public function toggle(ProductTag $productTag): RedirectResponse
    {
        $productTag->update(['is_active' => ! $productTag->is_active]);

        return back()->with('success', 'Estado de la etiqueta actualizado.');
    }

    private function payload(StoreProductTagRequest|UpdateProductTagRequest $request, ?ProductTag $tag = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('og_image')) {
            $this->deleteIfExists($tag?->og_image);
            $data['og_image'] = $request->file('og_image')->store('product-tags/og', 'public');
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
