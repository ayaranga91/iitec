<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductRelation;
use App\Models\ProductTag;
use App\Services\InventoryService;
use App\Services\PricingRuleService;
use App\Services\ProductAttributeService;
use App\Services\ProductGalleryService;
use App\Services\ProductPricingService;
use App\Services\ProductRelationService;
use App\Services\ProductVariantService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request, ProductPricingService $productPricingService): View
    {
        $products = Product::query()
            ->with(['category', 'brand', 'images'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));

                $query->where(function ($builder) use ($term) {
                    $builder
                        ->where('name', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('brand_id'), fn ($query) => $query->where('brand_id', $request->integer('brand_id')))
            ->when($request->filled('tag_id'), fn ($query) => $query->whereHas('tags', fn ($tagQuery) => $tagQuery->whereKey($request->integer('tag_id'))))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->string('status') === 'active'))
            ->when($request->filled('featured'), fn ($query) => $query->where('is_featured', $request->string('featured') === 'yes'))
            ->when($request->filled('stock'), function ($query) use ($request) {
                match ((string) $request->string('stock')) {
                    'in' => $query->where('stock', '>', 0),
                    'out' => $query->where('stock', '<=', 0),
                    'low' => $query->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0),
                    default => null,
                };
            })
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::query()->ordered()->get(['id', 'name']),
            'brands' => Brand::query()->ordered()->get(['id', 'name']),
            'productTags' => ProductTag::query()->active()->ordered()->get(['id', 'name']),
            'filters' => $request->only(['q', 'category_id', 'brand_id', 'tag_id', 'status', 'stock', 'featured']),
            'pricingFilterOptions' => $productPricingService->adminOptions(),
        ]);
    }

    public function create(ProductAttributeService $attributeService, ProductVariantService $variantService, ProductRelationService $relationService): View
    {
        return view('admin.products.create', [
            'product' => new Product([
                'is_active' => true,
                'is_featured' => false,
                'manual_price_override' => false,
                'stock' => 0,
                'min_stock' => 0,
                'stock_max' => 0,
            ]),
            ...$this->formData(null, $attributeService, $variantService, $relationService),
        ]);
    }

    public function store(StoreProductRequest $request, InventoryService $inventoryService, ProductGalleryService $galleryService, ProductAttributeService $attributeService, ProductVariantService $variantService, ProductRelationService $relationService, PricingRuleService $pricingRuleService): RedirectResponse
    {
        $data = $this->payload($request);
        $initialStock = (int) ($data['stock'] ?? 0);
        unset($data['stock']);

        $product = Product::create($data);
        $pricingRuleService->applyToProduct($product);
        $product->save();
        $product->tags()->sync($request->validated('product_tag_ids', []));
        $attributeService->syncProductValues($product, $request->validated('attribute_values', []));
        $variantService->sync($product, $request->validated('variants', []), $request);
        $relationService->sync($product, $request->validated('relations', []));

        if ($initialStock > 0) {
            $inventoryService->record(
                product: $product,
                type: 'entry',
                quantity: $initialStock,
                reason: 'Stock inicial desde formulario de producto',
                user: $request->user(),
                notes: 'Carga inicial del producto',
                meta: ['source' => 'admin.products.store'],
            );
        }

        $galleryService->sync($product->fresh(), $request->validated());

        if (blank($product->canonical_url)) {
            $product->update(['canonical_url' => url('/producto/'.$product->slug)]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function edit(Product $product, ProductAttributeService $attributeService, ProductVariantService $variantService, ProductRelationService $relationService): View
    {
        return view('admin.products.edit', [
            'product' => $product->load(['images', 'tags', 'attributeValues.attribute.group', 'variants.optionValues.group', 'manualRelations.relatedProduct.brand', 'manualRelations.relatedProduct.category']),
            ...$this->formData($product, $attributeService, $variantService, $relationService),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product, InventoryService $inventoryService, ProductGalleryService $galleryService, ProductAttributeService $attributeService, ProductVariantService $variantService, ProductRelationService $relationService, PricingRuleService $pricingRuleService): RedirectResponse
    {
        $data = $this->payload($request, $product);
        $originalStock = (int) $product->stock;
        $targetStock = (int) ($data['stock'] ?? $originalStock);
        unset($data['stock']);

        $product->update($data);
        $pricingRuleService->applyToProduct($product);
        $product->save();
        $product->tags()->sync($request->validated('product_tag_ids', []));
        $attributeService->syncProductValues($product->fresh(), $request->validated('attribute_values', []));
        $variantService->sync($product->fresh(), $request->validated('variants', []), $request);
        $relationService->sync($product->fresh(), $request->validated('relations', []));

        if ($targetStock !== $originalStock) {
            $inventoryService->record(
                product: $product->fresh(),
                type: 'adjustment',
                quantity: abs($targetStock - $originalStock),
                reason: 'Ajuste desde formulario de producto',
                user: $request->user(),
                targetStock: $targetStock,
                notes: 'Actualizacion manual desde administracion',
                meta: ['source' => 'admin.products.update'],
            );
        }

        $galleryService->sync($product->fresh(), $request->validated());

        if (blank($product->canonical_url)) {
            $product->update(['canonical_url' => url('/producto/'.$product->slug)]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteIfExists($product->main_image);
        $this->deleteIfExists($product->og_image);
        foreach ($product->images as $image) {
            $this->deleteIfExists($image->path);
            $this->deleteIfExists($image->webp_path);
        }
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('success', 'Estado del producto actualizado.');
    }

    public function feature(Product $product): RedirectResponse
    {
        $product->update(['is_featured' => ! $product->is_featured]);

        return back()->with('success', 'Estado destacado del producto actualizado.');
    }

    private function payload(StoreProductRequest|UpdateProductRequest $request, ?Product $product = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('main_image')) {
            $this->deleteIfExists($product?->main_image);
            $data['main_image'] = $request->file('main_image')->store('products', 'public');
        } else {
            unset($data['main_image']);
        }

        if ($request->hasFile('og_image')) {
            $this->deleteIfExists($product?->og_image);
            $data['og_image'] = $request->file('og_image')->store('products/og', 'public');
        } else {
            unset($data['og_image']);
        }

        $data['min_stock'] = $data['min_stock'] ?? 0;
        $data['stock_max'] = $data['stock_max'] ?? null;
        $data['published_at'] = $data['is_active'] ? ($product?->published_at ?? now()) : null;

        return $data;
    }

    private function formData(?Product $product, ProductAttributeService $attributeService, ProductVariantService $variantService, ProductRelationService $relationService): array
    {
        $categoryId = $product?->category_id;
        $attributeGroups = $attributeService->groupsForCategory($categoryId);

        return [
            'categories' => Category::query()->ordered()->get(['id', 'name']),
            'brands' => Brand::query()->ordered()->get(['id', 'name']),
            'tags' => ProductTag::query()->active()->ordered()->get(['id', 'name', 'type', 'color']),
            'attributeGroups' => $attributeGroups,
            'optionGroups' => $variantService->optionGroupsForAdmin(),
            'pricingRules' => \App\Models\PricingRule::query()->active()->ordered()->get(),
            'relatedProductsCatalog' => $relationService->adminCatalog($product),
            'relationTypes' => ProductRelation::labels(),
        ];
    }

    private function deleteIfExists(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
