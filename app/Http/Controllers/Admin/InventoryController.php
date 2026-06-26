<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['category', 'brand'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));

                $query->where(function ($builder) use ($term) {
                    $builder
                        ->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%")
                        ->orWhere('warehouse_location', 'like', "%{$term}%");
                });
            })
            ->when($request->boolean('low_stock'), fn ($query) => $query->whereColumn('stock', '<=', 'min_stock'))
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.inventory.index', [
            'products' => $products,
            'filters' => $request->only(['q', 'low_stock']),
        ]);
    }

    public function show(Product $product): View
    {
        return view('admin.inventory.show', [
            'product' => $product->load(['category', 'brand', 'inventoryMovements.user']),
        ]);
    }
}
