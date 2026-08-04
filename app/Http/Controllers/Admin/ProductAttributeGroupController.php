<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductAttributeGroupRequest;
use App\Http\Requests\Admin\StoreProductAttributeRequest;
use App\Http\Requests\Admin\UpdateProductAttributeGroupRequest;
use App\Http\Requests\Admin\UpdateProductAttributeRequest;
use App\Models\Category;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductAttributeGroupController extends Controller
{
    public function index(Request $request): View
    {
        $groups = ProductAttributeGroup::query()
            ->with(['category', 'attributes'])
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->string('status') === 'active'))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));
                $query->where('name', 'like', "%{$term}%");
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.product-attributes.index', [
            'groups' => $groups,
            'categories' => Category::query()->ordered()->get(['id', 'name']),
            'filters' => $request->only(['q', 'category_id', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('admin.product-attributes.create', [
            'group' => new ProductAttributeGroup([
                'is_active' => true,
                'sort_order' => 0,
            ]),
            'categories' => Category::query()->ordered()->get(['id', 'name']),
            'attributeTypes' => ProductAttribute::types(),
        ]);
    }

    public function store(StoreProductAttributeGroupRequest $request): RedirectResponse
    {
        $group = ProductAttributeGroup::query()->create($request->validated());

        return redirect()
            ->route('admin.product-attribute-groups.edit', $group)
            ->with('success', 'Grupo de atributos creado correctamente.');
    }

    public function edit(ProductAttributeGroup $productAttributeGroup): View
    {
        return view('admin.product-attributes.edit', [
            'group' => $productAttributeGroup->load(['category', 'attributes']),
            'categories' => Category::query()->ordered()->get(['id', 'name']),
            'attributeTypes' => ProductAttribute::types(),
        ]);
    }

    public function update(UpdateProductAttributeGroupRequest $request, ProductAttributeGroup $productAttributeGroup): RedirectResponse
    {
        $productAttributeGroup->update($request->validated());

        return redirect()
            ->route('admin.product-attribute-groups.edit', $productAttributeGroup)
            ->with('success', 'Grupo de atributos actualizado correctamente.');
    }

    public function destroy(ProductAttributeGroup $productAttributeGroup): RedirectResponse
    {
        $productAttributeGroup->delete();

        return redirect()
            ->route('admin.product-attribute-groups.index')
            ->with('success', 'Grupo de atributos eliminado correctamente.');
    }

    public function toggle(ProductAttributeGroup $productAttributeGroup): RedirectResponse
    {
        $productAttributeGroup->update(['is_active' => ! $productAttributeGroup->is_active]);

        return back()->with('success', 'Estado del grupo actualizado.');
    }

    public function storeAttribute(StoreProductAttributeRequest $request, ProductAttributeGroup $productAttributeGroup): RedirectResponse
    {
        $productAttributeGroup->attributes()->create($request->validated());

        return redirect()
            ->route('admin.product-attribute-groups.edit', $productAttributeGroup)
            ->with('success', 'Atributo creado correctamente.');
    }

    public function updateAttribute(UpdateProductAttributeRequest $request, ProductAttributeGroup $productAttributeGroup, ProductAttribute $attribute): RedirectResponse
    {
        abort_unless($attribute->product_attribute_group_id === $productAttributeGroup->id, 404);

        $attribute->update($request->validated());

        return redirect()
            ->route('admin.product-attribute-groups.edit', $productAttributeGroup)
            ->with('success', 'Atributo actualizado correctamente.');
    }

    public function destroyAttribute(ProductAttributeGroup $productAttributeGroup, ProductAttribute $attribute): RedirectResponse
    {
        abort_unless($attribute->product_attribute_group_id === $productAttributeGroup->id, 404);
        $attribute->delete();

        return redirect()
            ->route('admin.product-attribute-groups.edit', $productAttributeGroup)
            ->with('success', 'Atributo eliminado correctamente.');
    }

    public function toggleAttribute(ProductAttributeGroup $productAttributeGroup, ProductAttribute $attribute): RedirectResponse
    {
        abort_unless($attribute->product_attribute_group_id === $productAttributeGroup->id, 404);
        $attribute->update(['is_active' => ! $attribute->is_active]);

        return back()->with('success', 'Estado del atributo actualizado.');
    }
}
