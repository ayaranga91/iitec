<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreShippingMethodRequest;
use App\Http\Requests\Admin\UpdateShippingMethodRequest;
use App\Models\ShippingMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingMethodController extends Controller
{
    public function index(Request $request): View
    {
        $methods = ShippingMethod::query()
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->string('status') === 'active'))
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.shipping-methods.index', [
            'methods' => $methods,
            'filters' => $request->only(['type', 'status']),
            'types' => ShippingMethod::types(),
        ]);
    }

    public function create(): View
    {
        return view('admin.shipping-methods.create', [
            'shippingMethod' => new ShippingMethod([
                'type' => ShippingMethod::TYPE_DELIVERY,
                'base_cost' => 0,
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(StoreShippingMethodRequest $request): RedirectResponse
    {
        ShippingMethod::query()->create($request->validated());

        return redirect()->route('admin.shipping-methods.index')->with('success', 'Metodo de envio creado correctamente.');
    }

    public function edit(ShippingMethod $shippingMethod): View
    {
        return view('admin.shipping-methods.edit', compact('shippingMethod'));
    }

    public function update(UpdateShippingMethodRequest $request, ShippingMethod $shippingMethod): RedirectResponse
    {
        $shippingMethod->update($request->validated());

        return redirect()->route('admin.shipping-methods.index')->with('success', 'Metodo de envio actualizado correctamente.');
    }

    public function destroy(ShippingMethod $shippingMethod): RedirectResponse
    {
        if ($shippingMethod->orders()->exists()) {
            return back()->with('error', 'No se puede eliminar un metodo usado en pedidos.');
        }

        $shippingMethod->delete();

        return redirect()->route('admin.shipping-methods.index')->with('success', 'Metodo de envio eliminado correctamente.');
    }

    public function toggle(ShippingMethod $shippingMethod): RedirectResponse
    {
        $shippingMethod->update(['is_active' => ! $shippingMethod->is_active]);

        return back()->with('success', 'Estado del metodo actualizado.');
    }
}
