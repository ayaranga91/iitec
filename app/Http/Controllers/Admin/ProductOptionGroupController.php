<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductOptionGroupRequest;
use App\Http\Requests\Admin\StoreProductOptionValueRequest;
use App\Http\Requests\Admin\UpdateProductOptionGroupRequest;
use App\Http\Requests\Admin\UpdateProductOptionValueRequest;
use App\Models\ProductOptionGroup;
use App\Models\ProductOptionValue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductOptionGroupController extends Controller
{
    public function index(): View
    {
        return view('admin.product-options.index', [
            'groups' => ProductOptionGroup::query()->with('values')->ordered()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.product-options.create', [
            'group' => new ProductOptionGroup([
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(StoreProductOptionGroupRequest $request): RedirectResponse
    {
        $group = ProductOptionGroup::query()->create($request->validated());

        return redirect()
            ->route('admin.product-option-groups.edit', $group)
            ->with('success', 'Grupo de opciones creado correctamente.');
    }

    public function edit(ProductOptionGroup $productOptionGroup): View
    {
        return view('admin.product-options.edit', [
            'group' => $productOptionGroup->load('values'),
        ]);
    }

    public function update(UpdateProductOptionGroupRequest $request, ProductOptionGroup $productOptionGroup): RedirectResponse
    {
        $productOptionGroup->update($request->validated());

        return redirect()
            ->route('admin.product-option-groups.edit', $productOptionGroup)
            ->with('success', 'Grupo de opciones actualizado correctamente.');
    }

    public function destroy(ProductOptionGroup $productOptionGroup): RedirectResponse
    {
        foreach ($productOptionGroup->values as $value) {
            $this->deleteIfExists($value->image);
        }

        $productOptionGroup->delete();

        return redirect()
            ->route('admin.product-option-groups.index')
            ->with('success', 'Grupo de opciones eliminado correctamente.');
    }

    public function toggle(ProductOptionGroup $productOptionGroup): RedirectResponse
    {
        $productOptionGroup->update(['is_active' => ! $productOptionGroup->is_active]);

        return back()->with('success', 'Estado del grupo actualizado.');
    }

    public function storeValue(StoreProductOptionValueRequest $request, ProductOptionGroup $productOptionGroup): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('product-options', 'public');
        }

        $productOptionGroup->values()->create($data);

        return redirect()
            ->route('admin.product-option-groups.edit', $productOptionGroup)
            ->with('success', 'Valor de opcion creado correctamente.');
    }

    public function updateValue(UpdateProductOptionValueRequest $request, ProductOptionGroup $productOptionGroup, ProductOptionValue $productOptionValue): RedirectResponse
    {
        abort_unless($productOptionValue->product_option_group_id === $productOptionGroup->id, 404);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteIfExists($productOptionValue->image);
            $data['image'] = $request->file('image')->store('product-options', 'public');
        }

        $productOptionValue->update($data);

        return redirect()
            ->route('admin.product-option-groups.edit', $productOptionGroup)
            ->with('success', 'Valor de opcion actualizado correctamente.');
    }

    public function destroyValue(ProductOptionGroup $productOptionGroup, ProductOptionValue $productOptionValue): RedirectResponse
    {
        abort_unless($productOptionValue->product_option_group_id === $productOptionGroup->id, 404);
        $this->deleteIfExists($productOptionValue->image);
        $productOptionValue->delete();

        return redirect()
            ->route('admin.product-option-groups.edit', $productOptionGroup)
            ->with('success', 'Valor de opcion eliminado correctamente.');
    }

    private function deleteIfExists(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
