<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreInventoryMovementRequest;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryMovementController extends Controller
{
    public function index(Request $request): View
    {
        $movements = InventoryMovement::query()
            ->with(['product', 'user'])
            ->when($request->filled('product_id'), fn ($query) => $query->where('product_id', $request->integer('product_id')))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.inventory.movements.index', [
            'movements' => $movements,
            'products' => Product::query()->ordered()->get(['id', 'name', 'sku']),
            'filters' => $request->only(['product_id', 'type']),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.inventory.movements.create', [
            'products' => Product::query()->ordered()->get(['id', 'name', 'sku', 'stock']),
            'selectedProductId' => $request->integer('product_id') ?: null,
        ]);
    }

    public function store(StoreInventoryMovementRequest $request, InventoryService $inventoryService): RedirectResponse
    {
        $product = Product::query()->findOrFail($request->integer('product_id'));

        $inventoryService->record(
            product: $product,
            type: (string) $request->string('type'),
            quantity: $request->integer('quantity'),
            reason: (string) $request->string('reason'),
            user: $request->user(),
            targetStock: $request->filled('adjustment_stock') ? $request->integer('adjustment_stock') : null,
            notes: $request->input('notes'),
        );

        return redirect()
            ->route('admin.inventory.show', $product)
            ->with('success', 'Movimiento de inventario registrado correctamente.');
    }
}
